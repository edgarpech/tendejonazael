{{-- Estadísticas de visitas. Gráficas en SVG generadas en el servidor (sin librerías, rápido y sin CSP). --}}
@php
	$s = $report['summary'];
	$daily = $report['daily'];
	$dailyPrev = $report['daily_prev'];
	$months = ['Ene','Feb','Mar','Abr','May','Jun','Jul','Ago','Sep','Oct','Nov','Dic'];
	$monthly = $visits['monthly'];
	$monthMax = max(1, max($monthly));
	$yearly = $visits['yearly'];
	$yearMax = max(1, $yearly ? max($yearly) : 1);

	// --- Línea de visitas por día ---
	$W = 800; $H = 220; $padL = 34; $padR = 10; $padT = 12; $padB = 24;
	$vals = array_values($daily);
	$prevVals = array_values($dailyPrev);
	$n = count($vals);
	$yMax = max(1, max($vals), max($prevVals ?: [0]));
	$niceStep = max(1, (int) ceil($yMax / 4 / 5) * 5);
	$yTop = $niceStep * 4;
	$x = fn ($i) => $padL + ($n > 1 ? $i / ($n - 1) : 0.5) * ($W - $padL - $padR);
	$y = fn ($v) => $padT + (1 - $v / $yTop) * ($H - $padT - $padB);
	$line = []; foreach ($vals as $i => $v) { $line[] = round($x($i), 1) . ',' . round($y($v), 1); }
	$prevLine = []; foreach ($prevVals as $i => $v) { $prevLine[] = round($x($i), 1) . ',' . round($y($v), 1); }
	$area = $n ? implode(' ', $line) . ' ' . round($x($n - 1), 1) . ',' . ($H - $padB) . ' ' . round($x(0), 1) . ',' . ($H - $padB) : '';
	$dates = array_keys($daily);
	$labelEvery = max(1, (int) ceil($n / 8));

	$delta = fn ($p) => $p === null ? null : ($p >= 0 ? '▲ ' : '▼ ') . abs($p) . '%';
	$deltaClass = fn ($p) => $p === null ? 'text-gray-400' : ($p >= 0 ? 'text-emerald-600 dark:text-emerald-400' : 'text-red-500 dark:text-red-400');

	$deviceNames = ['mobile' => 'Celular', 'desktop' => 'Computadora', 'tablet' => 'Tablet'];
	$deviceColors = ['mobile' => 'text-brand-500', 'desktop' => 'text-amber-500', 'tablet' => 'text-emerald-500'];
	$devices = $report['devices'];
	$deviceSum = max(1, array_sum($devices));

	$sources = $report['sources'];
	$sourceMax = max(1, $sources ? max($sources) : 1);
	$hours = $report['hours'];
	$hourMax = max(1, max($hours));
	$hasDetails = $report['details_since'] !== null;
	$sourceLabels = ['buscador' => 'Buscadores (Google...)', 'directo' => 'Directo / WhatsApp / apps', 'facebook' => 'Facebook', 'instagram' => 'Instagram', 'whatsapp' => 'WhatsApp', 'otros sitios' => 'Otros sitios'];
@endphp

