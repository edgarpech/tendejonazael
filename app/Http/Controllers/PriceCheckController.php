<?php

namespace App\Http\Controllers;

use App\Models\EleventaSyncRun;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;

class PriceCheckController extends Controller
{
	public function app(): View
	{
		return view('prices');
	}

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
