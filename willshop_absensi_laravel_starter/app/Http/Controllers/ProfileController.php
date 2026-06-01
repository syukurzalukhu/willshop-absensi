<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfilePasswordRequest;
use App\Services\ActivityLogger;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    public function __construct(private ActivityLogger $logger) {}

    public function edit()
    {
        return view('karyawan.profile');
    }

    public function updatePassword(ProfilePasswordRequest $request)
    {
        auth()->user()->update(['password' => Hash::make($request->password_baru)]);
        $this->logger->log('GANTI_PASSWORD', 'sukses', 'User mengganti password');
        return back()->with('success', 'Password berhasil diganti.');
    }
}
