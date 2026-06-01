<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use Illuminate\Http\Request;

class ActivityLogController extends Controller
{
    public function index(Request $request)
    {
        $query = ActivityLog::latest('created_at');
        if ($request->filled('aksi')) $query->where('aksi', 'like', '%' . $request->aksi . '%');
        if ($request->filled('status')) $query->where('status', $request->status);
        if ($request->filled('tanggal_mulai')) $query->whereDate('created_at', '>=', $request->tanggal_mulai);
        if ($request->filled('tanggal_selesai')) $query->whereDate('created_at', '<=', $request->tanggal_selesai);
        $logs = $query->paginate(20)->withQueryString();
        return view('admin.activity_logs', compact('logs'));
    }
}
