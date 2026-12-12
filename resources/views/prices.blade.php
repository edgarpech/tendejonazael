<!DOCTYPE html>
{{-- Página autónoma (sin Vite ni CDN) para que todo quepa en la copia sin internet. No lleva datos del usuario. --}}
<html lang="es-MX">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
	<meta name="robots" content="noindex, nofollow">
	<meta name="theme-color" content="#35a8e6">
	<meta name="apple-mobile-web-app-capable" content="yes">
	<meta name="apple-mobile-web-app-title" content="Precios">
	<title>Precios · Tendejón Azael</title>
	<link rel="manifest" href="{{ asset('precios.webmanifest') }}">
	<link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">
	<style>
		:root { color-scheme: light dark; --bg:#f3f4f6; --card:#fff; --text:#111827; --muted:#6b7280; --line:#e5e7eb; --brand:#0b6fa8; }
		@media (prefers-color-scheme: dark) { :root { --bg:#111827; --card:#1f2937; --text:#f9fafb; --muted:#9ca3af; --line:#374151; --brand:#5cc0f2; } }
		* { box-sizing:border-box; }
		body { margin:0; background:var(--bg); color:var(--text); font:16px/1.4 system-ui, sans-serif; padding-bottom:env(safe-area-inset-bottom); }
		header { position:sticky; top:0; background:var(--card); border-bottom:1px solid var(--line); padding:calc(env(safe-area-inset-top) + 10px) 12px 10px; }
		.wrap { max-width:640px; margin:0 auto; }
		.row { display:flex; gap:8px; }
		input { flex:1; min-width:0; font-size:18px; padding:12px; border:1px solid var(--line); border-radius:10px; background:var(--bg); color:var(--text); }
		button, .btn { font:600 15px system-ui, sans-serif; padding:12px 14px; border:0; border-radius:10px; background:#0b6fa8; color:#fff; cursor:pointer; text-decoration:none; }
		#status { margin:8px 0 0; font-size:13px; color:var(--muted); }
		#status.old { color:#d97706; font-weight:600; }
		#login { display:inline-block; margin-top:8px; }
		main { padding:12px; }
		ul { list-style:none; margin:0; padding:0; }
		li { display:flex; justify-content:space-between; align-items:center; gap:12px; background:var(--card); border:1px solid var(--line); border-radius:10px; padding:12px; margin-bottom:8px; }
		li small { display:block; color:var(--muted); }
		li b { font-size:22px; color:var(--brand); white-space:nowrap; }
		li.exact { flex-direction:column; text-align:center; border:2px solid var(--brand); padding:20px 12px; }
		li.exact b { font-size:44px; }
		.note { color:var(--muted); text-align:center; padding:24px 8px; }
		#scanner { position:fixed; inset:0; background:#000; z-index:10; display:flex; flex-direction:column; justify-content:center; gap:12px; padding:12px; }
		#scanner video { width:100%; max-height:70vh; object-fit:cover; }
		#scanMsg { color:#fff; text-align:center; margin:0; }
		[hidden] { display:none !important; }
	</style>
</head>
<body>
	<header>
		<div class="wrap">
			<div class="row">
				<input id="q" type="search" placeholder="Nombre o código" autocomplete="off" enterkeyhint="search">
				<button id="scan" type="button">Escanear</button>
			</div>
			<p id="status" role="status"></p>
			<a id="login" class="btn" href="{{ url('precios/entrar') }}" hidden>Iniciar sesión para actualizar</a>
		</div>
	</header>

	<main class="wrap">
		<ul id="results"></ul>
		<p id="note" class="note"></p>
	</main>

	<div id="scanner" hidden>
		<video id="video" muted playsinline></video>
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
				el.textContent = offline ? 'Sin conexión y todavía no hay precios guardados en este teléfono.'
					: $('login').hidden ? 'Descargando precios…' : 'Todavía no hay precios en este teléfono.';
				return;
			}
			// Fecha del último aviso del punto de venta; si no la hay, la de la descarga.
			var when = new Date(data.synced_at || data.saved_at);
			el.textContent = 'Precios al ' + when.toLocaleString('es-MX', { day: 'numeric', month: 'short', hour: '2-digit', minute: '2-digit' })
				+ ' · ' + index.length + ' productos' + (offline ? ' · sin conexión' : '');
			el.className = Date.now() - when.getTime() > 24 * 3600 * 1000 ? 'old' : '';
		}

		function item(p, exact) {
			var li = document.createElement('li'), info = document.createElement('div'), code = document.createElement('small'), price = document.createElement('b');
			info.textContent = p.name;
			code.textContent = p.code;
			info.appendChild(code);
			price.textContent = p.price > 0 ? money.format(p.price) : 'Sin precio';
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
