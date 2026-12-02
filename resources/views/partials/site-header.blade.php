{{-- Encabezado único del sitio público. Se usa igual en todas las páginas para que el menú nunca cambie. --}}
@php
	$onHome = request()->routeIs('home');
	$active = match (true) {
		$onHome => 'inicio',
		request()->routeIs('products') => 'productos',
		request()->routeIs('blog', 'blog.show') => 'blog',
		request()->routeIs('about') => 'nosotros',
		default => '',
	};
	$navItems = [
		['key' => 'inicio', 'label' => 'Inicio', 'icon' => 'fa-home', 'href' => $onHome ? '#hero' : url('/')],
		['key' => 'productos', 'label' => 'Productos', 'icon' => 'fa-shopping-bag', 'href' => route('products')],
		['key' => 'marcas', 'label' => 'Marcas', 'icon' => 'fa-star', 'href' => ($onHome ? '' : url('/')) . '#marcas'],
		['key' => 'contacto', 'label' => 'Contacto', 'icon' => 'fa-phone', 'href' => ($onHome ? '' : url('/')) . '#contacto'],
		['key' => 'blog', 'label' => 'Blog', 'icon' => 'fa-blog', 'href' => route('blog')],
		['key' => 'nosotros', 'label' => 'Sobre Nosotros', 'icon' => 'fa-info-circle', 'href' => route('about')],
	];
