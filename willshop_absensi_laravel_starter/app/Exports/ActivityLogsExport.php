<?php

namespace App\Exports;

use App\Models\ActivityLog;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class ActivityLogsExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize
{
    public function __construct(private array $filter = []) {}

    public function collection()
    {
        $query = ActivityLog::latest('created_at');
        if (!empty($this->filter['aksi'])) $query->where('aksi', 'like', '%' . $this->filter['aksi'] . '%');
        if (!empty($this->filter['status'])) $query->where('status', $this->filter['status']);
        if (!empty($this->filter['tanggal_mulai'])) $query->whereDate('created_at', '>=', $this->filter['tanggal_mulai']);
        if (!empty($this->filter['tanggal_selesai'])) $query->whereDate('created_at', '<=', $this->filter['tanggal_selesai']);
        return $query->get();
    }

    public function headings(): array
    {
        return ['Tanggal Jam', 'Username', 'Role', 'Aksi', 'IP Address', 'Status', 'Keterangan'];
    }

    public function map($row): array
    {
        return [$row->created_at, $row->username, $row->role, $row->aksi, $row->ip_address, $row->status, $row->keterangan];
    }
}
