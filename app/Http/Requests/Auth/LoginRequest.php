<?php

namespace App\Http\Requests\Auth;

use Illuminate\Auth\Events\Lockout;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class LoginRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation(): void
    {
        $tokenKey = 'cf-turnstile-response';
        if ($this->has('turnstile_token') && ! $this->has('cf-turnstile-response')) {
            $tokenKey = 'turnstile_token';
        } elseif ($this->has('cf_turnstile_response') && ! $this->has('cf-turnstile-response')) {
            $tokenKey = 'cf_turnstile_response';
        }

        $this->merge([
            $tokenKey => $this->input($tokenKey),
        ]);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $tokenKey = 'cf-turnstile-response';
        if ($this->has('turnstile_token') && ! $this->has('cf-turnstile-response')) {
            $tokenKey = 'turnstile_token';
        } elseif ($this->has('cf_turnstile_response') && ! $this->has('cf-turnstile-response')) {
            $tokenKey = 'cf_turnstile_response';
        }

        return [
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
            $tokenKey => [new \App\Rules\TurnstileRule()],
        ];
    }

    /**
     * Attempt to authenticate the request's credentials.
     *
     * @throws ValidationException
     */
    public function authenticate(): void
    {
        $this->ensureIsNotRateLimited();

        if (! Auth::attempt($this->only('email', 'password'), $this->boolean('remember'))) {
            RateLimiter::hit($this->throttleKey());

            throw ValidationException::withMessages([
                'email' => trans('auth.failed'),
            ]);
        }

        $user = Auth::user();
        if ($user && !$user->hasVerifiedEmail()) {
            try {
                $user->sendEmailVerificationNotification();
            } catch (\Throwable $e) {
                // Ignore SMTP failures or log them so it doesn't crash the UI completely
                logger()->error('Auto-resend email verification failed: ' . $e->getMessage());
            }
            Auth::logout();
            throw ValidationException::withMessages([
                'email' => __('Your email address is not verified. A new verification link has been sent to your email address. Please check your inbox.'),
            ]);
        }

        if ($user && !$user->is_active) {
            Auth::logout();
            throw ValidationException::withMessages([
                'email' => __('Your account has been deactivated. Please contact support.'),
            ]);
        }

        RateLimiter::clear($this->throttleKey());
    }

    /**
     * Ensure the login request is not rate limited.
     *
     * @throws ValidationException
     */
    public function ensureIsNotRateLimited(): void
    {
        if (! RateLimiter::tooManyAttempts($this->throttleKey(), 5)) {
            return;
        }

        event(new Lockout($this));

        $seconds = RateLimiter::availableIn($this->throttleKey());

        throw ValidationException::withMessages([
            'email' => trans('auth.throttle', [
                'seconds' => $seconds,
                'minutes' => ceil($seconds / 60),
            ]),
        ]);
    }

    /**
     * Get the rate limiting throttle key for the request.
     */
    public function throttleKey(): string
    {
        return Str::transliterate(Str::lower($this->string('email')).'|'.$this->ip());
    }
}
