<?php

namespace App\Console\Commands;

use App\Models\Absensi;
use Illuminate\Console\Command;

class MarkTidakAbsenPulangCommand extends Command
{
    protected $signature = 'absensi:mark-tidak-absen-pulang';
    protected $description = 'Menandai karyawan yang sudah absen masuk tetapi belum absen pulang.';

    public function handle(): int
    {
        $updated = Absensi::whereDate('tanggal', today())
            ->whereNotNull('jam_masuk')
            ->whereNull('jam_pulang')
            ->update(['status_pulang' => 'tidak_absen_pulang', 'updated_at' => now()]);

        $this->info("$updated record ditandai tidak absen pulang.");
        return self::SUCCESS;
    }
}
