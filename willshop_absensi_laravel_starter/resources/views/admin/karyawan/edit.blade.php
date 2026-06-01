@extends('layouts.app')
@section('title', 'Edit Karyawan')
@section('content')
<h3 class="fw-bold mb-3">Edit Karyawan</h3>
<div class="card border-0 shadow-sm"><div class="card-body">
<form method="POST" action="{{ route('admin.karyawan.update',$user) }}">
@csrf @method('PUT')
<div class="row g-3">
    <div class="col-md-6"><label class="form-label">ID Karyawan</label><input name="karyawan_id" class="form-control" value="{{ old('karyawan_id',$user->karyawan_id) }}" required></div>
    <div class="col-md-6"><label class="form-label">Nama</label><input name="nama" class="form-control" value="{{ old('nama',$user->nama) }}" required></div>
    <div class="col-md-6"><label class="form-label">Username</label><input name="username" class="form-control" value="{{ old('username',$user->username) }}" required></div>
    <div class="col-md-6"><label class="form-label">Status</label><select name="status" class="form-select"><option value="aktif" @selected($user->status==='aktif')>Aktif</option><option value="nonaktif" @selected($user->status==='nonaktif')>Nonaktif</option></select></div>
    <div class="col-md-6"><label class="form-label">Email</label><input name="email" type="email" class="form-control" value="{{ old('email',$user->email) }}"></div>
    <div class="col-md-6"><label class="form-label">No HP</label><input name="no_hp" class="form-control" value="{{ old('no_hp',$user->no_hp) }}"></div>
</div>
<button class="btn btn-dark mt-3">Update</button>
<a href="{{ route('admin.karyawan.index') }}" class="btn btn-light mt-3">Kembali</a>
</form>
</div></div>
@endsection
