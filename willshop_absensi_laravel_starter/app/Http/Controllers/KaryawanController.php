<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use Illuminate\Http\Request;

class KaryawanController extends Controller
{
    public function dashboard()
    {
        $absensiHariIni = Absensi::where('user_id', auth()->id())
            ->whereDate('tanggal', today())
            ->first();

        return view('karyawan.dashboard', compact('absensiHariIni'));
    }

    public function riwayat(Request $request)
    {
        $query = Absensi::where('user_id', auth()->id())->latest('tanggal');
        if ($request->filled('tanggal_mulai')) $query->whereDate('tanggal', '>=', $request->tanggal_mulai);
        if ($request->filled('tanggal_selesai')) $query->whereDate('tanggal', '<=', $request->tanggal_selesai);
        $absensi = $query->paginate(15)->withQueryString();
        return view('karyawan.riwayat', compact('absensi'));
    }
}
