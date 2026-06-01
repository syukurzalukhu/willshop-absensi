<?php

namespace App\Console\Commands;

use App\Models\Absensi;
use App\Models\User;
use Illuminate\Console\Command;

class MarkTidakHadirCommand extends Command
{
    protected $signature = 'absensi:mark-tidak-hadir';
    protected $description = 'Menandai karyawan aktif yang belum absen masuk sebagai tidak hadir.';

    public function handle(): int
    {
        $tanggal = today()->toDateString();
        $count = 0;

        User::where('role', 'karyawan')->where('status', 'aktif')->chunkById(100, function ($users) use ($tanggal, &$count) {
            foreach ($users as $user) {
                $exists = Absensi::where('user_id', $user->id)->where('tanggal', $tanggal)->exists();
                if (!$exists) {
                    Absensi::create([
                        'user_id' => $user->id,
                        'tanggal' => $tanggal,
                        'status_masuk' => 'tidak_hadir',
                        'telat_menit' => 0,
                        'potongan_masuk' => 0,
                        'total_potongan_harian' => 0,
                    ]);
                    $count++;
                }
            }
        });

        $this->info("$count karyawan ditandai tidak hadir.");
        return self::SUCCESS;
    }
}
