<?php

namespace App\Exports;

use App\Models\Absensi;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class AbsensiExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize
{
    public function __construct(private array $filter = []) {}

    public static function queryFromFilter(array $filter)
    {
        $query = Absensi::with('user')->orderBy('tanggal', 'desc');
        if (!empty($filter['tanggal_mulai'])) $query->whereDate('tanggal', '>=', $filter['tanggal_mulai']);
        if (!empty($filter['tanggal_selesai'])) $query->whereDate('tanggal', '<=', $filter['tanggal_selesai']);
        if (!empty($filter['q'])) {
            $q = $filter['q'];
            $query->whereHas('user', fn($u) => $u->where('nama', 'like', "%$q%")
                ->orWhere('karyawan_id', 'like', "%$q%"));
        }
        return $query;
    }

    public function collection()
    {
        return self::queryFromFilter($this->filter)->get();
    }

    public function headings(): array
    {
        return ['ID Karyawan', 'Nama', 'Tanggal', 'Jam Masuk', 'Status Masuk', 'Jam Pulang', 'Status Pulang', 'Telat (Menit)', 'Potongan Masuk', 'Potongan Pulang', 'Total Potongan'];
    }

    public function map($row): array
    {
        return [
            $row->user->karyawan_id,
            $row->user->nama,
            optional($row->tanggal)->format('d/m/Y'),
            $row->jam_masuk,
            $row->status_label,
            $row->jam_pulang,
            $row->status_pulang ? str_replace('_', ' ', $row->status_pulang) : '-',
            $row->telat_menit,
            $row->potongan_masuk,
            $row->potongan_pulang,
            $row->total_potongan_harian,
        ];
    }
}
