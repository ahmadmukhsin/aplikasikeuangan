const CACHE_NAME = 'duitbang-cache-v1';
const urlsToCache = [
  '/',
  '/offline.html'
];

// Install SW
self.addEventListener('install', function (event) {
  event.waitUntil(
    caches.open(CACHE_NAME)
      .then(function (cache) {
        return cache.addAll(urlsToCache);
      })
  );
});

// Fetch
self.addEventListener('fetch', function (event) {
  event.respondWith(
    fetch(event.request).catch(() => caches.match(event.request).then(response => {
      return response || caches.match('/offline.html');
    }))
  );
});