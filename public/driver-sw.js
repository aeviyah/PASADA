// Network first, cached copy when offline. Only the offline page and its assets.
const CACHE = 'pasada-driver-v2';
// Never cache the authenticated manifest page: it contains private rider names.
const FILES = ['/css/pasada-ui.css', '/js/pasada-offline.js', '/img/pasada.svg'];

self.addEventListener('install', (event) => {
    event.waitUntil(caches.open(CACHE).then((cache) => cache.addAll(FILES)).then(() => self.skipWaiting()));
});

self.addEventListener('activate', (event) => event.waitUntil(self.clients.claim()));

self.addEventListener('fetch', (event) => {
    const url = new URL(event.request.url);
    if (event.request.method !== 'GET' || !FILES.includes(url.pathname)) return;

    event.respondWith(
        fetch(event.request)
            .then((response) => {
                // Never store a login redirect or an error in place of the page.
                if (response.ok && !response.redirected) {
                    const copy = response.clone();
                    caches.open(CACHE).then((cache) => cache.put(url.pathname, copy));
                }
                return response;
            })
            .catch(() => caches.match(url.pathname)),
    );
});
