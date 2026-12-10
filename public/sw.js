// Public-site PWA cache. Never cache authenticated panels, private files, printouts or Livewire responses.
const CACHE = 'pasada-public-v3';
const SHELL = ['/', '/trips', '/routes', '/fleet', '/help', '/css/pasada-ui.css', '/css/pasada-rb.css', '/js/pasada-fx.js', '/js/pasada-app.js', '/js/pasada-chat.js', '/images/favicon.svg', '/faq-passenger.json', '/faq-driver.json', '/faq-admin.json', '/faq-auditor.json', '/offline.html'];
const PUBLIC_PATHS = new Set(['/', '/trips', '/routes', '/fleet', '/help']);
self.addEventListener('install', (event) => {
  event.waitUntil(caches.open(CACHE).then((cache) => cache.addAll(SHELL)).then(() => self.skipWaiting()));
});
self.addEventListener('activate', (event) => {
  event.waitUntil(caches.keys().then((keys) => Promise.all(keys.filter((key) => key.startsWith('pasada-public-') && key !== CACHE).map((key) => caches.delete(key)))).then(() => self.clients.claim()));
});
self.addEventListener('fetch', (event) => {
  const request = event.request;
  if (request.method !== 'GET') return;
  const url = new URL(request.url);
  if (url.origin !== self.location.origin) return;
  // Cache only known public pages without query strings and public static assets.
  const isPublicPage = PUBLIC_PATHS.has(url.pathname) && !url.search;
  const isStaticAsset = url.pathname.startsWith('/css/') || url.pathname.startsWith('/js/') || url.pathname.startsWith('/images/') || /^\/faq-(passenger|driver|admin|auditor)\.json$/.test(url.pathname);
  if (!isPublicPage && !isStaticAsset) return;
  event.respondWith(fetch(request).then((response) => {
    if (response.ok && !response.redirected) caches.open(CACHE).then((cache) => cache.put(request, response.clone()));
    return response;
  }).catch(() => caches.match(request).then((cached) => cached || caches.match('/offline.html'))));
});
