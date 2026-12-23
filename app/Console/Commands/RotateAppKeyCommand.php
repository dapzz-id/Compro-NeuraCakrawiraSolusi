<?php

namespace App\Console\Commands;

use App\Services\Security\EnvManager;
use Illuminate\Console\Command;
use Illuminate\Encryption\Encrypter;
use Throwable;

class RotateAppKeyCommand extends Command
{
    protected $signature = 'pdp:rotate-app-key 
                            {--force : Jalankan tanpa konfirmasi interaktif}
                            {--clean-previous : Bersihkan APP_PREVIOUS_KEYS setelah seluruh record berhasil dire-enkripsi}
                            {--chunk=200 : Jumlah record per batch untuk proses re-enkripsi}';

    protected $description = 'Otomasi rotasi APP_KEY dan re-enkripsi data PII secara aman tanpa risiko data loss';

    protected EnvManager $envManager;

    public function __construct(?EnvManager $envManager = null)
    {
        parent::__construct();
        $this->envManager = $envManager ?: new EnvManager();
    }

    public function handle(): int
    {
        $currentKey = $this->envManager->get('APP_KEY');

        // Skenario A: Inisialisasi Pertama Kali (Kunci Kosong atau Belum Disetel)
        if (empty($currentKey) || trim($currentKey) === '') {
            return $this->handleFirstTimeInitialization();
        }

        // Skenario B: Rotasi Kunci Eksisting
        return $this->handleExistingKeyRotation(trim($currentKey));
    }

    /**
     * Skenario A: Inisialisasi APP_KEY untuk pertama kali jika belum ada.
     */
    protected function handleFirstTimeInitialization(): int
    {
        $this->info('Mendeteksi APP_KEY belum disetel. Memulai inisialisasi pertama kali...');

        $newKey = $this->generateNewEncryptionKey();

        $this->envManager->setMany([
            'APP_KEY' => $newKey,
            'APP_PREVIOUS_KEYS' => '',
        ]);

        $this->reloadConfigurationRuntime($newKey, []);

        $this->info("Kunci utama (APP_KEY) berhasil diinisialisasi pertama kali: {$newKey}");
        $this->info('APP_PREVIOUS_KEYS dibiarkan kosong. Selesai tanpa perlu menjalankan re-enkripsi.');

        return Command::SUCCESS;
    }

    /**
     * Skenario B: Rotasi kunci eksisting dengan backup, reload config, re-enkripsi, dan verifikasi.
     */
    protected function handleExistingKeyRotation(string $oldKey): int
    {
        if (! $this->option('force')) {
            $confirmed = $this->confirm('Perhatian: Anda akan melakukan rotasi APP_KEY dan re-enkripsi seluruh data PII pengguna. Lanjutkan?');
            if (! $confirmed) {
                $this->warn('Operasi rotasi APP_KEY dibatalkan.');
                return Command::SUCCESS;
            }
        }

        $this->info('=== Memulai Proses Rotasi APP_KEY & Re-enkripsi PII ===');

        // 1. Backup Kunci Lama ke APP_PREVIOUS_KEYS
        $existingPreviousRaw = $this->envManager->get('APP_PREVIOUS_KEYS', '');
        $previousKeysList = array_values(array_filter(array_map('trim', explode(',', (string) $existingPreviousRaw))));

        if (! in_array($oldKey, $previousKeysList, true)) {
            // Tempatkan kunci lama di posisi paling awal agar fallback dekripsi lebih cepat
            array_unshift($previousKeysList, $oldKey);
        }

        $previousKeysList = array_values(array_unique($previousKeysList));
        $newPreviousKeysString = implode(',', $previousKeysList);

        // 2. Generate Kunci Baru Kriptografis
        $newKey = $this->generateNewEncryptionKey();

        // Tulis perubahan ke .env secara atomik
        $this->envManager->setMany([
            'APP_KEY' => $newKey,
            'APP_PREVIOUS_KEYS' => $newPreviousKeysString,
        ]);

        $this->info('✓ Kunci lama berhasil di-backup ke APP_PREVIOUS_KEYS.');
        $this->info("✓ Kunci baru (APP_KEY) berhasil di-generate dan disimpan ke .env: {$newKey}");

        // 3. Reload Konfigurasi Runtime
        $this->reloadConfigurationRuntime($newKey, $previousKeysList);
        $this->info('✓ Cache konfigurasi dan Enkriptor Laravel berhasil direload secara runtime.');

        // 4. Pemicu Re-Enkripsi Otomatis (pdp:rotate-keys)
        $this->info('--- Memulai Re-enkripsi Data PII ke Database ---');
        $exitCode = $this->call('pdp:rotate-keys', [
            '--chunk' => (int) $this->option('chunk'),
        ]);

        // 5. Validasi Akhir & Status
        if ($exitCode === Command::SUCCESS) {
            $this->info('===========================================================');
            $this->info('✓ Seluruh record berhasil dire-enkripsi ke APP_KEY baru (0 anomali/gagal).');

            $shouldCleanPrevious = (bool) $this->option('clean-previous');

            if (! $shouldCleanPrevious && ! $this->option('force') && $this->input->isInteractive()) {
                $shouldCleanPrevious = $this->confirm('Seluruh data aman. Apakah Anda ingin membersihkan riwayat APP_PREVIOUS_KEYS sekarang?');
            }

            if ($shouldCleanPrevious) {
                $this->cleanPreviousKeys();
                $this->info('✓ APP_PREVIOUS_KEYS berhasil dikosongkan.');
            } else {
                $this->line('Info Keamanan: APP_PREVIOUS_KEYS tetap disimpan sebagai cadangan.');
                $this->line('Anda dapat membersihkannya nanti dengan flag --clean-previous atau menghapusnya dari file .env.');
            }

            return Command::SUCCESS;
        }

        // Jika terjadi kegagalan atau anomali
        $this->error('===========================================================');
        $this->error('PERINGATAN KRITIKAL: Ditemukan kegagalan dekripsi pada beberapa record!');
        $this->warn('APP_PREVIOUS_KEYS DIPERTAHANKAN untuk mencegah data hilang secara permanen.');
        $this->warn('Periksa daftar ID yang dicetak di atas dan jangan bersihkan APP_PREVIOUS_KEYS.');

        return Command::FAILURE;
    }

