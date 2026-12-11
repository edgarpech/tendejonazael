<?php

namespace App\Services;

use App\Support\Thumbnail;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Aplica datos de Eleventa (departamentos, proveedores, productos y existencias) a la base del sitio.
 *
 * Es la única lógica de importación: la usan tanto `php artisan eleventa:sync` (lee la base Firebird)
 * como la API que recibe los cambios que manda la PC del punto de venta. Recibe arreglos ya en UTF-8:
 *
 *  departments: [['id' => 3, 'nombre' => 'Botanas', 'activo' => true]]
 *  providers:   [['id' => 7, 'nombre' => 'Sabritas']]
 *  products:    [['id' => 10, 'codigo' => '750...', 'descripcion' => '...', 'pventa' => 12.5, 'pcosto' => 9,
 *                 'dept' => 3, 'provid' => 7, 'eliminado' => false,
 *                 'usa_inventario' => true, 'existencia' => 20.0, 'minimo' => 1.0]]
 *
 * No abre transacciones: quien lo llama decide (así `--dry-run` puede revertir todo).
 */
class EleventaImporter
{
	/** Departamentos que no se publican ("Productos Comunes"). */
	private const SKIP_DEPT_IDS = [2, 5];
	private const SKIP_DEPT_NAMES = ['Eliminado', 'Sin Departamento'];

	private const PG_CASTS = [
		'is_active' => '::smallint',
		'updated_at' => '::timestamp',
		'created_at' => '::timestamp',
		'deleted_at' => '::timestamp',
		'cost_price' => '::numeric',
		'price' => '::numeric',
		'stock' => '::numeric',
		'stock_min' => '::numeric',
		'tracks_stock' => '::smallint',
		'stock_synced_at' => '::timestamp',
		'category_id' => '::integer',
		'brand_id' => '::integer',
		'sort_order' => '::integer',
		'views_count' => '::integer',
		'meta' => '::json',
	];

	/** @var callable|null */
	private $log;

	public function __construct(private bool $dryRun = false, ?callable $log = null)
	{
		$this->log = $log;
	}

	/**
	 * Aplica un lote. Cada llave es opcional: lo que no venga no se toca.
	 * - departments / providers: lista COMPLETA (lo que falte en Eleventa se elimina del sitio).
	 * - products: filas nuevas o modificadas. Las eliminadas/no publicables dan de baja el producto.
	 * - removed: códigos (SKU) de productos que ya no existen en Eleventa.
	 *
	 * @return array{categories:int,brands:int,synced:int,created:int,updated:int,skipped:int,removed:int}
	 */
	public function apply(array $payload): array
	{
		$stats = ['categories' => 0, 'brands' => 0, 'synced' => 0, 'created' => 0, 'updated' => 0, 'skipped' => 0, 'removed' => 0];

		// Mismo orden que siempre: primero categorías y marcas, luego productos y al final la limpieza.
		if (! empty($payload['departments'])) {
			$stats['categories'] = $this->syncCategories($payload['departments']);
		}
		if (! empty($payload['providers'])) {
			$stats['brands'] = $this->syncBrands($payload['providers']);
		}

		$gone = array_values(array_unique(array_filter(array_map('strval', $payload['removed'] ?? []))));

		if (! empty($payload['products'])) {
			[$created, $updated, $skipped, $ineligible, $synced] = $this->syncProducts($payload['products']);
			$stats['synced'] = $synced;
			$stats['created'] = $created;
			$stats['updated'] = $updated;
			$stats['skipped'] = $skipped;
			$gone = array_merge($gone, $ineligible);
		}

		if (! empty($payload['departments'])) {
			$this->removeMissingCategories($payload['departments']);
		}
		if (! empty($payload['providers'])) {
			$this->removeMissingBrands($payload['providers']);
		}

		if ($gone) {
			$stats['removed'] = $this->softDeleteBySkus(array_values(array_unique($gone)));
		}

		return $stats;
	}

