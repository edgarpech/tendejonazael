<?php

namespace App\Models\Concerns;

/**
 * Versión en inglés de campos de texto (columna "{campo}_en").
 *
 * El modelo declara los campos en $translatable. Si el español cambia y no se editó el
 * inglés a la vez, el inglés se borra para que `php artisan content:translate` lo regenere.
 * Cuando no hay inglés, se muestra el español.
 */
trait HasEnglishVersion
{
	public static function bootHasEnglishVersion(): void
	{
		static::updating(function ($model) {
			foreach ($model->translatable as $field) {
				if ($model->isDirty($field) && ! $model->isDirty($field . '_en')) {
					$model->setAttribute($field . '_en', null);
				}
			}
		});
	}

	public static function wantsEnglish(): bool
	{
		return request()->cookie('lang') === 'en';
	}

	public function tr(string $field): string
	{
		$english = self::wantsEnglish() ? $this->getAttribute($field . '_en') : null;

		return filled($english) ? $english : (string) $this->getAttribute($field);
	}
}
