# Sistem Absensi Karyawan Willshop - Laravel 11/MySQL

Paket ini adalah **starter source code** untuk membuat sistem absensi karyawan berbasis website menggunakan Laravel 11, MySQL, Blade, Bootstrap 5, GPS browser, kamera `getUserMedia`, watermark Canvas, export Excel, export PDF, log aktivitas, dan scheduler.

> Target utama: Laravel 11. Struktur business logic tetap bisa dipakai di Laravel 10 dengan sedikit penyesuaian pada pendaftaran middleware dan scheduler.

## Akun Dummy

| Role | Username | Password |
|---|---|---|
| Admin | `admin` | `admin123` |
| Karyawan | `andi` | `password123` |
| Karyawan | `budi` | `password123` |

## Struktur Folder Tambahan

```text
app/
  Console/Commands/              # Command scheduler otomatis tidak hadir / tidak absen pulang
  Exports/                       # Export Excel dengan maatwebsite/excel
  Http/Controllers/              # Controller Auth, Admin, Karyawan, Absensi, Setting, Export, Log, Profil
  Http/Middleware/               # Middleware role admin/karyawan
  Http/Requests/                 # Validasi input server-side
  Models/                        # User, Absensi, Setting, ActivityLog
  Services/                      # AbsensiService + ActivityLogger
bootstrap/app.php                # Contoh pendaftaran middleware untuk Laravel 11
database/migrations/             # Schema database MySQL
database/seeders/                # Data awal admin, karyawan, settings
public/js/                       # JS kamera, GPS, watermark, logout inactivity
resources/views/                 # Blade template semua halaman
routes/web.php                   # Route web terorganisir
routes/console.php               # Scheduler Laravel 11
```

## Instalasi dari Nol

1. Buat project Laravel:

```bash
composer create-project laravel/laravel willshop-absensi "^11.0"
cd willshop-absensi
```

2. Install package tambahan:

```bash
composer require maatwebsite/excel barryvdh/laravel-dompdf
```

Opsional untuk watermark backend yang lebih canggih:

```bash
composer require intervention/image intervention/image-laravel
php artisan vendor:publish --provider="Intervention\Image\Laravel\ServiceProvider"
```

3. Salin semua folder/file dari paket ini ke root project Laravel yang baru. Jika ada file yang sama, cek dulu perbedaannya lalu replace sesuai kebutuhan.

4. Atur `.env`:

```env
APP_NAME="Willshop Absensi"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000
APP_TIMEZONE=Asia/Jakarta

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=willshop_absensi
DB_USERNAME=root
DB_PASSWORD=

SESSION_DRIVER=file
SESSION_LIFETIME=120
```

5. Buat database MySQL `willshop_absensi`, lalu jalankan:

```bash
php artisan key:generate
php artisan migrate:fresh --seed
php artisan storage:link
php artisan serve
```

6. Buka:

```text
http://127.0.0.1:8000/login
```

## Scheduler Production

Laravel 11 mendefinisikan jadwal di `routes/console.php`. Jalankan cron server berikut:

```cron
* * * * * cd /path/to/willshop-absensi && php artisan schedule:run >> /dev/null 2>&1
```

Command yang dijadwalkan:

- `absensi:mark-tidak-hadir` pukul 14:01 WIB.
- `absensi:mark-tidak-absen-pulang` pukul 23:59 WIB.

Untuk cek jadwal:

```bash
php artisan schedule:list
```

## Catatan Penting

- GPS browser membutuhkan HTTPS di production. Di localhost biasanya tetap bisa berjalan.
- Kamera browser juga butuh HTTPS di production.
- Batas akurasi GPS default: 20 meter.
- Radius toko diambil dari tabel `settings`.
- Foto kamera diberi watermark di frontend memakai HTML5 Canvas.
- Jika kamera tidak bisa digunakan, user dapat upload foto manual; backend akan mencoba watermark menggunakan Intervention Image, lalu fallback ke GD extension PHP jika package/font belum tersedia.
- Untuk export Excel gunakan package `maatwebsite/excel`.
- Untuk PDF gunakan package `barryvdh/laravel-dompdf`.

## Penyesuaian Laravel 10

Jika memakai Laravel 10, daftarkan middleware `role` di `app/Http/Kernel.php`:

```php
protected $middlewareAliases = [
    // ...
    'role' => \App\Http\Middleware\RoleMiddleware::class,
];
```

Scheduler Laravel 10 bisa dipindah ke `app/Console/Kernel.php`:

```php
protected function schedule(\Illuminate\Console\Scheduling\Schedule $schedule): void
{
    $schedule->command('absensi:mark-tidak-hadir')->dailyAt('14:01')->timezone('Asia/Jakarta');
    $schedule->command('absensi:mark-tidak-absen-pulang')->dailyAt('23:59')->timezone('Asia/Jakarta');
}
```
