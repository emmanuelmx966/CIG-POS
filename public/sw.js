/**
 * CIG-POS - Service Worker
 *
 * @module sw
 * @version 0.1.0-dev.1
 * @since 0.1.0-dev.1
 */

const CACHE_NAME = 'cig-pos-v0.1.0-dev.1';
const STATIC_ASSETS = [
    '/',
    '/assets/css/core.css',
    '/assets/css/themes/light.css',
    '/assets/css/themes/dark.css',
    '/assets/js/core/app.js',
    '/assets/js/core/router.js',
    '/assets/js/core/i18n.js',
    '/assets/js/core/theme.js',
    '/assets/i18n/es.json',
    '/assets/i18n/en.json',
    '/manifest.json'
];

/**
 * Instalación: precache de activos estáticos.
 */
self.addEventListener('install', (event) => {
    event.waitUntil(
        caches.open(CACHE_NAME).then((cache) => {
            return cache.addAll(STATIC_ASSETS);
        })
    );
    self.skipWaiting();
});

/**
 * Activación: limpieza de caches antiguos.
 */
self.addEventListener('activate', (event) => {
    event.waitUntil(
        caches.keys().then((keys) => {
            return Promise.all(
                keys.filter((key) => key !== CACHE_NAME)
                    .map((key) => caches.delete(key))
            );
        })
    );
    self.clients.claim();
});

/**
 * Fetch: estrategia stale-while-revalidate.
 */
self.addEventListener('fetch', (event) => {
    if (event.request.method !== 'GET') {
        return;
    }

    event.respondWith(
        caches.match(event.request).then((cached) => {
            const fetchPromise = fetch(event.request).then((response) => {
                if (response && response.status === 200) {
                    const clone = response.clone();
                    caches.open(CACHE_NAME).then((cache) => {
                        cache.put(event.request, clone);
                    });
                }
                return response;
            }).catch(() => cached);

            return cached || fetchPromise;
        })
    );
});
