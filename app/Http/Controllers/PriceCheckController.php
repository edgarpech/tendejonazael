<?php

namespace App\Http\Controllers;

use App\Models\EleventaSyncRun;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;

/**
 * Consulta de precios para el personal. La pantalla guarda la lista en el teléfono y funciona sin internet.
 */
class PriceCheckController extends Controller
{
	public function app(): View
	{
		return view('prices');
	}

	/**
	 * Lista compacta: [código, nombre, precio]. Son los mismos productos que muestra el catálogo
	 * (lo filtrado al importar de Eleventa queda fuera). Nunca incluye el costo.
	 */
	public function data(): JsonResponse
	{
		$items = Product::active()
			->orderBy('name')
			->toBase()
			->get(['sku', 'name', 'price'])
			->map(fn ($p) => [(string) $p->sku, $p->name, (float) $p->price]);

		return response()->json([
			'synced_at' => EleventaSyncRun::lastOk()?->received_at?->toIso8601String(),
			'items' => $items,
		])->header('Cache-Control', 'no-store, private');
	}
}
