<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProfilePasswordRequest extends FormRequest
{
    public function authorize(): bool { return auth()->check(); }

    public function rules(): array
    {
        return [
            'password_lama' => ['required', 'current_password'],
            'password_baru' => ['required', 'string', 'min:6', 'confirmed'],
        ];
    }
}
