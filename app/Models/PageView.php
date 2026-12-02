<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

/**
 * Contador diario de visitas por página (ver migración page_views).
 */
class PageView extends Model
{
	public $timestamps = false;

	protected $fillable = ['visited_on', 'page', 'article_id', 'views'];

	protected $casts = ['visited_on' => 'date'];

	/**
	 * Suma una visita a la página en el día de hoy.
	 */
	public static function hit(string $page, ?int $articleId = null): void
	{
		$key = ['visited_on' => now()->toDateString(), 'page' => $page];

		// Incremento atómico; si la fila del día aún no existe, se crea y se reintenta
		// (insertOrIgnore evita el error si dos visitas la crean a la vez).
		if (static::where($key)->increment('views') === 0) {
			static::insertOrIgnore($key + ['article_id' => $articleId, 'views' => 0]);
			static::where($key)->increment('views');
		}
	}

	/**
	 * Visitas por mes de un año (arreglo de 12 posiciones, enero = índice 1).
	 */
	public static function monthlyTotals(int $year): array
	{
		$rows = static::query()
			->whereBetween('visited_on', ["$year-01-01", "$year-12-31"])
			->get(['visited_on', 'views'])
			->groupBy(fn ($r) => (int) $r->visited_on->format('n'))
			->map(fn ($g) => (int) $g->sum('views'));

		$out = [];
		for ($m = 1; $m <= 12; $m++) {
			$out[$m] = (int) ($rows[$m] ?? 0);
		}

		return $out;
	}

	/**
	 * Visitas por año: [año => total].
	 */
	public static function yearlyTotals(): array
	{
		return static::query()
			->get(['visited_on', 'views'])
			->groupBy(fn ($r) => (int) $r->visited_on->format('Y'))
			->map(fn ($g) => (int) $g->sum('views'))
			->sortKeys()
			->all();
	}

	public static function totalBetween(string $from, string $to): int
	{
		return (int) static::whereBetween('visited_on', [$from, $to])->sum('views');
	}
}
