<?php

namespace App\Support;

use App\Models\Article;
use App\Models\PageView;
use App\Models\VisitStat;
use Carbon\CarbonImmutable;

/**
 * Arma los datos de estadísticas de visitas para el dashboard y para la API (n8n).
 * Un periodo son los últimos $days días, contando hoy; se compara con el periodo anterior de igual tamaño.
 */
class VisitReport
{
	public const PAGE_LABELS = [
		'home' => 'Inicio',
		'products' => 'Productos',
		'blog' => 'Blog (lista)',
		'about' => 'Sobre nosotros',
		'faq' => 'Preguntas frecuentes',
		'privacy' => 'Aviso de privacidad',
	];

	public const EVENT_LABELS = [
		'whatsapp' => 'Clics en WhatsApp',
		'whatsapp_producto' => 'WhatsApp: ¿hay este producto?',
		'mapa' => 'Clics en el mapa',
		'telefono' => 'Clics en teléfono',
		'facebook' => 'Clics a Facebook',
		'instagram' => 'Clics a Instagram',
	];

	private CarbonImmutable $from;
	private CarbonImmutable $to;
	private CarbonImmutable $prevFrom;
	private CarbonImmutable $prevTo;

	public function __construct(public readonly int $days = 30)
	{
		$this->to = CarbonImmutable::today();
		$this->from = $this->to->subDays($days - 1);
		$this->prevTo = $this->from->subDay();
		$this->prevFrom = $this->prevTo->subDays($days - 1);
	}

	/** Totales y comparación con el periodo anterior. */
	public function summary(): array
	{
		$visits = PageView::totalBetween($this->d($this->from), $this->d($this->to));
		$prev = PageView::totalBetween($this->d($this->prevFrom), $this->d($this->prevTo));
		$uniques = $this->statTotal('visitors', $this->from, $this->to);
		$prevUniques = $this->statTotal('visitors', $this->prevFrom, $this->prevTo);

		$series = $this->daily();
		$bestDate = $bestViews = null;
		foreach ($series as $date => $v) {
			if ($bestViews === null || $v > $bestViews) {
				[$bestDate, $bestViews] = [$date, $v];
			}
		}

		return [
			'days' => $this->days,
			'from' => $this->d($this->from),
			'to' => $this->d($this->to),
			'visits' => $visits,
			'visits_prev' => $prev,
			'visits_change_pct' => $this->pct($visits, $prev),
			'uniques' => $uniques,
			'uniques_prev' => $prevUniques,
			'uniques_change_pct' => $this->pct($uniques, $prevUniques),
			'avg_per_day' => round($visits / $this->days, 1),
			'best_day' => $bestViews ? ['date' => $bestDate, 'visits' => $bestViews] : null,
			'today' => PageView::totalBetween($this->d($this->to), $this->d($this->to)),
		];
	}

	/** Visitas por día del periodo: ['2026-12-01' => 12, ...] (días sin visitas = 0). */
	public function daily(bool $previous = false): array
	{
		[$from, $to] = $previous ? [$this->prevFrom, $this->prevTo] : [$this->from, $this->to];

		$rows = PageView::query()
			->whereBetween('visited_on', [$this->d($from), $this->d($to)])
			->selectRaw('visited_on, SUM(views) as v')
			->groupBy('visited_on')
			->pluck('v', 'visited_on')
			->mapWithKeys(fn ($v, $k) => [substr((string) $k, 0, 10) => (int) $v]);

		$out = [];
		for ($d = $from; $d->lte($to); $d = $d->addDay()) {
			$out[$this->d($d)] = (int) ($rows[$this->d($d)] ?? 0);
		}

		return $out;
	}

	/** Páginas más vistas del periodo, con etiqueta legible y enlace cuando es un artículo. */
	public function topPages(int $limit = 8): array
	{
		$rows = PageView::query()
			->whereBetween('visited_on', [$this->d($this->from), $this->d($this->to)])
			->selectRaw('page, article_id, SUM(views) as v')
			->groupBy('page', 'article_id')
			->orderByDesc('v')
			->limit($limit)
			->get();

		$titles = Article::whereIn('id_article', $rows->pluck('article_id')->filter())->pluck('title', 'id_article');

		return $rows->map(fn ($r) => [
			'page' => $r->page,
			'label' => $r->article_id ? ($titles[$r->article_id] ?? 'Artículo #' . $r->article_id) : (self::PAGE_LABELS[$r->page] ?? $r->page),
			'is_article' => (bool) $r->article_id,
			'views' => (int) $r->v,
		])->all();
	}

	/** Artículos más vistos del periodo. */
	public function topArticles(int $limit = 5): array
	{
		$articles = array_filter($this->topPages(60), fn ($p) => $p['is_article']);

		return array_slice(array_values($articles), 0, $limit);
	}

	/** ['buscador' => 40, 'directo' => 20, ...] ordenado de mayor a menor. */
	public function breakdown(string $dimension, int $limit = 8): array
	{
		return VisitStat::query()
			->where('dimension', $dimension)
			->whereBetween('visited_on', [$this->d($this->from), $this->d($this->to)])
			->selectRaw('value, SUM(total) as t')
			->groupBy('value')
			->orderByDesc('t')
			->limit($limit)
			->pluck('t', 'value')
			->map(fn ($t) => (int) $t)
			->all();
	}

	/** Visitas por hora del día (24 posiciones, 0-23). */
	public function hours(): array
	{
		$rows = $this->breakdown('hour', 24);
		$out = [];
		for ($h = 0; $h < 24; $h++) {
			$out[$h] = (int) ($rows[sprintf('%02d', $h)] ?? 0);
		}

		return $out;
	}

	/** Clics (WhatsApp, mapa...) con etiqueta legible. */
	public function events(): array
	{
		$rows = $this->breakdown('event', 10);
		$out = [];
		foreach (self::EVENT_LABELS as $key => $label) {
			if (isset($rows[$key])) {
				$out[] = ['key' => $key, 'label' => $label, 'total' => $rows[$key]];
			}
		}

		return $out;
	}

	/** Desde cuándo hay datos de origen/dispositivo (se empezaron a guardar después de las visitas). */
	public function detailsSince(): ?string
	{
		return VisitStat::min('visited_on') ? substr((string) VisitStat::min('visited_on'), 0, 10) : null;
	}

	/** Todo junto, para la API. */
	public function toArray(): array
	{
		return [
			'summary' => $this->summary(),
			'daily' => $this->daily(),
			'top_pages' => $this->topPages(10),
			'top_articles' => $this->topArticles(5),
			'sources' => $this->breakdown('source'),
			'devices' => $this->breakdown('device', 3),
			'countries' => $this->breakdown('country', 5),
			'top_searches' => $this->breakdown('search', 15),
			'top_products_viewed' => $this->breakdown('product', 10),
			'events' => $this->events(),
			'details_since' => $this->detailsSince(),
		];
	}

	private function statTotal(string $dimension, CarbonImmutable $from, CarbonImmutable $to): int
	{
		return (int) VisitStat::where('dimension', $dimension)
			->whereBetween('visited_on', [$this->d($from), $this->d($to)])
			->sum('total');
	}

	private function pct(int|float $now, int|float $before): ?float
	{
		return $before > 0 ? round(($now - $before) / $before * 100, 1) : null;
	}

	private function d(CarbonImmutable $date): string
	{
		return $date->toDateString();
	}
}
