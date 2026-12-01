<!DOCTYPE html>
<html lang="es" class="scroll-smooth">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<x-analytics />
	<title>{{ $article->title }}</title>
	<meta name="description" content="{{ \Illuminate\Support\Str::limit($article->excerpt, 155) }}">
	<meta name="robots" content="index, follow">
	<link rel="canonical" href="{{ url('/blog/' . $article->slug) }}">
	<x-favicons />
	<meta property="og:type" content="article">
	<meta property="og:url" content="{{ url('/blog/' . $article->slug) }}">
	<meta property="og:title" content="{{ $article->title }} | Tendejón Azael">
	<meta property="og:site_name" content="Tendejón Azael">
	<meta property="og:description" content="{{ \Illuminate\Support\Str::limit($article->excerpt, 200) }}">
	@if($article->image)
		<meta property="og:image" content="{{ asset($article->image) }}">
	@else
		<meta property="og:image" content="{{ asset('images/brand/og-image.jpg') }}">
	@endif
	<meta property="og:locale" content="es_MX">
	<meta property="article:published_time" content="{{ $article->published_at->toIso8601String() }}">

	<!-- Twitter Card -->
	<meta name="twitter:card" content="summary_large_image">
	<meta name="twitter:title" content="{{ $article->title }}">
	<meta name="twitter:description" content="{{ \Illuminate\Support\Str::limit($article->excerpt, 155) }}">
	@if($article->image)
		<meta name="twitter:image" content="{{ asset($article->image) }}">
	@else
		<meta name="twitter:image" content="{{ asset('images/brand/og-image.jpg') }}">
	@endif
	@vite(['resources/css/app.css', 'resources/js/app.js'])
	<x-icons />
	<script>
		if (localStorage.getItem('darkMode') === 'true' || (!localStorage.getItem('darkMode') && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
			document.documentElement.classList.add('dark');
		}
	</script>
	<style>
		.goog-te-banner-frame, .skiptranslate { display: none !important; }
		body { top: 0 !important; }
		.goog-te-gadget .goog-te-combo { display: none !important; }
		.goog-te-gadget { font-size: 0 !important; }
		.goog-te-gadget span { display: none; }
	</style>
	<!-- Datos estructurados Article -->
	<script type="application/ld+json">
	{!! json_encode([
		'@context' => 'https://schema.org',
		'@type' => 'Article',
		'headline' => $article->title,
		'description' => $article->excerpt,
		'image' => $article->image ? asset($article->image) : asset('images/brand/og-image.jpg'),
		'mainEntityOfPage' => url('/blog/' . $article->slug),
		'datePublished' => $article->published_at->toIso8601String(),
		'dateModified' => $article->updated_at->toIso8601String(),
		'author' => ['@type' => 'Organization', 'name' => 'Tendejón Azael', 'url' => url('/')],
		'publisher' => [
			'@type' => 'Organization',
			'name' => 'Tendejón Azael',
			'logo' => ['@type' => 'ImageObject', 'url' => asset('images/brand/icon-512.png')],
		],
	], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) !!}
	</script>
</head>
<body x-data="{ darkMode: document.documentElement.classList.contains('dark'), scrolled: false, lang: document.cookie.match(/googtrans=\/es\/en/) ? 'en' : 'es' }" @scroll.window="scrolled = window.pageYOffset > 50" class="antialiased bg-gray-50 dark:bg-gray-900 transition-colors duration-300">

	@include('partials.header-secondary')

	<main class="pt-24 pb-12">
		<article class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
			<!-- Breadcrumb -->
			<nav class="mb-6 text-sm text-gray-500 dark:text-gray-400">
				<a href="/" class="hover:text-brand-600 dark:hover:text-brand-400 transition">Inicio</a>
				<span class="mx-2">/</span>
				<a href="{{ route('blog') }}" class="hover:text-brand-600 dark:hover:text-brand-400 transition">Blog</a>
				<span class="mx-2">/</span>
				<span class="text-gray-700 dark:text-gray-300">{{ $article->title }}</span>
			</nav>

			<!-- Encabezado del artículo -->
			<header class="mb-8">
				<div class="flex items-center gap-3 mb-4">
					<span class="text-xs font-semibold px-2.5 py-1 rounded-full bg-brand-100 dark:bg-brand-900 text-brand-700 dark:text-brand-300 capitalize">{{ $article->category }}</span>
					<time class="text-sm text-gray-500 dark:text-gray-400" datetime="{{ $article->published_at->toDateString() }}">{{ $article->published_at->translatedFormat('d \d\e F, Y') }}</time>
				</div>
				<h1 class="text-3xl md:text-4xl font-bold text-gray-900 dark:text-white leading-tight">{{ $article->title }}</h1>
			</header>

			@if($article->image)
				<img src="{{ asset($article->image) }}" alt="{{ $article->title }}" class="w-full rounded-2xl mb-8 shadow-lg" loading="lazy">
			@endif

			<!-- Contenido del artículo -->
			<div class="prose prose-lg dark:prose-invert max-w-none
				prose-headings:text-gray-900 dark:prose-headings:text-white
				prose-p:text-gray-700 dark:prose-p:text-gray-300
				prose-a:text-brand-600 dark:prose-a:text-brand-400
				prose-strong:text-gray-900 dark:prose-strong:text-white
				prose-ul:text-gray-700 dark:prose-ul:text-gray-300
				prose-ol:text-gray-700 dark:prose-ol:text-gray-300
				prose-li:text-gray-700 dark:prose-li:text-gray-300">
				{!! $article->content !!}
			</div>

			<!-- Compartir -->
			<div class="mt-10 pt-6 border-t border-gray-200 dark:border-gray-700">
				<p class="text-sm font-semibold text-gray-700 dark:text-gray-300 mb-3">Comparte este artículo:</p>
				<div class="flex items-center gap-3" x-data="{ copied: false }">
					<a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(url('/blog/' . $article->slug)) }}" target="_blank" rel="noopener" class="w-10 h-10 rounded-full bg-brand-600 text-white flex items-center justify-center hover:bg-brand-700 transition" aria-label="Compartir en Facebook">
						<svg class="w-5 h-5" viewBox="0 0 320 512" fill="currentColor" aria-hidden="true"><path d="M80 299.3V512H196V299.3h86.5l18-97.8H196V166.9c0-51.7 20.3-71.5 72.7-71.5c16.3 0 29.4 .4 37 1.2V7.9C291.4 4 256.4 0 236.2 0C129.3 0 80 50.5 80 159.4v42.1H14v97.8H80z"/></svg>
					</a>
					<a href="https://wa.me/?text={{ urlencode($article->title . ' ' . url('/blog/' . $article->slug)) }}" target="_blank" rel="noopener" class="w-10 h-10 rounded-full bg-green-500 text-white flex items-center justify-center hover:bg-green-600 transition" aria-label="Compartir en WhatsApp">
						<svg class="w-5 h-5" viewBox="0 0 448 512" fill="currentColor" aria-hidden="true"><path d="M380.9 97.1C339 55.1 283.2 32 223.9 32c-122.4 0-222 99.6-222 222 0 39.1 10.2 77.3 29.6 111L0 480l117.7-30.9c32.4 17.7 68.9 27 106.1 27h.1c122.3 0 224.1-99.6 224.1-222 0-59.3-25.2-115-67.1-157zm-157 341.6c-33.2 0-65.7-8.9-94-25.7l-6.7-4-69.8 18.3L72 359.2l-4.4-7c-18.5-29.4-28.2-63.3-28.2-98.2 0-101.7 82.8-184.5 184.6-184.5 49.3 0 95.6 19.2 130.4 54.1 34.8 34.9 56.2 81.2 56.1 130.5 0 101.8-84.9 184.6-186.6 184.6zm101.2-138.2c-5.5-2.8-32.8-16.2-37.9-18-5.1-1.9-8.8-2.8-12.5 2.8-3.7 5.6-14.3 18-17.6 21.8-3.2 3.7-6.5 4.2-12 1.4-32.6-16.3-54-29.1-75.5-66-5.7-9.8 5.7-9.1 16.3-30.3 1.8-3.7.9-6.9-.5-9.7-1.4-2.8-12.5-30.1-17.1-41.2-4.5-10.8-9.1-9.3-12.5-9.5-3.2-.2-6.9-.2-10.6-.2-3.7 0-9.7 1.4-14.8 6.9-5.1 5.6-19.4 19-19.4 46.3 0 27.3 19.9 53.7 22.6 57.4 2.8 3.7 39.1 59.7 94.8 83.8 35.2 15.2 49 16.5 66.6 13.9 10.7-1.6 32.8-13.4 37.4-26.4 4.6-13 4.6-24.1 3.2-26.4-1.3-2.5-5-3.9-10.5-6.6z"/></svg>
					</a>
					<button type="button" data-url="{{ url('/blog/' . $article->slug) }}" x-on:click="copyText($el.dataset.url).then(() => { copied = true; setTimeout(() => copied = false, 2500) }).catch(() => prompt('Copia el enlace:', $el.dataset.url))" class="w-10 h-10 rounded-full bg-gray-600 text-white flex items-center justify-center hover:bg-gray-500 transition" aria-label="Copiar enlace" title="Copiar enlace">
						<svg x-show="!copied" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/></svg>
						<svg x-show="copied" x-cloak class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>
					</button>
					<span class="text-sm text-gray-600 dark:text-gray-400" role="status" x-text="copied ? '¡Enlace copiado!' : ''"></span>
				</div>
			</div>

		</article>

		<!-- Artículos relacionados -->
		@if($related->isNotEmpty())
			<section class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 mt-16">
				<h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-6">Artículos relacionados</h2>
				<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
					@foreach($related as $rel)
						<article class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg overflow-hidden hover:shadow-xl transition-shadow duration-300 flex flex-col">
							@if($rel->image)
								<a href="{{ route('blog.show', $rel->slug) }}">
									<img src="{{ asset($rel->image) }}" alt="{{ $rel->title }}" class="w-full h-40 object-cover" loading="lazy">
								</a>
							@else
								<a href="{{ route('blog.show', $rel->slug) }}" class="block w-full h-40 bg-gradient-to-br from-brand-500 to-brand-600 flex items-center justify-center">
									<i class="fas fa-newspaper text-4xl text-white/50"></i>
								</a>
							@endif
							<div class="p-5 flex flex-col flex-1">
								<span class="text-xs font-semibold text-brand-600 dark:text-brand-400 capitalize mb-2">{{ $rel->category }}</span>
								<h3 class="text-base font-bold text-gray-900 dark:text-white mb-2 line-clamp-2">
									<a href="{{ route('blog.show', $rel->slug) }}" class="hover:text-brand-600 dark:hover:text-brand-400 transition">{{ $rel->title }}</a>
								</h3>
								<p class="text-sm text-gray-600 dark:text-gray-400 line-clamp-2 flex-1">{{ $rel->excerpt }}</p>
							</div>
						</article>
					@endforeach
				</div>
			</section>
		@endif
	</main>

	@include('partials.footer')

	{{-- JSON-LD: BreadcrumbList del artículo --}}
	<script type="application/ld+json">
	{
		"@@context": "https://schema.org",
		"@@type": "BreadcrumbList",
		"itemListElement": [
			{ "@@type": "ListItem", "position": 1, "name": "Inicio", "item": "{{ url('/') }}" },
			{ "@@type": "ListItem", "position": 2, "name": "Blog", "item": "{{ url('/blog') }}" },
			{ "@@type": "ListItem", "position": 3, "name": @json($article->title), "item": "{{ url('/blog/' . $article->slug) }}" }
		]
	}
	</script>

	<x-google-translate />
</body>
</html>
