const STATIC_CACHE = 'ramesan-static-v3';
const PAGES_CACHE = 'ramesan-pages-v1';
const OFFLINE_PAGE = '/offline.html';

// Berkas dasar yang disimpan saat instalasi
const APP_ASSETS = [
    '/offline.html',
    '/manifest.webmanifest'
];

// Halaman aplikasi yang disimpan setelah berhasil dibuka
const APP_PAGES = [
    '/home-kasir',
    '/home-owner',
    '/owner/prediksi',
    '/owner/menu'
];

// 1. INSTALL
self.addEventListener('install', (event) => {
    event.waitUntil(
        caches.open(STATIC_CACHE)
            .then((cache) => cache.addAll(APP_ASSETS))
            .then(() => self.skipWaiting())
    );
});

// 2. ACTIVATE
self.addEventListener('activate', (event) => {
    event.waitUntil(
        caches.keys()
            .then((names) => Promise.all(
                names
                    .filter((name) =>
                        name.startsWith('ramesan-') &&
                        name !== STATIC_CACHE &&
                        name !== PAGES_CACHE
                    )
                    .map((name) => caches.delete(name))
            ))
            .then(() => self.clients.claim())
    );
});

function bolehDisimpan(url, response) {
    return APP_PAGES.includes(url.pathname) &&
        response.status === 200 &&
        response.type === 'basic' &&
        (response.headers.get('Content-Type') || '').includes('text/html');
}

// 3. NAVIGASI: jaringan dulu, cadangan dari cache halaman
async function tanganiNavigasi(event, url) {
    try {
        const response = await fetch(event.request);

        // Pengguna keluar atau sesi berakhir: hapus halaman yang tersimpan
        if (url.pathname === '/login') {
            await caches.delete(PAGES_CACHE);
            return response;
        }

        if (bolehDisimpan(url, response)) {
            const salinan = response.clone();

            event.waitUntil(
                caches.open(PAGES_CACHE)
                    .then((cache) => cache.put(url.pathname, salinan))
            );
        }

        return response;
    } catch (error) {
        const pages = await caches.open(PAGES_CACHE);
        let halaman = await pages.match(url.pathname);

        // Aplikasi dibuka dari layar utama (start_url '/')
        if (!halaman && url.pathname === '/') {
            halaman = (await pages.match('/home-kasir')) ||
                (await pages.match('/home-owner'));
        }

        if (halaman) {
            return halaman;
        }

        const halamanOffline = await caches.match(OFFLINE_PAGE);

        if (halamanOffline) {
            return halamanOffline;
        }

        return new Response('Koneksi internet terputus.', {
            status: 503,
            headers: { 'Content-Type': 'text/plain; charset=utf-8' }
        });
    }
}

// 4. FETCH
self.addEventListener('fetch', (event) => {
    const request = event.request;
    const url = new URL(request.url);

    if (request.method !== 'GET') {
        return;
    }

    if (url.origin !== self.location.origin) {
        return;
    }

    if (request.mode === 'navigate') {
        event.respondWith(tanganiNavigasi(event, url));
        return;
    }

    // Jangan cache data pribadi (JSON grafik, prediksi, transaksi, dan lainnya)
    const privatePaths = [
        '/login',
        '/logout',
        '/home-kasir',
        '/home-owner',
        '/owner',
        '/kasir'
    ];

    const isPrivatePath = privatePaths.some((path) =>
        url.pathname === path || url.pathname.startsWith(path + '/')
    );

    if (isPrivatePath) {
        return;
    }

    // 5. CACHE FIRST UNTUK ASET STATIS
    const isStaticAsset = ['style', 'script', 'image', 'font']
        .includes(request.destination);

    if (isStaticAsset) {
        event.respondWith(
            caches.match(request).then((cachedResponse) => {
                if (cachedResponse) {
                    return cachedResponse;
                }

                return fetch(request).then((response) => {
                    if (response.ok && response.type === 'basic') {
                        const salinan = response.clone();

                        caches.open(STATIC_CACHE)
                            .then((cache) => cache.put(request, salinan));
                    }

                    return response;
                });
            })
        );
    }
});