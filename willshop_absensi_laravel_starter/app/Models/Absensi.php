<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Absensi extends Model
{
    use HasFactory;

    protected $table = 'absensi';

    protected $fillable = [
        'user_id', 'tanggal', 'jam_masuk', 'lat_masuk', 'long_masuk', 'foto_masuk',
        'status_masuk', 'telat_menit', 'potongan_masuk', 'jam_pulang', 'lat_pulang',
        'long_pulang', 'foto_pulang', 'status_pulang', 'potongan_pulang', 'total_potongan_harian',
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
            'lat_masuk' => 'decimal:7',
            'long_masuk' => 'decimal:7',
            'lat_pulang' => 'decimal:7',
            'long_pulang' => 'decimal:7',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status_masuk) {
            'tepat_waktu' => 'Tepat Waktu',
            'telat' => 'Terlambat',
            'tidak_hadir' => 'Tidak Hadir',
            default => '-',
        };
    }
}