@endphp
<div x-data="siteHeader('{{ $active }}', {{ $onHome ? 'true' : 'false' }})"
	 @scroll.window.passive="onScroll()"
	 @keydown.escape.window="mobileMenu = false">

	<!-- Encabezado y navegación principal -->
	<header :class="scrolled ? 'bg-white dark:bg-gray-800 shadow-lg' : 'bg-white/95 dark:bg-gray-800/95'" class="fixed w-full top-0 z-[60] transition-all duration-300">
		<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
			<nav class="flex justify-between items-center h-16" aria-label="Principal">
				<a href="{{ url('/') }}" class="flex items-center" aria-label="Tendejón Azael, inicio">
					<x-brand-logo layout="texto" />
				</a>

				<!-- Menú escritorio -->
				<ul class="hidden lg:flex items-center gap-6 xl:gap-8">
					@foreach($navItems as $item)
						<li>
							<a href="{{ $item['href'] }}"
							   @if($active === $item['key']) aria-current="page" @endif
							   :aria-current="active === '{{ $item['key'] }}' ? 'page' : null"
							   :class="active === '{{ $item['key'] }}' ? 'text-brand-700 dark:text-brand-400 font-semibold' : 'text-gray-700 dark:text-gray-300 hover:text-brand-600 dark:hover:text-brand-400 font-medium hover:after:scale-x-50'"
							   class="relative py-1 transition after:scale-x-0 aria-[current=page]:after:scale-x-100 {{ $active === $item['key'] ? 'text-brand-700 dark:text-brand-400 font-semibold' : 'text-gray-700 dark:text-gray-300 font-medium' }} after:content-[''] after:absolute after:left-0 after:-bottom-0.5 after:h-0.5 after:w-full after:rounded after:bg-brand-500 after:origin-center after:transition-transform after:duration-200">{{ $item['label'] }}</a>
						</li>
					@endforeach

					<!-- Modo oscuro -->
					<li>
						<button @click="toggleDark()"
								class="p-2 rounded-lg text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 transition cursor-pointer"
								aria-label="Cambiar modo oscuro">
							<svg x-show="!darkMode" class="icon-theme" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
								<path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/>
							</svg>
							<svg x-show="darkMode" x-cloak class="icon-theme" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
								<circle cx="12" cy="12" r="5"/>
								<line x1="12" y1="1" x2="12" y2="3"/>
								<line x1="12" y1="21" x2="12" y2="23"/>
								<line x1="4.22" y1="4.22" x2="5.64" y2="5.64"/>
								<line x1="18.36" y1="18.36" x2="19.78" y2="19.78"/>
								<line x1="1" y1="12" x2="3" y2="12"/>
								<line x1="21" y1="12" x2="23" y2="12"/>
								<line x1="4.22" y1="19.78" x2="5.64" y2="18.36"/>
								<line x1="18.36" y1="5.64" x2="19.78" y2="4.22"/>
							</svg>
						</button>
					</li>

					<!-- Idioma ES/EN -->
					<li>
						<button @click="toggleLang()"
								class="flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-sm font-medium transition cursor-pointer"
								:class="lang === 'en' ? 'bg-brand-100 dark:bg-brand-900 text-brand-700 dark:text-brand-300' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700'"
								aria-label="Cambiar idioma">
							<svg class="icon-globe" :class="lang === 'en' && 'active'" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
								<circle cx="12" cy="12" r="10"/>
								<path d="M2 12h20"/>
								<path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/>
							</svg>
							<span x-text="lang === 'en' ? 'EN' : 'ES'">ES</span>
						</button>
					</li>
				</ul>

				<!-- Controles móvil -->
				<div class="flex lg:hidden items-center gap-1">
					<button @click="toggleLang()"
							class="w-9 h-9 flex items-center justify-center transition cursor-pointer"
							:class="lang === 'en' ? 'text-brand-500' : 'text-gray-700 dark:text-gray-300 hover:text-brand-600 dark:hover:text-brand-400'"
							aria-label="Cambiar idioma">
						<svg class="icon-globe" :class="lang === 'en' && 'active'" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
							<circle cx="12" cy="12" r="10"/>
							<path d="M2 12h20"/>
							<path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/>
						</svg>
					</button>
					<button @click="toggleDark()"
							class="w-9 h-9 flex items-center justify-center text-gray-700 dark:text-gray-300 hover:text-brand-600 dark:hover:text-brand-400 transition cursor-pointer"
							aria-label="Cambiar modo oscuro">
						<svg x-show="!darkMode" class="icon-theme" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
							<path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/>
						</svg>
						<svg x-show="darkMode" x-cloak class="icon-theme" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
							<circle cx="12" cy="12" r="5"/>
							<line x1="12" y1="1" x2="12" y2="3"/>
							<line x1="12" y1="21" x2="12" y2="23"/>
							<line x1="4.22" y1="4.22" x2="5.64" y2="5.64"/>
							<line x1="18.36" y1="18.36" x2="19.78" y2="19.78"/>
							<line x1="1" y1="12" x2="3" y2="12"/>
							<line x1="21" y1="12" x2="23" y2="12"/>
							<line x1="4.22" y1="19.78" x2="5.64" y2="18.36"/>
							<line x1="18.36" y1="5.64" x2="19.78" y2="4.22"/>
						</svg>
					</button>
					<button @click="mobileMenu = !mobileMenu"
							class="w-9 h-9 flex items-center justify-center text-gray-700 dark:text-gray-300 hover:text-brand-600 dark:hover:text-brand-400 transition-colors duration-300"
							:aria-expanded="mobileMenu"
							aria-label="Abrir menú de navegación">
						<div class="hamburger" :class="mobileMenu && 'open'">
							<span></span>
							<span></span>
							<span></span>
						</div>
					</button>
				</div>
			</nav>
		</div>
	</header>

	<!-- Fondo oscuro al abrir menú móvil -->
	<div x-show="mobileMenu"
		 x-cloak
		 x-transition:enter="transition ease-out duration-200"
		 x-transition:enter-start="opacity-0"
		 x-transition:enter-end="opacity-100"
		 x-transition:leave="transition ease-in duration-150"
		 x-transition:leave-start="opacity-100"
		 x-transition:leave-end="opacity-0"
		 @click="mobileMenu = false"
		 class="lg:hidden fixed inset-0 bg-black/50 z-40">
	</div>

	<!-- Menú móvil (panel lateral derecho) -->
	<div x-show="mobileMenu"
		 x-cloak
		 x-transition:enter="transition ease-out duration-200"
		 x-transition:enter-start="transform translate-x-full"
		 x-transition:enter-end="transform translate-x-0"
		 x-transition:leave="transition ease-in duration-150"
		 x-transition:leave-start="transform translate-x-0"
		 x-transition:leave-end="transform translate-x-full"
		 class="lg:hidden fixed right-0 top-16 w-72 bg-white dark:bg-gray-800 shadow-2xl z-50 overflow-y-auto" style="height: calc(100vh - 4rem);">
		<div class="p-6">
			<nav aria-label="Menú móvil">
				<ul class="space-y-1">
					@foreach($navItems as $item)
						<li>
							<a href="{{ $item['href'] }}" @click="mobileMenu = false"
							   :aria-current="active === '{{ $item['key'] }}' ? 'page' : null"
							   :class="active === '{{ $item['key'] }}' ? 'bg-brand-50 dark:bg-gray-700 font-semibold text-brand-700 dark:text-brand-400' : 'hover:bg-brand-50 dark:hover:bg-gray-700 font-medium text-gray-700 dark:text-gray-300 hover:text-brand-600 dark:hover:text-brand-400'"
							   class="flex items-center gap-3 py-3 px-4 rounded-lg transition-colors group">
								<i class="fas {{ $item['icon'] }} w-5" :class="active === '{{ $item['key'] }}' ? 'text-brand-500' : 'text-gray-400 group-hover:text-brand-500'"></i>
								<span>{{ $item['label'] }}</span>
							</a>
						</li>
					@endforeach
				</ul>
			</nav>
		</div>
	</div>

	<!-- Botón volver arriba: anillo que muestra cuánto se ha recorrido de la página -->
	<button type="button"
			@click="window.scrollTo({ top: 0, behavior: 'smooth' })"
			x-show="showTop"
			x-cloak
			x-transition:enter="transition ease-out duration-200"
			x-transition:enter-start="opacity-0 translate-y-3 scale-90"
			x-transition:enter-end="opacity-100 translate-y-0 scale-100"
			x-transition:leave="transition ease-in duration-150"
			x-transition:leave-start="opacity-100 translate-y-0 scale-100"
			x-transition:leave-end="opacity-0 translate-y-3 scale-90"
			class="group fixed bottom-5 right-5 md:bottom-6 md:right-6 z-40 w-11 h-11 md:w-12 md:h-12 rounded-full bg-white/90 dark:bg-gray-800/90 backdrop-blur text-brand-600 dark:text-brand-400 shadow-lg hover:shadow-xl hover:-translate-y-0.5 transition-[transform,box-shadow] duration-200 cursor-pointer"
			aria-label="Volver arriba">
		<svg class="absolute inset-0 w-full h-full -rotate-90" viewBox="0 0 48 48" fill="none" aria-hidden="true">
			<circle cx="24" cy="24" r="21" stroke-width="3" class="stroke-gray-200 dark:stroke-gray-700"/>
			<circle cx="24" cy="24" r="21" stroke-width="3" stroke-linecap="round" class="stroke-brand-500"
					stroke-dasharray="131.95" :stroke-dashoffset="131.95 * (1 - progress)"/>
		</svg>
		<svg class="relative w-5 h-5 mx-auto transition-transform duration-200 group-hover:-translate-y-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
			<path d="m6 15 6-6 6 6"/>
		</svg>
	</button>