	/**
	 * Da de baja los productos de Eleventa que NO están en la lista completa de códigos.
	 * Se usa tras reenviar todo el catálogo para limpiar lo que ya no existe.
	 *
	 * @param  string[]  $allCodes  Códigos (SKU) de todos los productos que existen en Eleventa.
	 */
	public function sweep(array $allCodes): int
	{
		$allCodes = array_values(array_unique(array_filter(array_map('strval', $allCodes))));
		if (! $allCodes) {
			return 0; // protección: una lista vacía jamás debe borrar el catálogo
		}

		$orphans = DB::table('products')
			->where('meta', 'like', '%eleventa_id%')
			->whereNotIn('sku', $allCodes)
			->whereNull('deleted_at')
			->get(['sku', 'name', 'main_image_url']);

		foreach ($orphans as $p) {
			$this->line("  [orphan] sku={$p->sku} name={$p->name}");
		}

		return $this->softDelete($orphans, fn ($q) => $q->whereNotIn('sku', $allCodes));
	}

	// ─── Categorías ────────────────────────────────────────────────────────

	private function isPublishableDepartment(array $d): bool
	{
		$id = (int) $d['id'];
		$name = trim((string) ($d['nombre'] ?? ''));

		if (in_array($id, self::SKIP_DEPT_IDS, true) || $name === '' || empty($d['activo'])) {
			return false;
		}
		foreach (self::SKIP_DEPT_NAMES as $skip) {
			if (stripos($name, $skip) !== false) {
				return false;
			}
		}

		return true;
	}

	private function syncCategories(array $departments): int
	{
		$existing = DB::table('categories')->whereNotNull('eleventa_id')->pluck('slug', 'eleventa_id')->toArray();
		$usedSlugs = DB::table('categories')->pluck('slug')->flip()->toArray();
		$now = now()->toDateTimeString();

		$synced = 0;
		$insert = [];
		$update = [];

		foreach ($departments as $d) {
			if (! $this->isPublishableDepartment($d)) {
				continue;
			}
			$id = (int) $d['id'];
			$name = trim((string) $d['nombre']);
			$synced++;

			if ($this->dryRun) {
				$this->line("  [cat] id={$id} name={$name}");
				continue;
			}

			$slug = $existing[$id] ?? $this->slug($name, $usedSlugs);
			$usedSlugs[$slug] = true;
			$data = ['name' => $name, 'slug' => $slug, 'is_active' => 1, 'updated_at' => $now];

			if (isset($existing[$id])) {
				$update[] = ['eleventa_id' => $id] + $data;
			} else {
				$insert[] = $data + ['eleventa_id' => $id, 'created_at' => $now];
			}
		}

		foreach (array_chunk($insert, 500) as $chunk) {
			DB::table('categories')->insert($chunk);
		}
		$this->bulkUpdateBy('categories', 'eleventa_id', $update, ['name', 'slug', 'is_active', 'updated_at']);

		return $synced;
	}

	private function removeMissingCategories(array $departments): void
	{
		$valid = [];
		foreach ($departments as $d) {
			if ($this->isPublishableDepartment($d)) {
				$valid[] = (int) $d['id'];
			}
		}
		if (! $valid) {
			return;
		}

		$q = DB::table('categories')->whereNotNull('eleventa_id')->whereNotIn('eleventa_id', $valid);
		$count = $q->count();
		if (! $this->dryRun && $count > 0) {
			$q->delete();
		}
		$this->line("  {$count} categories removed.");
	}

	// ─── Marcas (proveedores) ──────────────────────────────────────────────

