// Service Worker PWA - AMANKAN
// Referensi: https://web.dev/learn/pwa/service-workers & laravel-pwa-service-worker
// Strategi:
// 1. Pre-cache aset statis & halaman offline saat install
// 2. Network-First dengan offline fallback untuk navigasi halaman
// 3. Cache-First untuk aset statis (JS, CSS, ikon, gambar)

const CACHE_VERSION = 'amankan-pwa-v1';
const OFFLINE_URL = '/offline.html';

const PRECACHE_ASSETS = [
    OFFLINE_URL,
    '/manifest.webmanifest',
    '/assets/icons/lambang.svg',
    '/js/laporan.js',
];

// 1. Install: simpan aset dasar & halaman fallback offline ke Cache Storage
self.addEventListener('install', (event) => {
    event.waitUntil(
        caches.open(CACHE_VERSION).then((cache) => cache.addAll(PRECACHE_ASSETS))
    );
    self.skipWaiting();
});

// 2. Activate: hapus cache versi lama agar tidak menumpuk
self.addEventListener('activate', (event) => {
    event.waitUntil(
        caches.keys().then((keys) =>
            Promise.all(
                keys
                    .filter((key) => key !== CACHE_VERSION)
                    .map((key) => caches.delete(key))
            )
        )
    );
    self.clients.claim();
});

// 3. Fetch: cegat permintaan jaringan
self.addEventListener('fetch', (event) => {
    const { request } = event;

    // Hanya tangani method GET & origin yang sama (agar POST form/CSRF aman)
    if (request.method !== 'GET') return;

    const url = new URL(request.url);
    if (url.origin !== self.location.origin) return;

    // A. Navigasi halaman HTML -> Network-First, jika offline tampilkan offline.html
    if (request.mode === 'navigate') {
        event.respondWith(
            fetch(request).catch(() => caches.match(OFFLINE_URL))
        );
        return;
    }

    // B. Aset statis -> Cache-First, jika belum ada ambil dari jaringan lalu simpan
    const isStaticAsset = /\.(?:css|js|svg|png|jpg|jpeg|webp|ico|webmanifest)$/i.test(url.pathname);
    if (isStaticAsset) {
        event.respondWith(
            caches.match(request).then((cachedResponse) => {
                if (cachedResponse) {
                    return cachedResponse;
                }
                return fetch(request).then((networkResponse) => {
                    if (networkResponse && networkResponse.status === 200) {
                        const responseClone = networkResponse.clone();
                        caches.open(CACHE_VERSION).then((cache) => {
                            cache.put(request, responseClone);
                        });
                    }
                    return networkResponse;
                });
            })
        );
    }
});
