<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreKaryawanRequest extends FormRequest
{
    public function authorize(): bool { return auth()->check() && auth()->user()->role === 'admin'; }

    public function rules(): array
    {
        return [
            'karyawan_id' => ['required', 'string', 'max:50', 'unique:users,karyawan_id'],
            'nama' => ['required', 'string', 'max:150'],
            'username' => ['required', 'string', 'max:100', 'unique:users,username'],
            'password' => ['required', 'string', 'min:6'],
            'email' => ['nullable', 'email', 'max:150'],
            'no_hp' => ['nullable', 'string', 'max:30'],
        ];
    }
}
