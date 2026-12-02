<?php

namespace App\Http\Middleware;

use App\Models\Article;
use App\Models\PageView;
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
	private const BOT_PATTERN = '/bot|crawl|spider|slurp|facebookexternalhit|preview|headless|lighthouse|pingdom|uptime|curl|wget|python|java\/|go-http|monitor|scrapy|httpclient/i';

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

		$ua = (string) $request->userAgent();

		return $ua !== '' && ! preg_match(self::BOT_PATTERN, $ua);
	}

	private function record(Request $request): void
	{
		$route = $request->route()?->getName();

		if ($route === 'blog.show') {
			$article = Article::where('slug', $request->route('slug'))->first(['id_article']);
			if ($article) {
				PageView::hit('article:' . $article->id_article, $article->id_article);
			}

			return;
		}

		if (in_array($route, ['home', 'products', 'blog', 'about', 'faq', 'privacy'], true)) {
			PageView::hit($route);
		}
	}
}
