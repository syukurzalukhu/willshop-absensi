<?php

namespace App\Http\Controllers;

use App\Http\Requests\SettingRequest;
use App\Models\Setting;
use App\Services\ActivityLogger;

class SettingController extends Controller
{
    public function __construct(private ActivityLogger $logger) {}

    public function edit()
    {
        $settings = [
            'nama_toko' => Setting::getValue('nama_toko', 'Willshop'),
            'office_latitude' => Setting::getValue('office_latitude', '0'),
            'office_longitude' => Setting::getValue('office_longitude', '0'),
            'allowed_radius' => Setting::getValue('allowed_radius', '100'),
            'jam_buka' => Setting::getValue('jam_buka', '11:36'),
            'batas_absen' => Setting::getValue('batas_absen', '14:00'),
            'max_accuracy' => Setting::getValue('max_accuracy', '20'),
            'late_rules' => Setting::getValue('late_rules', '[]'),
        ];
        return view('admin.settings', compact('settings'));
    }

    public function update(SettingRequest $request)
    {
        foreach ($request->validated() as $key => $value) {
            Setting::setValue($key, $value);
        }
        $this->logger->log('UPDATE_SETTINGS', 'sukses', 'Mengubah pengaturan global');
        return back()->with('success', 'Pengaturan berhasil disimpan.');
    }
}
