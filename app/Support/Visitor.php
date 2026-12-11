<?php

namespace App\Support;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

/**
 * Datos anónimos de una visita: ¿es un bot?, dispositivo, origen y si es la primera vez del día.
 * No se guarda IP ni nada personal: solo contadores.
 */
class Visitor
{
	public const BOT_PATTERN = '/bot|crawl|spider|slurp|facebookexternalhit|preview|headless|lighthouse|pingdom|uptime|curl|wget|python|java\/|go-http|monitor|scrapy|httpclient/i';

	public static function isBot(Request $request): bool
	{
		$ua = (string) $request->userAgent();

		return $ua === '' || preg_match(self::BOT_PATTERN, $ua) === 1;
	}

	public static function device(Request $request): string
	{
		$ua = (string) $request->userAgent();

		return match (true) {
			(bool) preg_match('/ipad|tablet|kindle|silk/i', $ua) => 'tablet',
			(bool) preg_match('/mobi|android|iphone|ipod/i', $ua) => 'mobile',
			default => 'desktop',
		};
	}

	/**
	 * Origen de la visita. Devuelve null si el clic viene de una página del propio sitio
	 * (navegación interna), para contar solo las entradas.
	 */
	public static function source(Request $request): ?string
	{
		$utm = strtolower((string) $request->query('utm_source', ''));
		if ($utm !== '') {
			return self::normalizeSource($utm);
		}

		$referer = (string) $request->headers->get('referer', '');
		if ($referer === '') {
			return 'directo';
		}

		$host = strtolower((string) parse_url($referer, PHP_URL_HOST));
		if ($host === '' || $host === strtolower($request->getHost())) {
			return $host === '' ? 'directo' : null;
		}

		return self::normalizeSource($host);
	}

	private static function normalizeSource(string $raw): string
	{
		return match (true) {
			(bool) preg_match('/google|bing|duckduckgo|yahoo|ecosia|brave/', $raw) => 'buscador',
			(bool) preg_match('/facebook|fb\.|fb$|messenger/', $raw) => 'facebook',
			(bool) preg_match('/instagram/', $raw) => 'instagram',
			(bool) preg_match('/whatsapp|wa\.me/', $raw) => 'whatsapp',
			(bool) preg_match('/tiktok/', $raw) => 'tiktok',
			(bool) preg_match('/(^|\.)t\.co$|twitter|x\.com/', $raw) => 'x',
			(bool) preg_match('/youtube|youtu\.be/', $raw) => 'youtube',
			(bool) preg_match('/^[a-z0-9_-]{1,30}$/', $raw) => $raw,   // utm_source simple (ej. "newsletter")
			default => 'otros sitios',
		};
	}

	/**
	 * true la primera vez que se ve este visitante en el día. Usa un hash que no se puede
	 * revertir (IP + navegador + día + clave de la app) y caduca a medianoche.
	 */
	public static function isFirstVisitToday(Request $request): bool
	{
		$hash = hash('sha256', $request->ip() . '|' . $request->userAgent() . '|' . now()->toDateString() . '|' . config('app.key'));

		return Cache::add('visitor:' . $hash, 1, now()->endOfDay());
	}
}
