<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Article;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ArticleApiController extends Controller
{
	/** Categorías válidas (las mismas del formulario del panel). */
	public const CATEGORIES = ['guias', 'recomendaciones', 'chabihau', 'comunidad', 'gastronomia', 'turismo', 'cultura', 'naturaleza', 'consejos', 'historia', 'general'];

	/**
	 * Lista artículos (para que la automatización no repita temas).
	 */
	public function index(Request $request): JsonResponse
	{
		$status = $request->query('status', 'all');
		$limit = min(max((int) $request->query('limit', 100), 1), 300);

		$query = Article::query()->orderByDesc('created_at');
		if ($status === 'draft') {
			$query->where('is_published', false);
		} elseif ($status === 'published') {
			$query->published();
		}

		$items = $query->limit($limit)->get(['id_article', 'title', 'slug', 'category', 'is_published', 'published_at', 'created_at'])
			->map(fn ($a) => [
				'id' => $a->id_article,
				'title' => $a->title,
				'slug' => $a->slug,
				'category' => $a->category,
				'status' => $a->isVisible() ? 'published' : ($a->is_published ? 'scheduled' : 'draft'),
				'published_at' => $a->published_at?->toIso8601String(),
			]);

		return response()->json(['categories' => self::CATEGORIES, 'data' => $items]);
	}

	/**
	 * Crea un artículo siempre como BORRADOR (no publicado). Una persona lo revisa y publica desde el panel.
	 * El contenido HTML se limpia con el mismo purificador del panel; la traducción al inglés
	 * la genera después `content:translate`.
	 */
	public function store(Request $request): JsonResponse
	{
		$data = $request->validate([
			'title' => 'required|string|max:255',
			'excerpt' => 'required|string|max:300',
			'content' => 'required|string|min:200',
			'category' => 'required|string|in:' . implode(',', self::CATEGORIES),
			'slug' => 'nullable|string|max:200',
		]);

		$base = Str::slug($data['slug'] ?? '') ?: Str::slug($data['title']);
		$slug = $base;
		for ($i = 2; Article::where('slug', $slug)->exists(); $i++) {
			$slug = $base . '-' . $i;
		}

		$article = Article::create([
			'title' => $data['title'],
			'slug' => $slug,
			'excerpt' => $data['excerpt'],
			'content' => clean($data['content']),
			'category' => $data['category'],
			'is_published' => false,
			'published_at' => null,
		]);

		return response()->json([
			'id' => $article->id_article,
			'slug' => $article->slug,
			'status' => 'draft',
			'edit_url' => route('admin.articles.edit', $article),
		], 201);
	}
}