	private function syncBrands(array $providers): int
	{
		$existing = DB::table('brands')->whereNotNull('eleventa_id')->pluck('slug', 'eleventa_id')->toArray();
		$usedSlugs = DB::table('brands')->pluck('slug')->flip()->toArray();
		$now = now()->toDateTimeString();

		$synced = 0;
		$insert = [];
		$update = [];

		foreach ($providers as $p) {
			$name = trim((string) ($p['nombre'] ?? ''));
			if ($name === '') {
				continue;
			}
			$id = (int) $p['id'];
			$synced++;

			if ($this->dryRun) {
				$this->line("  [brand] id={$id} name={$name}");
				continue;
			}

			$slug = $existing[$id] ?? $this->slug($name, $usedSlugs);
			$usedSlugs[$slug] = true;
			$data = ['name' => $name, 'slug' => $slug, 'is_active' => 1, 'updated_at' => $now];

			if (isset($existing[$id])) {
				$update[] = ['eleventa_id' => $id] + $data;
			} else {
				$insert[] = $data + ['eleventa_id' => $id, 'created_at' => $now];
			}
		}

		foreach (array_chunk($insert, 500) as $chunk) {
			DB::table('brands')->insert($chunk);
		}
		$this->bulkUpdateBy('brands', 'eleventa_id', $update, ['name', 'slug', 'is_active', 'updated_at']);

		return $synced;
	}

	private function removeMissingBrands(array $providers): void
	{
		$valid = array_map(fn ($p) => (int) $p['id'], $providers);
		if (! $valid) {
			return;
		}

		$q = DB::table('brands')->whereNotNull('eleventa_id')->whereNotIn('eleventa_id', $valid);
		$count = $q->count();
		if (! $this->dryRun && $count > 0) {
			$q->delete();
		}
		$this->line("  {$count} brands removed.");
	}

	// ─── Productos ─────────────────────────────────────────────────────────

	/**
	 * @return array{0:int,1:int,2:int,3:string[],4:int} creados, actualizados, omitidos, SKUs que deben darse de baja y procesados
	 */
	private function syncProducts(array $products): array
	{
		$categoryMap = DB::table('categories')->whereNotNull('eleventa_id')->pluck('id_category', 'eleventa_id');
		$brandMap = DB::table('brands')->whereNotNull('eleventa_id')->pluck('id_brand', 'eleventa_id');
		$existing = DB::table('products')->pluck('sku')->flip()->toArray();
		$usedSlugs = DB::table('products')->pluck('slug')->flip()->toArray();
		$now = now()->toDateTimeString();

		$skipped = 0;
		$synced = 0;
		$insert = [];
		$update = [];
		$ineligible = [];

		foreach ($products as $p) {
			$codigo = trim((string) ($p['codigo'] ?? ''));
			$nombre = trim((string) ($p['descripcion'] ?? ''));

			if ($codigo === '' || $nombre === '') {
				$skipped++;
				continue;
			}

			$deptId = (int) ($p['dept'] ?? 0);
			$categoryId = $categoryMap[$deptId] ?? null;

			// Eliminado en Eleventa, sin departamento, departamento no publicable o sin categoría en el sitio.
			if (! empty($p['eliminado']) || $deptId === 0 || in_array($deptId, self::SKIP_DEPT_IDS, true) || $categoryId === null) {
				$skipped++;
				$ineligible[] = $codigo;
				continue;
			}

			$price = round((float) ($p['pventa'] ?? 0), 2);
			$cost = round((float) ($p['pcosto'] ?? 0), 2);
			$provId = (int) ($p['provid'] ?? 0);
			$brandId = $provId > 0 ? ($brandMap[$provId] ?? null) : null;
			$tracks = ! empty($p['usa_inventario']) && isset($p['existencia']);

			$synced++;

			if ($this->dryRun) {
				$this->line("  [prod] sku={$codigo} name={$nombre} price={$price}");
				continue;
			}

			$row = [
				'name' => $nombre,
				'category_id' => $categoryId,
				'brand_id' => $brandId,
				'cost_price' => $cost ?: null,
				'price' => $price ?: null,
				'stock' => $tracks ? round((float) $p['existencia'], 3) : null,
				'stock_min' => $tracks && isset($p['minimo']) ? round((float) $p['minimo'], 3) : null,
				'tracks_stock' => $tracks ? 1 : 0,
				'stock_synced_at' => $now,
				'is_active' => 1,
				'updated_at' => $now,
				'meta' => json_encode(['eleventa_id' => (int) $p['id']]),
			];

			if (isset($existing[$codigo])) {
				$update[] = ['sku' => $codigo, 'deleted_at' => null] + $row;
			} else {
				$slug = $this->slug($nombre, $usedSlugs);
				$usedSlugs[$slug] = true;
				$existing[$codigo] = true; // evita duplicar si el SKU viene dos veces en el mismo lote
				$insert[] = ['sku' => $codigo, 'slug' => $slug, 'created_at' => $now] + $row;
			}
		}

		if (! $this->dryRun) {
			foreach (array_chunk($insert, 500) as $chunk) {
				DB::table('products')->insert($chunk);
			}
			$fields = ['name', 'category_id', 'brand_id', 'cost_price', 'price', 'stock', 'stock_min', 'tracks_stock', 'stock_synced_at', 'is_active', 'deleted_at', 'updated_at', 'meta'];
			$this->bulkUpdateBy('products', 'sku', $update, $fields);
		}

		$this->line("  {$synced} products synced, {$skipped} skipped.");

		return [count($insert), count($update), $skipped, $ineligible, $synced];
	}

