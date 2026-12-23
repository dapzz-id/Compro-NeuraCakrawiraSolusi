<?php

namespace App\Http\Controllers;

use App\Models\LegalVerificationRequest;
use App\Models\Notification;
use App\Models\User;
use App\Rules\SecureLegalDocument;
use App\Support\DocumentValidationHelper;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class LegalVerificationController extends Controller
{
    /**
     * Submit initial legal verification (NIK, NIB, NPWP, identity details & photo).
     */
    public function store(Request $request): RedirectResponse
    {
        $user = $request->user();

        // Check if there is already a pending verification request
        $existingPending = LegalVerificationRequest::where('user_id', $user->id)
            ->where('status', 'pending')
            ->first();

        if ($existingPending) {
            return back()->with('error', __('Anda masih memiliki tiket pengajuan verifikasi yang sedang ditinjau oleh admin.'));
        }

        $country = DocumentValidationHelper::resolveCountry($request->input('country'));

        $request->validate([
            'country'       => ['nullable', 'string', 'in:ID,JP,CN,GLOBAL'],
            'legal_name'    => ['required', 'string', 'max:255'],
            'legal_address' => ['required', 'string', 'max:1000'],
            'nik'           => [
                'required',
                'string',
                function ($attribute, $value, $fail) use ($country) {
                    if (!DocumentValidationHelper::validateNik($value, $country)) {
                        $fail(match ($country) {
                            'ID'     => __('Nomor Induk Kependudukan (NIK) Indonesia harus tepat 16 digit angka.'),
                            'JP'     => __('マイナンバー（個人番号）は12桁の半角数字で入力してください。'),
                            'CN'     => __('居民身份证号码必须为18位有效字符（17位数字+末尾数字或X）。'),
                            default  => __('National ID must be between 9 and 20 valid characters.'),
                        });
                    }
                },
            ],
            'nib'           => [
                'nullable',
                'string',
                function ($attribute, $value, $fail) use ($country) {
                    if (!empty($value) && !DocumentValidationHelper::validateNib($value, $country)) {
                        $fail(match ($country) {
                            'ID'     => __('Nomor Induk Berusaha (NIB) Indonesia harus tepat 13 digit angka.'),
                            'JP'     => __('法人番号は13桁の半角数字で入力してください。'),
                            'CN'     => __('统一社会信用代码必须为18位字符。'),
                            default  => __('Business Registration Number must be between 8 and 25 characters.'),
                        });
                    }
                },
            ],
            'npwp'          => [
                'nullable',
                'string',
                function ($attribute, $value, $fail) use ($country) {
                    if (!empty($value) && !DocumentValidationHelper::validateNpwp($value, $country)) {
                        $fail(match ($country) {
                            'ID'     => __('Nomor Pokok Wajib Pajak (NPWP) Indonesia harus terdiri dari 15 atau 16 digit angka.'),
                            'JP'     => __('インボイス登録番号または税務番号は13桁の数字（またはT+13桁）で入力してください。'),
                            'CN'     => __('纳税人识别号必须为15至20位字符。'),
                            default  => __('Tax Identification Number (TIN/VAT) must be between 8 and 25 characters.'),
                        });
                    }
                },
            ],
            'ktp_photo'     => ['required', 'file', new SecureLegalDocument],
            'nib_photo'     => [
                Rule::requiredIf(fn() => !empty(trim((string) $request->input('nib')))),
                'nullable',
                'file',
                new SecureLegalDocument,
            ],
            'npwp_photo'    => [
                Rule::requiredIf(fn() => !empty(trim((string) $request->input('npwp')))),
                'nullable',
                'file',
                new SecureLegalDocument,
            ],
        ], [
            'legal_name.required'    => __('Nama lengkap sesuai identitas resmi wajib diisi.'),
            'legal_address.required' => __('Alamat lengkap sesuai identitas resmi wajib diisi.'),
            'nik.required'           => __('Nomor identitas resmi (NIK/KTP) wajib diisi.'),
            'ktp_photo.required'     => __('Foto KTP / identitas resmi asli wajib diunggah.'),
            'nib_photo.required'     => __('Foto dokumen bukti NIB resmi wajib diunggah jika nomor NIB diisi.'),
            'npwp_photo.required'    => __('Foto kartu NPWP resmi wajib diunggah jika nomor NPWP diisi.'),
        ]);

        // Secure file upload with UUID filenames
        $ktpPath = null;
        if ($request->hasFile('ktp_photo')) {
            $file = $request->file('ktp_photo');
            $ktpPath = $file->storeAs('legal_docs', Str::uuid() . '.' . $file->getClientOriginalExtension(), 'public');
        }

        $nibPath = null;
        if ($request->hasFile('nib_photo')) {
            $file = $request->file('nib_photo');
            $nibPath = $file->storeAs('legal_docs', Str::uuid() . '.' . $file->getClientOriginalExtension(), 'public');
        }

        $npwpPath = null;
        if ($request->hasFile('npwp_photo')) {
            $file = $request->file('npwp_photo');
            $npwpPath = $file->storeAs('legal_docs', Str::uuid() . '.' . $file->getClientOriginalExtension(), 'public');
        }

        $req = LegalVerificationRequest::create([
            'user_id'         => $user->id,
            'type'            => 'initial',
            'country'         => $country,
            'legal_name'      => $request->input('legal_name', $user->name),
            'legal_address'   => $request->input('legal_address', $user->address),
            'ktp_photo_path'  => $ktpPath,
            'nib_photo_path'  => $nibPath,
            'npwp_photo_path' => $npwpPath,
            'nik'             => $request->input('nik'),
            'nib'             => $request->input('nib') ?: null,
            'npwp'            => $request->input('npwp') ?: null,
            'status'          => 'pending',
            'submitted_at'    => now(),
        ]);

        // Notify superadmins
        $admins = User::where('role', 'superadmin')->get();
        foreach ($admins as $admin) {
            Notification::create([
                'user_id'    => $admin->id,
                'title'      => __('Pengajuan Verifikasi Legalitas Baru'),
                'message'    => __('Tiket :ticket: Pengguna :name telah mengajukan verifikasi data legalitas baru (:country).', [
                    'ticket'  => '#' . $req->ticket_no,
                    'name'    => $user->name,
                    'country' => $country,
                ]),
                'type'       => 'info',
                'action_url' => route('admin.legal-verifications.index'),
                'read'       => false,
            ]);
        }

        return back()->with('success', __('Tiket pengajuan verifikasi :ticket berhasil dibuat. Tim admin akan segera meninjau data Anda.', ['ticket' => '#' . $req->ticket_no]));
    }

    /**
     * Submit a change request for already-verified legal documents.
     */
    public function changeRequest(Request $request): RedirectResponse
    {
        $user = $request->user();

        $existingPending = LegalVerificationRequest::where('user_id', $user->id)
            ->where('status', 'pending')
            ->first();

        if ($existingPending) {
            return back()->with('error', __('Anda masih memiliki tiket permohonan perubahan yang sedang diproses.'));
        }

        $country = DocumentValidationHelper::resolveCountry($request->input('country', $user->country));

        $request->validate([
            'country'       => ['nullable', 'string', 'in:ID,JP,CN,GLOBAL'],
            'legal_name'    => ['required', 'string', 'max:255'],
            'legal_address' => ['required', 'string', 'max:1000'],
            'nik'           => [
                'required',
                'string',
                function ($attribute, $value, $fail) use ($country) {
                    if (!DocumentValidationHelper::validateNik($value, $country)) {
                        $fail(match ($country) {
                            'ID'     => __('Nomor Induk Kependudukan (NIK) Indonesia harus tepat 16 digit angka.'),
                            'JP'     => __('マイナンバー（個人番号）は12桁の半角数字で入力してください。'),
                            'CN'     => __('居民身份证号码必须为18位有效字符（17位数字+末尾数字或X）。'),
                            default  => __('National ID must be between 9 and 20 valid characters.'),
                        });
                    }
                },
            ],
            'nib'           => [
                'nullable',
                'string',
                function ($attribute, $value, $fail) use ($country) {
                    if (!empty($value) && !DocumentValidationHelper::validateNib($value, $country)) {
                        $fail(match ($country) {
                            'ID'     => __('Nomor Induk Berusaha (NIB) Indonesia harus tepat 13 digit angka.'),
                            'JP'     => __('法人番号は13桁の半角数字で入力してください。'),
                            'CN'     => __('统一社会信用代码必须为18位字符。'),
                            default  => __('Business Registration Number must be between 8 and 25 characters.'),
                        });
                    }
                },
            ],
            'npwp'          => [
                'nullable',
                'string',
                function ($attribute, $value, $fail) use ($country) {
                    if (!empty($value) && !DocumentValidationHelper::validateNpwp($value, $country)) {
                        $fail(match ($country) {
                            'ID'     => __('Nomor Pokok Wajib Pajak (NPWP) Indonesia harus terdiri dari 15 atau 16 digit angka.'),
                            'JP'     => __('インボイス登録番号または税務番号は13桁の数字（またはT+13桁）で入力してください。'),
                            'CN'     => __('纳税人识别号必须为15至20位字符。'),
                            default  => __('Tax Identification Number (TIN/VAT) must be between 8 and 25 characters.'),
                        });
                    }
                },
            ],
            'reason'        => ['required', 'string', 'min:5', 'max:1000'],
            'ktp_photo'     => ['nullable', 'file', new SecureLegalDocument],
            'nib_photo'     => [
                Rule::requiredIf(fn() => !empty(trim((string) $request->input('nib'))) && empty($user->nib_photo_path)),
                'nullable',
                'file',
                new SecureLegalDocument,
            ],
            'npwp_photo'    => [
                Rule::requiredIf(fn() => !empty(trim((string) $request->input('npwp'))) && empty($user->npwp_photo_path)),
                'nullable',
                'file',
                new SecureLegalDocument,
            ],
        ], [
            'legal_name.required'    => __('Nama lengkap sesuai identitas resmi wajib diisi.'),
            'legal_address.required' => __('Alamat lengkap sesuai identitas resmi wajib diisi.'),
            'nik.required'           => __('Nomor identitas resmi (NIK/KTP) wajib diisi.'),
            'reason.required'        => __('Alasan permohonan perubahan data wajib diisi.'),
            'nib_photo.required'     => __('Foto dokumen bukti NIB resmi wajib diunggah jika nomor NIB diisi.'),
            'npwp_photo.required'    => __('Foto kartu NPWP resmi wajib diunggah jika nomor NPWP diisi.'),
        ]);

        $ktpPath = $user->ktp_photo_path;
        if ($request->hasFile('ktp_photo')) {
            $file = $request->file('ktp_photo');
            $ktpPath = $file->storeAs('legal_docs', Str::uuid() . '.' . $file->getClientOriginalExtension(), 'public');
        }

        $nibPath = $user->nib_photo_path;
        if ($request->hasFile('nib_photo')) {
            $file = $request->file('nib_photo');
            $nibPath = $file->storeAs('legal_docs', Str::uuid() . '.' . $file->getClientOriginalExtension(), 'public');
        }

        $npwpPath = $user->npwp_photo_path;
        if ($request->hasFile('npwp_photo')) {
            $file = $request->file('npwp_photo');
            $npwpPath = $file->storeAs('legal_docs', Str::uuid() . '.' . $file->getClientOriginalExtension(), 'public');
        }

        $req = LegalVerificationRequest::create([
            'user_id'         => $user->id,
            'type'            => 'update',
            'country'         => $country,
            'legal_name'      => $request->input('legal_name', $user->legal_name ?? $user->name),
            'legal_address'   => $request->input('legal_address', $user->legal_address ?? $user->address),
            'ktp_photo_path'  => $ktpPath,
            'nib_photo_path'  => $nibPath,
            'npwp_photo_path' => $npwpPath,
            'nik'             => $request->input('nik'),
            'nib'             => $request->input('nib') ?: null,
            'npwp'            => $request->input('npwp') ?: null,
            'reason'          => $request->input('reason'),
            'status'          => 'pending',
            'submitted_at'    => now(),
        ]);

        // Notify superadmins
        $admins = User::where('role', 'superadmin')->get();
        foreach ($admins as $admin) {
            Notification::create([
                'user_id'    => $admin->id,
                'title'      => __('Permohonan Perubahan Legalitas'),
                'message'    => __('Tiket :ticket: Pengguna :name mengajukan perubahan data legalitas terverifikasi (:country).', [
                    'ticket'  => '#' . $req->ticket_no,
                    'name'    => $user->name,
                    'country' => $country,
                ]),
                'type'       => 'info',
                'action_url' => route('admin.legal-verifications.index'),
                'read'       => false,
            ]);
        }

        return back()->with('success', __('Permohonan perubahan data :ticket berhasil dikirim. Data aktif Anda tetap berlaku hingga disetujui.', ['ticket' => '#' . $req->ticket_no]));
    }
}
