{{--
	Google Analytics para las páginas públicas.
	- No se carga si la persona rechazó las cookies en el aviso.
	- Se descarga después de que la página terminó de cargar (o al primer toque),
	  para no competir con el contenido en celulares.
--}}
<script>
(function () {
	var id = 'G-6130FGQMRE';
	if (localStorage.getItem('cookieConsent') === 'rejected') return;

	window.dataLayer = window.dataLayer || [];
	window.gtag = function () { window.dataLayer.push(arguments); };
	gtag('js', new Date());
	gtag('config', id);

	var events = ['pointerdown', 'keydown', 'scroll', 'touchstart'];
	var loaded = false;

	function load() {
		if (loaded || window['ga-disable-' + id]) return;
		loaded = true;
		var script = document.createElement('script');
		script.async = true;
		script.src = 'https://www.googletagmanager.com/gtag/js?id=' + id;
		document.head.appendChild(script);
	}

	events.forEach(function (name) {
		window.addEventListener(name, load, { once: true, passive: true });
	});
	window.addEventListener('load', function () { setTimeout(load, 2500); });
})();
</script>
