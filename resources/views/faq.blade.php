<!DOCTYPE html>
<html lang="es" class="scroll-smooth">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<x-analytics />
	<title>Preguntas frecuentes | Tienda en Chabihau, Yucatán</title>
	<meta name="description" content="Encuentra respuestas a las preguntas más frecuentes sobre Tendejón Azael: horarios, ubicación, productos disponibles, formas de pago y más.">
	<meta name="robots" content="index, follow">
	<link rel="canonical" href="{{ url('/preguntas-frecuentes') }}">
	<x-favicons />
	<meta property="og:type" content="website">
	<meta property="og:url" content="{{ url('/preguntas-frecuentes') }}">
	<meta property="og:title" content="Preguntas Frecuentes | Tendejón Azael">
	<meta property="og:site_name" content="Tendejón Azael">
	<meta property="og:description" content="Respuestas a tus dudas sobre horarios, productos, ubicación y más.">
	<meta property="og:image" content="{{ asset('images/brand/og-image.jpg') }}">
	<meta property="og:locale" content="es_MX">

	<!-- Twitter Card -->
	<meta name="twitter:card" content="summary_large_image">
	<meta name="twitter:title" content="Preguntas Frecuentes | Tendejón Azael">
	<meta name="twitter:description" content="Respuestas a tus dudas sobre horarios, productos, ubicación y más.">
	<meta name="twitter:image" content="{{ asset('images/brand/og-image.jpg') }}">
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
	<!-- Datos estructurados FAQPage -->
	<script type="application/ld+json">
	{
		"@@context": "https://schema.org",
		"@@type": "FAQPage",
		"mainEntity": [
			{
				"@@type": "Question",
				"name": "¿Cuál es el horario de Tendejón Azael?",
				"acceptedAnswer": {
					"@@type": "Answer",
					"text": "Estamos abiertos todos los días del año, de 7:00 de la mañana a 9:00 de la noche (21:00 hrs). En temporada vacacional (Semana Santa, verano) extendemos nuestro horario hasta las 10:00 u 11:00 de la noche."
				}
			},
			{
				"@@type": "Question",
				"name": "¿Dónde se encuentra la tienda?",
				"acceptedAnswer": {
					"@@type": "Answer",
					"text": "Nos ubicamos en la Calle 21 entre 14 y 16 en Chabihau, municipio de Yobaín, Yucatán. Estamos en la calle principal, a dos calles del centro rumbo a Santa Clara y a pocos minutos caminando de la playa."
				}
			},
			{
				"@@type": "Question",
				"name": "¿Qué productos venden?",
				"acceptedAnswer": {
					"@@type": "Answer",
					"text": "Ofrecemos un catálogo amplio que incluye abarrotes, bebidas frías y calientes, snacks, frituras, dulces, hielo, agua purificada, lácteos, productos de limpieza, artículos de higiene personal y productos frescos según disponibilidad."
				}
			},
			{
				"@@type": "Question",
				"name": "¿Aceptan pagos con tarjeta?",
				"acceptedAnswer": {
					"@@type": "Answer",
					"text": "Aceptamos pagos en efectivo y con tarjeta de débito o crédito. Los pagos con tarjeta tienen un 5% de comisión."
				}
			},
			{
				"@@type": "Question",
				"name": "¿Tienen hielo disponible?",
				"acceptedAnswer": {
					"@@type": "Answer",
					"text": "¡Sí! Siempre tenemos bolsitas de hielo de 1 kg disponibles. Sabemos que en la playa el hielo es esencial, por eso nos aseguramos de tener suficiente inventario, especialmente durante temporada alta."
				}
			},
			{
				"@@type": "Question",
				"name": "¿Hacen entregas a domicilio?",
				"acceptedAnswer": {
					"@@type": "Answer",
					"text": "No realizamos entregas a domicilio. Te invitamos a visitarnos directamente en la tienda, en la Calle 21 entre 14 y 16 en Chabihau."
				}
			}
		]
	}
	</script>
