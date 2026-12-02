<?php

namespace App\Models;

use App\Models\Concerns\HasEnglishVersion;
use Illuminate\Database\Eloquent\Model;

/**
 * Modelo de artículos del blog.
 *
 * Representa los artículos informativos publicados en el sitio.
 */
class Article extends Model
{
	use HasEnglishVersion;

	/** Campos con versión en inglés (columna {campo}_en). */
	protected array $translatable = ['title', 'excerpt', 'content'];

	protected $primaryKey = 'id_article';

	protected $fillable = [
		'title',
		'title_en',
		'slug',
		'excerpt',
		'excerpt_en',
		'content',
		'content_en',
		'image',
		'category',
		'is_published',
		'published_at',
	];

	protected $casts = [
		'is_published' => 'boolean',
		'published_at' => 'datetime',
	];

	/**
	 * Scope para artículos publicados.
	 */
	public function scopePublished($query)
	{
		return $query->where('is_published', true)->whereNotNull('published_at')->where('published_at', '<=', now());
	}

	/**
	 * Indica si el artículo ya se ve en el blog (mismas reglas que scopePublished).
	 */
	public function isVisible(): bool
	{
		return $this->is_published && $this->published_at !== null && $this->published_at->lte(now());
	}

	/**
	 * Hook: cuando el slug cambia, guarda el slug anterior como redirect 301
	 * para no romper URLs ya indexadas en buscadores.
	 */
	protected static function booted(): void
	{
		static::updating(function (Article $article) {
			if ($article->isDirty('slug')) {
				$oldSlug = $article->getOriginal('slug');
				if ($oldSlug && $oldSlug !== $article->slug) {
					ArticleRedirect::updateOrCreate(
						['old_slug' => $oldSlug],
						['article_id' => $article->id_article]
					);
					// Si el nuevo slug existía como redirect, eliminarlo para evitar bucles.
					ArticleRedirect::where('old_slug', $article->slug)->delete();
				}
			}
		});
	}
}
