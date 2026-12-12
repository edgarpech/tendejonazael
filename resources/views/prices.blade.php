<!DOCTYPE html>
{{-- Página autónoma (sin Vite ni CDN) para que todo quepa en la copia sin internet. No lleva datos del usuario. --}}
<html lang="es-MX">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
	<meta name="robots" content="noindex, nofollow">
	<meta name="theme-color" content="#0877b2">
	<meta name="apple-mobile-web-app-capable" content="yes">
	<meta name="apple-mobile-web-app-title" content="Precios">
	<title>Precios · Tendejón Azael</title>
	<link rel="manifest" href="{{ asset('precios.webmanifest') }}">
	<link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">
	<style>
		@font-face { font-family:'Inter var'; font-weight:100 900; font-display:swap; src:url('{{ asset('vendor/fonts/inter/inter-latin.woff2') }}') format('woff2'); }
		:root { color-scheme: light dark; --bg:#f5f9fc; --card:#fff; --text:#11233a; --muted:#62798f; --line:#d8e3ec; --price:#0877b2; --soft:#eef8fd; --shadow:0 1px 3px rgba(17,35,58,.08); }
		@media (prefers-color-scheme: dark) { :root { --bg:#08111c; --card:#0f1b2a; --text:#f5f9fc; --muted:#8aa1b5; --line:#1d2f43; --price:#5bbaee; --soft:#11283d; --shadow:none; } }
		* { box-sizing:border-box; -webkit-tap-highlight-color:transparent; }
		body { margin:0; background:var(--bg); color:var(--text); font:16px/1.4 'Inter var', system-ui, sans-serif; padding-bottom:calc(env(safe-area-inset-bottom) + 96px); }
		.wrap { max-width:640px; margin:0 auto; }
		svg { width:22px; height:22px; flex:none; fill:none; stroke:currentColor; stroke-width:2; stroke-linecap:round; stroke-linejoin:round; }

		header { position:sticky; top:0; z-index:5; color:#fff; background:linear-gradient(135deg, #0877b2, #0f8a94); border-radius:0 0 22px 22px; padding:calc(env(safe-area-inset-top) + 14px) 16px 16px; box-shadow:0 6px 18px rgba(8,83,120,.25); }
		.brand { display:flex; align-items:center; gap:12px; margin-bottom:14px; }
		.logo { width:42px; height:42px; padding:6px; background:#fff; border-radius:12px; object-fit:contain; }
		h1 { margin:0; font-size:18px; line-height:1.2; }
		.brand p { margin:0; font-size:13px; opacity:.85; }
		.search { display:flex; align-items:center; gap:10px; background:var(--card); color:var(--muted); border-radius:14px; padding:0 6px 0 14px; }
		.search:focus-within { box-shadow:0 0 0 3px rgba(255,255,255,.55); }
		input { flex:1; min-width:0; font:500 17px 'Inter var', system-ui, sans-serif; padding:14px 0; border:0; outline:0; background:none; color:var(--text); }
		input::-webkit-search-cancel-button { display:none; }
		#clear { display:flex; padding:10px; border:0; background:none; color:var(--muted); cursor:pointer; }
		#status { display:flex; align-items:center; gap:8px; margin:12px 2px 0; font-size:13px; }
		#status::before { content:''; width:9px; height:9px; flex:none; border-radius:50%; background:#6ee7a8; }
		#status.off::before { background:#cbd5e1; }
		#status.old::before { background:#fbbf24; }
		#status.old { color:#fde68a; font-weight:600; }
		#login { display:block; margin-top:12px; padding:12px; border-radius:12px; background:#fff; color:#076595; font-weight:700; text-align:center; text-decoration:none; }

		main { padding:16px 14px; }
		ul { list-style:none; margin:0; padding:0; }
		li { display:flex; justify-content:space-between; align-items:center; gap:14px; background:var(--card); border:1px solid var(--line); border-radius:16px; box-shadow:var(--shadow); padding:14px 16px; margin-bottom:10px; }
		li > div { min-width:0; overflow-wrap:anywhere; font-weight:600; }
		li small { display:block; margin-top:3px; color:var(--muted); font-size:12px; font-weight:400; font-variant-numeric:tabular-nums; }
		li b { font-size:22px; color:var(--price); white-space:nowrap; font-variant-numeric:tabular-nums; }
		li b span { font-size:.62em; }
		li.exact { flex-direction:column; text-align:center; gap:16px; padding:28px 18px 18px; border-radius:22px; }
		li.exact > div { font-size:20px; }
		li.exact b { align-self:stretch; background:var(--soft); border-radius:16px; padding:18px 8px; font-size:58px; font-weight:800; line-height:1.1; }
		.note { color:var(--muted); text-align:center; padding:8px; margin:0; }
		#empty { text-align:center; color:var(--muted); padding:48px 24px; }
		#empty svg { width:76px; height:76px; stroke-width:1.2; color:var(--price); opacity:.7; }
		#empty strong { display:block; margin:14px 0 4px; font-size:18px; color:var(--text); }

		#scan { position:fixed; left:50%; bottom:calc(env(safe-area-inset-bottom) + 18px); transform:translateX(-50%); width:min(92%, 400px); display:flex; align-items:center; justify-content:center; gap:10px; padding:17px; border:0; border-radius:999px; background:#0877b2; color:#fff; font:700 17px 'Inter var', system-ui, sans-serif; box-shadow:0 8px 24px rgba(8,119,178,.45); cursor:pointer; }
		#scan:active { transform:translateX(-50%) scale(.97); }

		#scanner { position:fixed; inset:0; background:#000; z-index:10; display:flex; flex-direction:column; justify-content:center; align-items:center; gap:18px; padding:16px; }
		.view { position:relative; width:100%; max-width:560px; aspect-ratio:3/4; max-height:70vh; overflow:hidden; border-radius:22px; }
		.view video { width:100%; height:100%; object-fit:cover; }
		.view::after { content:''; position:absolute; left:10%; right:10%; top:36%; height:28%; border:3px solid #5bbaee; border-radius:16px; box-shadow:0 0 0 100vmax rgba(0,0,0,.45); }
		#scanMsg { color:#fff; text-align:center; margin:0; }
		#close { padding:14px 40px; border:0; border-radius:999px; background:#fff; color:#11233a; font:700 16px 'Inter var', system-ui, sans-serif; cursor:pointer; }
		[hidden] { display:none !important; }
	</style>
</head>
<body>
	<header>
		<div class="wrap">
			<div class="brand">
				<img class="logo" src="{{ asset('images/brand/isotipo.svg') }}" alt="">
				<div translate="no">
					<h1>Tendejón Azael</h1>
					<p>Consulta de precios</p>
				</div>
			</div>
			<div class="search">
				<svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.5-4.5"/></svg>
				<input id="q" type="search" placeholder="Nombre o código" aria-label="Nombre o código" autocomplete="off" enterkeyhint="search">
				<button id="clear" type="button" aria-label="Borrar búsqueda" hidden><svg viewBox="0 0 24 24"><path d="M6 6l12 12M18 6 6 18"/></svg></button>
			</div>
			<p id="status" role="status"></p>
			<a id="login" href="{{ url('precios/entrar') }}" hidden>Iniciar sesión para actualizar</a>
		</div>
	</header>

	<main class="wrap">
		<div id="empty">
			<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 7V5a2 2 0 0 1 2-2h2M17 3h2a2 2 0 0 1 2 2v2M21 17v2a2 2 0 0 1-2 2h-2M7 21H5a2 2 0 0 1-2-2v-2M8 8v8M12 8v8M16 8v8"/></svg>
			<strong>¿Qué precio buscas?</strong>
			Escanea el código de barras o escribe el nombre del producto.
		</div>
		<ul id="results"></ul>
		<p id="note" class="note"></p>
	</main>

	<button id="scan" type="button"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 7V5a2 2 0 0 1 2-2h2M17 3h2a2 2 0 0 1 2 2v2M21 17v2a2 2 0 0 1-2 2h-2M7 21H5a2 2 0 0 1-2-2v-2M8 8v8M12 8v8M16 8v8"/></svg> Escanear código</button>

	<div id="scanner" hidden>
		<div class="view"><video id="video" muted playsinline></video></div>
		<p id="scanMsg"></p>
		<button id="close" type="button">Cerrar</button>
	</div>

	<script src="{{ asset('vendor/zxing/zxing-browser.min.js') }}"></script>
	<script>
	(function () {
		var DATA_URL = @json(url('precios/datos'));
		var SW_URL = @json(asset('precios-sw.js'));
		var SCOPE = @json(url('precios'));
		var KEY = 'precios';
		var LIMIT = 50;

		var $ = function (id) { return document.getElementById(id); };
		var money = new Intl.NumberFormat('es-MX', { style: 'currency', currency: 'MXN' });
		var data = null, index = [], offline = false;

		function normalize(text) {
			return String(text).normalize('NFD').replace(/[̀-ͯ]/g, '').toLowerCase();
		}

		function use(next) {
			data = next;
			index = next.items.map(function (i) {
				return { code: i[0], name: i[1], price: i[2], lower: normalize(i[0]), text: normalize(i[1] + ' ' + i[0]) };
			});
			search();
		}

		function status() {
			var el = $('status');
			if (!data) {
				el.className = offline ? 'off' : '';
				el.textContent = offline ? 'Sin conexión y todavía no hay precios guardados en este teléfono.'
					: $('login').hidden ? 'Descargando precios…' : 'Todavía no hay precios en este teléfono.';
				return;
			}
			// Fecha del último aviso del punto de venta; si no la hay, la de la descarga.
			var when = new Date(data.synced_at || data.saved_at);
			el.textContent = 'Precios al ' + when.toLocaleString('es-MX', { day: 'numeric', month: 'short', hour: '2-digit', minute: '2-digit' })
				+ ' · ' + index.length + ' productos' + (offline ? ' · sin conexión' : '');
			el.className = Date.now() - when.getTime() > 24 * 3600 * 1000 ? 'old' : offline ? 'off' : '';
		}

		function item(p, exact) {
			var li = document.createElement('li'), info = document.createElement('div'), code = document.createElement('small'), price = document.createElement('b');
			info.textContent = p.name;
			code.textContent = p.code;
			info.appendChild(code);
			if (p.price > 0) {
				var parts = money.format(p.price).split('.'), cents = document.createElement('span');
				cents.textContent = '.' + parts[1];
				price.append(parts[0], cents);
			} else {
				price.textContent = 'Sin precio';
			}
			li.appendChild(info);
			li.appendChild(price);
			if (exact) li.className = 'exact';
			return li;
		}

		function search() {
			var term = normalize($('q').value.trim());
			var list = $('results'), note = $('note');
			list.textContent = '';
			note.textContent = '';
			status();
			$('empty').hidden = term !== '';
			$('clear').hidden = term === '';
			if (!term || !data) return;

			var found = index.filter(function (p) { return p.lower === term; });
			var exact = found.length > 0;
			if (!exact) {
				var words = term.split(/\s+/);
				found = index.filter(function (p) { return words.every(function (w) { return p.text.indexOf(w) !== -1; }); });
			}
			found.slice(0, LIMIT).forEach(function (p) { list.appendChild(item(p, exact)); });

			if (!found.length) note.textContent = 'No se encontró “' + $('q').value.trim() + '”.';
			else if (found.length > LIMIT) note.textContent = 'Hay ' + found.length + ' resultados. Escribe más para acotar.';
		}

		var loading = false;
		function refresh() {
			if (loading) return;
			loading = true;
			var abort = new AbortController();
			var timer = setTimeout(function () { abort.abort(); }, 20000);

			fetch(DATA_URL, { headers: { Accept: 'application/json' }, cache: 'no-store', signal: abort.signal })
				.then(function (res) {
					$('login').hidden = res.status !== 401;
					if (res.status === 401) return null;
					if (!res.ok) throw new Error(res.status);
					return res.json();
				})
				.then(function (next) {
					offline = false;
					// Una lista vacía nunca reemplaza la copia guardada.
					if (next && Array.isArray(next.items) && next.items.length) {
						next.saved_at = new Date().toISOString();
						try { localStorage.setItem(KEY, JSON.stringify(next)); } catch (e) { /* sin espacio: queda en memoria */ }
						use(next);
					}
				})
				.catch(function () { offline = true; })
				.finally(function () {
					clearTimeout(timer);
					loading = false;
					status();
				});
		}

		// ─── Escáner ─────────────────────────────────────────────
		var controls = null, session = 0;

		function closeScanner() {
			session++;
			if (controls) controls.stop();
			controls = null;
			$('scanner').hidden = true;
		}

		function openScanner() {
			var current = ++session;
			$('scanner').hidden = false;
			$('scanMsg').textContent = 'Apunta al código de barras…';
			if (!window.ZXingBrowser || !navigator.mediaDevices) {
				$('scanMsg').textContent = 'Este navegador no permite usar la cámara.';
				return;
			}
			new ZXingBrowser.BrowserMultiFormatReader()
				.decodeFromConstraints({ video: { facingMode: { ideal: 'environment' } }, audio: false }, $('video'), function (result) {
					if (!result || current !== session) return;
					$('q').value = result.getText();
					if (navigator.vibrate) navigator.vibrate(80);
					closeScanner();
					search();
				})
				.then(function (c) {
					if (current !== session) c.stop(); else controls = c;
				})
				.catch(function () {
					$('scanMsg').textContent = 'No se pudo abrir la cámara. Revisa el permiso en los ajustes.';
				});
		}

		// ─── Arranque ────────────────────────────────────────────
		$('q').addEventListener('input', search);
		$('q').addEventListener('keydown', function (e) { if (e.key === 'Enter') { search(); this.select(); } });
		$('q').addEventListener('focus', function () { this.select(); });
		$('clear').addEventListener('click', function () { $('q').value = ''; search(); $('q').focus(); });
		$('scan').addEventListener('click', openScanner);
		$('close').addEventListener('click', closeScanner);
		window.addEventListener('online', refresh);
		document.addEventListener('visibilitychange', function () {
			if (document.hidden) closeScanner(); else refresh();
		});
		setInterval(function () { if (!document.hidden) refresh(); }, 5 * 60 * 1000);

		try {
			var saved = JSON.parse(localStorage.getItem(KEY));
			if (saved && saved.items) use(saved);
		} catch (e) { /* copia dañada: se descarga de nuevo */ }
		status();
		refresh();

		if ('serviceWorker' in navigator) navigator.serviceWorker.register(SW_URL, { scope: SCOPE });
		if (navigator.storage && navigator.storage.persist) navigator.storage.persist();
	})();
	</script>
</body>
</html>
