@extends('layouts.app')
@section('title', 'Dashboard Karyawan')
@section('content')
<h3 class="fw-bold mb-3">Dashboard Karyawan</h3>
<div class="row g-3">
    <div class="col-md-4"><div class="card card-stat"><div class="card-body"><p>Status Absen Masuk</p><h5>{{ $absensiHariIni?->jam_masuk ? 'Sudah: '.$absensiHariIni->jam_masuk : 'Belum Absen Masuk' }}</h5></div></div></div>
    <div class="col-md-4"><div class="card card-stat"><div class="card-body"><p>Status Absen Pulang</p><h5>{{ $absensiHariIni?->jam_pulang ? 'Sudah: '.$absensiHariIni->jam_pulang : 'Belum Absen Pulang' }}</h5></div></div></div>
    <div class="col-md-4"><div class="card card-stat"><div class="card-body"><p>Total Potongan Hari Ini</p><h5>Rp {{ number_format($absensiHariIni?->total_potongan_harian ?? 0,0,',','.') }}</h5></div></div></div>
</div>
<div class="mt-3 d-flex gap-2">
    @if(!$absensiHariIni || !$absensiHariIni->jam_masuk)<a class="btn btn-dark" href="{{ route('karyawan.absensi.masuk') }}">Absen Masuk</a>@endif
    @if($absensiHariIni && $absensiHariIni->jam_masuk && !$absensiHariIni->jam_pulang)<a class="btn btn-outline-dark" href="{{ route('karyawan.absensi.pulang') }}">Absen Pulang</a>@endif
</div>
@endsection
