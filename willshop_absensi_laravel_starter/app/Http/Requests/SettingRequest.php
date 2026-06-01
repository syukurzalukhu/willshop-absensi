<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SettingRequest extends FormRequest
{
    public function authorize(): bool { return auth()->check() && auth()->user()->role === 'admin'; }

    public function rules(): array
    {
        return [
            'nama_toko' => ['required', 'string', 'max:150'],
            'office_latitude' => ['required', 'numeric'],
            'office_longitude' => ['required', 'numeric'],
            'allowed_radius' => ['required', 'integer', 'min:1'],
            'jam_buka' => ['required', 'date_format:H:i'],
            'batas_absen' => ['required', 'date_format:H:i'],
            'max_accuracy' => ['required', 'integer', 'min:1'],
            'late_rules' => ['required', 'json'],
        ];
    }
}
