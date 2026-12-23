<?php

namespace App\Services\Security;

use Illuminate\Support\Str;
use RuntimeException;
use Throwable;

class EnvManager
{
    protected string $filePath;

    public function __construct(?string $filePath = null)
    {
        $this->filePath = $filePath ?: (function_exists('base_path') ? base_path('.env') : (getcwd() . '/.env'));
    }

    /**
     * Dapatkan path file .env yang aktif.
     */
    public function getFilePath(): string
    {
        return $this->filePath;
    }

    /**
     * Baca nilai variabel langsung dari file .env di disk.
     */
    public function get(string $key, ?string $default = null): ?string
    {
        if (! file_exists($this->filePath)) {
            return $default;
        }

        $lines = file($this->filePath, FILE_IGNORE_NEW_LINES);
        if ($lines === false) {
            return $default;
        }

        foreach ($lines as $line) {
            $trimmed = trim($line);

            // Lewati baris kosong atau komentar
            if ($trimmed === '' || Str::startsWith($trimmed, '#')) {
                continue;
            }

            if (preg_match('/^\s*' . preg_quote($key, '/') . '\s*=(.*)$/', $line, $matches)) {
                $rawValue = trim($matches[1]);

                return $this->stripQuotes($rawValue);
            }
        }

        return $default;
    }

    /**
     * Periksa apakah key tertentu ada di file .env.
     */
    public function has(string $key): bool
    {
        return $this->get($key, '__NOT_FOUND__') !== '__NOT_FOUND__';
    }

    /**
     * Set satu key-value di file .env secara atomik.
     */
    public function set(string $key, string $value): bool
    {
        return $this->setMany([$key => $value]);
    }

    /**
     * Set banyak key-value di file .env secara atomik tanpa merusak format, spasi, atau komentar.
     *
     * @param  array<string, string>  $values
     */
    public function setMany(array $values): bool
    {
        if (! file_exists($this->filePath)) {
            touch($this->filePath);
        }

        $content = file_get_contents($this->filePath);
        if ($content === false) {
            throw new RuntimeException("Gagal membaca file .env di: {$this->filePath}");
        }

        // Normalisasi baris dengan mempertahankan format newline yang konsisten (\n atau \r\n)
        $isWindowsNewline = str_contains($content, "\r\n");
        $newline = $isWindowsNewline ? "\r\n" : "\n";
        $lines = explode($newline, $content);

        $keysToUpdate = $values;
        $updatedLines = [];

        foreach ($lines as $line) {
            $trimmed = trim($line);

            // Pertahankan komentar dan baris kosong apa adanya
            if ($trimmed === '' || Str::startsWith($trimmed, '#')) {
                $updatedLines[] = $line;
                continue;
            }

            $matchedKey = null;
            foreach (array_keys($keysToUpdate) as $key) {
                if (preg_match('/^(\s*)' . preg_quote($key, '/') . '(\s*=)(.*)$/', $line, $matches)) {
                    $matchedKey = $key;
                    $indent = $matches[1];
                    $equalSign = $matches[2];
                    $formattedValue = $this->formatValue($keysToUpdate[$key]);

                    $updatedLines[] = "{$indent}{$key}{$equalSign}{$formattedValue}";
                    unset($keysToUpdate[$key]);
                    break;
                }
            }

            if ($matchedKey === null) {
                $updatedLines[] = $line;
            }
        }

        // Tambahkan key baru yang belum ada di file sebelumnya di akhir
        if (! empty($keysToUpdate)) {
            // Pastikan baris terakhir bukan baris tanpa newline
            if (! empty($updatedLines) && end($updatedLines) !== '') {
                $updatedLines[] = '';
            }

            foreach ($keysToUpdate as $key => $val) {
                $formattedValue = $this->formatValue($val);
                $updatedLines[] = "{$key}={$formattedValue}";
            }
        }

        $newContent = implode($newline, $updatedLines);

        return $this->writeAtomic($newContent);
    }

    /**
     * Format nilai agar kompatibel dengan spesifikasi dotenv.
     */
    protected function formatValue(string $value): string
    {
        if ($value === '') {
            return '';
        }

        // Jika nilai mengandung spasi, koma, tanda kutip, atau karakter hash (#), bungkus dengan tanda kutip ganda
        if (preg_match('/[\s,#"\'\\\\]/', $value)) {
            $escaped = str_replace(['\\', '"'], ['\\\\', '\\"'], $value);
            return "\"{$escaped}\"";
        }

        return $value;
    }

    /**
     * Hapus tanda kutip luar dari nilai variabel jika ada.
     */
    protected function stripQuotes(string $value): string
    {
        if ($value === '') {
            return '';
        }

        // Periksa tanda kutip ganda
        if (Str::startsWith($value, '"') && Str::endsWith($value, '"') && strlen($value) >= 2) {
            $inner = substr($value, 1, -1);
            return str_replace(['\\\\', '\\"'], ['\\', '"'], $inner);
        }

        // Periksa tanda kutip tunggal
        if (Str::startsWith($value, "'") && Str::endsWith($value, "'") && strlen($value) >= 2) {
            return substr($value, 1, -1);
        }

        return $value;
    }

    /**
     * Tulis konten ke file secara atomik untuk mencegah file korup saat server terinterupsi.
     */
    protected function writeAtomic(string $content): bool
    {
        $dir = dirname($this->filePath);
        if (! is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $tempFile = $dir . DIRECTORY_SEPARATOR . basename($this->filePath) . '.tmp.' . bin2hex(random_bytes(6));

        if (file_put_contents($tempFile, $content, LOCK_EX) === false) {
            throw new RuntimeException("Gagal menulis ke temporary file: {$tempFile}");
        }

        // Pada Windows, rename() ke target yang sudah ada akan memicu warning/error.
        // Gunakan mekanisme safe replace dengan backup fallback.
        if (PHP_OS_FAMILY === 'Windows' && file_exists($this->filePath)) {
            $backupFile = $dir . DIRECTORY_SEPARATOR . basename($this->filePath) . '.bak.' . bin2hex(random_bytes(6));

            try {
                if (! @rename($this->filePath, $backupFile)) {
                    // Jika rename gagal, lakukan copy langsung
                    if (! copy($tempFile, $this->filePath)) {
                        @unlink($tempFile);
                        throw new RuntimeException("Gagal meng-copy file sementara ke target .env");
                    }
                    @unlink($tempFile);
                    return true;
                }

                if (! @rename($tempFile, $this->filePath)) {
                    // Rollback dari backup jika terjadi error
                    @rename($backupFile, $this->filePath);
                    @unlink($tempFile);
                    throw new RuntimeException("Gagal melakukan atomic rename temporary file ke .env");
                }

                @unlink($backupFile);
                return true;
            } catch (Throwable $e) {
                @unlink($tempFile);
                if (file_exists($backupFile) && ! file_exists($this->filePath)) {
                    @rename($backupFile, $this->filePath);
                }
                throw $e;
            }
        }

        // Standar POSIX / Unix atomic rename
        if (! @rename($tempFile, $this->filePath)) {
            @unlink($tempFile);
            throw new RuntimeException("Gagal melakukan rename atomic ke target: {$this->filePath}");
        }

        return true;
    }
}
