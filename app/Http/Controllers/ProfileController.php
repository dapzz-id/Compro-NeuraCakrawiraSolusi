<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use App\Http\Requests\Profile\DeleteUserRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        $user = $request->user();
        $latestRequest = \App\Models\LegalVerificationRequest::where('user_id', $user->id)
            ->latest('submitted_at')
            ->first();
        $pendingRequest = \App\Models\LegalVerificationRequest::where('user_id', $user->id)
            ->where('status', 'pending')
            ->first();
        $verificationRequests = \App\Models\LegalVerificationRequest::where('user_id', $user->id)
            ->latest('submitted_at')
            ->get();

        return view('profile.edit', compact('user', 'latestRequest', 'pendingRequest', 'verificationRequests'));
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $request->user()->fill($request->validated());

        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }

        $request->user()->save();

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    /**
     * Delete the user's account.
     */
    public function destroy(DeleteUserRequest $request): RedirectResponse
    {
        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }

    /**
     * Complete the user's profile information (Address, NIK, NIB, NPWP).
     */
    public function complete(Request $request): RedirectResponse
    {
        $rules = [];
        $user = $request->user();

        if ($request->has('address') || empty($user->address)) {
            $rules['address'] = ['required', 'string', 'max:1000'];
        }
        if ($request->has('nik')) {
            $rules['nik'] = ['required', 'string', 'max:50'];
        }
        if ($request->has('nib')) {
            $rules['nib'] = ['nullable', 'string', 'max:50'];
        }
        if ($request->has('npwp')) {
            $rules['npwp'] = ['nullable', 'string', 'max:50'];
        }

        $validated = $request->validate($rules);

        $user->update($validated);

        return back()->with('success', __('Profile completed successfully.'));
    }
}
