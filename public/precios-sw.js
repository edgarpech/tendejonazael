// Guarda la pantalla de consulta de precios en el teléfono para que abra sin internet.
// Los precios NO pasan por aquí: la página los guarda por su cuenta.
const CACHE = 'precios-v2';
const FILES = [
	'precios',
	'precios.webmanifest',
	'vendor/zxing/zxing-browser.min.js',
	'images/brand/icon-192.png',
	'images/brand/isotipo.svg',
	'vendor/fonts/inter/inter-latin.woff2',
	'apple-touch-icon.png',
].map((path) => new URL(path, self.location).href);

self.addEventListener('install', (event) => {
	event.waitUntil(caches.open(CACHE).then((c) => c.addAll(FILES)).then(() => self.skipWaiting()));
});

self.addEventListener('activate', (event) => {
	event.waitUntil(
		caches.keys()
			.then((keys) => Promise.all(keys.filter((k) => k.startsWith('precios-') && k !== CACHE).map((k) => caches.delete(k))))
			.then(() => self.clients.claim())
	);
});

// Responde al instante con la copia guardada y la renueva por detrás cuando hay red.
self.addEventListener('fetch', (event) => {
	const url = event.request.url.split('?')[0];
	if (event.request.method !== 'GET' || !FILES.includes(url)) return;

	const cache = caches.open(CACHE);
	const fresh = cache.then((c) => fetch(event.request).then(async (res) => {
		if (res.ok && !res.redirected) await c.put(url, res.clone());
		return res;
	}));

	event.waitUntil(fresh.catch(() => {}));
	event.respondWith(cache.then((c) => c.match(url)).then((hit) => hit || fresh));
});