<div class="mb-8 space-y-6">
	{{-- Encabezado y filtro de periodo --}}
	<div class="flex flex-wrap items-center justify-between gap-3">
		<div>
			<h2 class="text-xl font-bold text-gray-900 dark:text-white">Visitas al sitio</h2>
			<p class="text-xs text-gray-500 dark:text-gray-400">Del {{ \Carbon\Carbon::parse($s['from'])->translatedFormat('j M') }} al {{ \Carbon\Carbon::parse($s['to'])->translatedFormat('j M Y') }} · comparado con los {{ $s['days'] }} días anteriores</p>
		</div>
		<div class="inline-flex rounded-lg bg-gray-100 dark:bg-gray-700 p-1 text-sm" role="group" aria-label="Periodo">
			@foreach([7 => '7 días', 30 => '30 días', 90 => '90 días'] as $d => $label)
				<a href="{{ request()->fullUrlWithQuery(['range' => $d]) }}" @class(['px-3 py-1 rounded-md transition', 'bg-white dark:bg-gray-800 shadow font-semibold text-gray-900 dark:text-white' => $range === $d, 'text-gray-600 dark:text-gray-300 hover:text-gray-900 dark:hover:text-white' => $range !== $d])>{{ $label }}</a>
			@endforeach
		</div>
	</div>

	{{-- Tarjetas --}}
	<div class="grid grid-cols-2 lg:grid-cols-5 gap-4">
		<div class="bg-white dark:bg-gray-800 shadow rounded-xl p-4">
			<p class="text-xs text-gray-500 dark:text-gray-400">Visitas (páginas vistas)</p>
			<p class="text-2xl font-bold text-gray-900 dark:text-white">{{ number_format($s['visits']) }}</p>
			<p class="text-xs {{ $deltaClass($s['visits_change_pct']) }}">{{ $delta($s['visits_change_pct']) ?? 'sin periodo previo' }}</p>
		</div>
		<div class="bg-white dark:bg-gray-800 shadow rounded-xl p-4">
			<p class="text-xs text-gray-500 dark:text-gray-400">Visitantes únicos</p>
			<p class="text-2xl font-bold text-gray-900 dark:text-white">{{ $hasDetails ? number_format($s['uniques']) : '—' }}</p>
			<p class="text-xs {{ $deltaClass($s['uniques_change_pct']) }}">{{ $delta($s['uniques_change_pct']) ?? ($hasDetails ? 'sin periodo previo' : 'se mide desde hoy') }}</p>
		</div>
		<div class="bg-white dark:bg-gray-800 shadow rounded-xl p-4">
			<p class="text-xs text-gray-500 dark:text-gray-400">Promedio por día</p>
			<p class="text-2xl font-bold text-gray-900 dark:text-white">{{ number_format($s['avg_per_day'], 1) }}</p>
			<p class="text-xs text-gray-400">últimos {{ $s['days'] }} días</p>
		</div>
		<div class="bg-white dark:bg-gray-800 shadow rounded-xl p-4">
			<p class="text-xs text-gray-500 dark:text-gray-400">Mejor día</p>
			<p class="text-2xl font-bold text-gray-900 dark:text-white">{{ $s['best_day'] ? number_format($s['best_day']['visits']) : '—' }}</p>
			<p class="text-xs text-gray-400">{{ $s['best_day'] ? \Carbon\Carbon::parse($s['best_day']['date'])->translatedFormat('j M') : '' }}</p>
		</div>
		<div class="bg-white dark:bg-gray-800 shadow rounded-xl p-4 col-span-2 lg:col-span-1">
			<p class="text-xs text-gray-500 dark:text-gray-400">Hoy</p>
			<p class="text-2xl font-bold text-gray-900 dark:text-white">{{ number_format($s['today']) }}</p>
			<p class="text-xs text-gray-400">total histórico {{ number_format($visits['total']) }}</p>
		</div>
	</div>

	{{-- Línea por día --}}
	<div class="bg-white dark:bg-gray-800 shadow rounded-xl p-5">
		<div class="flex flex-wrap items-center justify-between gap-2 mb-2">
			<h3 class="text-sm font-semibold text-gray-700 dark:text-gray-300">Visitas por día</h3>
			<div class="flex items-center gap-4 text-xs text-gray-500 dark:text-gray-400">
				<span class="inline-flex items-center gap-1.5"><span class="inline-block w-4 h-0.5 bg-brand-500"></span> Este periodo</span>
				<span class="inline-flex items-center gap-1.5"><span class="inline-block w-4 border-t-2 border-dashed border-gray-400"></span> Periodo anterior</span>
			</div>
		</div>
		<svg viewBox="0 0 {{ $W }} {{ $H }}" class="w-full h-auto" role="img" aria-label="Visitas por día, últimos {{ $s['days'] }} días">
			@for($g = 0; $g <= 4; $g++)
				@php $gy = round($y($niceStep * $g), 1); @endphp
				<line x1="{{ $padL }}" x2="{{ $W - $padR }}" y1="{{ $gy }}" y2="{{ $gy }}" class="stroke-gray-200 dark:stroke-gray-700" stroke-width="1"/>
				<text x="{{ $padL - 6 }}" y="{{ $gy + 3 }}" text-anchor="end" font-size="10" class="fill-gray-400">{{ $niceStep * $g }}</text>
			@endfor
			@if($prevLine)
				<polyline points="{{ implode(' ', $prevLine) }}" fill="none" class="stroke-gray-400" stroke-width="1.5" stroke-dasharray="4 3" stroke-linejoin="round"/>
			@endif
			@if($area)
				<polygon points="{{ $area }}" class="fill-brand-500" fill-opacity="0.12"/>
				<polyline points="{{ implode(' ', $line) }}" fill="none" class="stroke-brand-500" stroke-width="2.2" stroke-linejoin="round" stroke-linecap="round"/>
			@endif
			@foreach($dates as $i => $date)
				@if($i % $labelEvery === 0)
					<text x="{{ round($x($i), 1) }}" y="{{ $H - 6 }}" text-anchor="middle" font-size="10" class="fill-gray-400">{{ \Carbon\Carbon::parse($date)->format('j/n') }}</text>
				@endif
				<rect x="{{ round($x($i) - ($W - $padL - $padR) / max(1, $n - 1) / 2, 1) }}" y="{{ $padT }}" width="{{ round(($W - $padL - $padR) / max(1, $n - 1), 1) }}" height="{{ $H - $padT - $padB }}" fill="transparent">
					<title>{{ \Carbon\Carbon::parse($date)->translatedFormat('D j M') }}: {{ $vals[$i] }} visitas</title>
				</rect>
			@endforeach
			@if($n <= 31)
				@foreach($vals as $i => $v)
					<circle cx="{{ round($x($i), 1) }}" cy="{{ round($y($v), 1) }}" r="2.5" class="fill-brand-500 pointer-events-none"/>
				@endforeach
			@endif
		</svg>
	</div>

	{{-- Origen, dispositivo, horas --}}
	<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
		<div class="bg-white dark:bg-gray-800 shadow rounded-xl p-5">
			<h3 class="text-sm font-semibold text-gray-700 dark:text-gray-300 mb-4">¿De dónde llegan?</h3>
			@forelse($sources as $name => $count)
				<div class="mb-3">
					<div class="flex justify-between text-sm text-gray-700 dark:text-gray-300 mb-1">
						<span class="truncate">{{ $sourceLabels[$name] ?? ucfirst($name) }}</span>
						<span class="font-semibold">{{ number_format($count) }}</span>
					</div>
					<div class="h-2 rounded bg-gray-100 dark:bg-gray-700"><div class="h-2 rounded bg-brand-500" style="width: {{ max(3, round($count / $sourceMax * 100)) }}%"></div></div>
				</div>
			@empty
				<p class="text-sm text-gray-500 dark:text-gray-400">Aún sin datos. Se empiezan a registrar con las próximas visitas.</p>
			@endforelse
		</div>

		<div class="bg-white dark:bg-gray-800 shadow rounded-xl p-5">
			<h3 class="text-sm font-semibold text-gray-700 dark:text-gray-300 mb-4">Dispositivos</h3>
			@if($devices)
				<div class="flex items-center gap-5">
					<svg viewBox="0 0 42 42" class="w-32 h-32 -rotate-90 flex-shrink-0" role="img" aria-label="Dispositivos">
						<circle cx="21" cy="21" r="15.915" fill="none" class="stroke-gray-100 dark:stroke-gray-700" stroke-width="6"/>
						@php $offset = 0; @endphp
						@foreach($devices as $name => $count)
							@php $share = $count / $deviceSum * 100; @endphp
							<circle cx="21" cy="21" r="15.915" fill="none" stroke="currentColor" class="{{ $deviceColors[$name] ?? 'text-gray-400' }}" stroke-width="6" stroke-dasharray="{{ round($share, 2) }} {{ round(100 - $share, 2) }}" stroke-dashoffset="{{ -round($offset, 2) }}"><title>{{ $deviceNames[$name] ?? $name }}: {{ $count }}</title></circle>
							@php $offset += $share; @endphp
						@endforeach
					</svg>
					<ul class="space-y-2 text-sm">
						@foreach($devices as $name => $count)
							<li class="flex items-center gap-2 text-gray-700 dark:text-gray-300">
								<span class="inline-block w-3 h-3 rounded-full bg-current {{ $deviceColors[$name] ?? 'text-gray-400' }}"></span>
								{{ $deviceNames[$name] ?? $name }} <span class="font-semibold text-gray-900 dark:text-white">{{ round($count / $deviceSum * 100) }}%</span>
							</li>
						@endforeach
					</ul>
				</div>
			@else
				<p class="text-sm text-gray-500 dark:text-gray-400">Aún sin datos.</p>
			@endif

			@if($report['countries'])
				<h3 class="text-sm font-semibold text-gray-700 dark:text-gray-300 mt-6 mb-2">Países</h3>
				<ul class="text-sm space-y-1">
					@foreach($report['countries'] as $code => $count)
						<li class="flex justify-between text-gray-700 dark:text-gray-300"><span>{{ $code }}</span><span class="font-semibold">{{ number_format($count) }}</span></li>
					@endforeach
				</ul>
			@endif
		</div>

		<div class="bg-white dark:bg-gray-800 shadow rounded-xl p-5">
			<h3 class="text-sm font-semibold text-gray-700 dark:text-gray-300 mb-4">¿A qué hora visitan?</h3>
			@if(array_sum($hours))
				<svg viewBox="0 0 240 110" class="w-full h-auto" role="img" aria-label="Visitas por hora del día">
					@foreach($hours as $h => $count)
						@php $bh = $count ? max(2, round($count / $hourMax * 80)) : 1; @endphp
						<rect x="{{ $h * 10 }}" y="{{ 90 - $bh }}" width="8" height="{{ $bh }}" rx="1.5" class="fill-brand-500 {{ $count ? '' : 'opacity-20' }}"><title>{{ sprintf('%02d:00', $h) }} — {{ $count }} visitas</title></rect>
					@endforeach
					@foreach([0, 6, 12, 18, 23] as $h)
						<text x="{{ $h * 10 + 4 }}" y="104" text-anchor="middle" font-size="8" class="fill-gray-400">{{ $h }}h</text>
					@endforeach
				</svg>
				@php $peak = array_search(max($hours), $hours); @endphp
				<p class="text-xs text-gray-500 dark:text-gray-400 mt-2">Hora pico: <strong class="text-gray-700 dark:text-gray-200">{{ sprintf('%02d:00', $peak) }}</strong> · buen momento para publicar en redes.</p>
			@else
				<p class="text-sm text-gray-500 dark:text-gray-400">Aún sin datos.</p>
			@endif
		</div>
	</div>

	{{-- Páginas, búsquedas, acciones --}}
	<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
		<div class="bg-white dark:bg-gray-800 shadow rounded-xl p-5">
			<h3 class="text-sm font-semibold text-gray-700 dark:text-gray-300 mb-3">Páginas más vistas</h3>
			<ul class="space-y-2">
				@forelse($report['top_pages'] as $p)
					<li class="flex justify-between gap-3 text-sm">
						<span class="truncate text-gray-700 dark:text-gray-300">@if($p['is_article'])<i class="fas fa-newspaper text-gray-400 mr-1"></i>@endif{{ $p['label'] }}</span>
						<span class="font-semibold text-gray-900 dark:text-white flex-shrink-0">{{ number_format($p['views']) }}</span>
					</li>
				@empty
					<li class="text-sm text-gray-500 dark:text-gray-400">Sin visitas en el periodo.</li>
				@endforelse
			</ul>
		</div>

		<div class="bg-white dark:bg-gray-800 shadow rounded-xl p-5">
			<h3 class="text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">Lo que buscan en productos</h3>
			<p class="text-xs text-gray-400 mb-3">Si buscan algo que no tienes, es una idea para surtir.</p>
			<ul class="space-y-2">
				@forelse($report['top_searches'] as $term => $count)
					<li class="flex justify-between gap-3 text-sm">
						<span class="truncate text-gray-700 dark:text-gray-300">{{ $term }}</span>
						<span class="font-semibold text-gray-900 dark:text-white flex-shrink-0">{{ $count }}</span>
					</li>
				@empty
					<li class="text-sm text-gray-500 dark:text-gray-400">Aún sin búsquedas registradas.</li>
				@endforelse
			</ul>
		</div>

		<div class="bg-white dark:bg-gray-800 shadow rounded-xl p-5">
			<h3 class="text-sm font-semibold text-gray-700 dark:text-gray-300 mb-3">Acciones de los visitantes</h3>
			<ul class="space-y-2">
				@forelse($report['events'] as $e)
					<li class="flex justify-between gap-3 text-sm">
						<span class="text-gray-700 dark:text-gray-300">{{ $e['label'] }}</span>
						<span class="font-semibold text-gray-900 dark:text-white">{{ number_format($e['total']) }}</span>
					</li>
				@empty
					<li class="text-sm text-gray-500 dark:text-gray-400">Aún sin clics registrados.</li>
				@endforelse
			</ul>
			@if($report['top_products_viewed'])
				<h3 class="text-sm font-semibold text-gray-700 dark:text-gray-300 mt-5 mb-2">Productos más abiertos</h3>
				<ul class="space-y-1.5">
					@foreach($report['top_products_viewed'] as $name => $count)
						<li class="flex justify-between gap-3 text-sm">
							<span class="truncate text-gray-700 dark:text-gray-300">{{ $name }}</span>
							<span class="font-semibold text-gray-900 dark:text-white flex-shrink-0">{{ $count }}</span>
						</li>
					@endforeach
				</ul>
			@endif
		</div>
	</div>

	{{-- Histórico: por mes y por año --}}
	<div class="bg-white dark:bg-gray-800 shadow rounded-xl p-5">
		<div class="flex flex-wrap items-center justify-between gap-3 mb-4">
			<h3 class="text-sm font-semibold text-gray-700 dark:text-gray-300">Histórico por mes · {{ $visits['selected_year'] }}</h3>
			<form method="GET" class="flex items-center gap-2">
				<input type="hidden" name="range" value="{{ $range }}">
				<label for="year" class="text-sm text-gray-500 dark:text-gray-400">Año</label>
				<select id="year" name="year" onchange="this.form.submit()" class="text-sm rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
					@foreach($visits['years'] as $y)
						<option value="{{ $y }}" @selected($y == $visits['selected_year'])>{{ $y }}</option>
					@endforeach
				</select>
			</form>
		</div>
		<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
			<div class="lg:col-span-2">
				<div class="flex items-end gap-1.5 sm:gap-2 h-44" role="img" aria-label="Visitas por mes de {{ $visits['selected_year'] }}">
					@foreach($monthly as $m => $count)
						<div class="flex-1 flex flex-col items-center justify-end h-full min-w-0" title="{{ $months[$m-1] }}: {{ number_format($count) }} visitas">
							<span class="text-[10px] sm:text-xs text-gray-500 dark:text-gray-400 mb-1">{{ $count ?: '' }}</span>
							<div class="w-full rounded-t bg-brand-500 {{ $count ? '' : 'opacity-20' }}" style="height: {{ $count ? max(3, round($count / $monthMax * 100)) : 2 }}%"></div>
						</div>
					@endforeach
				</div>
				<div class="flex gap-1.5 sm:gap-2 mt-2">
					@foreach($months as $label)
						<span class="flex-1 text-center text-[10px] sm:text-xs text-gray-500 dark:text-gray-400">{{ $label }}</span>
					@endforeach
				</div>
			</div>
			<div>
				<p class="text-sm font-medium text-gray-700 dark:text-gray-300 mb-3">Por año</p>
				@forelse($yearly as $y => $count)
					<div class="mb-3">
						<div class="flex justify-between text-sm text-gray-700 dark:text-gray-300 mb-1"><span>{{ $y }}</span><span class="font-semibold">{{ number_format($count) }}</span></div>
						<div class="h-2 rounded bg-gray-100 dark:bg-gray-700"><div class="h-2 rounded bg-brand-500" style="width: {{ max(2, round($count / $yearMax * 100)) }}%"></div></div>
					</div>
				@empty
					<p class="text-sm text-gray-500 dark:text-gray-400">Aún no hay visitas registradas.</p>
				@endforelse
			</div>
		</div>
	</div>

	<p class="text-xs text-gray-400">
		Solo visitas reales: no cuenta bots, usuarios con sesión iniciada ni prefetch.
		@if($hasDetails) Origen, dispositivo, horas, búsquedas y clics se registran desde el {{ \Carbon\Carbon::parse($report['details_since'])->translatedFormat('j M Y') }}; no se guardan IP ni datos personales. @endif
	</p>
</div>
