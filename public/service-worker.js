// Retain this URL so previously installed service workers can retire themselves.
self.addEventListener('install', (event) => {
    event.waitUntil(self.skipWaiting());
});

self.addEventListener('activate', (event) => {
    event.waitUntil((async () => {
        try {
            const cacheNames = await caches.keys();
            await Promise.all(cacheNames
                .filter((name) => name.startsWith('isko-brasil-pwa-static-'))
                .map((name) => caches.delete(name)));
        } finally {
            await self.registration.unregister();
        }
    })());
});
