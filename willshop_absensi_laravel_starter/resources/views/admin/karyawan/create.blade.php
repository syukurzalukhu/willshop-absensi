@extends('layouts.app')
@section('title', 'Tambah Karyawan')
@section('content')
<h3 class="fw-bold mb-3">Tambah Karyawan</h3>
<div class="card border-0 shadow-sm"><div class="card-body">
<form method="POST" action="{{ route('admin.karyawan.store') }}">
@csrf
<div class="row g-3">
    <div class="col-md-6"><label class="form-label">ID Karyawan</label><input name="karyawan_id" class="form-control" value="{{ old('karyawan_id') }}" required></div>
    <div class="col-md-6"><label class="form-label">Nama</label><input name="nama" class="form-control" value="{{ old('nama') }}" required></div>
    <div class="col-md-6"><label class="form-label">Username</label><input name="username" class="form-control" value="{{ old('username') }}" required></div>
    <div class="col-md-6"><label class="form-label">Password Default</label><input name="password" class="form-control" value="password123" required></div>
    <div class="col-md-6"><label class="form-label">Email</label><input name="email" type="email" class="form-control" value="{{ old('email') }}"></div>
    <div class="col-md-6"><label class="form-label">No HP</label><input name="no_hp" class="form-control" value="{{ old('no_hp') }}"></div>
</div>
<button class="btn btn-dark mt-3">Simpan</button>
<a href="{{ route('admin.karyawan.index') }}" class="btn btn-light mt-3">Kembali</a>
</form>
</div></div>
@endsection
