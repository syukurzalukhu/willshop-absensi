<?php

namespace App\Http\Controllers;

use App\Exports\AbsensiExport;
use App\Exports\ActivityLogsExport;
use App\Models\Absensi;
use App\Services\ActivityLogger;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class ExportController extends Controller
{
    public function __construct(private ActivityLogger $logger) {}

    public function absensiExcel(Request $request)
    {
        $this->logger->log('EXPORT_REKAP_EXCEL', 'sukses', 'Export rekap absensi Excel');
        return Excel::download(new AbsensiExport($request->all()), 'rekap_absensi_' . now()->format('Ymd_His') . '.xlsx');
    }

    public function absensiPdf(Request $request)
    {
        $data = AbsensiExport::queryFromFilter($request->all())->get();
        $this->logger->log('EXPORT_REKAP_PDF', 'sukses', 'Export rekap absensi PDF');
        $pdf = Pdf::loadView('pdf.rekap_absensi', ['data' => $data]);
        return $pdf->download('rekap_absensi_' . now()->format('Ymd_His') . '.pdf');
    }

    public function riwayatPribadiPdf(Request $request)
    {
        $query = Absensi::where('user_id', auth()->id())->latest('tanggal');
        if ($request->filled('tanggal_mulai')) $query->whereDate('tanggal', '>=', $request->tanggal_mulai);
        if ($request->filled('tanggal_selesai')) $query->whereDate('tanggal', '<=', $request->tanggal_selesai);
        $data = $query->get();
        $pdf = Pdf::loadView('pdf.riwayat_pribadi', ['data' => $data, 'user' => auth()->user()]);
        return $pdf->download('riwayat_absensi_' . now()->format('Ymd_His') . '.pdf');
    }

    public function activityLogsExcel(Request $request)
    {
        $this->logger->log('EXPORT_LOG_EXCEL', 'sukses', 'Export log aktivitas Excel');
        return Excel::download(new ActivityLogsExport($request->all()), 'activity_logs_' . now()->format('Ymd_His') . '.xlsx');
    }
}
