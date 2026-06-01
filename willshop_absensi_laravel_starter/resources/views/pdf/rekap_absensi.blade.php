<!doctype html><html><head><meta charset="utf-8"><style>body{font-family:DejaVu Sans,sans-serif;font-size:11px}table{width:100%;border-collapse:collapse}td,th{border:1px solid #333;padding:5px}h2{text-align:center}</style></head><body>
<h2>Rekap Absensi Willshop</h2>
<table><thead><tr><th>ID</th><th>Nama</th><th>Tanggal</th><th>Masuk</th><th>Status</th><th>Pulang</th><th>Telat</th><th>Potongan</th></tr></thead><tbody>
@foreach($data as $a)<tr><td>{{ $a->user->karyawan_id }}</td><td>{{ $a->user->nama }}</td><td>{{ $a->tanggal->format('d/m/Y') }}</td><td>{{ $a->jam_masuk }}</td><td>{{ $a->status_label }}</td><td>{{ $a->jam_pulang }}</td><td>{{ $a->telat_menit }}</td><td>Rp {{ number_format($a->total_potongan_harian,0,',','.') }}</td></tr>@endforeach
</tbody></table></body></html>
