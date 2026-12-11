<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Batalkan pesanan yang menggantung & selesaikan otomatis yang tidak direview.
// Jalankan scheduler: `php artisan schedule:work` (lokal) atau cron `schedule:run` tiap menit (server).
Schedule::command('orders:expire')->hourly();
