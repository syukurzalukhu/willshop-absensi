@extends('layouts.app')
@section('title', 'Absen Masuk')
@section('content')
@if($absensiHariIni && $absensiHariIni->jam_masuk)
    <h3 class="fw-bold mb-3">Absen Masuk</h3>
    <div class="alert alert-info">Anda sudah absen masuk hari ini.</div>
@else
    @include('karyawan.partials.camera', [
        'title' => 'Absen Masuk',
        'mode' => 'MASUK',
        'endpoint' => route('karyawan.absensi.masuk.store'),
        'settings' => $settings,
    ])
@endif
@endsection
@push('scripts')
<script src="{{ asset('js/absensi-camera.js') }}"></script>
@endpush
