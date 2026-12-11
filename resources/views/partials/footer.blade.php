<footer class="bg-gray-900 border-t-4 border-brand-500 text-white py-6 md:py-12 mt-6 md:mt-12">
	<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
		<div class="grid grid-cols-1 md:grid-cols-3 gap-4 md:gap-8 mb-4 md:mb-8">
			<div>
				<x-brand-logo theme="dark" class="h-12 md:h-16 w-auto mb-3 md:mb-4" />
				<p class="text-sm md:text-base text-gray-400">Tu tienda de abarrotes de confianza desde 2005.</p>
			</div>
			<div>
				<h3 class="text-base md:text-xl font-bold mb-2 md:mb-4">Enlaces Rápidos</h3>
				<ul class="space-y-1 md:space-y-2 text-sm md:text-base">
					<li><a href="{{ request()->routeIs('home') ? '#hero' : url('/') }}" class="text-gray-400 hover:text-brand-400 transition">Inicio</a></li>
					<li><a href="{{ route('products') }}" class="text-gray-400 hover:text-brand-400 transition">Productos</a></li>
					<li><a href="{{ request()->routeIs('home') ? '' : url('/') }}#contacto" class="text-gray-400 hover:text-brand-400 transition">Contacto</a></li>
					<li><a href="{{ route('blog') }}" class="text-gray-400 hover:text-brand-400 transition">Blog</a></li>
					<li><a href="{{ route('about') }}" class="text-gray-400 hover:text-brand-400 transition">Sobre Nosotros</a></li>
					<li><a href="{{ route('faq') }}" class="text-gray-400 hover:text-brand-400 transition">Preguntas Frecuentes</a></li>
					<li><a href="{{ route('privacy') }}" class="text-gray-400 hover:text-brand-400 transition">Aviso de Privacidad</a></li>
				</ul>
			</div>
			<div>
				<h3 class="text-base md:text-xl font-bold mb-2 md:mb-4">Síguenos</h3>
				<div class="flex gap-3 md:gap-4 text-xl md:text-2xl">
					<a href="https://www.facebook.com/TendejonAzael" class="text-gray-400 hover:text-brand-400 transition" aria-label="Facebook"><i class="fab fa-facebook"></i></a>
					<a href="https://www.instagram.com/tendejonazael" class="text-gray-400 hover:text-brand-400 transition" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
					<a href="https://wa.me/+5219911161668" target="_blank" class="text-gray-400 hover:text-brand-400 transition" aria-label="WhatsApp"><i class="fab fa-whatsapp"></i></a>
				</div>
			</div>
		</div>
		<div class="border-t border-gray-800 pt-4 md:pt-8 text-center text-xs md:text-base text-gray-400">
			<p>&copy; 2005-{{ date('Y') }} Tendejón Azael. Todos los derechos reservados.</p>
		</div>
	</div>
</footer>

<x-cookie-banner />

{{-- Eventos anónimos (clics en WhatsApp/mapa/teléfono, búsquedas, producto visto). Solo cuentas, sin datos personales. --}}
<script>
	window.track = function (t, v) {
		try {
			if (!v) return;
			navigator.sendBeacon('{{ route('track') }}', new Blob([JSON.stringify({ t: t, v: String(v) })], { type: 'application/json' }));
		} catch (e) {}
	};
	document.addEventListener('click', function (e) {
		var a = e.target.closest && e.target.closest('a[href]');
		if (!a) return;
		var h = a.getAttribute('href') || '';
		if (h.indexOf('wa.me/?text') !== -1) return;   // compartir artículo, no es contacto
		if (h.indexOf('wa.me') !== -1) track('event', h.indexOf('disponible') !== -1 ? 'whatsapp_producto' : 'whatsapp');
		else if (h.indexOf('tel:') === 0) track('event', 'telefono');
		else if (h.indexOf('google.com/maps') !== -1) track('event', 'mapa');
		else if (h.indexOf('facebook.com') !== -1) track('event', 'facebook');
		else if (h.indexOf('instagram.com') !== -1) track('event', 'instagram');
	}, { passive: true });
</script>
