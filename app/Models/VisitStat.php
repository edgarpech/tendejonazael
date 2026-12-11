<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Contadores diarios por dimensión (ver migración visit_stats).
 */
class VisitStat extends Model
{
	public $timestamps = false;

	protected $fillable = ['visited_on', 'dimension', 'value', 'total'];

	protected $casts = ['visited_on' => 'date'];

	/**
	 * Suma 1 (o $by) al contador de hoy para la dimensión y el valor.
	 */
	public static function hit(string $dimension, string $value, int $by = 1): void
	{
		$key = ['visited_on' => now()->toDateString(), 'dimension' => $dimension, 'value' => mb_substr($value, 0, 120)];

		if (static::where($key)->increment('total', $by) === 0) {
			static::insertOrIgnore($key + ['total' => 0]);
			static::where($key)->increment('total', $by);
		}
	}
}