</div>

<script>
function siteHeader(initialActive, onHome) {
	return {
		mobileMenu: false,
		scrolled: false,
		showTop: false,
		progress: 0,
		active: initialActive,
		ticking: false,
		darkMode: document.documentElement.classList.contains('dark'),
		lang: window.__lang || 'es',
		init() {
			this.onScroll();
			if (onHome) this.watchSections();
		},
		onScroll() {
			if (this.ticking) return;
			this.ticking = true;
			requestAnimationFrame(() => {
				var y = window.pageYOffset;
				var max = document.documentElement.scrollHeight - window.innerHeight;
				this.scrolled = y > 50;
				this.showTop = y > 400;
				this.progress = max > 0 ? Math.min(1, y / max) : 0;
				this.ticking = false;
			});
		},
		// En el inicio, resalta la sección que se está viendo.
		watchSections() {
			var keys = { hero: 'inicio', catalogo: 'productos', marcas: 'marcas', contacto: 'contacto' };
			var observer = new IntersectionObserver((entries) => {
				entries.forEach((e) => {
					if (e.isIntersecting) this.active = keys[e.target.id];
				});
			}, { rootMargin: '-40% 0px -55% 0px' });
			Object.keys(keys).forEach((id) => {
				var el = document.getElementById(id);
				if (el) observer.observe(el);
			});
		},
		toggleDark() {
			this.darkMode = document.documentElement.classList.toggle('dark');
			localStorage.setItem('darkMode', this.darkMode);
		},
		toggleLang() {
			this.lang = this.lang === 'en' ? 'es' : 'en';
			window.setSiteLang(this.lang);
		}
	};
}
</script>
