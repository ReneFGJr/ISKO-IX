const CACHE_NAME = 'isko-brasil-pwa-static-v1';
const SCHEDULE_PATH = /(?:^|\/)(?:index\.php\/)?programacao(?:\/agenda)?\/?$/;
const STATIC_ASSET_PATH = /\/assets\/(?:css\/site\.css|js\/(?:event-schedule|pwa)\.js|pwa\/icon-(?:180|192|512)\.png)$/;

self.addEventListener('install', (event) => {
    event.waitUntil(self.skipWaiting());
});

self.addEventListener('activate', (event) => {
    event.waitUntil((async () => {
        const cacheNames = await caches.keys();
        await Promise.all(
            cacheNames
                .filter((name) => name.startsWith('isko-brasil-pwa-static-') && name !== CACHE_NAME)
                .map((name) => caches.delete(name)),
        );
        await self.clients.claim();
    })());
});

self.addEventListener('fetch', (event) => {
    const request = event.request;
    const url = new URL(request.url);

    if (request.method !== 'GET' || url.origin !== self.location.origin) {
        return;
    }

    if (request.mode === 'navigate' && SCHEDULE_PATH.test(url.pathname)) {
        event.respondWith(fetch(request, {cache: 'no-store'}));
        return;
    }

    if (!STATIC_ASSET_PATH.test(url.pathname)) {
        return;
    }

    event.respondWith((async () => {
        const cache = await caches.open(CACHE_NAME);
        let response;

        try {
            response = await fetch(request, {cache: 'no-store'});
        } catch (networkError) {
            const cachedResponse = await cache.match(request);

            if (cachedResponse) {
                return cachedResponse;
            }

            throw networkError;
        }

        if (response.ok && response.type === 'basic') {
            try {
                await cache.put(request, response.clone());
            } catch (cacheError) {
                console.error('Unable to cache a public PWA asset.', cacheError);
            }
        }

        return response;
    })());
});