	/**
	 * Da de baja (soft delete) productos de Eleventa por SKU.
	 *
	 * @param  string[]  $skus
	 */
	private function softDeleteBySkus(array $skus): int
	{
		$total = 0;
		foreach (array_chunk($skus, 1000) as $chunk) {
			$rows = DB::table('products')
				->where('meta', 'like', '%eleventa_id%')
				->whereIn('sku', $chunk)
				->whereNull('deleted_at')
				->get(['sku', 'name', 'main_image_url']);

			foreach ($rows as $p) {
				$this->line("  [removed] sku={$p->sku} name={$p->name}");
			}

			$total += $this->softDelete($rows, fn ($q) => $q->whereIn('sku', $chunk));
		}

		return $total;
	}

	/**
	 * @param  \Illuminate\Support\Collection  $rows  Productos a dar de baja (sku, main_image_url).
	 * @param  callable  $scope  Aplica el mismo filtro de SKU al query de actualización.
	 */
	private function softDelete($rows, callable $scope): int
	{
		$count = $rows->count();
		if ($this->dryRun || $count === 0) {
			return $count;
		}

		foreach ($rows as $p) {
			if (! empty($p->main_image_url)) {
				Storage::disk('public')->delete($p->main_image_url);
				Thumbnail::delete($p->main_image_url);
			}
		}

		$q = DB::table('products')->where('meta', 'like', '%eleventa_id%')->whereNull('deleted_at');
		$scope($q);
		$q->update(['deleted_at' => now(), 'is_active' => 0]);

		return $count;
	}

	// ─── Utilidades ────────────────────────────────────────────────────────

	private function slug(string $name, array &$used): string
	{
		$base = Str::slug($name) ?: 'item';
		$slug = $base;
		for ($i = 1; isset($used[$slug]); $i++) {
			$slug = "{$base}-{$i}";
		}

		return $slug;
	}

	private function line(string $text): void
	{
		if ($this->log) {
			($this->log)($text);
		}
	}

	/**
	 * UPDATE en lote por columna clave con un solo query (PostgreSQL).
	 */
	private function bulkUpdateBy(string $table, string $keyCol, array $rows, array $fields): void
	{
		foreach (array_chunk($rows, 500) as $chunk) {
			$bindings = [];
			$cases = [];

			foreach ($fields as $field) {
				$parts = [];
				foreach ($chunk as $row) {
					$parts[] = 'WHEN ? THEN ?';
					$bindings[] = $row[$keyCol];
					$bindings[] = $row[$field];
				}
				$cast = self::PG_CASTS[$field] ?? '';
				$cases[] = "\"{$field}\" = (CASE \"{$keyCol}\" " . implode(' ', $parts) . " END){$cast}";
			}

			$keys = array_column($chunk, $keyCol);
			$bindings = array_merge($bindings, $keys);
			$placeholders = implode(',', array_fill(0, count($keys), '?'));

			DB::statement("UPDATE \"{$table}\" SET " . implode(', ', $cases) . " WHERE \"{$keyCol}\" IN ({$placeholders})", $bindings);
		}
	}
}
