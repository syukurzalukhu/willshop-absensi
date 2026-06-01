@extends('layouts.app')
@section('title', 'Absen Pulang')
@section('content')
@if(!$absensiHariIni || !$absensiHariIni->jam_masuk)
    <h3 class="fw-bold mb-3">Absen Pulang</h3>
    <div class="alert alert-info">Anda belum absen masuk hari ini.</div>
@elseif($absensiHariIni->jam_pulang)
    <h3 class="fw-bold mb-3">Absen Pulang</h3>
    <div class="alert alert-info">Anda sudah absen pulang hari ini.</div>
@else
    @include('karyawan.partials.camera', [
        'title' => 'Absen Pulang',
        'mode' => 'PULANG',
        'endpoint' => route('karyawan.absensi.pulang.store'),
        'settings' => $settings,
    ])
@endif
@endsection
@push('scripts')
<script src="{{ asset('js/absensi-camera.js') }}"></script>
@endpush
