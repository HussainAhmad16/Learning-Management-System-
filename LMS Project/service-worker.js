// Cache name
const CACHE_NAME = 'pwa-cache-v1';

const PRECACHE_ASSETS = [
  '/assets/images/offline.png',
];

// Install event - precaching assets
self.addEventListener('install', event => {
  event.waitUntil(
    caches.open(CACHE_NAME)
      .then(cache => {
        return cache.addAll(PRECACHE_ASSETS);
      })
  );
});

// Fetch event - handle files and offline fallback
self.addEventListener('fetch', event => {
  const url = new URL(event.request.url);

  // Handle file types like PDFs, PNGs, etc.
  if (url.pathname.endsWith('.pdf') || url.pathname.endsWith('.png') || url.pathname.endsWith('.txt')) {
    event.respondWith(
      caches.match(event.request).then(response => {
        return response || fetch(event.request).then(networkResponse => {
          return caches.open(CACHE_NAME).then(cache => {
            cache.put(event.request, networkResponse.clone());
            return networkResponse;
          });
        });
      }).catch(() => {
        // Return the offline image if the request fails
        return caches.match('/assets/images/offline.png');
      })
    );
  } else {
    // Default behavior for other requests
    event.respondWith(
      fetch(event.request)
        .then(response => response)
        .catch(error => {
          console.error('Fetch error:', error);

          // Fallback offline page for navigation
          if (event.request.mode === 'navigate') {
            return new Response(`
              <!DOCTYPE html>
              <html lang="en">
              <head>
                  <meta charset="UTF-8">
                  <title>You Are Offline</title>
                  <style>
                      body { /* Same offline page styling as before */ }
                  </style>
              </head>
              <body>
              <center>
                 <div class="container" style="text-align: center; margin-top: 50px;">
    <!-- Replace image with an HTML icon -->
    <span style="font-size: 100px; color: red;">&#9940;</span>
    <h1>Connection Lost!</h1>
    <p>Please check your internet connection and try again.</p>
    <button class="retry-btn" style="padding: 10px 20px; font-size: 16px;" onclick="location.reload()">Retry</button>
</div>
</center>
              </body>
              </html>
            `, { headers: { 'Content-Type': 'text/html' } });
          } else {
            return caches.match('/assets/images/offline.png');
          }
        })
    );
  }
});
