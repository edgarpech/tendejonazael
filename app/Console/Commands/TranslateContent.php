<?php

namespace App\Console\Commands;

use App\Models\Article;
use App\Models\Category;
use App\Models\Product;
use App\Models\Review;
use App\Services\ContentTranslator;
use Illuminate\Console\Command;
use Throwable;

/**
 * Llena las columnas "*_en" (inglés) del contenido que viene de la base de datos.
 *
 * Solo traduce lo que no tiene inglés todavía, así que se puede correr las veces que se quiera
 * (está programado cada 15 minutos). Si el español de un registro cambia, su inglés se borra
 * y la siguiente corrida lo vuelve a traducir.
 */
class TranslateContent extends Command
{
	protected $signature = 'content:translate
		{--only= : Solo un tipo: products, categories, reviews o articles}
		{--limit=0 : Máximo de registros por tipo en esta corrida (0 = todos)}
		{--dry-run : Solo cuenta lo pendiente, sin llamar a la API}';

	protected $description = 'Traduce al inglés productos, categorías, reseñas y artículos que aún no tengan versión en inglés';

	/** Texto máximo por llamada a la API (caracteres) y registros por llamada. */
	private const BATCH_CHARS = 8000;
	private const BATCH_ITEMS = 60;

	public function handle(): int
	{
		$targets = [
			'categories' => [Category::class, ['name']],
			'products' => [Product::class, ['name', 'description']],
			'reviews' => [Review::class, ['comment']],
			'articles' => [Article::class, ['title', 'excerpt', 'content']],
		];

		if ($only = $this->option('only')) {
			if (! isset($targets[$only])) {
				$this->error('Tipo no válido: ' . $only);

				return self::INVALID;
			}
			$targets = [$only => $targets[$only]];
		}

		$translator = ContentTranslator::fromConfig();
		$this->line('Proveedor: ' . $translator->label());
		$limit = (int) $this->option('limit');
		$failed = false;

		foreach ($targets as $label => [$class, $fields]) {
			foreach ($fields as $field) {
				$column = $field . '_en';
				$query = $class::query()->whereNotNull($field)->where($field, '!=', '')->whereNull($column);
				$pending = (clone $query)->count();
				$this->line(sprintf('%-10s %-12s pendientes: %d', $label, $field, $pending));

				if ($pending === 0 || $this->option('dry-run')) {
					continue;
				}

				$done = 0;
				$batch = [];
				$chars = 0;
				$rows = $query->when($limit > 0, fn ($q) => $q->limit($limit))->get();

				$flush = function () use (&$batch, &$chars, &$done, &$failed, $translator, $field, $column) {
					if ($batch === []) {
						return;
					}
					try {
						$items = array_map(fn ($m) => $m->{$field}, $batch);
						foreach ($translator->translate($items) as $key => $english) {
							// saveQuietly: no dispara el hook que borra el inglés al cambiar el español.
							$batch[$key]->forceFill([$column => $english])->saveQuietly();
							$done++;
						}
					} catch (Throwable $e) {
						$failed = true;
						$this->error('  Lote omitido: ' . $e->getMessage());
					}
					$batch = [];
					$chars = 0;
				};

				foreach ($rows as $row) {
					$length = mb_strlen((string) $row->{$field});
					if ($batch !== [] && ($chars + $length > self::BATCH_CHARS || count($batch) >= self::BATCH_ITEMS)) {
						$flush();
					}
					$batch[(string) $row->getKey()] = $row;
					$chars += $length;
				}
				$flush();

				$this->info(sprintf('  traducidos: %d de %d', $done, $rows->count()));
			}
		}

		return $failed ? self::FAILURE : self::SUCCESS;
	}
}
