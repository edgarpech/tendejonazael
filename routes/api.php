<?php

use App\Http\Controllers\Api\ArticleApiController;
use App\Http\Controllers\Api\StatsApiController;
use Illuminate\Support\Facades\Route;

// API para automatizaciones (n8n). Autenticación: "Authorization: Bearer <N8N_API_TOKEN>".
Route::prefix('v1')->middleware(['throttle:60,1', 'api.token'])->group(function () {
	Route::get('stats', StatsApiController::class);                 // ?days=7|30|90
	Route::get('articles', [ArticleApiController::class, 'index']); // ?status=all|draft|published&limit=100
	Route::post('articles', [ArticleApiController::class, 'store']); // crea SIEMPRE como borrador
});
