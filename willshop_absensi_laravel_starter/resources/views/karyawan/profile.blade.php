@extends('layouts.app')
@section('title', 'Profil')
@section('content')
<h3 class="fw-bold mb-3">Profil</h3>
<div class="row g-3">
<div class="col-md-5"><div class="card border-0 shadow-sm"><div class="card-body">
    <p><b>ID:</b> {{ auth()->user()->karyawan_id }}</p>
    <p><b>Nama:</b> {{ auth()->user()->nama }}</p>
    <p><b>Username:</b> {{ auth()->user()->username }}</p>
</div></div></div>
<div class="col-md-7"><div class="card border-0 shadow-sm"><div class="card-body">
    <h5>Ganti Password</h5>
    <form method="POST" action="{{ route('karyawan.profile.password') }}">
        @csrf @method('PUT')
        <div class="mb-2"><label class="form-label">Password Lama</label><input type="password" name="password_lama" class="form-control" required></div>
        <div class="mb-2"><label class="form-label">Password Baru</label><input type="password" name="password_baru" class="form-control" required></div>
        <div class="mb-2"><label class="form-label">Konfirmasi Password Baru</label><input type="password" name="password_baru_confirmation" class="form-control" required></div>
        <button class="btn btn-dark">Simpan Password</button>
    </form>
</div></div></div>
</div>
@endsection
