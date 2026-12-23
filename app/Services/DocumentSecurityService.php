<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Validation\ValidationException;

class DocumentSecurityService
{
    /**
     * Allowed MIME types mapped to safe extensions.
     */
    protected const ALLOWED_MIME_TYPES = [
        'image/jpeg'      => ['jpg', 'jpeg'],
        'image/png'       => ['png'],
        'application/pdf' => ['pdf'],
    ];

    /**
     * Dangerous content patterns that must never appear in uploaded identity documents.
     */
    protected const SUSPICIOUS_PATTERNS = [
        '<\?php',
        '<\?=',
        '<script',
        '<\/script>',
        'eval\(',
        'base64_decode\(',
        'gzinflate\(',
        'shell_exec\(',
        'passthru\(',
        'system\(',
        'exec\(',
        'proc_open\(',
        'popen\(',
        '__halt_compiler\(',
    ];

    /**
     * Inspect and validate an uploaded file for security, mime-type integrity, and malware/script injection.
     *
     * @throws ValidationException
     */
    public function validateAndStore(UploadedFile $file, string $directory = 'legal_docs'): string
    {
        // 1. Check file size (Max 5MB = 5,242,880 bytes)
        if ($file->getSize() > 5 * 1024 * 1024) {
            throw ValidationException::withMessages([
                $file->getClientOriginalName() => __('Ukuran berkas tidak boleh melebihi 5MB.'),
            ]);
        }

        // 2. Check extension & MIME type consistency
        $clientExtension = strtolower($file->getClientOriginalExtension());
        $mimeType = $file->getMimeType();

        if (!array_key_exists($mimeType, self::ALLOWED_MIME_TYPES)) {
            throw ValidationException::withMessages([
                'file' => __('Tipe berkas tidak didukung. Hanya berkas JPG, PNG, atau PDF yang diperbolehkan.'),
            ]);
        }

        $validExtensions = self::ALLOWED_MIME_TYPES[$mimeType];
        if (!in_array($clientExtension, $validExtensions, true)) {
            throw ValidationException::withMessages([
                'file' => __('Ekstensi berkas tidak sesuai dengan tipe berkas asli.'),
            ]);
        }

        $realPath = $file->getRealPath();

        // 3. Deep image integrity check
        if (in_array($mimeType, ['image/jpeg', 'image/png'], true)) {
            $imageInfo = @getimagesize($realPath);
            if ($imageInfo === false || empty($imageInfo[0]) || empty($imageInfo[1])) {
                throw ValidationException::withMessages([
                    'file' => __('Berkas gambar rusak atau tidak valid.'),
                ]);
            }
        }

        // 4. Deep PDF signature check
        if ($mimeType === 'application/pdf') {
            $handle = @fopen($realPath, 'rb');
            if ($handle) {
                $header = fread($handle, 8);
                fclose($handle);
                if (!str_starts_with((string) $header, '%PDF-')) {
                    throw ValidationException::withMessages([
                        'file' => __('Berkas PDF tidak valid atau memiliki header rusak.'),
                    ]);
                }
            }
        }

        // 5. Anti-malware & Web shell polyglot scan
        // Read file content in chunks (inspect up to 512KB for embedded executable tags)
        $handle = @fopen($realPath, 'rb');
        if ($handle) {
            $chunk = fread($handle, 512 * 1024);
            fclose($handle);

            if ($chunk !== false) {
                foreach (self::SUSPICIOUS_PATTERNS as $pattern) {
                    if (preg_match('/' . $pattern . '/i', $chunk)) {
                        throw ValidationException::withMessages([
                            'file' => __('Berkas ditolak karena terdeteksi mengandung skrip atau konten berbahaya.'),
                        ]);
                    }
                }
            }
        }

        // 6. Secure store: discard original filename and save with random hash
        return $file->store($directory, 'public');
    }
}
