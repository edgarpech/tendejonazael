<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Bitácora de lo que manda la PC del punto de venta (ver migración eleventa_sync_runs).
 */
class EleventaSyncRun extends Model
{
	public $timestamps = false;

	protected $guarded = [];

	protected $casts = [
		'received_at' => 'datetime',
		'ok' => 'boolean',
	];

	/** Última vez que llegó algo bueno del punto de venta (incluye los latidos sin cambios). */
	public static function lastOk(): ?self
	{
		// Por id (orden de llegada) y no por fecha: un cambio de zona horaria deja registros viejos "en el futuro".
		return static::where('ok', true)->latest('id')->first();
	}
}
