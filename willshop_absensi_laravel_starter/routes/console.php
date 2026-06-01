<?php

use Illuminate\Support\Facades\Schedule;

Schedule::command('absensi:mark-tidak-hadir')->dailyAt('14:01')->timezone('Asia/Jakarta');
Schedule::command('absensi:mark-tidak-absen-pulang')->dailyAt('23:59')->timezone('Asia/Jakarta');
