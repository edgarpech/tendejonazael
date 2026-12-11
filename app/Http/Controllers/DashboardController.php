<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use App\Models\Brand;
use App\Models\User;
use App\Models\Article;
use App\Models\PageView;
use App\Models\EleventaSyncRun;
use App\Support\VisitReport;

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

        // Punto de venta: última vez que llegó algo y resumen de existencias.
        $low = (float) config('inventory.low_stock_threshold');
        $tracked = Product::where('is_active', 1)->where('tracks_stock', 1)->whereNotNull('stock');
        $inventory = [
            'last' => EleventaSyncRun::lastOk(),
            'stale_minutes' => (int) config('inventory.sync_stale_minutes'),
            'tracked' => (clone $tracked)->count(),
            'out' => (clone $tracked)->where('stock', '<=', 0)->count(),
            'low' => (clone $tracked)->where('stock', '>', 0)
                ->whereRaw('stock <= GREATEST(COALESCE(stock_min, 0), ?)', [$low])->count(),
        ];

        // Estadísticas del periodo elegido (7, 30 o 90 días) con comparación contra el periodo anterior.
        $range = (int) $request->query('range', 30);
        $range = in_array($range, [7, 30, 90], true) ? $range : 30;
        $reportBuilder = new VisitReport($range);
        $report = $reportBuilder->toArray() + [
            'daily_prev' => $reportBuilder->daily(previous: true),
            'hours' => $reportBuilder->hours(),
        ];

        return view('dashboard', compact('stats', 'recent_products', 'visits', 'report', 'range', 'inventory'));
    }
}