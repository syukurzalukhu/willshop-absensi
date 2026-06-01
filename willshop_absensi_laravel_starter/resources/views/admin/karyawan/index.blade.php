@extends('layouts.app')
@section('title', 'Manajemen Karyawan')
@section('content')
<div class="d-flex justify-content-between mb-3">
    <h3 class="fw-bold">Manajemen Karyawan</h3>
    <a href="{{ route('admin.karyawan.create') }}" class="btn btn-dark">Tambah Karyawan</a>
</div>
<form class="row g-2 mb-3">
    <div class="col-md-4"><input name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari ID/nama/username"></div>
    <div class="col-auto"><button class="btn btn-outline-dark">Cari</button></div>
</form>
<div class="card border-0 shadow-sm"><div class="table-responsive"><table class="table table-hover mb-0">
    <thead><tr><th>ID</th><th>Nama</th><th>Username</th><th>Status</th><th>Aksi</th></tr></thead>
    <tbody>
        @forelse($users as $u)
        <tr>
            <td>{{ $u->karyawan_id }}</td><td>{{ $u->nama }}</td><td>{{ $u->username }}</td>
            <td><span class="badge bg-{{ $u->status === 'aktif' ? 'success' : 'secondary' }}">{{ $u->status }}</span></td>
            <td class="d-flex gap-1 flex-wrap">
                <a href="{{ route('admin.karyawan.edit',$u) }}" class="btn btn-sm btn-warning">Edit</a>
                <form method="POST" action="{{ route('admin.karyawan.toggle-status',$u) }}">@csrf @method('PATCH')<button class="btn btn-sm btn-secondary">Aktif/Nonaktif</button></form>
                <form method="POST" action="{{ route('admin.karyawan.reset-password',$u) }}" onsubmit="return confirm('Reset password?')">@csrf @method('PATCH')<button class="btn btn-sm btn-danger">Reset Password</button></form>
            </td>
        </tr>
        @empty <tr><td colspan="5" class="text-center text-muted">Belum ada data.</td></tr>@endforelse
    </tbody>
</table></div></div>
<div class="mt-3">{{ $users->links() }}</div>
@endsection
