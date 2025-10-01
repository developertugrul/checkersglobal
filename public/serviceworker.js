// service-worker.js
const CACHE_VERSION = 'v1';                         // Versiyonu siz arttırın
const STATIC_CACHE  = `pwa-${CACHE_VERSION}`;
const ASSETS = [
    '/css/app.css',
    '/js/app.js',
    // (Opsiyonel) '/offline.html'
];

// Kurulum: yalnızca belirlediğimiz varlıkları önbelleğe al
self.addEventListener('install', (event) => {
    self.skipWaiting();
    event.waitUntil(
        caches.open(STATIC_CACHE).then((cache) => cache.addAll(ASSETS))
    );
});

// Aktivasyon: eski versiyon cache’leri temizle
self.addEventListener('activate', (event) => {
    event.waitUntil(
        (async () => {
            const names = await caches.keys();
            await Promise.all(
                names
                    .filter((name) => name.startsWith('pwa-') && name !== STATIC_CACHE)
                    .map((name) => caches.delete(name))
            );
            await self.clients.claim();
        })()
    );
});

// İstekler: Network-first, offline iken cache'e düş
self.addEventListener('fetch', (event) => {
    const { request } = event;

    // Sadece GET ve aynı origin (kendi siteniz) için yönet
    if (request.method !== 'GET') return;

    const url = new URL(request.url);
    if (url.origin !== self.location.origin) return;

    // Yalnızca CSS/JS gibi statik varlıkları cache’te tutalım
    const isStaticAsset =
        ['script', 'style'].includes(request.destination) ||
        ASSETS.includes(url.pathname);

    if (!isStaticAsset) return; // Diğer istekleri SW dokunmadan geçirsin

    event.respondWith(
        (async () => {
            try {
                // Online: en günceli getir (tarayıcı HTTP cache’ini by-pass etmek için no-store)
                const networkResponse = await fetch(request, { cache: 'no-store' });

                // Başarılıysa cache'i güncelle ki offline’da kullanabilelim
                const cache = await caches.open(STATIC_CACHE);
                cache.put(request, networkResponse.clone());

                return networkResponse;
            } catch (err) {
                // Offline: varsa cache’den ver
                const cache = await caches.open(STATIC_CACHE);
                const cached = await cache.match(request);
                if (cached) return cached;

                // (Opsiyonel) offline fallback sayfanız varsa:
                // return cache.match('/offline.html');

                // Yoksa basit bir yanıt dön
                return new Response('Offline', {
                    status: 503,
                    headers: { 'Content-Type': 'text/plain' },
                });
            }
        })()
    );
});
