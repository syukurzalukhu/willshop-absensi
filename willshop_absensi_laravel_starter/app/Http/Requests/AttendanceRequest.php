<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AttendanceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->role === 'karyawan';
    }

    public function rules(): array
    {
        return [
            'lat' => ['required', 'numeric'],
            'long' => ['required', 'numeric'],
            'accuracy' => ['required', 'numeric'],
            'foto_base64' => ['nullable', 'string'],
            'foto_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ];
    }
}
