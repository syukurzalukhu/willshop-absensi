<h3 class="fw-bold mb-3">{{ $title }}</h3>
<div class="card border-0 shadow-sm"><div class="card-body">
    <p class="text-muted">Sistem akan memvalidasi GPS, akurasi lokasi, lalu membuka kamera untuk mengambil foto dengan watermark.</p>
    <div id="absensiApp"
         data-endpoint="{{ $endpoint }}"
         data-mode="{{ $mode }}"
         data-toko="{{ $settings['nama_toko'] }}"
         data-nama="{{ auth()->user()->nama }}"
         data-karyawan-id="{{ auth()->user()->karyawan_id }}"
         data-office-lat="{{ $settings['office_latitude'] }}"
         data-office-long="{{ $settings['office_longitude'] }}"
         data-radius="{{ $settings['allowed_radius'] }}"
         data-csrf="{{ csrf_token() }}">
        <div id="statusBox" class="alert alert-secondary">Klik tombol mulai untuk cek GPS dan membuka kamera.</div>
        <div class="video-box mb-3"><video id="video" autoplay playsinline></video></div>
        <canvas id="canvas" class="d-none"></canvas>
        <div class="d-flex flex-wrap gap-2">
            <button class="btn btn-dark" id="btnStart">Cek GPS & Buka Kamera</button>
            <button class="btn btn-success" id="btnCapture" disabled>Ambil Foto & Kirim</button>
        </div>
        <hr>
        <label class="form-label">Fallback jika kamera tidak tersedia: upload foto manual JPG/PNG max 2MB</label>
        <input type="file" id="fotoFile" accept="image/png,image/jpeg" class="form-control mb-2">
        <button class="btn btn-outline-dark" id="btnUploadManual">Upload Manual</button>
    </div>
</div></div>
