<?php

namespace Database\Seeders;

use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['username' => 'admin'],
            ['karyawan_id' => 'ADM001', 'nama' => 'Admin Willshop', 'password' => Hash::make('admin123'), 'role' => 'admin', 'status' => 'aktif']
        );

        User::updateOrCreate(
            ['username' => 'andi'],
            ['karyawan_id' => 'WS001', 'nama' => 'Andi Saputra', 'password' => Hash::make('password123'), 'role' => 'karyawan', 'status' => 'aktif']
        );

        User::updateOrCreate(
            ['username' => 'budi'],
            ['karyawan_id' => 'WS002', 'nama' => 'Budi Santoso', 'password' => Hash::make('password123'), 'role' => 'karyawan', 'status' => 'aktif']
        );

        $settings = [
            'nama_toko' => 'Willshop',
            'office_latitude' => '3.595196',
            'office_longitude' => '98.672226',
            'allowed_radius' => '100',
            'jam_buka' => '11:36',
            'batas_absen' => '14:00',
            'max_accuracy' => '20',
            'late_rules' => json_encode([
                ['start' => '11:37', 'end' => '12:00', 'potongan' => 5000],
                ['start' => '12:01', 'end' => '13:00', 'potongan' => 10000],
                ['start' => '13:01', 'end' => '14:00', 'potongan' => 20000],
            ], JSON_PRETTY_PRINT),
        ];

        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }
    }
}
