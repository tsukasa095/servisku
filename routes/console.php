
<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Memeriksa pengingat servis setiap hari pukul 00.00 WIB.
Schedule::command('app:send-service-reminder-notifications')
    ->dailyAt('00:00');
