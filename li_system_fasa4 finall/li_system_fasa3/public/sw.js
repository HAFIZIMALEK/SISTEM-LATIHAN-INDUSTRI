/* Service worker Sistem LI.
 * - Halaman (HTML) sentiasa diambil dari rangkaian (data peribadi tidak disimpan dalam cache);
 *   jika luar talian, papar offline.html.
 * - Aset statik (ikon, Bootstrap CDN, fon) guna stale-while-revalidate. */
const VERSION = 'li-v1';
const STATIC = 'li-static-' + VERSION;
const PRECACHE = ['/offline.html', '/icons/icon-192.png', '/icons/icon-512.png', '/manifest.webmanifest'];

self.addEventListener('install', (e) => {
    e.waitUntil(caches.open(STATIC).then((c) => c.addAll(PRECACHE)).then(() => self.skipWaiting()));
});

self.addEventListener('activate', (e) => {
    e.waitUntil(
        caches.keys()
            .then((keys) => Promise.all(keys.filter((k) => k.startsWith('li-static-') && k !== STATIC).map((k) => caches.delete(k))))
            .then(() => self.clients.claim())
    );
});

const CDN_HOSTS = ['cdn.jsdelivr.net', 'fonts.googleapis.com', 'fonts.gstatic.com'];

self.addEventListener('fetch', (e) => {
    const req = e.request;
    if (req.method !== 'GET') return;
    const url = new URL(req.url);

    // Navigasi halaman: rangkaian dahulu, offline.html jika gagal
    if (req.mode === 'navigate') {
        e.respondWith(fetch(req).catch(() => caches.match('/offline.html')));
        return;
    }

    const isStatic = (url.origin === location.origin && (url.pathname.startsWith('/icons/') || url.pathname.startsWith('/build/') || url.pathname === '/manifest.webmanifest'))
        || CDN_HOSTS.includes(url.hostname);
    if (!isStatic) return; // semua yang lain (termasuk gambar profil, PDF) terus ke rangkaian

    e.respondWith(
        caches.open(STATIC).then((cache) =>
            cache.match(req).then((hit) => {
                const net = fetch(req).then((res) => {
                    if (res && (res.ok || res.type === 'opaque')) cache.put(req, res.clone());
                    return res;
                }).catch(() => hit);
                return hit || net;
            })
        )
    );
});
