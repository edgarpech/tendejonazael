<!DOCTYPE html>
<html lang="es" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
	<x-analytics />
    <title>Aviso de Privacidad | Tendejón Azael</title>
    <meta name="description" content="Aviso de privacidad y política de cookies de Tendejón Azael, tienda de abarrotes en Chabihau, Yucatán.">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="{{ url('/aviso-de-privacidad') }}">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url('/aviso-de-privacidad') }}">
    <meta property="og:title" content="Aviso de Privacidad | Tendejón Azael">
    <meta property="og:description" content="Aviso de privacidad y política de cookies de Tendejón Azael, tienda de abarrotes en Chabihau, Yucatán.">
    <meta property="og:image" content="{{ asset('images/brand/og-image.jpg') }}">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:image:alt" content="Tendejón Azael - Chabihau, Yucatán">
    <meta property="og:site_name" content="Tendejón Azael">
    <meta property="og:locale" content="es_MX">

    <!-- Meta Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="Aviso de Privacidad | Tendejón Azael">
    <meta name="twitter:description" content="Aviso de privacidad y política de cookies de Tendejón Azael, Chabihau.">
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
    </style>
</head>
<body x-data="{ darkMode: document.documentElement.classList.contains('dark') }" class="antialiased bg-gray-50 dark:bg-gray-900 transition-colors duration-300">

    @include('partials.site-header')

    <!-- Content -->
    <main class="pt-24 pb-12">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <h1 class="text-2xl md:text-3xl font-bold text-gray-900 dark:text-white mb-6">Aviso de Privacidad</h1>
            <p class="text-xs text-gray-500 dark:text-gray-400 mb-6">Última actualización: 28 de noviembre de 2026</p>

            <div class="space-y-8 text-sm md:text-base leading-relaxed">

                <!-- Responsable -->
                <section>
                    <h2 class="text-xl font-bold text-gray-900 dark:text-white mb-2">1. Responsable de los datos</h2>
                    <p class="text-gray-700 dark:text-gray-300">
                        <strong>Tendejón Azael</strong>, con domicilio en Chabihau, Yobaín, Yucatán, México, es responsable del tratamiento de los datos personales que pudieran recopilarse a través de este sitio web.
                    </p>
                </section>

                <!-- Datos que se recopilan -->
                <section>
                    <h2 class="text-xl font-bold text-gray-900 dark:text-white mb-2">2. Datos que recopilamos</h2>
                    <p class="text-gray-700 dark:text-gray-300 mb-3">
                        Este sitio web es de carácter <strong>informativo</strong> y no requiere registro ni recopila datos personales directamente. Sin embargo, de forma automática podemos recibir:
                    </p>
                    <ul class="list-disc pl-6 space-y-2 text-gray-700 dark:text-gray-300">
                        <li><strong>Datos de navegación:</strong> dirección IP, tipo de navegador, sistema operativo, páginas visitadas, tiempo de permanencia y fecha/hora de acceso.</li>
                        <li><strong>Cookies:</strong> pequeños archivos de texto almacenados en tu dispositivo para recordar tus preferencias y medir las visitas.</li>
                    </ul>
                </section>

                <!-- Finalidad -->
                <section>
                    <h2 class="text-xl font-bold text-gray-900 dark:text-white mb-2">3. Finalidad del tratamiento</h2>
                    <p class="text-gray-700 dark:text-gray-300 mb-3">Los datos recopilados se utilizan para:</p>
                    <ul class="list-disc pl-6 space-y-2 text-gray-700 dark:text-gray-300">
                        <li>Analizar el tráfico y comportamiento de navegación para mejorar el sitio web (Google Analytics).</li>
                        <li>Garantizar el correcto funcionamiento del sitio web.</li>
                    </ul>
                </section>

                <!-- Cookies -->
                <section>
                    <h2 class="text-xl font-bold text-gray-900 dark:text-white mb-2">4. Política de Cookies</h2>
                    <p class="text-gray-700 dark:text-gray-300 mb-3">Este sitio utiliza los siguientes tipos de cookies:</p>

                    <div class="overflow-x-auto rounded-xl border border-gray-200 dark:border-gray-700">
                        <table class="w-full min-w-[34rem] text-sm text-left">
                            <thead class="bg-gray-100 dark:bg-gray-800">
                                <tr>
                                    <th class="px-5 py-4 font-semibold text-gray-900 dark:text-white">Tipo</th>
                                    <th class="px-5 py-4 font-semibold text-gray-900 dark:text-white">Finalidad</th>
                                    <th class="px-5 py-4 font-semibold text-gray-900 dark:text-white">Duración</th>
                                </tr>
                            </thead>
                            <tbody class="text-gray-700 dark:text-gray-300">
                                <tr class="border-t border-gray-200 dark:border-gray-700">
                                    <td class="px-5 py-4 font-medium">Esenciales</td>
                                    <td class="px-5 py-4">Funcionamiento básico del sitio (modo oscuro, preferencias de idioma).</td>
                                    <td class="px-5 py-4">Sesión / Persistentes</td>
                                </tr>
                                <tr class="border-t border-gray-200 dark:border-gray-700">
                                    <td class="px-5 py-4 font-medium">Analíticas</td>
                                    <td class="px-5 py-4">Google Analytics: estadísticas de uso y tráfico del sitio.</td>
                                    <td class="px-5 py-4">Hasta 2 años</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <p class="text-gray-700 dark:text-gray-300 mt-4">
                        Puedes configurar tu navegador para rechazar cookies o eliminar las existentes. Ten en cuenta que desactivar cookies puede afectar la funcionalidad del sitio.
                    </p>
                </section>

                <!-- Terceros -->
                <section>
                    <h2 class="text-xl font-bold text-gray-900 dark:text-white mb-2">5. Servicios de terceros</h2>
                    <p class="text-gray-700 dark:text-gray-300 mb-3">Este sitio utiliza los siguientes servicios de terceros que pueden recopilar información:</p>
                    <ul class="list-disc pl-6 space-y-2 text-gray-700 dark:text-gray-300">
                        <li><strong>Google Analytics:</strong> para análisis de tráfico web. <a href="https://policies.google.com/privacy" target="_blank" rel="noopener" class="text-brand-600 dark:text-brand-400 hover:underline">Política de privacidad de Google</a>.</li>
                        <li><strong>Google Maps:</strong> para mostrar la ubicación de nuestra tienda.</li>
                    </ul>
                </section>

                <!-- Derechos ARCO -->
                <section>
                    <h2 class="text-xl font-bold text-gray-900 dark:text-white mb-2">6. Derechos ARCO</h2>
                    <p class="text-gray-700 dark:text-gray-300 mb-3">
                        De acuerdo con la Ley Federal de Protección de Datos Personales en Posesión de los Particulares (LFPDPPP), tienes derecho a:
                    </p>
                    <ul class="list-disc pl-6 space-y-2 text-gray-700 dark:text-gray-300">
                        <li><strong>Acceder</strong> a tus datos personales.</li>
                        <li><strong>Rectificar</strong> datos inexactos o incompletos.</li>
                        <li><strong>Cancelar</strong> el tratamiento de tus datos.</li>
                        <li><strong>Oponerte</strong> al tratamiento de tus datos para fines específicos.</li>
                    </ul>
                    <p class="text-gray-700 dark:text-gray-300 mt-3">
                        Para ejercer estos derechos, puedes contactarnos a través de nuestro WhatsApp: <a href="https://wa.me/+5219911161668" target="_blank" class="text-brand-600 dark:text-brand-400 hover:underline">+52 1 991 116 1668</a>.
                    </p>
                </section>

                <!-- Cambios -->
                <section>
                    <h2 class="text-xl font-bold text-gray-900 dark:text-white mb-2">7. Cambios al aviso de privacidad</h2>
                    <p class="text-gray-700 dark:text-gray-300">
                        Nos reservamos el derecho de modificar este aviso de privacidad en cualquier momento. Cualquier cambio será publicado en esta misma página con la fecha de actualización correspondiente.
                    </p>
                </section>

                <!-- Consentimiento -->
                <section class="bg-brand-50 dark:bg-brand-900/20 rounded-xl p-6 md:p-8 border border-brand-200 dark:border-brand-800">
                    <h2 class="text-xl font-bold text-gray-900 dark:text-white mb-2">8. Consentimiento</h2>
                    <p class="text-gray-700 dark:text-gray-300">
                        Al navegar en este sitio web, aceptas el uso de cookies y el tratamiento de datos conforme a lo descrito en este aviso de privacidad. Si eliges «Rechazar» en el aviso de cookies, no se activa Google Analytics. También puedes configurar tu navegador para bloquear las cookies.
                    </p>
                </section>

            </div>
        </div>
    </main>

    @include('partials.footer')


</body>
</html>
