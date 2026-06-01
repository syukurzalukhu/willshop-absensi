<?php

namespace App\Services;

use App\Models\Absensi;
use App\Models\Setting;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class AbsensiService
{
    public function settings(): array
    {
        return [
            'nama_toko' => Setting::getValue('nama_toko', 'Willshop'),
            'office_latitude' => (float) Setting::getValue('office_latitude', 0),
            'office_longitude' => (float) Setting::getValue('office_longitude', 0),
            'allowed_radius' => (int) Setting::getValue('allowed_radius', 100),
            'jam_buka' => Setting::getValue('jam_buka', '11:36'),
            'batas_absen' => Setting::getValue('batas_absen', '14:00'),
            'max_accuracy' => (int) Setting::getValue('max_accuracy', 20),
        ];
    }

    public function hitungJarakMeter(float $lat1, float $lon1, float $lat2, float $lon2): float
    {
        $earth = 6371000; // meter
        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);
        $a = sin($dLat / 2) ** 2 + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLon / 2) ** 2;
        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));
        return $earth * $c;
    }

    public function validasiGps(float $lat, float $long, float $accuracy): void
    {
        $settings = $this->settings();

        if ($accuracy > $settings['max_accuracy']) {
            throw ValidationException::withMessages([
                'gps' => "Sinyal GPS kurang akurat ({$accuracy} meter), silakan coba lagi.",
            ]);
        }

        $jarak = $this->hitungJarakMeter($lat, $long, $settings['office_latitude'], $settings['office_longitude']);
        if ($jarak > $settings['allowed_radius']) {
            throw ValidationException::withMessages([
                'gps' => 'Anda berada di luar area absensi. Jarak Anda: ' . round($jarak) . ' meter.',
            ]);
        }
    }

    public function hitungStatusDanPotongan(Carbon $jamMasuk): array
    {
        $jamBuka = Carbon::parse($jamMasuk->toDateString() . ' ' . Setting::getValue('jam_buka', '11:36'));
        $batasTidakHadir = Carbon::parse($jamMasuk->toDateString() . ' ' . Setting::getValue('batas_absen', '14:00'));

        if ($jamMasuk->greaterThan($batasTidakHadir)) {
            return ['status' => 'tidak_hadir', 'telat_menit' => $jamBuka->diffInMinutes($jamMasuk), 'potongan' => 0];
        }

        if ($jamMasuk->lessThanOrEqualTo($jamBuka)) {
            return ['status' => 'tepat_waktu', 'telat_menit' => 0, 'potongan' => 0];
        }

        $telatMenit = $jamBuka->diffInMinutes($jamMasuk);
        $jamHHmm = $jamMasuk->format('H:i');
        $potongan = 0;

        foreach (Setting::lateRules() as $rule) {
            $start = $rule['start'] ?? null;
            $end = $rule['end'] ?? null;
            if ($start && $end && $jamHHmm >= $start && $jamHHmm <= $end) {
                $potongan = (int) ($rule['potongan'] ?? 0);
                break;
            }
        }

        return ['status' => 'telat', 'telat_menit' => $telatMenit, 'potongan' => $potongan];
    }

    public function absenMasuk(User $user, float $lat, float $long, float $accuracy, ?string $fotoBase64 = null, ?UploadedFile $fotoFile = null): Absensi
    {
        $this->validasiGps($lat, $long, $accuracy);

        $tanggal = today()->toDateString();
        if (Absensi::where('user_id', $user->id)->where('tanggal', $tanggal)->exists()) {
            throw ValidationException::withMessages(['absensi' => 'Anda sudah absen masuk hari ini.']);
        }

        $now = now();
        $result = $this->hitungStatusDanPotongan($now);
        if ($result['status'] === 'tidak_hadir') {
            throw ValidationException::withMessages(['jam' => 'Batas akhir absen masuk sudah lewat. Anda ditandai tidak hadir.']);
        }

        $path = $this->simpanFoto($user, 'masuk', $fotoBase64, $fotoFile, [
            'status' => 'MASUK', 'lat' => $lat, 'long' => $long, 'time' => $now,
        ]);

        return Absensi::create([
            'user_id' => $user->id,
            'tanggal' => $tanggal,
            'jam_masuk' => $now->format('H:i:s'),
            'lat_masuk' => $lat,
            'long_masuk' => $long,
            'foto_masuk' => $path,
            'status_masuk' => $result['status'],
            'telat_menit' => $result['telat_menit'],
            'potongan_masuk' => $result['potongan'],
            'total_potongan_harian' => $result['potongan'],
        ]);
    }

    public function absenPulang(User $user, float $lat, float $long, float $accuracy, ?string $fotoBase64 = null, ?UploadedFile $fotoFile = null): Absensi
    {
        $this->validasiGps($lat, $long, $accuracy);

        $absensi = Absensi::where('user_id', $user->id)->where('tanggal', today()->toDateString())->first();
        if (!$absensi || !$absensi->jam_masuk) {
            throw ValidationException::withMessages(['absensi' => 'Anda belum absen masuk hari ini.']);
        }
        if ($absensi->jam_pulang) {
            throw ValidationException::withMessages(['absensi' => 'Anda sudah absen pulang hari ini.']);
        }

        $now = now();
        $path = $this->simpanFoto($user, 'pulang', $fotoBase64, $fotoFile, [
            'status' => 'PULANG', 'lat' => $lat, 'long' => $long, 'time' => $now,
        ]);

        $absensi->update([
            'jam_pulang' => $now->format('H:i:s'),
            'lat_pulang' => $lat,
            'long_pulang' => $long,
            'foto_pulang' => $path,
            'status_pulang' => 'tepat_waktu',
            'total_potongan_harian' => $absensi->potongan_masuk + $absensi->potongan_pulang,
        ]);

        return $absensi->fresh();
    }

    private function simpanFoto(User $user, string $jenis, ?string $fotoBase64, ?UploadedFile $fotoFile, array $meta): string
    {
        $folder = 'absensi/' . now()->format('Y/m') . '/' . $jenis;
        $filename = $user->karyawan_id . '_' . now()->format('Ymd_His') . '_' . uniqid() . '.jpg';
        $path = $folder . '/' . $filename;

        if ($fotoBase64) {
            $raw = preg_replace('/^data:image\/\w+;base64,/', '', $fotoBase64);
            $data = base64_decode($raw, true);
            if (!$data) {
                throw ValidationException::withMessages(['foto' => 'Format foto tidak valid.']);
            }
            Storage::disk('public')->put($path, $data);
            return $path;
        }

        if ($fotoFile) {
            $this->simpanFotoUploadDenganWatermark($fotoFile, $path, $user, $meta);
            return $path;
        }

        throw ValidationException::withMessages(['foto' => 'Foto wajib diambil atau diupload.']);
    }

    /**
     * Upload manual: backend akan mencoba Intervention Image v3 terlebih dahulu.
     * Jika package/font tidak tersedia, sistem fallback ke GD extension agar absensi tetap jalan.
     */
    private function simpanFotoUploadDenganWatermark(UploadedFile $file, string $path, User $user, array $meta): void
    {
        $lines = [
            Setting::getValue('nama_toko', 'Willshop'),
            $user->nama . ' / ' . $user->karyawan_id,
            now()->format('d/m/Y H:i:s'),
            'Lat: ' . $meta['lat'] . ', Long: ' . $meta['long'],
            'Status: ' . $meta['status'],
        ];

        if (class_exists(\Intervention\Image\Laravel\Facades\Image::class)) {
            try {
                $image = \Intervention\Image\Laravel\Facades\Image::read($file->getRealPath());
                $height = $image->height();
                $y = max(20, $height - 130);

                foreach ($lines as $line) {
                    $image->text($line, 20, $y, function (\Intervention\Image\Typography\FontFactory $font) {
                        $font->size(20);
                        $font->color('#ffffff');
                        $font->stroke('#000000', 2);
                    });
                    $y += 25;
                }

                Storage::disk('public')->put($path, (string) $image->toJpeg(90));
                return;
            } catch (\Throwable) {
                // Jika Intervention gagal, lanjut fallback GD.
            }
        }

        $mime = $file->getMimeType();
        $source = match ($mime) {
            'image/png' => imagecreatefrompng($file->getRealPath()),
            default => imagecreatefromjpeg($file->getRealPath()),
        };

        if (!$source) {
            throw ValidationException::withMessages(['foto' => 'Foto tidak bisa diproses.']);
        }

        $white = imagecolorallocate($source, 255, 255, 255);
        $black = imagecolorallocate($source, 0, 0, 0);
        $y = imagesy($source) - 95;
        foreach ($lines as $line) {
            imagestring($source, 4, 12, $y + 1, $line, $black);
            imagestring($source, 4, 11, $y, $line, $white);
            $y += 18;
        }

        ob_start();
        imagejpeg($source, null, 90);
        $imageData = ob_get_clean();
        imagedestroy($source);

        Storage::disk('public')->put($path, $imageData);
    }
}
