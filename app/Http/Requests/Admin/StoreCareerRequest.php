<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StoreCareerRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Middleware handles this
    }

    public function rules(): array
    {
        return [
            'title'       => 'required|string|max:255',
            'type'        => 'required|string|max:50',
            'location'    => 'required|string|max:100',
            'description' => 'required|string',
            'requirements'=> 'nullable|string',
            'is_active'   => 'boolean',
            'salary_min'  => 'nullable|integer|min:0',
            'salary_max'  => 'nullable|integer|min:0|gte:salary_min',
        ];
    }
}
