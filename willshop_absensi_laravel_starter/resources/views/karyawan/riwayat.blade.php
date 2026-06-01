@extends('layouts.app')
@section('title', 'Riwayat Absensi')
@section('content')
<h3 class="fw-bold mb-3">Riwayat Absensi Pribadi</h3>
<form class="row g-2 mb-3">
    <div class="col-md-3"><input type="date" name="tanggal_mulai" value="{{ request('tanggal_mulai') }}" class="form-control"></div>
    <div class="col-md-3"><input type="date" name="tanggal_selesai" value="{{ request('tanggal_selesai') }}" class="form-control"></div>
    <div class="col-auto"><button class="btn btn-outline-dark">Filter</button></div>
    <div class="col-auto"><a class="btn btn-danger" href="{{ route('karyawan.riwayat.pdf', request()->query()) }}">Download PDF</a></div>
</form>
<div class="card border-0 shadow-sm"><div class="table-responsive"><table class="table table-hover mb-0">
<thead><tr><th>Tanggal</th><th>Jam Masuk</th><th>Jam Pulang</th><th>Status</th><th>Telat</th><th>Potongan</th></tr></thead>
<tbody>
@forelse($absensi as $a)
<tr><td>{{ $a->tanggal->format('d/m/Y') }}</td><td>{{ $a->jam_masuk ?? '-' }}</td><td>{{ $a->jam_pulang ?? '-' }}</td><td>{{ $a->status_label }}</td><td>{{ $a->telat_menit }} menit</td><td>Rp {{ number_format($a->total_potongan_harian,0,',','.') }}</td></tr>
@empty <tr><td colspan="6" class="text-center text-muted">Belum ada riwayat.</td></tr>@endforelse
</tbody>
</table></div></div>
<div class="mt-3">{{ $absensi->links() }}</div>
@endsection
