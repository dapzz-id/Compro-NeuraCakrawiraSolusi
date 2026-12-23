<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LegalVerificationRequest;
use App\Models\Notification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class LegalVerificationController extends Controller
{
    /**
     * Display a paginated listing of legal verification requests.
     */
    public function index(Request $request): View
    {
        $status = $request->query('status', 'pending');
        $q = $request->query('q');

        $query = LegalVerificationRequest::with(['user', 'admin'])->latest('submitted_at');

        if ($status !== 'all') {
            $query->where('status', $status);
        }

        if (!empty($q)) {
            $query->whereHas('user', function ($sub) use ($q) {
                $sub->where('name', 'like', "%{$q}%")
                    ->orWhere('email', 'like', "%{$q}%");
            });
        }

        $requests = $query->paginate(10)->withQueryString();

        $pendingCount = LegalVerificationRequest::where('status', 'pending')->count();
        $approvedCount = LegalVerificationRequest::where('status', 'approved')->count();
        $rejectedCount = LegalVerificationRequest::where('status', 'rejected')->count();

        return view('admin.legal_verifications.index', compact('requests', 'status', 'q', 'pendingCount', 'approvedCount', 'rejectedCount'));
    }

    /**
     * Atomically approve the verification request and update the user record.
     */
    public function approve(LegalVerificationRequest $verificationRequest): RedirectResponse
    {
        if ($verificationRequest->status === 'approved') {
            return back()->with('info', __('Pengajuan ini sudah disetujui sebelumnya.'));
        }

        DB::transaction(function () use ($verificationRequest) {
            $lockedRequest = LegalVerificationRequest::where('id', $verificationRequest->id)->lockForUpdate()->firstOrFail();
            $user = $lockedRequest->user()->lockForUpdate()->firstOrFail();

            // 1. Mark request as approved
            $lockedRequest->update([
                'status'           => 'approved',
                'admin_id'         => auth()->id(),
                'rejection_reason' => null,
                'reviewed_at'      => now(),
            ]);

            // 2. Atomically copy verified NIK, NIB, NPWP, and identity fields to User
            $userData = [
                'country'           => $lockedRequest->country ?? $user->country ?? 'ID',
                'nik'               => $lockedRequest->nik,
                'nib'               => $lockedRequest->nib,
                'npwp'              => $lockedRequest->npwp,
                'legal_verified_at' => now(),
            ];
            if ($lockedRequest->legal_name) {
                $userData['legal_name'] = $lockedRequest->legal_name;
            }
            if ($lockedRequest->legal_address) {
                $userData['legal_address'] = $lockedRequest->legal_address;
            }
            if ($lockedRequest->ktp_photo_path) {
                $userData['ktp_photo_path'] = $lockedRequest->ktp_photo_path;
            }
            if ($lockedRequest->nib_photo_path) {
                $userData['nib_photo_path'] = $lockedRequest->nib_photo_path;
            }
            if ($lockedRequest->npwp_photo_path) {
                $userData['npwp_photo_path'] = $lockedRequest->npwp_photo_path;
            }

            $user->update($userData);

            // 3. Notify user
            Notification::create([
                'user_id'    => $user->id,
                'title'      => __('Verifikasi Dokumen Disetujui'),
                'message'    => __('Dokumen identitas legalitas (NIK, NIB, NPWP) Anda telah resmi disetujui oleh tim kepatuhan Neura Cakrawira Solusi.'),
                'type'       => 'success',
                'action_url' => route('profile.edit', ['tab' => 'legal']) . '#legal-verification',
                'read'       => false,
            ]);
        });

        return back()->with('success', __('Pengajuan verifikasi berhasil disetujui dan data pengguna telah diperbarui secara resmi.'));
    }

    /**
     * Reject the verification request with a required feedback reason.
     */
    public function reject(Request $request, LegalVerificationRequest $verificationRequest): RedirectResponse
    {
        $validated = $request->validate([
            'rejection_reason' => ['required', 'string', 'min:5', 'max:1000'],
        ]);

        DB::transaction(function () use ($request, $verificationRequest, $validated) {
            $lockedRequest = LegalVerificationRequest::where('id', $verificationRequest->id)->lockForUpdate()->firstOrFail();
            $user = $lockedRequest->user()->lockForUpdate()->firstOrFail();

            $lockedRequest->update([
                'status'           => 'rejected',
                'admin_id'         => auth()->id(),
                'rejection_reason' => $validated['rejection_reason'],
                'reviewed_at'      => now(),
            ]);

            // Notify user
            Notification::create([
                'user_id'    => $user->id,
                'title'      => __('Pengajuan Dokumen Ditolak'),
                'message'    => __('Pengajuan verifikasi legalitas Anda ditolak dengan alasan: :reason. Silakan ajukan ulang dengan data yang sesuai.', ['reason' => $validated['rejection_reason']]),
                'type'       => 'warning',
                'action_url' => route('profile.edit', ['tab' => 'legal']) . '#legal-verification',
                'read'       => false,
            ]);
        });

        return back()->with('success', __('Pengajuan verifikasi berhasil ditolak dengan catatan alasan untuk pengguna.'));
    }
}
