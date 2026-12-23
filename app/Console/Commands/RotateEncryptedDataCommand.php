<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Encryption\Encrypter;
use Illuminate\Support\Str;
use Throwable;

class RotateEncryptedDataCommand extends Command
{
    protected $signature = 'pdp:rotate-keys 
                            {--chunk=200 : Jumlah record per batch}
                            {--dry-run : Menjalankan simulasi tanpa menyimpan ke database}';

    protected $description = 'Melakukan re-enkripsi kolom terenkripsi ke APP_KEY terbaru secara aman';

    // Daftar model dan kolom yang menggunakan GracefulEncrypted / Encrypted cast
    protected array $targets = [
        User::class => ['phone', 'address', 'nik', 'nib', 'npwp'],
    ];

    /**
     * Singleton instance untuk Encrypter terisolasi dengan kunci utama aktif.
     */
    private ?Encrypter $primaryEncrypter = null;

    /**
     * Catatan kegagalan record selama proses rotasi.
     *
     * @var array<int, array{id: mixed, model: string, reason: string}>
     */
    protected array $failedRecords = [];

    public function handle(): int
    {
        $isDryRun = (bool) $this->option('dry-run');
        $chunkSize = (int) $this->option('chunk');

        // Pastikan encrypter membaca konfigurasi terbaru saat dipanggil
        $this->primaryEncrypter = null;
        $this->failedRecords = [];

        if ($isDryRun) {
            $this->warn('MODE SIMULASI AKTIF (--dry-run): Tidak ada perubahan yang akan di-commit ke database.');
        }

        foreach ($this->targets as $modelClass => $attributes) {
            $this->info("Memproses model: {$modelClass}...");
            $failures = $this->processModel($modelClass, $attributes, $chunkSize, $isDryRun);
            foreach ($failures as $failure) {
                $this->failedRecords[] = array_merge(['model' => $modelClass], $failure);
            }
        }

        if (! empty($this->failedRecords)) {
            $this->error('Rotasi data selesai dengan beberapa kegagalan/anomali.');
            $failedIdsList = implode(', ', array_unique(array_column($this->failedRecords, 'id')));
            $this->warn("Daftar ID record yang bermasalah: {$failedIdsList}");
            $this->warn('PENTING: Jangan hapus APP_PREVIOUS_KEYS sampai seluruh record berhasil diaudit dan diperbaiki!');

            return Command::FAILURE;
        }

        $this->info('Rotasi data selesai secara aman.');
        return Command::SUCCESS;
    }

    /**
     * Dapatkan daftar record yang gagal diproses.
     *
     * @return array<int, array{id: mixed, model: string, reason: string}>
     */
    public function getFailedRecords(): array
    {
        return $this->failedRecords;
    }

    /**
     * Memproses re-enkripsi untuk satu model tertentu.
     *
     * @return array<int, array{id: mixed, reason: string}>
     */
    protected function processModel(string $modelClass, array $attributes, int $chunkSize, bool $isDryRun): array
    {
        $totalProcessed = 0;
        $totalUpdated = 0;
        $failedIds = [];

        $modelClass::query()->chunkById($chunkSize, function ($records) use ($attributes, $isDryRun, &$totalProcessed, &$totalUpdated, &$failedIds) {
            foreach ($records as $record) {
                $totalProcessed++;
                $needsUpdate = false;

                try {
                    // Validasi raw payload di database untuk memastikan atribut belum terenkripsi dengan APP_KEY baru
                    foreach ($attributes as $attribute) {
                        $rawValue = $record->getRawOriginal($attribute);

                        if (empty($rawValue)) {
                            continue;
                        }

                        // Cek apakah payload sudah menggunakan kunci aktif saat ini secara terisolasi
                        if ($this->isAlreadyEncryptedWithCurrentKey($rawValue)) {
                            continue;
                        }

                        // Ambil nilai terdekripsi melalui accessor Eloquent (didukung oleh previous_keys)
                        $decryptedValue = $record->{$attribute};

                        // Guard Integritas: Jika GracefulEncrypted gagal dekripsi dan mengembalikan null/kosong padahal rawValue ada
                        if (($decryptedValue === '' || $decryptedValue === null) && ! empty($rawValue)) {
                            throw new DecryptException("Integritas data korup atau kunci tidak cocok pada ID: {$record->id}, kolom: {$attribute}");
                        }

                        // Re-assign untuk memicu mutator cast mengenkripsi ulang dengan APP_KEY aktif
                        $record->{$attribute} = $decryptedValue;
                        $needsUpdate = true;
                    }

                    if ($needsUpdate && ! $isDryRun) {
                        // Simpan tanpa memicu event/observer/updated_at untuk menjaga integritas audit historis
                        $record->saveQuietly();
                        $totalUpdated++;
                    } elseif ($needsUpdate && $isDryRun) {
                        $totalUpdated++;
                    }

                } catch (Throwable $e) {
                    $failedIds[] = [
                        'id' => $record->id,
                        'reason' => $e->getMessage(),
                    ];
                    $this->error("Gagal memproses ID {$record->id}: {$e->getMessage()}");
                }
            }
        });

        $this->table(
            ['Metrik', 'Jumlah'],
            [
                ['Total Record Dicek', $totalProcessed],
                ['Record Dire-enkripsi', $totalUpdated],
                ['Gagal/Anomali', count($failedIds)],
            ]
        );

        if (! empty($failedIds)) {
            $this->warn('Perhatian: Ditemukan record yang gagal didekripsi. Jangan hapus APP_PREVIOUS_KEYS!');
        }

        return $failedIds;
    }

    /**
     * Memeriksa apakah ciphertext dibuat menggunakan APP_KEY aktif tanpa fallback ke previous_keys.
     */
    protected function isAlreadyEncryptedWithCurrentKey(string $payload): bool
    {
        try {
            $this->getPrimaryEncrypter()->decrypt($payload, false);
            return true;
        } catch (Throwable) {
            return false;
        }
    }

    /**
     * Menginisialisasi instansiasi Encrypter terisolasi berbasis kunci utama saat ini.
     */
    private function getPrimaryEncrypter(): Encrypter
    {
        if ($this->primaryEncrypter !== null) {
            return $this->primaryEncrypter;
        }

        $rawKey = (string) config('app.key');
        $cipher = (string) (config('app.cipher') ?? 'AES-256-CBC');

        if (Str::startsWith($rawKey, 'base64:')) {
            $rawKey = base64_decode(substr($rawKey, 7));
        }

        $this->primaryEncrypter = new Encrypter($rawKey, $cipher);

        return $this->primaryEncrypter;
    }
}