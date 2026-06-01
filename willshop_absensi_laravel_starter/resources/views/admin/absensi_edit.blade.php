@extends('layouts.app')
@section('title', 'Koreksi Absensi')
@section('content')
<h3 class="fw-bold mb-3">Koreksi Absensi Manual</h3>
<div class="card border-0 shadow-sm"><div class="card-body">
<p><b>{{ $absensi->user->nama }}</b> / {{ $absensi->user->karyawan_id }} - {{ $absensi->tanggal->format('d/m/Y') }}</p>
<form method="POST" action="{{ route('admin.absensi.update',$absensi) }}">
@csrf @method('PUT')
<div class="row g-3">
    <div class="col-md-4"><label class="form-label">Jam Masuk</label><input type="time" name="jam_masuk" class="form-control" value="{{ old('jam_masuk', substr((string)$absensi->jam_masuk,0,5)) }}"></div>
    <div class="col-md-4"><label class="form-label">Jam Pulang</label><input type="time" name="jam_pulang" class="form-control" value="{{ old('jam_pulang', substr((string)$absensi->jam_pulang,0,5)) }}"></div>
    <div class="col-md-4"><label class="form-label">Status Masuk</label><select name="status_masuk" class="form-select"><option value="tepat_waktu" @selected($absensi->status_masuk==='tepat_waktu')>Tepat Waktu</option><option value="telat" @selected($absensi->status_masuk==='telat')>Telat</option><option value="tidak_hadir" @selected($absensi->status_masuk==='tidak_hadir')>Tidak Hadir</option></select></div>
    <div class="col-md-4"><label class="form-label">Telat Menit</label><input type="number" name="telat_menit" class="form-control" value="{{ old('telat_menit',$absensi->telat_menit) }}"></div>
    <div class="col-md-4"><label class="form-label">Potongan Masuk</label><input type="number" name="potongan_masuk" class="form-control" value="{{ old('potongan_masuk',$absensi->potongan_masuk) }}"></div>
    <div class="col-md-4"><label class="form-label">Potongan Pulang</label><input type="number" name="potongan_pulang" class="form-control" value="{{ old('potongan_pulang',$absensi->potongan_pulang) }}"></div>
</div>
<button class="btn btn-dark mt-3">Simpan Koreksi</button>
<a class="btn btn-light mt-3" href="{{ route('admin.rekap') }}">Kembali</a>
</form>
</div></div>
@endsection
