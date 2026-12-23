<?php

namespace App\Http\Requests\Client;

use Illuminate\Foundation\Http\FormRequest;

class TopupRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $tokenKey = 'cf-turnstile-response';
        if ($this->has('turnstile_token') && ! $this->has('cf-turnstile-response')) {
            $tokenKey = 'turnstile_token';
        } elseif ($this->has('cf_turnstile_response') && ! $this->has('cf-turnstile-response')) {
            $tokenKey = 'cf_turnstile_response';
        }

        return [
            'amount' => ['required', 'numeric', 'min:10000'],
            $tokenKey => ['sometimes', new \App\Rules\TurnstileRule()],
        ];
    }
}
