@extends('layouts.app')
@section('title', 'Pengaturan Global')
@section('content')
<h3 class="fw-bold mb-3">Pengaturan Global</h3>
<div class="card border-0 shadow-sm"><div class="card-body">
<form method="POST" action="{{ route('admin.settings.update') }}">
@csrf @method('PUT')
<div class="row g-3">
    <div class="col-md-6"><label class="form-label">Nama Toko</label><input name="nama_toko" class="form-control" value="{{ old('nama_toko',$settings['nama_toko']) }}"></div>
    <div class="col-md-3"><label class="form-label">Latitude</label><input name="office_latitude" class="form-control" value="{{ old('office_latitude',$settings['office_latitude']) }}"></div>
    <div class="col-md-3"><label class="form-label">Longitude</label><input name="office_longitude" class="form-control" value="{{ old('office_longitude',$settings['office_longitude']) }}"></div>
    <div class="col-md-4"><label class="form-label">Radius Absensi (meter)</label><input name="allowed_radius" type="number" class="form-control" value="{{ old('allowed_radius',$settings['allowed_radius']) }}"></div>
    <div class="col-md-4"><label class="form-label">Jam Buka</label><input name="jam_buka" type="time" class="form-control" value="{{ old('jam_buka',$settings['jam_buka']) }}"></div>
    <div class="col-md-4"><label class="form-label">Batas Akhir Absen</label><input name="batas_absen" type="time" class="form-control" value="{{ old('batas_absen',$settings['batas_absen']) }}"></div>
    <div class="col-md-4"><label class="form-label">Maks. Akurasi GPS (meter)</label><input name="max_accuracy" type="number" class="form-control" value="{{ old('max_accuracy',$settings['max_accuracy']) }}"></div>
    <div class="col-12"><label class="form-label">Aturan Potongan Keterlambatan (JSON)</label><textarea name="late_rules" rows="8" class="form-control font-monospace">{{ old('late_rules',$settings['late_rules']) }}</textarea></div>
</div>
<button class="btn btn-dark mt-3">Simpan Pengaturan</button>
</form>
</div></div>
@endsection
