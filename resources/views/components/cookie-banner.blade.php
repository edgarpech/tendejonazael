{{-- Aviso de cookies. Al rechazar se desactiva Google Analytics y se borran sus cookies. --}}
<div x-data="{
		show: !localStorage.getItem('cookieConsent'),
		accept() {
			localStorage.setItem('cookieConsent', 'accepted');
			this.show = false;
		},
		reject() {
			localStorage.setItem('cookieConsent', 'rejected');
			window['ga-disable-G-6130FGQMRE'] = true;
			document.cookie.split(';').forEach(function (cookie) {
				var name = cookie.split('=')[0].trim();
				if (name.indexOf('_ga') !== 0) return;
				var expired = name + '=; path=/; expires=Thu, 01 Jan 1970 00:00:00 UTC';
				document.cookie = expired;
				document.cookie = expired + '; domain=.' + location.hostname;
			});
			this.show = false;
		}
	}" x-show="show" x-cloak
	x-transition:enter="transition ease-out duration-300" x-transition:enter-start="translate-y-full opacity-0" x-transition:enter-end="translate-y-0 opacity-100"
	x-transition:leave="transition ease-in duration-200" x-transition:leave-start="translate-y-0 opacity-100" x-transition:leave-end="translate-y-full opacity-0"
	class="fixed bottom-0 left-0 right-0 z-[100] bg-white dark:bg-gray-800 shadow-[0_-4px_20px_rgba(0,0,0,0.15)] border-t border-gray-200 dark:border-gray-700 p-4 md:p-6">
	<div class="max-w-7xl mx-auto flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
		<div class="flex-1">
			<p class="text-sm text-gray-700 dark:text-gray-300">
				<i class="fas fa-cookie-bite text-brand-600 dark:text-brand-400 mr-1"></i>
				Usamos cookies para el funcionamiento del sitio y para medir las visitas. Si continúas navegando, aceptas nuestro
				<a href="{{ route('privacy') }}" class="text-brand-600 dark:text-brand-400 hover:underline font-medium">Aviso de Privacidad</a>.
			</p>
		</div>
		<div class="flex gap-3 flex-shrink-0">
			<button type="button" @click="reject()"
					class="px-4 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 bg-gray-100 dark:bg-gray-700 rounded-lg hover:bg-gray-200 dark:hover:bg-gray-600 transition cursor-pointer">
				Rechazar
			</button>
			<button type="button" @click="accept()"
					class="px-4 py-2 text-sm font-medium text-white bg-gradient-to-r from-brand-600 to-brand-700 rounded-lg hover:shadow-lg transition cursor-pointer">
				Aceptar
			</button>
		</div>
	</div>
</div>
