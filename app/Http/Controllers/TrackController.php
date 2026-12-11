<?php

namespace App\Http\Controllers;

use App\Models\VisitStat;
use App\Support\Visitor;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

/**
 * Recibe eventos anónimos del navegador (búsquedas, clics en WhatsApp, producto visto...).
 * Solo cuenta visitas reales: ignora bots y al equipo con sesión iniciada.
 */
class TrackController extends Controller
{
	private const EVENTS = ['whatsapp', 'whatsapp_producto', 'mapa', 'telefono', 'facebook', 'instagram'];

	public function __invoke(Request $request): Response
	{
		if ($request->user() || Visitor::isBot($request)) {
			return response()->noContent();
		}

		$type = (string) $request->input('t');
		$value = trim((string) $request->input('v'));

		try {
			match ($type) {
				'search' => $this->search($value),
				'event' => in_array($value, self::EVENTS, true) ? VisitStat::hit('event', $value) : null,
				'product' => $value !== '' ? VisitStat::hit('product', mb_substr($value, 0, 120)) : null,
				default => null,
			};
		} catch (\Throwable $e) {
			report($e);
		}

		return response()->noContent();
	}

	private function search(string $term): void
	{
		$term = mb_strtolower(preg_replace('/\s+/', ' ', $term));

		if (mb_strlen($term) >= 2 && mb_strlen($term) <= 60) {
			VisitStat::hit('search', $term);
		}
	}
}
