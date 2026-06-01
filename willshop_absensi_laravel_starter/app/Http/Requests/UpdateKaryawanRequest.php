<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateKaryawanRequest extends FormRequest
{
    public function authorize(): bool { return auth()->check() && auth()->user()->role === 'admin'; }

    public function rules(): array
    {
        $userId = $this->route('user')?->id ?? $this->route('user');
        return [
            'karyawan_id' => ['required', 'string', 'max:50', Rule::unique('users', 'karyawan_id')->ignore($userId)],
            'nama' => ['required', 'string', 'max:150'],
            'username' => ['required', 'string', 'max:100', Rule::unique('users', 'username')->ignore($userId)],
            'email' => ['nullable', 'email', 'max:150'],
            'no_hp' => ['nullable', 'string', 'max:30'],
            'status' => ['required', Rule::in(['aktif', 'nonaktif'])],
        ];
    }
}
