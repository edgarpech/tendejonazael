<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use App\Models\Brand;
use App\Models\User;
use App\Models\Article;
use App\Models\PageView;

/**
 * Controlador del panel de administración.
 *
 * Muestra estadísticas generales y productos recientes.
 */
class DashboardController extends Controller
{
    /**
     * Muestra el dashboard con estadísticas de productos, categorías, marcas y usuarios.
     *
     * @return \Illuminate\View\View
     */
    public function index(Request $request)
    {
        $stats = [
            'products' => Product::count(),
            'active_products' => Product::where('is_active', 1)->count(),
            'categories' => Category::count(),
            'brands' => Brand::count(),
            'users' => User::count(),
            'articles' => Article::count(),
            'published_articles' => Article::where('is_published', true)->count(),
        ];

        $recent_products = Product::with(['category', 'brand'])
            ->latest()
            ->take(5)
            ->get();

        // Visitas: año elegido para la gráfica mensual (por defecto el actual).
        $yearly = PageView::yearlyTotals();
        $year = (int) $request->query('year', now()->year);
        $years = array_unique(array_merge(array_keys($yearly), [now()->year]));
        rsort($years);
        if (! in_array($year, $years, true)) {
            $year = now()->year;
        }

        $visits = [
            'today' => PageView::totalBetween(now()->toDateString(), now()->toDateString()),
            'month' => PageView::totalBetween(now()->startOfMonth()->toDateString(), now()->toDateString()),
            'year' => PageView::totalBetween(now()->startOfYear()->toDateString(), now()->toDateString()),
            'total' => array_sum($yearly),
            'selected_year' => $year,
            'years' => $years,
            'monthly' => PageView::monthlyTotals($year),
            'yearly' => $yearly,
        ];

        $topArticles = Article::query()
            ->select('articles.id_article', 'articles.title', 'articles.slug')
            ->selectSub(
                PageView::query()->selectRaw('COALESCE(SUM(views), 0)')->whereColumn('article_id', 'articles.id_article'),
                'views_total'
            )
            ->orderByDesc('views_total')
            ->take(5)
            ->get()
            ->filter(fn ($a) => $a->views_total > 0);

        return view('dashboard', compact('stats', 'recent_products', 'visits', 'topArticles'));
    }
}