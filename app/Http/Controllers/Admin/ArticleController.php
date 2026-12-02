<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Traits\OptimizesImages;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ArticleController extends Controller
{
    use OptimizesImages;

    public function index(Request $request)
    {
        $articles = Article::query()
            ->select('articles.*')
            ->selectSub(
                \App\Models\PageView::query()->selectRaw('COALESCE(SUM(views), 0)')->whereColumn('article_id', 'articles.id_article'),
                'views_total'
            )
            ->orderByDesc('created_at')
            ->get();

        if ($request->ajax()) {
            return response()->json($articles);
        }

        return view('admin.articles.index', compact('articles'));
    }

    public function create()
    {
        return view('admin.articles.form');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|alpha_dash|unique:articles,slug',
            'excerpt' => 'required|string|max:300',
            'title_en' => 'nullable|string|max:255',
            'excerpt_en' => 'nullable|string|max:300',
            'content_en' => 'nullable|string',
            'content' => 'required|string',
            'image' => 'nullable|image|max:10240',
            'category' => 'required|string|max:50',
            'is_published' => 'boolean',
            'published_at' => 'nullable|date',
        ]);

        $validated['slug'] = ! empty($validated['slug'])
            ? Str::slug($validated['slug'])
            : Str::slug($validated['title']);
        $validated['is_published'] = $request->boolean('is_published');
        $validated['published_at'] = $validated['is_published'] ? ($request->input('published_at') ?? now()) : null;
        $validated['content'] = clean($validated['content']);
        if (! empty($validated['content_en'])) {
            $validated['content_en'] = clean($validated['content_en']);
        }

        if ($request->hasFile('image')) {
            $validated['image'] = 'storage/' . $this->storeOptimizedImage($request->file('image'), 'articles', 1200, 630, 85);
        }

        Article::create($validated);

        return redirect()->route('admin.articles.index')->with('success', 'Artículo creado exitosamente');
    }

    public function edit(Article $article)
    {
        return view('admin.articles.form', compact('article'));
    }

    public function update(Request $request, Article $article)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|alpha_dash|unique:articles,slug,' . $article->id_article . ',id_article',
            'excerpt' => 'required|string|max:300',
            'title_en' => 'nullable|string|max:255',
            'excerpt_en' => 'nullable|string|max:300',
            'content_en' => 'nullable|string',
            'content' => 'required|string',
            'image' => 'nullable|image|max:10240',
            'category' => 'required|string|max:50',
            'is_published' => 'boolean',
            'published_at' => 'nullable|date',
        ]);

        // El slug NO se regenera desde el título automáticamente: eso rompería URLs
        // ya indexadas en Google. Solo se cambia si el admin lo modifica explícitamente.
        if (! empty($validated['slug'])) {
            $validated['slug'] = Str::slug($validated['slug']);
        } else {
            unset($validated['slug']);
        }
        $validated['is_published'] = $request->boolean('is_published');
        $validated['content'] = clean($validated['content']);
        if (! empty($validated['content_en'])) {
            $validated['content_en'] = clean($validated['content_en']);
        }

        if ($validated['is_published']) {
            $validated['published_at'] = $request->input('published_at') ?? $article->published_at ?? now();
        } else {
            $validated['published_at'] = null;
        }

        if ($request->hasFile('image')) {
            if ($article->image && str_starts_with($article->image, 'storage/')) {
                Storage::disk('public')->delete(str_replace('storage/', '', $article->image));
            }
            $validated['image'] = 'storage/' . $this->storeOptimizedImage($request->file('image'), 'articles', 1200, 630, 85);
        }

        $article->update($validated);

        return redirect()->route('admin.articles.index')->with('success', 'Artículo actualizado exitosamente');
    }

    public function destroy(Article $article)
    {
        if ($article->image && str_starts_with($article->image, 'storage/')) {
            Storage::disk('public')->delete(str_replace('storage/', '', $article->image));
        }

        $article->delete();

        if (request()->ajax()) {
            return response()->json(['success' => true, 'message' => 'Artículo eliminado exitosamente']);
        }

        return redirect()->route('admin.articles.index')->with('success', 'Artículo eliminado exitosamente');
    }

    public function destroyImage(Article $article)
    {
        if ($article->image && str_starts_with($article->image, 'storage/')) {
            Storage::disk('public')->delete(str_replace('storage/', '', $article->image));
        }

        $article->update(['image' => null]);

        return response()->json(['success' => true, 'message' => 'Imagen eliminada exitosamente']);
    }
}
