<?php

use Illuminate\Support\Facades\Schedule;

// Pemeriksaan harian BR-08 & BR-17. Jalankan `php artisan schedule:work` (atau Task Scheduler/cron) agar otomatis.
Schedule::command('sptjp:cek-kedaluwarsa')->dailyAt('00:05');
