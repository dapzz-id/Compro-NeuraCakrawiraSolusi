<?php

namespace App\Http\Requests\Client;

use Illuminate\Foundation\Http\FormRequest;

class ReplyTicketRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'message' => ['required', 'string'],
            'attachment' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif', 'max:2048'],
            'reply_to_id' => ['nullable', 'exists:ticket_messages,id'],
        ];
    }
}
