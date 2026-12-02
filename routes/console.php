<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Manual sync: php artisan eleventa:sync
// Place pdvdata.fdb in eleventa/ folder and run the command manually.

// Traduce al inglés lo nuevo o modificado (productos, reseñas, artículos). Requiere el cron de `schedule:run`.
Schedule::command('content:translate')->everyFifteenMinutes()->withoutOverlapping();