    /**
     * Generate encryption key baru berbasis cipher aplikasi (AES-256-CBC).
     */
    protected function generateNewEncryptionKey(): string
    {
        $cipher = (string) (config('app.cipher') ?? 'AES-256-CBC');
        return 'base64:' . base64_encode(Encrypter::generateKey($cipher));
    }

    /**
     * Bersihkan cache konfigurasi dan perbarui state runtime env & encrypter singleton.
     *
     * @param array<int, string> $previousKeysList
     */
    protected function reloadConfigurationRuntime(string $newKey, array $previousKeysList): void
    {
        $previousKeysString = implode(',', $previousKeysList);

        // Update environment superglobals
        putenv("APP_KEY={$newKey}");
        $_ENV['APP_KEY'] = $newKey;
        $_SERVER['APP_KEY'] = $newKey;

        putenv("APP_PREVIOUS_KEYS={$previousKeysString}");
        $_ENV['APP_PREVIOUS_KEYS'] = $previousKeysString;
        $_SERVER['APP_PREVIOUS_KEYS'] = $previousKeysString;

        // Clear file cache config jika ada
        if (file_exists($this->laravel->getCachedConfigPath())) {
            $this->callSilent('config:clear');
        }

        // Perbarui repository konfigurasi
        config([
            'app.key' => $newKey,
            'app.previous_keys' => $previousKeysList,
        ]);

        // Refresh encrypter instance di IoC Container Laravel
        $this->laravel->forgetInstance('encrypter');
        \Illuminate\Support\Facades\Crypt::clearResolvedInstance('encrypter');
    }

    /**
     * Mengosongkan APP_PREVIOUS_KEYS setelah seluruh data terverifikasi aman.
     */
    protected function cleanPreviousKeys(): void
    {
        $this->envManager->set('APP_PREVIOUS_KEYS', '');

        putenv('APP_PREVIOUS_KEYS=');
        $_ENV['APP_PREVIOUS_KEYS'] = '';
        $_SERVER['APP_PREVIOUS_KEYS'] = '';

        config(['app.previous_keys' => []]);
        $this->laravel->forgetInstance('encrypter');
        \Illuminate\Support\Facades\Crypt::clearResolvedInstance('encrypter');
    }

    /**
     * Setter untuk EnvManager (berguna untuk testing).
     */
    public function setEnvManager(EnvManager $envManager): self
    {
        $this->envManager = $envManager;
        return $this;
    }
}
