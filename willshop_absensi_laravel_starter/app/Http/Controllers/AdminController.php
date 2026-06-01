<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreKaryawanRequest;
use App\Http\Requests\UpdateKaryawanRequest;
use App\Models\Absensi;
use App\Models\User;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AdminController extends Controller
{
    public function __construct(private ActivityLogger $logger) {}

    public function dashboard()
    {
        $today = today()->toDateString();
        $totalAktif = User::where('role', 'karyawan')->where('status', 'aktif')->count();
        $tepatWaktu = Absensi::whereDate('tanggal', $today)->where('status_masuk', 'tepat_waktu')->count();
        $telat = Absensi::whereDate('tanggal', $today)->where('status_masuk', 'telat')->count();
        $tidakHadirRecord = Absensi::whereDate('tanggal', $today)->where('status_masuk', 'tidak_hadir')->count();
        $sudahAbsen = Absensi::whereDate('tanggal', $today)->whereIn('status_masuk', ['tepat_waktu', 'telat'])->distinct('user_id')->count('user_id');
        $tidakHadir = max($tidakHadirRecord, $totalAktif - $sudahAbsen);
        $persentase = $totalAktif > 0 ? round(($sudahAbsen / $totalAktif) * 100, 2) : 0;

        return view('admin.dashboard', compact('totalAktif', 'tepatWaktu', 'telat', 'tidakHadir', 'persentase'));
    }

    public function karyawanIndex(Request $request)
    {
        $query = User::where('role', 'karyawan')->latest();
        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(fn($w) => $w->where('nama', 'like', "%$q%")
                ->orWhere('username', 'like', "%$q%")
                ->orWhere('karyawan_id', 'like', "%$q%"));
        }
        $users = $query->paginate(10)->withQueryString();
        return view('admin.karyawan.index', compact('users'));
    }

    public function karyawanCreate()
    {
        return view('admin.karyawan.create');
    }

    public function karyawanStore(StoreKaryawanRequest $request)
    {
        User::create($request->validated() + ['role' => 'karyawan', 'status' => 'aktif']);
        $this->logger->log('CREATE_KARYAWAN', 'sukses', 'Menambah karyawan ' . $request->username);
        return redirect()->route('admin.karyawan.index')->with('success', 'Karyawan berhasil ditambahkan.');
    }

    public function karyawanEdit(User $user)
    {
        abort_if($user->role !== 'karyawan', 404);
        return view('admin.karyawan.edit', compact('user'));
    }

    public function karyawanUpdate(UpdateKaryawanRequest $request, User $user)
    {
        abort_if($user->role !== 'karyawan', 404);
        $user->update($request->validated());
        $this->logger->log('UPDATE_KARYAWAN', 'sukses', 'Mengubah karyawan ' . $user->username);
        return redirect()->route('admin.karyawan.index')->with('success', 'Karyawan berhasil diperbarui.');
    }

    public function toggleStatus(User $user)
    {
        abort_if($user->role !== 'karyawan', 404);
        $user->update(['status' => $user->status === 'aktif' ? 'nonaktif' : 'aktif']);
        $this->logger->log('TOGGLE_STATUS_KARYAWAN', 'sukses', 'Status karyawan ' . $user->username . ' menjadi ' . $user->status);
        return back()->with('success', 'Status akun berhasil diubah.');
    }

    public function resetPassword(User $user)
    {
        abort_if($user->role !== 'karyawan', 404);
        $passwordBaru = 'WS-' . Str::upper(Str::random(6));
        $user->update(['password' => Hash::make($passwordBaru)]);
        $this->logger->log('RESET_PASSWORD', 'sukses', 'Reset password karyawan ' . $user->username);
        return back()->with('success', 'Password baru sementara: ' . $passwordBaru);
    }

    public function rekap(Request $request)
    {
        $query = Absensi::with('user')->latest('tanggal');
        if ($request->filled('tanggal_mulai')) $query->whereDate('tanggal', '>=', $request->tanggal_mulai);
        if ($request->filled('tanggal_selesai')) $query->whereDate('tanggal', '<=', $request->tanggal_selesai);
        if ($request->filled('q')) {
            $q = $request->q;
            $query->whereHas('user', fn($u) => $u->where('nama', 'like', "%$q%")
                ->orWhere('karyawan_id', 'like', "%$q%"));
        }
        $absensi = $query->paginate(15)->withQueryString();
        return view('admin.rekap', compact('absensi'));
    }

    public function editAbsensi(Absensi $absensi)
    {
        return view('admin.absensi_edit', compact('absensi'));
    }

    public function updateAbsensi(Request $request, Absensi $absensi)
    {
        $data = $request->validate([
            'jam_masuk' => ['nullable', 'date_format:H:i'],
            'jam_pulang' => ['nullable', 'date_format:H:i'],
            'status_masuk' => ['required', 'in:tepat_waktu,telat,tidak_hadir'],
            'telat_menit' => ['required', 'integer', 'min:0'],
            'potongan_masuk' => ['required', 'integer', 'min:0'],
            'potongan_pulang' => ['required', 'integer', 'min:0'],
        ]);
        $data['total_potongan_harian'] = (int) $data['potongan_masuk'] + (int) $data['potongan_pulang'];
        $absensi->update($data);
        $this->logger->log('KOREKSI_ABSENSI', 'sukses', 'Koreksi absensi ID ' . $absensi->id);
        return redirect()->route('admin.rekap')->with('success', 'Data absensi berhasil dikoreksi.');
    }
}
