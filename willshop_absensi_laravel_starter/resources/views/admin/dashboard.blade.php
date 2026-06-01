@extends('layouts.app')
@section('title', 'Dashboard Admin')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="fw-bold">Dashboard Admin</h3>
    <span class="text-muted">Data hari ini: {{ now()->format('d/m/Y') }}</span>
</div>
<div class="row g-3">
    <div class="col-md-3"><div class="card card-stat"><div class="card-body"><p>Total Karyawan Aktif</p><h2>{{ $totalAktif }}</h2></div></div></div>
    <div class="col-md-3"><div class="card card-stat"><div class="card-body"><p>Hadir Tepat Waktu</p><h2>{{ $tepatWaktu }}</h2></div></div></div>
    <div class="col-md-3"><div class="card card-stat"><div class="card-body"><p>Terlambat</p><h2>{{ $telat }}</h2></div></div></div>
    <div class="col-md-3"><div class="card card-stat"><div class="card-body"><p>Tidak Hadir</p><h2>{{ $tidakHadir }}</h2></div></div></div>
</div>
<div class="card mt-3 border-0 shadow-sm"><div class="card-body"><h5>Persentase Kehadiran</h5><div class="progress" style="height:28px"><div class="progress-bar bg-dark" style="width: {{ $persentase }}%">{{ $persentase }}%</div></div></div></div>
<script>setTimeout(()=>location.reload(), 60000);</script>
@endsection
