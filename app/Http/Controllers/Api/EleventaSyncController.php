<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\EleventaSyncRun;
use App\Services\EleventaImporter;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

/**
 * Recibe de la PC del punto de venta los cambios de Eleventa (productos, existencias, categorías, marcas).
 *
 * mode = heartbeat  -> solo avisa que el agente está vivo (sin datos).
 * mode = delta      -> productos nuevos o modificados y, si cambiaron, las listas completas de
 *                      departamentos / proveedores, más los códigos eliminados ("removed").
 * mode = sweep      -> lista COMPLETA de códigos que existen en Eleventa; da de baja los demás.
 */
class EleventaSyncController extends Controller
{
	public function store(Request $request): JsonResponse
	{
		$started = microtime(true);

		$validator = Validator::make($request->all(), [
			'mode' => 'required|in:heartbeat,delta,sweep',
			'agent' => 'nullable|string|max:80',
			'departments' => 'sometimes|array|max:2000',
			'departments.*.id' => 'required|integer',
			'departments.*.nombre' => 'nullable|string|max:255',
			'departments.*.activo' => 'boolean',
			'providers' => 'sometimes|array|max:5000',
			'providers.*.id' => 'required|integer',
			'providers.*.nombre' => 'nullable|string|max:255',
			'products' => 'sometimes|array|max:1000',
			'products.*.id' => 'required|integer',
			'products.*.codigo' => 'nullable|string|max:100',
			'products.*.descripcion' => 'nullable|string|max:255',
			'products.*.pventa' => 'nullable|numeric',
			'products.*.pcosto' => 'nullable|numeric',
			'products.*.dept' => 'nullable|integer',
			'products.*.provid' => 'nullable|integer',
			'products.*.eliminado' => 'boolean',
			'products.*.usa_inventario' => 'boolean',
			'products.*.existencia' => 'nullable|numeric',
			'products.*.minimo' => 'nullable|numeric',
			'removed' => 'sometimes|array|max:5000',
			'removed.*' => 'string|max:100',
			'codes' => 'sometimes|array|max:20000',
			'codes.*' => 'string|max:100',
		]);

		if ($validator->fails()) {
			return response()->json(['ok' => false, 'errors' => $validator->errors()], 422);
		}

		$data = $validator->validated();
		$mode = $data['mode'];
		$run = [
			'mode' => $mode,
			'agent' => $data['agent'] ?? null,
			'ip' => $request->ip(),
			'products_in' => count($data['products'] ?? []),
		];

		// Una sola sincronización a la vez (por si el agente se retrasa y llega otro envío encima).
		$lock = Cache::lock('eleventa-sync', 120);
		if (! $lock->block(20)) {
			return response()->json(['ok' => false, 'message' => 'Hay otra sincronización en curso.'], 409);
		}

		try {
			$stats = ['created' => 0, 'updated' => 0, 'removed' => 0, 'categories' => 0, 'brands' => 0, 'skipped' => 0, 'synced' => 0];

			if ($mode === 'delta') {
				$stats = DB::transaction(fn () => (new EleventaImporter)->apply($data));
			} elseif ($mode === 'sweep') {
				$stats['removed'] = DB::transaction(fn () => (new EleventaImporter)->sweep($data['codes'] ?? []));
			}

			$this->record($run + [
				'created_n' => $stats['created'],
				'updated_n' => $stats['updated'],
				'removed_n' => $stats['removed'],
				'duration_ms' => (int) ((microtime(true) - $started) * 1000),
			]);

			return response()->json(['ok' => true, 'mode' => $mode, 'stats' => $stats, 'server_time' => now()->toIso8601String()]);
		} catch (\Throwable $e) {
			report($e);
			$this->record($run + [
				'duration_ms' => (int) ((microtime(true) - $started) * 1000),
				'ok' => false,
				'error' => mb_substr($e->getMessage(), 0, 500),
			]);

			return response()->json(['ok' => false, 'message' => 'Error al procesar la sincronización.'], 500);
		} finally {
			$lock->release();
		}
	}

	/** Guarda la corrida y conserva solo las últimas 1000. */
	private function record(array $row): void
	{
		try {
			$run = EleventaSyncRun::create($row + ['received_at' => now()]);
			if ($run->id % 100 === 0) {
				EleventaSyncRun::where('id', '<', $run->id - 1000)->delete();
			}
		} catch (\Throwable $e) {
			report($e);
		}
	}
}
