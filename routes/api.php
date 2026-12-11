<?php

use App\Http\Controllers\Api\ArticleApiController;
use App\Http\Controllers\Api\EleventaSyncController;
use App\Http\Controllers\Api\StatsApiController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
	// Automatizaciones (n8n). Autenticación: "Authorization: Bearer <N8N_API_TOKEN>".
	Route::middleware(['throttle:60,1', 'api.token:n8n'])->group(function () {
		Route::get('stats', StatsApiController::class);                  // ?days=7|30|90
		Route::get('articles', [ArticleApiController::class, 'index']);  // ?status=all|draft|published&limit=100
		Route::post('articles', [ArticleApiController::class, 'store']); // crea SIEMPRE como borrador
	});

	// PC del punto de venta. Token propio: "Authorization: Bearer <ELEVENTA_SYNC_TOKEN>".
	Route::post('eleventa/sync', [EleventaSyncController::class, 'store'])
		->middleware(['throttle:60,1', 'api.token:eleventa']);
});
