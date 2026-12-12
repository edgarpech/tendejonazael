<?php

use Illuminate\Support\Facades\Schedule;

// Traduce al inglés lo nuevo o modificado (productos, reseñas, artículos). Requiere el cron de `schedule:run`.
Schedule::command('content:translate')->everyFifteenMinutes()->withoutOverlapping();
