@extends('layouts.app')
@section('title', 'Log Aktivitas')
@section('content')
<h3 class="fw-bold mb-3">Log Aktivitas</h3>
<form class="row g-2 mb-3">
    <div class="col-md-3"><input type="date" name="tanggal_mulai" value="{{ request('tanggal_mulai') }}" class="form-control"></div>
    <div class="col-md-3"><input type="date" name="tanggal_selesai" value="{{ request('tanggal_selesai') }}" class="form-control"></div>
    <div class="col-md-2"><select name="status" class="form-select"><option value="">Semua Status</option><option value="sukses" @selected(request('status')==='sukses')>Sukses</option><option value="gagal" @selected(request('status')==='gagal')>Gagal</option></select></div>
    <div class="col-md-2"><input name="aksi" value="{{ request('aksi') }}" class="form-control" placeholder="Aksi"></div>
    <div class="col-auto"><button class="btn btn-outline-dark">Filter</button></div>
    <div class="col-auto"><a class="btn btn-success" href="{{ route('admin.activity-logs.export.excel', request()->query()) }}">Export</a></div>
</form>
<div class="card border-0 shadow-sm"><div class="table-responsive"><table class="table table-sm table-hover mb-0">
<thead><tr><th>Waktu</th><th>Username</th><th>Role</th><th>Aksi</th><th>IP</th><th>Status</th><th>Keterangan</th></tr></thead>
<tbody>
@forelse($logs as $l)
<tr><td>{{ $l->created_at }}</td><td>{{ $l->username }}</td><td>{{ $l->role }}</td><td>{{ $l->aksi }}</td><td>{{ $l->ip_address }}</td><td>{{ $l->status }}</td><td>{{ $l->keterangan }}</td></tr>
@empty <tr><td colspan="7" class="text-center text-muted">Belum ada log.</td></tr>@endforelse
</tbody>
</table></div></div>
<div class="mt-3">{{ $logs->links() }}</div>
@endsection
