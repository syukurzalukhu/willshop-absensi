<?php

namespace App\Services;

use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ActivityLogger
{
    public function log(string $aksi, string $status = 'sukses', ?string $keterangan = null, ?Request $request = null): void
    {
        $user = Auth::user();
        $request = $request ?? request();

        ActivityLog::create([
            'user_id' => $user?->id,
            'username' => $user?->username ?? $request->input('username'),
            'role' => $user?->role,
            'aksi' => $aksi,
            'ip_address' => $request->ip(),
            'user_agent' => (string) $request->userAgent(),
            'status' => $status,
            'keterangan' => $keterangan,
            'created_at' => now(),
        ]);
    }
}