</head>
<body x-data="{ darkMode: document.documentElement.classList.contains('dark'), scrolled: false, lang: document.cookie.match(/googtrans=\/es\/en/) ? 'en' : 'es', openFaq: null }" @scroll.window="scrolled = window.pageYOffset > 50" class="antialiased bg-gray-50 dark:bg-gray-900 transition-colors duration-300">

	@include('partials.header-secondary')

	<main class="pt-24 pb-12">
		<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">

			<!-- Encabezado -->
			<div class="text-center mb-12">
				<h1 class="text-3xl md:text-4xl font-bold text-gray-900 dark:text-white mb-4">Preguntas Frecuentes</h1>
				<p class="text-lg text-gray-600 dark:text-gray-400">Resolvemos tus dudas más comunes sobre nuestra tienda y servicios</p>
			</div>

			<!-- Sección: Información General -->
			<section class="mb-10">
				<h2 class="text-xl font-bold text-gray-900 dark:text-white mb-4 flex items-center gap-2">
					<i class="fas fa-info-circle text-brand-600 dark:text-brand-400"></i> Información General
				</h2>
				<div class="space-y-3">
					<!-- FAQ 1 -->
					<div class="bg-white dark:bg-gray-800 rounded-xl shadow-md overflow-hidden">
						<button @click="openFaq = openFaq === 1 ? null : 1" class="w-full px-6 py-4 text-left flex items-center justify-between gap-4 cursor-pointer">
							<span class="font-semibold text-gray-900 dark:text-white">¿Cuál es el horario de Tendejón Azael?</span>
							<i class="fas fa-chevron-down text-brand-600 dark:text-brand-400 transition-transform duration-200" :class="openFaq === 1 && 'rotate-180'"></i>
						</button>
						<div x-show="openFaq === 1" x-collapse x-cloak class="px-6 pb-4">
							<p class="text-gray-700 dark:text-gray-300">Estamos abiertos <strong>todos los días del año</strong>, de <strong>7:00 de la mañana a 9:00 de la noche</strong> (21:00 hrs). En <strong>temporada vacacional</strong> (Semana Santa, verano) extendemos nuestro horario <strong>hasta las 10:00 u 11:00 de la noche</strong>. Sabemos que en la playa los horarios son diferentes, por eso nos adaptamos para que siempre tengas donde comprar lo que necesitas.</p>
						</div>
					</div>
					<!-- FAQ 2 -->
					<div class="bg-white dark:bg-gray-800 rounded-xl shadow-md overflow-hidden">
						<button @click="openFaq = openFaq === 2 ? null : 2" class="w-full px-6 py-4 text-left flex items-center justify-between gap-4 cursor-pointer">
							<span class="font-semibold text-gray-900 dark:text-white">¿Dónde se encuentra la tienda?</span>
							<i class="fas fa-chevron-down text-brand-600 dark:text-brand-400 transition-transform duration-200" :class="openFaq === 2 && 'rotate-180'"></i>
						</button>
						<div x-show="openFaq === 2" x-collapse x-cloak class="px-6 pb-4">
							<p class="text-gray-700 dark:text-gray-300">Nos ubicamos en la <strong>Calle 21 entre 14 y 16</strong> en Chabihau, municipio de Yobaín, Yucatán. Estamos en la calle principal, a dos calles del centro rumbo a Santa Clara y a pocos minutos caminando de la playa. Si vienes por la carretera desde Yobaín, la tienda es fácil de encontrar, a mano derecha a dos cuadras — cualquier vecino te puede indicar dónde estamos.</p>
						</div>
					</div>
					<!-- FAQ 3 -->
					<div class="bg-white dark:bg-gray-800 rounded-xl shadow-md overflow-hidden">
						<button @click="openFaq = openFaq === 3 ? null : 3" class="w-full px-6 py-4 text-left flex items-center justify-between gap-4 cursor-pointer">
							<span class="font-semibold text-gray-900 dark:text-white">¿Desde cuándo existe Tendejón Azael?</span>
							<i class="fas fa-chevron-down text-brand-600 dark:text-brand-400 transition-transform duration-200" :class="openFaq === 3 && 'rotate-180'"></i>
						</button>
						<div x-show="openFaq === 3" x-collapse x-cloak class="px-6 pb-4">
							<p class="text-gray-700 dark:text-gray-300">Todo comenzó en <strong>2005</strong> como un pequeño puesto de Coca-Cola, y en <strong>2007</strong> formalizamos el negocio con un alta oficial. Llevamos dos décadas sirviendo a la comunidad de Chabihau y a todos los visitantes que llegan a disfrutar de este hermoso puerto yucateco. Lo que empezó como un modesto puesto se ha convertido en un referente del pueblo.</p>
						</div>
					</div>
				</div>
			</section>

			<!-- Sección: Productos y Servicios -->
			<section class="mb-10">
				<h2 class="text-xl font-bold text-gray-900 dark:text-white mb-4 flex items-center gap-2">
					<i class="fas fa-shopping-basket text-brand-600 dark:text-brand-400"></i> Productos y Servicios
				</h2>
				<div class="space-y-3">
					<!-- FAQ 4 -->
					<div class="bg-white dark:bg-gray-800 rounded-xl shadow-md overflow-hidden">
						<button @click="openFaq = openFaq === 4 ? null : 4" class="w-full px-6 py-4 text-left flex items-center justify-between gap-4 cursor-pointer">
							<span class="font-semibold text-gray-900 dark:text-white">¿Qué tipo de productos venden?</span>
							<i class="fas fa-chevron-down text-brand-600 dark:text-brand-400 transition-transform duration-200" :class="openFaq === 4 && 'rotate-180'"></i>
						</button>
						<div x-show="openFaq === 4" x-collapse x-cloak class="px-6 pb-4">
							<p class="text-gray-700 dark:text-gray-300">Ofrecemos un catálogo amplio que incluye: <strong>abarrotes</strong> (aceite, arroz, frijol, enlatados, pasta, café, galletas), <strong>bebidas</strong> frías y calientes (refrescos, agua, jugos), <strong>snacks y frituras</strong>, <strong>dulces</strong>, <strong>bolsitas de hielo de 1 kg</strong>, <strong>agua purificada</strong>, <strong>lácteos</strong>, <strong>productos de limpieza</strong>, <strong>artículos de higiene personal</strong> y productos frescos según disponibilidad. Puedes consultar nuestro <a href="{{ route('products') }}" class="text-brand-600 dark:text-brand-400 hover:underline">catálogo completo en línea</a>.</p>
						</div>
					</div>
					<!-- FAQ 5 -->
					<div class="bg-white dark:bg-gray-800 rounded-xl shadow-md overflow-hidden">
						<button @click="openFaq = openFaq === 5 ? null : 5" class="w-full px-6 py-4 text-left flex items-center justify-between gap-4 cursor-pointer">
							<span class="font-semibold text-gray-900 dark:text-white">¿Tienen hielo disponible?</span>
							<i class="fas fa-chevron-down text-brand-600 dark:text-brand-400 transition-transform duration-200" :class="openFaq === 5 && 'rotate-180'"></i>
						</button>
						<div x-show="openFaq === 5" x-collapse x-cloak class="px-6 pb-4">
							<p class="text-gray-700 dark:text-gray-300">¡Sí! Sabemos que en la playa el hielo es <strong>esencial</strong>. Siempre tenemos <strong>bolsitas de hielo de 1 kg</strong> disponibles, perfectas para tu hielera. Durante la temporada alta (Semana Santa, verano y fin de año) nos aseguramos de tener inventario suficiente para que nunca te quedes sin hielo.</p>
						</div>
					</div>
					<!-- FAQ 6 -->
					<div class="bg-white dark:bg-gray-800 rounded-xl shadow-md overflow-hidden">
						<button @click="openFaq = openFaq === 6 ? null : 6" class="w-full px-6 py-4 text-left flex items-center justify-between gap-4 cursor-pointer">
							<span class="font-semibold text-gray-900 dark:text-white">¿Los precios del sitio web son los mismos que en tienda?</span>
							<i class="fas fa-chevron-down text-brand-600 dark:text-brand-400 transition-transform duration-200" :class="openFaq === 6 && 'rotate-180'"></i>
						</button>
						<div x-show="openFaq === 6" x-collapse x-cloak class="px-6 pb-4">
							<p class="text-gray-700 dark:text-gray-300">Sí, los precios que ves en nuestra página web son los mismos que manejamos en la tienda física. Actualizamos los precios regularmente para que siempre tengas información confiable. Sin embargo, algunos precios pueden variar por promociones especiales o cambios de los proveedores.</p>
						</div>
					</div>
				</div>
			</section>

			<!-- Sección: Pagos y Entregas -->
			<section class="mb-10">
				<h2 class="text-xl font-bold text-gray-900 dark:text-white mb-4 flex items-center gap-2">
					<i class="fas fa-credit-card text-brand-600 dark:text-brand-400"></i> Pagos y Entregas
				</h2>
				<div class="space-y-3">
					<!-- FAQ 7 -->
					<div class="bg-white dark:bg-gray-800 rounded-xl shadow-md overflow-hidden">
						<button @click="openFaq = openFaq === 7 ? null : 7" class="w-full px-6 py-4 text-left flex items-center justify-between gap-4 cursor-pointer">
							<span class="font-semibold text-gray-900 dark:text-white">¿Aceptan pagos con tarjeta?</span>
							<i class="fas fa-chevron-down text-brand-600 dark:text-brand-400 transition-transform duration-200" :class="openFaq === 7 && 'rotate-180'"></i>
						</button>
						<div x-show="openFaq === 7" x-collapse x-cloak class="px-6 pb-4">
							<p class="text-gray-700 dark:text-gray-300">Aceptamos <strong>efectivo</strong> y <strong>tarjeta de débito y crédito</strong>. Los pagos con tarjeta tienen un <strong>5% de comisión</strong>. Sabemos que no siempre es fácil encontrar un cajero automático en Chabihau, así que ofrecemos la opción de pago con tarjeta para tu comodidad.</p>
						</div>
					</div>
					<!-- FAQ 8 -->
					<div class="bg-white dark:bg-gray-800 rounded-xl shadow-md overflow-hidden">
						<button @click="openFaq = openFaq === 8 ? null : 8" class="w-full px-6 py-4 text-left flex items-center justify-between gap-4 cursor-pointer">
							<span class="font-semibold text-gray-900 dark:text-white">¿Hacen entregas a domicilio?</span>
							<i class="fas fa-chevron-down text-brand-600 dark:text-brand-400 transition-transform duration-200" :class="openFaq === 8 && 'rotate-180'"></i>
						</button>
						<div x-show="openFaq === 8" x-collapse x-cloak class="px-6 pb-4">
							<p class="text-gray-700 dark:text-gray-300"><strong>No realizamos entregas a domicilio.</strong> Te invitamos a visitarnos directamente en la tienda, en la <strong>Calle 21 entre 14 y 16</strong> en Chabihau. Estamos abiertos todos los días de 7:00 AM a 9:00 PM (horario extendido en temporada vacacional).</p>
						</div>
					</div>
					<!-- FAQ 9 -->
					<div class="bg-white dark:bg-gray-800 rounded-xl shadow-md overflow-hidden">
						<button @click="openFaq = openFaq === 9 ? null : 9" class="w-full px-6 py-4 text-left flex items-center justify-between gap-4 cursor-pointer">
							<span class="font-semibold text-gray-900 dark:text-white">¿Puedo hacer pedidos por anticipado para mis vacaciones?</span>
							<i class="fas fa-chevron-down text-brand-600 dark:text-brand-400 transition-transform duration-200" :class="openFaq === 9 && 'rotate-180'"></i>
						</button>
						<div x-show="openFaq === 9" x-collapse x-cloak class="px-6 pb-4">
							<p class="text-gray-700 dark:text-gray-300"><strong>No realizamos pedidos anticipados.</strong> Te recomendamos visitarnos directamente al llegar a Chabihau para surtir tu despensa. Estamos bien surtidos todo el año, y en temporada alta reforzamos nuestro inventario para atenderte mejor.</p>
						</div>
					</div>
				</div>
			</section>

			<!-- Sección: Sobre Chabihau -->
			<section class="mb-10">
				<h2 class="text-xl font-bold text-gray-900 dark:text-white mb-4 flex items-center gap-2">
					<i class="fas fa-umbrella-beach text-brand-600 dark:text-brand-400"></i> Sobre Chabihau
				</h2>
				<div class="space-y-3">
					<!-- FAQ 10 -->
					<div class="bg-white dark:bg-gray-800 rounded-xl shadow-md overflow-hidden">
						<button @click="openFaq = openFaq === 10 ? null : 10" class="w-full px-6 py-4 text-left flex items-center justify-between gap-4 cursor-pointer">
							<span class="font-semibold text-gray-900 dark:text-white">¿Cómo llego a Chabihau?</span>
							<i class="fas fa-chevron-down text-brand-600 dark:text-brand-400 transition-transform duration-200" :class="openFaq === 10 && 'rotate-180'"></i>
						</button>
						<div x-show="openFaq === 10" x-collapse x-cloak class="px-6 pb-4">
							<p class="text-gray-700 dark:text-gray-300">En carro, Chabihau está a aproximadamente <strong>1 hora</strong> de Mérida. Recomendamos ir por <strong>Motul, Telchac Pueblo, Telchac Puerto y San Crisanto</strong>, o tomar rumbo a <strong>Cansahcab</strong> y seguir por Yobaín. También hay <strong>autobús</strong> desde la terminal de Autobuses del Noreste (Calle 67 núm. 529, Centro de Mérida). Si usas GPS, busca "Chabihau, Yucatán". Una vez en el pueblo, nuestra tienda está en la calle principal a dos calles del centro rumbo a Santa Clara, en la <strong>Calle 21 entre 14 y 16</strong>.</p>
							@if($guide)
							<p class="mt-2"><a href="{{ route('blog.show', $guide->slug) }}" class="text-brand-600 dark:text-brand-400 hover:underline">Consulta horarios de autobús y más en la guía de playa y puerto</a></p>
							@endif
						</div>
					</div>
					<!-- FAQ 11 -->
					<div class="bg-white dark:bg-gray-800 rounded-xl shadow-md overflow-hidden">
						<button @click="openFaq = openFaq === 11 ? null : 11" class="w-full px-6 py-4 text-left flex items-center justify-between gap-4 cursor-pointer">
							<span class="font-semibold text-gray-900 dark:text-white">¿Qué actividades hay en Chabihau?</span>
							<i class="fas fa-chevron-down text-brand-600 dark:text-brand-400 transition-transform duration-200" :class="openFaq === 11 && 'rotate-180'"></i>
						</button>
						<div x-show="openFaq === 11" x-collapse x-cloak class="px-6 pb-4">
							<p class="text-gray-700 dark:text-gray-300">Chabihau es un destino ideal para quienes buscan <strong>tranquilidad y naturaleza</strong>. Puedes pasear en <strong>lancha o kayak</strong> por los manglares, <strong>pescar</strong> desde el puente, ver <strong>flamencos</strong> en la ciénaga (sobre todo entre septiembre y octubre y en Semana Santa) y pasar el día en las palapas <strong>Sol, Mar y Arena</strong>. El mar cambia según la temporada: en invierno suele haber oleaje fuerte y sargazo, y en las vacaciones de marzo y abril suele estar en mejor momento. También puedes visitar pueblos cercanos como Santa Clara, San Crisanto, Telchac Puerto y Dzilam de Bravo.</p>
						</div>
					</div>
					<!-- FAQ 12 -->
					<div class="bg-white dark:bg-gray-800 rounded-xl shadow-md overflow-hidden">
						<button @click="openFaq = openFaq === 12 ? null : 12" class="w-full px-6 py-4 text-left flex items-center justify-between gap-4 cursor-pointer">
							<span class="font-semibold text-gray-900 dark:text-white">¿Hay cajeros automáticos o bancos en Chabihau?</span>
							<i class="fas fa-chevron-down text-brand-600 dark:text-brand-400 transition-transform duration-200" :class="openFaq === 12 && 'rotate-180'"></i>
						</button>
						<div x-show="openFaq === 12" x-collapse x-cloak class="px-6 pb-4">
							<p class="text-gray-700 dark:text-gray-300">En Chabihau <strong>no hay cajeros automáticos ni sucursales bancarias</strong>. El cajero más cercano se encuentra en Yobaín (Bienestar, a 15 minutos) o en Motul (BBVA, Banamex, a 30 minutos). Por eso, te recomendamos traer efectivo suficiente o utilizar nuestros métodos de pago electrónico. En Tendejón Azael aceptamos tarjeta (con 5% de comisión) para tu comodidad.</p>
						</div>
					</div>
					<!-- FAQ 13 -->
					<div class="bg-white dark:bg-gray-800 rounded-xl shadow-md overflow-hidden">
						<button @click="openFaq = openFaq === 13 ? null : 13" class="w-full px-6 py-4 text-left flex items-center justify-between gap-4 cursor-pointer">
							<span class="font-semibold text-gray-900 dark:text-white">¿Hay gasolinera en Chabihau?</span>
							<i class="fas fa-chevron-down text-brand-600 dark:text-brand-400 transition-transform duration-200" :class="openFaq === 13 && 'rotate-180'"></i>
						</button>
						<div x-show="openFaq === 13" x-collapse x-cloak class="px-6 pb-4">
							<p class="text-gray-700 dark:text-gray-300"><strong>No hay gasolinera en Chabihau.</strong> Las más cercanas están en Telchac Puerto, Telchac Pueblo, Dzidzantún y a las afueras de Cansahcab, sobre el periférico. Si vienes en carro o moto, carga antes de llegar.</p>
						</div>
					</div>
				</div>
			</section>

			<!-- CTA de contacto -->
			<div class="bg-gradient-to-r from-brand-600 to-brand-700 rounded-2xl shadow-lg p-8 text-center text-white">
				<h2 class="text-xl font-bold mb-3">¿Tienes otra pregunta?</h2>
				<p class="text-brand-50 mb-5">Escríbenos por WhatsApp y con gusto te ayudamos.</p>
				<a href="https://wa.me/+5219911161668" target="_blank" class="inline-flex items-center gap-2 bg-white text-brand-700 font-bold px-6 py-3 rounded-xl hover:bg-brand-50 transition shadow-lg">
					<i class="fab fa-whatsapp text-xl"></i> Enviar mensaje
				</a>
			</div>
		</div>
	</main>

	@include('partials.footer')

	<x-google-translate />
</body>
</html>
