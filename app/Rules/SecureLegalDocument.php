<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Http\UploadedFile;

class SecureLegalDocument implements ValidationRule
{
    /**
     * Allowed file extensions.
     */
    protected array $allowedExtensions = ['jpg', 'jpeg', 'png', 'pdf'];

    /**
     * Allowed MIME types.
     */
    protected array $allowedMimes = [
        'image/jpeg',
        'image/png',
        'application/pdf',
    ];

    /**
     * Dangerous extension regex.
     */
    protected string $dangerousPattern = '/\.(php[0-9]?|phtml|phar|sh|bash|exe|bat|cmd|dll|bin|pl|py|cgi|html|htm|js|vbs|msi|asp|aspx|jsp|svg)($|\.)/i';

    /**
     * Run the validation rule.
     *
     * @param  \Closure(string, ?string=): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (!$value instanceof UploadedFile) {
            $fail(__('Berkas tidak valid atau gagal diunggah.'));
            return;
        }

        if (!$value->isValid()) {
            $fail(__('Berkas unggahan mengalami galat atau rusak.'));
            return;
        }

        // 1. Check file size (max 5MB = 5,242,880 bytes, min 100 bytes)
        $size = $value->getSize();
        if ($size > 5242880) {
            $fail(__('Ukuran berkas melebihi batas maksimum 5MB.'));
            return;
        }
        if ($size < 100) {
            $fail(__('Ukuran berkas terlalu kecil atau berkas kosong.'));
            return;
        }

        $originalName = $value->getClientOriginalName();
        $clientExt = strtolower($value->getClientOriginalExtension());

        // 2. Reject null byte injection in filename
        if (str_contains($originalName, "\0") || str_contains($originalName, '%00')) {
            $fail(__('Nama berkas mengandung karakter berbahaya.'));
            return;
        }

        // 3. Strict extension whitelist
        if (!in_array($clientExt, $this->allowedExtensions, true)) {
            $fail(__('Format berkas tidak diizinkan. Hanya format JPG, JPEG, PNG, dan PDF yang didukung.'));
            return;
        }

        // 4. Strict double extension / embedded dangerous keyword check
        if (preg_match($this->dangerousPattern, $originalName)) {
            $fail(__('Nama berkas terdeteksi memiliki ekstensi ganda atau mencurigakan dan ditolak.'));
            return;
        }

        $realPath = $value->getRealPath();
        if (!$realPath || !file_exists($realPath)) {
            $fail(__('Berkas sementara tidak dapat ditemukan di server.'));
            return;
        }

        // 5. Binary MIME type inspection (finfo)
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $realMime = finfo_file($finfo, $realPath);
        finfo_close($finfo);

        if (!in_array($realMime, $this->allowedMimes, true)) {
            $fail(__('Tipe biner berkas (:mime) tidak sesuai dengan ekstensi dokumen yang sah.', ['mime' => $realMime ?: 'unknown']));
            return;
        }

        // 6. Magic bytes signature check
        $handle = fopen($realPath, 'rb');
        if (!$handle) {
            $fail(__('Gagal membaca konten berkas untuk analisis keamanan.'));
            return;
        }
        $header = fread($handle, 32);
        fclose($handle);

        $magicValid = false;
        if (str_starts_with($header, "\xFF\xD8\xFF")) {
            // JPEG magic bytes
            $magicValid = ($realMime === 'image/jpeg');
        } elseif (str_starts_with($header, "\x89PNG\r\n\x1a\n")) {
            // PNG magic bytes
            $magicValid = ($realMime === 'image/png');
        } elseif (str_starts_with($header, "%PDF-")) {
            // PDF magic bytes
            $magicValid = ($realMime === 'application/pdf');
        }

        if (!$magicValid) {
            $fail(__('Tanda tangan biner (magic bytes) berkas tidak valid untuk format dokumen ini.'));
            return;
        }

        // 7. Image integrity check for JPEG / PNG
        if (in_array($realMime, ['image/jpeg', 'image/png'], true)) {
            $imageInfo = @getimagesize($realPath);
            if ($imageInfo === false || empty($imageInfo[0]) || empty($imageInfo[1])) {
                $fail(__('Berkas gambar rusak atau tidak memiliki dimensi gambar yang valid.'));
                return;
            }
        }

        // 8. Deep binary content scanning for malicious executable scripts (anti-webshell / anti-PHP polyglot)
        $content = file_get_contents($realPath);
        if ($content === false) {
            $fail(__('Gagal memindai isi berkas untuk verifikasi keamanan.'));
            return;
        }

        $maliciousSignatures = [
            '/<\?php/i',
            '/<\?=/i',
            '/<\?[a-z]/i',
            '/<script[\s>]/i',
            '/language\s*=\s*["\']?php/i',
            '/eval\s*\(/i',
            '/base64_decode\s*\(/i',
            '/passthru\s*\(/i',
            '/shell_exec\s*\(/i',
            '/system\s*\(/i',
            '/proc_open\s*\(/i',
            '/popen\s*\(/i',
            '/__halt_compiler\s*\(/i',
        ];

        foreach ($maliciousSignatures as $signature) {
            if (preg_match($signature, $content)) {
                $fail(__('Berkas yang diunggah terdeteksi mengandung konten atau skrip yang berpotensi berbahaya dan ditolak oleh sistem keamanan.'));
                return;
            }
        }
    }
}
