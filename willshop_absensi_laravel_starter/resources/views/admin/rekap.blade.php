@extends('layouts.app')
@section('title', 'Rekap Absensi')
@section('content')
<h3 class="fw-bold mb-3">Rekap Absensi</h3>
<form class="row g-2 mb-3">
    <div class="col-md-3"><input type="date" name="tanggal_mulai" value="{{ request('tanggal_mulai') }}" class="form-control"></div>
    <div class="col-md-3"><input type="date" name="tanggal_selesai" value="{{ request('tanggal_selesai') }}" class="form-control"></div>
    <div class="col-md-3"><input name="q" value="{{ request('q') }}" class="form-control" placeholder="ID/Nama karyawan"></div>
    <div class="col-auto"><button class="btn btn-outline-dark">Filter</button></div>
    <div class="col-auto"><a class="btn btn-success" href="{{ route('admin.rekap.export.excel', request()->query()) }}">Export Excel</a></div>
    <div class="col-auto"><a class="btn btn-danger" href="{{ route('admin.rekap.export.pdf', request()->query()) }}">Export PDF</a></div>
</form>
<div class="card border-0 shadow-sm"><div class="table-responsive"><table class="table table-hover mb-0">
<thead><tr><th>ID</th><th>Nama</th><th>Tanggal</th><th>Masuk</th><th>Status</th><th>Pulang</th><th>Status Pulang</th><th>Telat</th><th>Potongan</th><th>Aksi</th></tr></thead>
<tbody>
@forelse($absensi as $a)
<tr>
<td>{{ $a->user->karyawan_id }}</td><td>{{ $a->user->nama }}</td><td>{{ $a->tanggal->format('d/m/Y') }}</td><td>{{ $a->jam_masuk ?? '-' }}</td><td>{{ $a->status_label }}</td><td>{{ $a->jam_pulang ?? '-' }}</td><td>{{ $a->status_pulang ? str_replace('_',' ',$a->status_pulang) : '-' }}</td><td>{{ $a->telat_menit }} menit</td><td>Rp {{ number_format($a->total_potongan_harian,0,',','.') }}</td><td><a href="{{ route('admin.absensi.edit',$a) }}" class="btn btn-sm btn-warning">Koreksi</a></td>
</tr>
@empty <tr><td colspan="10" class="text-center text-muted">Tidak ada data untuk filter ini.</td></tr>@endforelse
</tbody>
</table></div></div>
<div class="mt-3">{{ $absensi->links() }}</div>
@endsection
