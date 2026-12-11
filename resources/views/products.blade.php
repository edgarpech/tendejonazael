<!DOCTYPE html>
<html lang="es" class="scroll-smooth" data-server-i18n>
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<x-analytics />
	<title>Productos y precios | Abarrotes en Chabihau, Yucatán</title>
	<meta name="description" content="Catálogo completo de productos en Tendejón Azael, Chabihau: abarrotes, bebidas, snacks, hielo y todo para tus vacaciones en el puerto.">
	<meta name="keywords" content="productos abarrotes Chabihau, catálogo tienda Yucatán, bebidas playa Yucatán, snacks vacaciones Chabihau, compras Chabihau, precios abarrotes Yucatán, tienda cerca playa Chabihau, refrescos Chabihau, hielo playa Yucatán, agua purificada Yucatán, despensa vacaciones Yucatán, dulces snacks Chabihau, lácteos Yucatán, limpieza hogar playa, todo para vacaciones Chabihau">
	<meta name="robots" content="index, follow">
	<link rel="canonical" href="{{ url('/productos') }}">

	<!-- Meta para redes sociales (Open Graph) -->
	<meta property="og:type" content="website">
	<meta property="og:url" content="{{ url('/productos') }}">
	<meta property="og:title" content="Productos y precios | Abarrotes en Chabihau, Yucatán">
	<meta property="og:site_name" content="Tendejón Azael">
	<meta property="og:description" content="Explora nuestro catálogo completo de abarrotes, bebidas, snacks y más en Tendejón Azael, Chabihau.">
	<meta property="og:image" content="{{ asset('images/brand/og-image.jpg') }}">
	<meta property="og:locale" content="es_MX">

	<!-- Meta Twitter Card -->
	<meta name="twitter:card" content="summary_large_image">
	<meta name="twitter:title" content="Productos y precios | Abarrotes en Chabihau, Yucatán">
	<meta name="twitter:description" content="Catálogo completo de productos. Abarrotes, bebidas, snacks y más en Chabihau.">
	<meta name="twitter:image" content="{{ asset('images/brand/og-image.jpg') }}">

	<x-favicons />

	<x-i18n />
	@vite(['resources/css/app.css', 'resources/js/app.js'])
	<x-icons />
	<script>
		if (localStorage.getItem('darkMode') === 'true' || (!localStorage.getItem('darkMode') && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
			document.documentElement.classList.add('dark');
		}
	</script>
	<style>
		.clamp-2 {
			display: -webkit-box;
			-webkit-line-clamp: 2;
			-webkit-box-orient: vertical;
			overflow: hidden;
			word-break: break-word;
		}
		@media (max-width: 767px) {
			.desc-md { display: none !important; }
		}
	</style>
</head>
<body x-data="productCatalog()" class="antialiased bg-gray-50 dark:bg-gray-900 transition-colors duration-300">
	@include('partials.site-header')

	<!-- Contenido principal -->
	<main class="pt-20 md:pt-24 pb-8 md:pb-12">
		<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
			<!-- Título de la página -->
			<div class="mb-2 md:mb-8">
				<h1 class="text-lg md:text-4xl font-bold text-gray-900 dark:text-white mb-0 md:mb-2">Catálogo de Productos</h1>
				<p class="text-xs md:text-base text-gray-600 dark:text-gray-400">Explora todo nuestro catálogo de productos</p>
			</div>

			<!-- Texto editorial introductorio -->
			<div class="hidden md:block bg-white dark:bg-gray-800 rounded-2xl shadow-md p-6 mb-8">
				<p class="text-gray-700 dark:text-gray-300 leading-relaxed text-xs md:text-sm">
					En <strong>Tendejón Azael</strong> encontrarás todo lo que necesitas para tus vacaciones en Chabihau y la costa norte de Yucatán. Nuestro catálogo incluye más de 1000 productos: desde los <strong>abarrotes básicos</strong> para armar tu despensa, hasta <strong>bebidas frías, snacks, hielo y agua purificada</strong> — esenciales para disfrutar un día de playa. También contamos con productos de <strong>limpieza, higiene personal, lácteos y dulces</strong> de las marcas que más te gustan. Usa los filtros para encontrar exactamente lo que buscas, o simplemente explora las categorías para descubrir nuestra variedad. Todos los precios que ves aquí son los mismos que manejamos en la tienda física, actualizados regularmente para tu comodidad.
				</p>
			</div>

			<div class="flex flex-col lg:flex-row gap-8">
				<!-- Barra lateral de filtros (escritorio) -->
				<aside class="hidden lg:block w-64 flex-shrink-0">
					<div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg p-6 sticky top-24">
						<h3 class="text-xl font-bold text-gray-900 dark:text-white mb-6 flex items-center gap-2">
							<i class="fas fa-filter text-brand-700 dark:text-brand-400"></i> Filtros
						</h3>
						
						<!-- Búsqueda -->
						<div class="mb-6">
							<label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">
								<i class="fas fa-search mr-1"></i> Buscar
							</label>
							<input type="text" x-model="search" placeholder="Nombre del producto..." 
								   class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200 rounded-lg focus:ring-2 focus:ring-brand-500 focus:border-transparent">
						</div>

						<!-- Categorías -->
						<div class="mb-6">
							<h4 class="text-sm font-semibold text-gray-700 dark:text-gray-300 mb-3">
								<i class="fas fa-tags mr-1"></i> Categorías
							</h4>
							<div class="space-y-2 max-h-64 overflow-y-auto">
								<div class="flex items-center">
									<input type="radio" name="category" value="0" 
										   x-model.number="categoryId"
										   id="cat-all"
										   class="rounded-full border-gray-300 text-brand-600 focus:ring-brand-500">
									<label for="cat-all" class="ml-2 text-sm text-gray-700 dark:text-gray-300 cursor-pointer">
										Todas las categorías
									</label>
								</div>
								@foreach($categories as $category)
								<div class="flex items-center">
									<input type="radio" name="category" value="{{ $category->id_category }}" 
										   x-model.number="categoryId"
										   id="cat-{{ $category->id_category }}"
										   class="rounded-full border-gray-300 text-brand-600 focus:ring-brand-500">
									<label for="cat-{{ $category->id_category }}" class="ml-2 text-sm text-gray-700 dark:text-gray-300 cursor-pointer flex-1">
										{{ $category->tr('name') }}
										<span class="text-xs text-gray-500 dark:text-gray-400">({{ $category->products_count }})</span>
									</label>
								</div>
								@endforeach
							</div>
						</div>

						<!-- Ordenar -->
						<div class="mb-6">
							<label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">
								<i class="fas fa-sort mr-1"></i> Ordenar por
							</label>
							<select x-model="sort" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200 rounded-lg focus:ring-2 focus:ring-brand-500 focus:border-transparent">
								<option value="name">Nombre A-Z</option>
								<option value="price_asc">Menor precio</option>
								<option value="price_desc">Mayor precio</option>

							</select>
						</div>

						<button @click="search = ''; categoryId = 0; sort = 'name'; page = 1;" class="w-full bg-gray-200 dark:bg-gray-700 hover:bg-gray-300 dark:hover:bg-gray-600 text-gray-800 dark:text-gray-200 font-bold py-2 px-4 rounded-lg transition">
							<i class="fas fa-times mr-2"></i> Limpiar Filtros
						</button>
					</div>

				</aside>

				<!-- Filtros móvil (siempre visibles, compactos) -->
				<div class="lg:hidden space-y-1 mb-1">
					<!-- Búsqueda + Ordenar -->
					<div style="display:flex;gap:4px;align-items:center">
						<div style="position:relative;flex:1">
							<i class="fas fa-search text-gray-400" style="position:absolute;left:6px;top:50%;transform:translateY(-50%);font-size:9px;pointer-events:none"></i>
							<input type="text" x-model="search" placeholder="Buscar producto..."
								   class="w-full border border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-200 focus:ring-1 focus:ring-brand-500 focus:border-brand-500"
								   style="height:26px;padding:0 8px 0 20px;font-size:10px;border-radius:4px;box-sizing:border-box">
						</div>
						<select x-model="sort" class="border border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-200 focus:ring-1 focus:ring-brand-500"
								style="height:26px;font-size:10px;padding:0 18px 0 6px;border-radius:4px;box-sizing:border-box">
							<option value="name">A-Z</option>
							<option value="price_asc">Menor $</option>
							<option value="price_desc">Mayor $</option>
						</select>
					</div>
					<!-- Categorías scroll horizontal -->
					<div class="flex gap-1 overflow-x-auto -mx-4 px-4 pt-0.5 pb-2">
						<button x-show="search !== '' || categoryId !== 0 || sort !== 'name'"
								@click="search = ''; categoryId = 0; sort = 'name'; page = 1;"
								class="flex-shrink-0 px-1.5 py-px rounded-full border border-gray-300 dark:border-gray-600 text-gray-500 dark:text-gray-400 bg-white dark:bg-gray-800 cursor-pointer whitespace-nowrap" style="font-size:9px">
							× Limpiar
						</button>
						<button @click="categoryId = 0; page = 1;"
								:class="categoryId === 0 ? 'bg-brand-600 text-white border-brand-600' : 'bg-white dark:bg-gray-800 border-gray-300 dark:border-gray-600 text-gray-600 dark:text-gray-400'"
								class="flex-shrink-0 px-1.5 py-px rounded-full border transition cursor-pointer whitespace-nowrap" style="font-size:9px">
							Todas
						</button>
						@foreach($categories as $category)
						<button @click="categoryId = {{ $category->id_category }}; page = 1;"
								:class="categoryId === {{ $category->id_category }} ? 'bg-brand-600 text-white border-brand-600' : 'bg-white dark:bg-gray-800 border-gray-300 dark:border-gray-600 text-gray-600 dark:text-gray-400'"
								class="flex-shrink-0 px-1.5 py-px rounded-full border transition cursor-pointer whitespace-nowrap" style="font-size:9px">
							{{ $category->tr('name') }} <span class="opacity-50">{{ $category->products_count }}</span>
						</button>
						@endforeach
					</div>
				</div>

				<!-- Grid de productos -->
				<div class="flex-1">
					<!-- Contador de resultados -->
					<div class="mb-1 lg:mb-4 text-[9px] lg:text-sm text-gray-500 dark:text-gray-400">
						<span x-text="filtered().length"></span> producto(s) encontrado(s)
					</div>

					<div class="grid grid-cols-3 sm:grid-cols-3 lg:grid-cols-4 gap-1.5 md:gap-3">
						<template x-for="product in paginated()" :key="product.id">
							<div class="bg-white dark:bg-gray-800 rounded-lg shadow-md hover:shadow-xl transition-shadow duration-300 overflow-hidden group flex flex-col">
								<div class="aspect-[4/3] md:aspect-square relative w-full overflow-hidden flex-shrink-0 bg-gradient-to-br from-gray-100 to-gray-200 dark:from-gray-700 dark:to-gray-800"
									 :class="product.image && 'cursor-pointer'"
									 @click="product.image ? (viewerImage = product.image, viewerName = product.name) : null">
									<template x-if="product.image">
										<img :src="product.thumb" :alt="product.name" loading="lazy" decoding="async" 
											 class="absolute inset-0 w-full h-full object-cover group-hover:scale-110 transition-transform duration-300">
									</template>
									<template x-if="!product.image">
										<div class="absolute inset-0 flex items-center justify-center">
											<x-brand-logo layout="isotipo" alt="" class="h-1/2 w-auto opacity-25 grayscale" />
										</div>
									</template>
									<template x-if="product.image">
										<div class="absolute inset-0 bg-black/0 group-hover:bg-black/20 transition flex items-center justify-center opacity-0 group-hover:opacity-100">
											<i class="fas fa-search-plus text-white text-xl drop-shadow-lg"></i>
										</div>
									</template>
								</div>
								<div class="p-1.5 md:p-3 flex flex-col flex-1 cursor-pointer"
									 @click="detailProduct = product; window.track && track('product', product.name)"
									 title="Ver detalles del producto">
									<div class="hidden md:flex items-center justify-between mb-1 gap-1">
										<span class="inline-block px-2 py-0.5 bg-accent-100 dark:bg-accent-900 text-accent-700 dark:text-accent-200 text-xs font-semibold rounded-full truncate max-w-[60%]"
											  :title="product.category"
											  x-text="product.category"></span>
										<template x-if="product.brand">
											<span class="text-xs text-gray-500 dark:text-gray-400 truncate max-w-[38%]" :title="product.brand" x-text="product.brand"></span>
										</template>
									</div>
									<h3 class="clamp-2 font-semibold text-[11px] md:text-sm text-gray-900 dark:text-white mb-0.5 md:mb-1 leading-tight"
										:title="product.name" x-text="product.name"></h3>
									<p class="clamp-2 desc-md text-gray-600 dark:text-gray-400 text-xs mb-1"
									   :title="product.description" x-text="product.description"></p>
									<template x-if="product.stock_status">
										<span class="self-start mb-1 px-1.5 md:px-2 py-0.5 rounded-full text-[9px] md:text-[11px] font-semibold leading-tight"
											  :class="{ 'bg-emerald-100 text-emerald-700 dark:bg-emerald-900/40 dark:text-emerald-300': product.stock_status === 'disponible', 'bg-amber-100 text-amber-700 dark:bg-amber-900/40 dark:text-amber-300': product.stock_status === 'pocas', 'bg-red-100 text-red-700 dark:bg-red-900/40 dark:text-red-300': product.stock_status === 'agotado' }"
											  x-text="{ disponible: 'Disponible', pocas: 'Pocas piezas', agotado: 'Agotado' }[product.stock_status]"></span>
									</template>
									<div class="mt-auto pt-1 md:pt-2 border-t border-gray-200 dark:border-gray-700 flex items-center justify-between gap-1">
										<span class="text-xs md:text-lg font-bold text-brand-700 dark:text-brand-400" x-text="'$' + parseFloat(product.price || 0).toFixed(2) + ' MXN'"></span>
										<i class="fas fa-info-circle text-[10px] md:text-xs text-gray-400 dark:text-gray-500" aria-hidden="true"></i>
									</div>
								</div>
							</div>
						</template>
					</div>

					<!-- Sin resultados -->
					<div x-show="filtered().length === 0" x-cloak class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg p-12 text-center">
						<i class="fas fa-search text-6xl text-gray-400 dark:text-gray-600 mb-4"></i>
						<h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-2">No se encontraron productos</h3>
						<p class="text-gray-600 dark:text-gray-400 mb-6">Intenta con otros filtros de búsqueda</p>
						<button @click="search = ''; categoryId = 0; sort = 'name'; page = 1;" class="inline-block bg-gradient-to-r from-brand-600 to-brand-700 text-white font-bold py-3 px-8 rounded-lg hover:shadow-xl transition cursor-pointer">
							Ver todos los productos
						</button>
					</div>

					<!-- Paginación -->
					<div x-show="totalPages() > 1" class="mt-12 flex flex-wrap justify-center items-center gap-1.5">
						<button @click="page = Math.max(1, page - 1)" :disabled="page === 1"
								class="px-3 py-2 rounded-lg bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 disabled:opacity-40 disabled:cursor-not-allowed transition text-sm">
							<i class="fas fa-chevron-left"></i>
						</button>

						<template x-for="item in pageItems()" :key="item.key">
							<template x-if="item.type === 'page'">
								<button @click="page = item.value; $nextTick(() => window.scrollTo({top: 0, behavior: 'smooth'}))"
										:class="page === item.value
											? 'bg-brand-600 text-white border-brand-600'
											: 'bg-white dark:bg-gray-800 border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700'"
										class="w-9 h-9 rounded-lg font-semibold transition border text-sm"
										x-text="item.value"></button>
							</template>
							<template x-if="item.type === 'ellipsis'">
								<span class="w-9 h-9 flex items-center justify-center text-gray-400 dark:text-gray-500 text-sm select-none">…</span>
							</template>
						</template>

						<button @click="page = Math.min(totalPages(), page + 1); $nextTick(() => window.scrollTo({top: 0, behavior: 'smooth'}))" :disabled="page === totalPages()"
								class="px-3 py-2 rounded-lg bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 disabled:opacity-40 disabled:cursor-not-allowed transition text-sm">
							<i class="fas fa-chevron-right"></i>
						</button>

						<span class="w-full text-center text-xs text-gray-400 dark:text-gray-500 mt-1">
							Página <span x-text="page"></span> de <span x-text="totalPages()"></span>
							&nbsp;(<span x-text="filtered().length"></span> productos)
						</span>
					</div>
				</div>
			</div>
		</div>

	<!-- Modal para ver imagen del producto en grande -->
	<div x-show="viewerImage" x-cloak
		 x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
		 x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
		 @click="viewerImage = ''" @keydown.escape.window="viewerImage = ''"
		 style="z-index: 90;"
		 class="fixed inset-0 flex items-center justify-center bg-black/90 p-4 cursor-pointer">
		<button @click="viewerImage = ''" class="absolute top-4 right-4 text-white text-3xl hover:text-gray-300 transition cursor-pointer">
			<i class="fas fa-times"></i>
		</button>
		<img :src="viewerImage" :alt="viewerName" @click.stop
			 class="max-w-full max-h-[85vh] rounded-xl shadow-2xl object-contain cursor-default">
	</div>

	<!-- Modal de detalles del producto -->
	<div x-show="detailProduct" x-cloak
		 x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
		 x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
		 @click="detailProduct = null" @keydown.escape.window="detailProduct = null"
		 class="fixed inset-0 z-[70] flex items-center justify-center bg-black/70 p-4">
		<div @click.stop x-show="detailProduct"
			 x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
			 class="bg-white dark:bg-gray-800 rounded-2xl shadow-2xl max-w-md w-full max-h-[90vh] overflow-y-auto relative">
			<button @click="detailProduct = null"
					class="absolute top-3 right-3 w-8 h-8 flex items-center justify-center rounded-full bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-300 hover:bg-gray-200 dark:hover:bg-gray-600 transition cursor-pointer z-10"
					aria-label="Cerrar">
				<i class="fas fa-times"></i>
			</button>
			<template x-if="detailProduct">
				<div>
					<div class="aspect-[4/3] w-full bg-gradient-to-br from-gray-100 to-gray-200 dark:from-gray-700 dark:to-gray-800 rounded-t-2xl overflow-hidden flex items-center justify-center"
						 :class="detailProduct.image && 'cursor-zoom-in'"
						 @click="detailProduct.image && (viewerImage = detailProduct.image, viewerName = detailProduct.name)">
						<template x-if="detailProduct.image">
							<img :src="detailProduct.image" :alt="detailProduct.name" class="w-full h-full object-cover">
						</template>
						<template x-if="!detailProduct.image">
							<x-brand-logo layout="isotipo" alt="" class="h-1/2 w-auto opacity-25 grayscale" />
						</template>
					</div>
					<div class="p-5">
						<div class="flex flex-wrap items-center gap-2 mb-3">
							<span class="inline-block px-2.5 py-0.5 bg-accent-100 dark:bg-accent-900 text-accent-700 dark:text-accent-200 text-xs font-semibold rounded-full" x-text="detailProduct.category"></span>
							<template x-if="detailProduct.brand">
								<span class="text-xs text-gray-500 dark:text-gray-400" x-text="'Marca: ' + detailProduct.brand"></span>
							</template>
						</div>
						<h2 class="text-lg md:text-xl font-bold text-gray-900 dark:text-white mb-2 leading-snug" x-text="detailProduct.name"></h2>
						<template x-if="detailProduct.description">
							<p class="text-sm text-gray-600 dark:text-gray-400 mb-4 leading-relaxed whitespace-pre-line" x-text="detailProduct.description"></p>
						</template>
						<div class="pt-3 border-t border-gray-200 dark:border-gray-700 flex flex-col gap-3">
							<div class="flex items-center justify-between gap-3">
								<span class="text-2xl font-bold text-brand-700 dark:text-brand-400" x-text="'$' + parseFloat(detailProduct.price || 0).toFixed(2) + ' MXN'"></span>
								<template x-if="detailProduct.stock_status">
									<span class="px-3 py-1 rounded-full text-xs font-semibold"
										  :class="{ 'bg-emerald-100 text-emerald-700 dark:bg-emerald-900/40 dark:text-emerald-300': detailProduct.stock_status === 'disponible', 'bg-amber-100 text-amber-700 dark:bg-amber-900/40 dark:text-amber-300': detailProduct.stock_status === 'pocas', 'bg-red-100 text-red-700 dark:bg-red-900/40 dark:text-red-300': detailProduct.stock_status === 'agotado' }"
										  x-text="{ disponible: 'Disponible', pocas: 'Pocas piezas', agotado: 'Agotado' }[detailProduct.stock_status]"></span>
								</template>
							</div>
							<a :href="'https://wa.me/5219911161668?text=' + encodeURIComponent('Hola! Quisiera saber si está disponible: ' + detailProduct.name + (detailProduct.weight ? ' (' + detailProduct.weight + ')' : '') + '. ¿Tienen en existencia?')"
							   target="_blank" rel="noopener"
							   @click.stop
							   class="flex items-center justify-center gap-2 w-full py-2.5 px-4 bg-green-500 hover:bg-green-600 text-white font-semibold rounded-xl transition text-sm cursor-pointer">
								<i class="fab fa-whatsapp text-lg"></i>
								Preguntar disponibilidad
							</a>
						</div>
					</div>
				</div>
			</template>
		</div>
	</div>
	</main>

	<!-- Pie de página -->
	@include('partials.footer')

	{{--
		Versión server-side del catálogo para rastreadores y usuarios sin JavaScript.
		Renderiza hasta 60 productos reales en HTML plano para que Googlebot y
		cualquier bot que no ejecute JS pueda leer el contenido del catálogo.
	--}}
	<noscript>
		<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 my-8">
			<h2 class="text-2xl font-bold text-gray-900 mb-4">Listado de productos</h2>
			<p class="text-gray-700 mb-6">Catálogo completo de Tendejón Azael en Chabihau, Yucatán. Para usar los filtros, búsqueda y paginación necesitas activar JavaScript.</p>
			<ul class="grid grid-cols-2 md:grid-cols-4 gap-4">
				@foreach($products->take(60) as $p)
					<li class="border rounded-lg p-3 bg-white">
						<h3 class="font-semibold text-gray-900 text-sm">{{ $p->tr('name') }}</h3>
						@if($p->category)
							<p class="text-xs text-gray-500 mt-1">Categoría: {{ $p->category->tr('name') }}</p>
						@endif
						@if($p->brand)
							<p class="text-xs text-gray-500">Marca: {{ $p->brand->name }}</p>
						@endif
						@if($p->weight)
							<p class="text-xs text-gray-500">Presentación: {{ $p->weight }}</p>
						@endif
						<p class="text-sm font-bold text-brand-700 mt-2">${{ number_format((float) $p->price, 2) }} MXN</p>
					</li>
				@endforeach
			</ul>
			@if($products->count() > 60)
				<p class="text-sm text-gray-600 mt-4">Y {{ $products->count() - 60 }} productos más disponibles en tienda.</p>
			@endif
		</section>
	</noscript>

	<script>
	var __productsData = @json($productsJson);
	function productCatalog() {
		var allProducts = __productsData;

		return {
			showFilters: false,
			search: '',
			categoryId: 0,
			sort: 'name',
			page: 1,
			perPage: 20,
			viewerImage: '',
			viewerName: '',
			detailProduct: null,
			products: allProducts,

			filtered() {
				var self = this;
				var result = this.products.filter(function(p) {
					if (self.categoryId !== 0 && p.category_id !== self.categoryId) return false;
					if (self.search.trim() !== '') {
						var s = self.search.toLowerCase();
						if (p.name.toLowerCase().indexOf(s) === -1 && (p.description || '').toLowerCase().indexOf(s) === -1) return false;
					}
					return true;
				});

				result.sort(function(a, b) {
					switch (self.sort) {
						case 'price_asc': return a.price - b.price;
						case 'price_desc': return b.price - a.price;
						case 'latest': return new Date(b.created_at) - new Date(a.created_at);
						default: return a.name.localeCompare(b.name);
					}
				});

				return result;
			},

			totalPages() {
				return Math.max(1, Math.ceil(this.filtered().length / this.perPage));
			},

			// Genera los items del paginador con elipsis inteligentes
			pageItems() {
				var total = this.totalPages();
				var cur = this.page;
				var delta = 2; // páginas a cada lado de la actual
				var items = [];
				var pages = new Set();

				// Siempre incluir primera y última
				pages.add(1);
				pages.add(total);
				// Ventana alrededor de la página actual
				for (var i = Math.max(2, cur - delta); i <= Math.min(total - 1, cur + delta); i++) {
					pages.add(i);
				}

				var sorted = Array.from(pages).sort(function(a, b){ return a - b; });
				var prev = 0;
				sorted.forEach(function(p) {
					if (p - prev > 1) {
						items.push({ type: 'ellipsis', key: 'e' + p, value: null });
					}
					items.push({ type: 'page', key: 'p' + p, value: p });
					prev = p;
				});
				return items;
			},

			paginated() {
				var f = this.filtered();
				var start = (this.page - 1) * this.perPage;
				return f.slice(start, start + this.perPage);
			},

			init() {
				var self = this;
				var searchTimer;
				this.$watch('search', function(value) {
					self.page = 1;
					// Registra qué buscan (solo si dejan de escribir 1.5 s) para saber qué productos faltan.
					clearTimeout(searchTimer);
					searchTimer = setTimeout(function() { if (window.track && value && value.trim().length >= 2) track('search', value); }, 1500);
				});
				this.$watch('categoryId', function() { self.page = 1; });
				this.$watch('sort', function() { self.page = 1; });
			}
		};
	}
	</script>



	<!-- Datos estructurados para SEO (JSON-LD) -->
	<script type="application/ld+json">
	{
		"@@context": "https://schema.org",
		"@@type": "BreadcrumbList",
		"itemListElement": [
			{
				"@@type": "ListItem",
				"position": 1,
				"name": "Inicio",
				"item": "{{ url('/') }}"
			},
			{
				"@@type": "ListItem",
				"position": 2,
				"name": "Catálogo de Productos",
				"item": "{{ url('/productos') }}"
			}
		]
	}
	</script>
	<script type="application/ld+json">
	{
		"@@context": "https://schema.org",
		"@@type": "CollectionPage",
		"@@id": "{{ url('/productos') }}",
		"url": "{{ url('/productos') }}",
		"name": "Catálogo de Productos - Tendejón Azael",
		"description": "Catálogo completo de abarrotes, bebidas, snacks, hielo y más en Tendejón Azael, Chabihau, Yucatán.",
		"inLanguage": "es-MX",
		"isPartOf": {
			"@@id": "{{ url('/') }}/#website"
		},
		"breadcrumb": {
			"@@type": "BreadcrumbList",
			"itemListElement": [
				{ "@@type": "ListItem", "position": 1, "name": "Inicio", "item": "{{ url('/') }}" },
				{ "@@type": "ListItem", "position": 2, "name": "Productos", "item": "{{ url('/productos') }}" }
			]
		}
	}
	</script>

	{{-- ItemList con productos reales para que los rastreadores entiendan el catálogo. --}}
	<script type="application/ld+json">
	{!! json_encode([
		'@context' => 'https://schema.org',
		'@type' => 'ItemList',
		'name' => 'Catálogo Tendejón Azael',
		'numberOfItems' => $products->count(),
		'itemListElement' => $products->take(50)->values()->map(function ($p, $i) {
			return [
				'@type' => 'ListItem',
				'position' => $i + 1,
				'item' => array_filter([
					'@type' => 'Product',
					'name' => $p->tr('name'),
					'category' => $p->category?->name,
					'brand' => $p->brand ? ['@type' => 'Brand', 'name' => $p->brand->name] : null,
					'image' => $p->main_image_url ? asset('storage/' . $p->main_image_url) : null,
					'offers' => [
						'@type' => 'Offer',
						'price' => number_format((float) $p->price, 2, '.', ''),
						'priceCurrency' => 'MXN',
						'availability' => 'https://schema.org/InStock',
					],
				]),
			];
		})->all(),
	], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) !!}
	</script>

</body>
</html>
