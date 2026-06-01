<?php

namespace App\Http\Controllers;

use App\Http\Requests\AttendanceRequest;
use App\Models\Absensi;
use App\Services\AbsensiService;
use App\Services\ActivityLogger;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\ValidationException;

class AbsensiController extends Controller
{
    public function __construct(private AbsensiService $service, private ActivityLogger $logger) {}

    public function masuk()
    {
        $absensiHariIni = Absensi::where('user_id', auth()->id())->whereDate('tanggal', today())->first();
        $settings = $this->service->settings();
        return view('karyawan.absensi_masuk', compact('absensiHariIni', 'settings'));
    }

    public function pulang()
    {
        $absensiHariIni = Absensi::where('user_id', auth()->id())->whereDate('tanggal', today())->first();
        $settings = $this->service->settings();
        return view('karyawan.absensi_pulang', compact('absensiHariIni', 'settings'));
    }

    public function storeMasuk(AttendanceRequest $request): JsonResponse
    {
        try {
            $absensi = $this->service->absenMasuk(
                auth()->user(),
                (float) $request->lat,
                (float) $request->long,
                (float) $request->accuracy,
                $request->input('foto_base64'),
                $request->file('foto_file')
            );
            $this->logger->log('ABSEN_MASUK', 'sukses', 'Status: ' . $absensi->status_masuk . ', potongan: ' . $absensi->potongan_masuk);
            return response()->json(['message' => 'Absen masuk berhasil.', 'data' => $absensi]);
        } catch (ValidationException $e) {
            $this->logger->log('ABSEN_MASUK', 'gagal', collect($e->errors())->flatten()->implode(' '));
            throw $e;
        }
    }

    public function storePulang(AttendanceRequest $request): JsonResponse
    {
        try {
            $absensi = $this->service->absenPulang(
                auth()->user(),
                (float) $request->lat,
                (float) $request->long,
                (float) $request->accuracy,
                $request->input('foto_base64'),
                $request->file('foto_file')
            );
            $this->logger->log('ABSEN_PULANG', 'sukses', 'Absen pulang berhasil');
            return response()->json(['message' => 'Absen pulang berhasil.', 'data' => $absensi]);
        } catch (ValidationException $e) {
            $this->logger->log('ABSEN_PULANG', 'gagal', collect($e->errors())->flatten()->implode(' '));
            throw $e;
        }
    }
}
