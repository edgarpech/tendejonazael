<?php

namespace App\Http\Middleware;

use App\Models\Article;
use App\Models\PageView;
use App\Models\VisitStat;
use App\Support\Visitor;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Cuenta las visitas reales a las páginas públicas.
 *
 * No cuenta: bots/rastreadores, usuarios con sesión (el equipo del panel),
 * peticiones que no sean GET, prefetch, ni respuestas que no sean 200.
 * Un fallo al contar nunca debe romper la página.
 */
class TrackPageView
{
	public function handle(Request $request, Closure $next): Response
	{
		$response = $next($request);

		try {
			if ($this->shouldCount($request, $response)) {
				$this->record($request);
			}
		} catch (\Throwable $e) {
			report($e);
		}

		return $response;
	}

	private function shouldCount(Request $request, Response $response): bool
	{
		if (! $request->isMethod('GET') || $response->getStatusCode() !== 200) {
			return false;
		}
		if ($request->user() || $request->ajax()) {
			return false;
		}
		if (in_array(strtolower((string) $request->header('Purpose')), ['prefetch', 'prerender'], true)
			|| $request->header('Sec-Purpose') || $request->header('X-Moz') === 'prefetch') {
			return false;
		}

		return ! Visitor::isBot($request);
	}

	private function record(Request $request): void
	{
		$route = $request->route()?->getName();

		if ($route === 'blog.show') {
			$article = Article::where('slug', $request->route('slug'))->first(['id_article']);
			if (! $article) {
				return;
			}
			PageView::hit('article:' . $article->id_article, $article->id_article);
		} elseif (in_array($route, ['home', 'products', 'blog', 'about', 'faq', 'privacy'], true)) {
			PageView::hit($route);
		} else {
			return;
		}

		$this->recordDetails($request);
	}

	/**
	 * Detalles anónimos de la visita: dispositivo, hora, origen, país y visitante único del día.
	 */
	private function recordDetails(Request $request): void
	{
		VisitStat::hit('device', Visitor::device($request));
		VisitStat::hit('hour', now()->format('H'));

		if ($source = Visitor::source($request)) {
			VisitStat::hit('source', $source);
		}

		// Cloudflare (si se usa) manda el país; si no, simplemente no se registra.
		$country = strtoupper((string) $request->header('CF-IPCountry', ''));
		if (preg_match('/^[A-Z]{2}$/', $country) && $country !== 'XX') {
			VisitStat::hit('country', $country);
		}

		if (Visitor::isFirstVisitToday($request)) {
			VisitStat::hit('visitors', 'unicos');
		}
	}
}
