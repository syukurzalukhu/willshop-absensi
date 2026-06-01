<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="session-timeout-minutes" content="{{ config('session.lifetime', 120) }}">
    <title>@yield('title', 'Willshop Absensi')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body{background:#f7f8fa}.sidebar{min-height:100vh}.card-stat{border:0;box-shadow:0 6px 18px rgba(0,0,0,.06)}
        .video-box{max-width:520px;background:#111;border-radius:14px;overflow:hidden} video,canvas{width:100%;height:auto}.table td,.table th{vertical-align:middle}
    </style>
    @stack('head')
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container-fluid">
        <a class="navbar-brand fw-bold" href="#">Willshop Absensi</a>
        @auth
        <div class="d-flex align-items-center gap-2 text-white">
            <span>{{ auth()->user()->nama }} ({{ strtoupper(auth()->user()->role) }})</span>
            <form method="POST" action="{{ route('logout') }}" class="m-0">
                @csrf
                <button class="btn btn-outline-light btn-sm">Logout</button>
            </form>
        </div>
        @endauth
    </div>
</nav>

<div class="container-fluid">
    <div class="row">
        @auth
        <aside class="col-md-3 col-lg-2 bg-white border-end sidebar p-3">
            <div class="list-group list-group-flush">
                @if(auth()->user()->role === 'admin')
                    <a class="list-group-item list-group-item-action" href="{{ route('admin.dashboard') }}">Dashboard</a>
                    <a class="list-group-item list-group-item-action" href="{{ route('admin.karyawan.index') }}">Manajemen Karyawan</a>
                    <a class="list-group-item list-group-item-action" href="{{ route('admin.rekap') }}">Rekap Absensi</a>
                    <a class="list-group-item list-group-item-action" href="{{ route('admin.settings.edit') }}">Pengaturan</a>
                    <a class="list-group-item list-group-item-action" href="{{ route('admin.activity-logs.index') }}">Log Aktivitas</a>
                @else
                    <a class="list-group-item list-group-item-action" href="{{ route('karyawan.dashboard') }}">Dashboard</a>
                    <a class="list-group-item list-group-item-action" href="{{ route('karyawan.absensi.masuk') }}">Absen Masuk</a>
                    <a class="list-group-item list-group-item-action" href="{{ route('karyawan.absensi.pulang') }}">Absen Pulang</a>
                    <a class="list-group-item list-group-item-action" href="{{ route('karyawan.riwayat') }}">Riwayat</a>
                    <a class="list-group-item list-group-item-action" href="{{ route('karyawan.profile.edit') }}">Profil</a>
                @endif
            </div>
        </aside>
        <main class="col-md-9 col-lg-10 p-4">
        @else
        <main class="col-12 p-4">
        @endauth
            @include('partials.alert')
            @yield('content')
        </main>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@auth
<script src="{{ asset('js/inactivity-logout.js') }}"></script>
@endauth
@stack('scripts')
</body>
</html>
