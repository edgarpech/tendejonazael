{{--
	Idioma del sitio (ES/EN) sin servicios externos.
	- Español es el idioma de origen: no descarga nada extra.
	- Inglés: descarga public/js/i18n-en.js (diccionario, ~10 KB comprimido, en caché) y traduce el texto
	  de la página antes de mostrarla, así no hay "parpadeo" del español.
	Colocar en el <head>, después de los favicons.
--}}
<style>html.i18n-wait body { visibility: hidden; }</style>
<script>
(function () {
	var SRC = @json(asset('js/i18n-en.js') . '?v=' . (@filemtime(public_path('js/i18n-en.js')) ?: 1));
	var root = document.documentElement;
	var expired = '=; path=/; expires=Thu, 01 Jan 1970 00:00:00 UTC';

	// Migración: si la persona venía con el traductor anterior (googtrans), conserva su idioma.
	var lang = (document.cookie.match(/(?:^|; )lang=(en|es)/) || [])[1];
	if (/(?:^|; )googtrans=/.test(document.cookie)) {
		if (!lang && /googtrans=\/es\/en/.test(document.cookie)) lang = 'en';
		document.cookie = 'googtrans' + expired;
		document.cookie = 'googtrans' + expired + '; domain=.' + location.hostname;
		if (lang) document.cookie = 'lang=' + lang + '; path=/; max-age=31536000; SameSite=Lax';
	}
	window.__lang = lang === 'en' ? 'en' : 'es';

	function load(cb) {
		if (window.__i18n) return cb();
		var s = document.createElement('script');
		s.src = SRC;
		s.onload = cb;
		document.head.appendChild(s);
	}

	// Cambio de idioma desde el encabezado: aplica al instante, sin recargar.
	window.setSiteLang = function (l) {
		window.__lang = l;
		root.lang = l;
		document.cookie = 'lang=' + l + '; path=/; max-age=31536000; SameSite=Lax';
		// El blog se escribe en el servidor (artículos en cada idioma): ahí sí hay que recargar.
		if (root.hasAttribute('data-server-i18n')) { location.reload(); return; }
		if (l === 'en') load(function () { window.__i18n.on(); });
		else if (window.__i18n) window.__i18n.off();
	};

	if (window.__lang !== 'en') return;

	root.lang = 'en';
	root.classList.add('i18n-wait');
	function reveal() { root.classList.remove('i18n-wait'); }
	setTimeout(reveal, 3000); // por si el diccionario no carga, nunca dejamos la página oculta
	load(function () {
		function go() { window.__i18n.on(); requestAnimationFrame(reveal); }
		if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', go);
		else go();
	});
})();
</script>
