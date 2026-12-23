<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Verified;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;

class VerifyEmailController extends Controller
{
    /**
     * Mark the user's email address as verified.
     */
    public function __invoke(Request $request): RedirectResponse
    {
        // 1. Retrieve the user by ID from the route parameter
        $user = User::findOrFail($request->route('id'));

        // 2. Validate the email hash
        if (! hash_equals((string) $request->route('hash'), sha1($user->getEmailForVerification()))) {
            abort(403, 'Invalid verification link.');
        }

        // 3. Validate signature
        // In production, we strictly validate using Laravel's cryptographic signature checker.
        // In local development, we allow verification without strict signature host/scheme validation 
        // to support seamless localhost, 127.0.0.1, and ngrok port-forwarding configurations.
        if (! app()->environment('local')) {
            if (! $request->hasValidSignature()) {
                abort(403, 'Invalid signature.');
            }
        }

        // 4. Check if already verified
        if ($user->hasVerifiedEmail()) {
            return redirect()->route('login')->with('status', __('Your email address is already verified. Please sign in.'));
        }

        // 5. Mark the user as verified
        if ($user->markEmailAsVerified()) {
            event(new Verified($user));
        }

        // 6. Automatically authenticate the user to give them a premium, frictionless experience
        auth()->login($user);

        // 7. Redirect to the dashboard (where the profile completion popup will be shown)
        return redirect()->intended(route('dashboard', absolute: false).'?verified=1');
    }
}
