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

	/**
	 * Indica si la persona eligió inglés (cookie "lang", la escribe el selector de idioma del sitio).
	 */
	public static function wantsEnglish(): bool
	{
		return request()->cookie('lang') === 'en';
	}

	/**
	 * Devuelve el campo en el idioma elegido; si no hay versión en inglés, el español.
	 */
	public function tr(string $field): string
	{
		$english = self::wantsEnglish() ? $this->getAttribute($field . '_en') : null;

		return filled($english) ? $english : (string) $this->getAttribute($field);
	}
}
