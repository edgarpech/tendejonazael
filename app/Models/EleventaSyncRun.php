<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EleventaSyncRun extends Model
{
	public $timestamps = false;

	protected $guarded = [];

	protected $casts = [
		'received_at' => 'datetime',
		'ok' => 'boolean',
	];

	public static function lastOk(): ?self
	{
		// Por id (orden de llegada) y no por fecha: un cambio de zona horaria deja registros viejos "en el futuro".
		return static::where('ok', true)->latest('id')->first();
	}
}
