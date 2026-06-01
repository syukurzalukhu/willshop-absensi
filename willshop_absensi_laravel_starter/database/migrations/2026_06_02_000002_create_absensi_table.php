<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('absensi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->date('tanggal');
            $table->time('jam_masuk')->nullable();
            $table->decimal('lat_masuk', 10, 7)->nullable();
            $table->decimal('long_masuk', 10, 7)->nullable();
            $table->string('foto_masuk')->nullable();
            $table->enum('status_masuk', ['tepat_waktu', 'telat', 'tidak_hadir'])->nullable();
            $table->integer('telat_menit')->default(0);
            $table->integer('potongan_masuk')->default(0);
            $table->time('jam_pulang')->nullable();
            $table->decimal('lat_pulang', 10, 7)->nullable();
            $table->decimal('long_pulang', 10, 7)->nullable();
            $table->string('foto_pulang')->nullable();
            $table->enum('status_pulang', ['tepat_waktu', 'tidak_absen_pulang'])->nullable();
            $table->integer('potongan_pulang')->default(0);
            $table->integer('total_potongan_harian')->default(0);
            $table->timestamps();

            $table->unique(['user_id', 'tanggal']);
            $table->index(['tanggal', 'status_masuk']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('absensi');
    }
};
