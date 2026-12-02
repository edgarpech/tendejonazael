<?php

namespace Database\Seeders;

use App\Models\Article;
use Illuminate\Database\Seeder;

/**
 * Carga la versión en inglés de los artículos del blog (database/seeders/articles_en/{slug}.php).
 * No pisa lo que ya esté capturado desde el panel: solo llena campos vacíos.
 *
 * Uso: php artisan db:seed --class=ArticlesEnglishSeeder
 */
class ArticlesEnglishSeeder extends Seeder
{
	public function run(): void
	{
		foreach (glob(__DIR__ . '/articles_en/*.php') as $file) {
			$slug = basename($file, '.php');
			$article = Article::where('slug', $slug)->first();

			if (! $article) {
				$this->command?->warn("Sin artículo para el slug: {$slug}");
				continue;
			}

			$data = require $file;

			foreach (['title', 'excerpt', 'content'] as $field) {
				if (blank($article->{$field . '_en'})) {
					$article->{$field . '_en'} = $data[$field];
				}
			}
			$article->save();
		}
	}
}
