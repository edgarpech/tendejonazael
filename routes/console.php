<?php

use Illuminate\Support\Facades\Schedule;

// Manual sync: php artisan eleventa:sync
// Place pdvdata.fdb in eleventa/ folder and run the command manually.

// Traduce al inglés lo nuevo o modificado (productos, reseñas, artículos). Requiere el cron de `schedule:run`.
Schedule::command('content:translate')->everyFifteenMinutes()->withoutOverlapping();
