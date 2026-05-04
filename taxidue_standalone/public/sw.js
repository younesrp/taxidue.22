const CACHE_NAME = 'taxi-admin-v4';
const ASSETS_TO_CACHE = [
  '/admin/due',
  '/manifest.json',
  '/image/image2.png'
];

// Installation
self.addEventListener('install', event => {
  event.waitUntil(
    caches.open(CACHE_NAME).then(cache => {
      return cache.addAll(ASSETS_TO_CACHE).catch(err => {
        console.warn('Cache addAll failed (some assets missing):', err);
      });
    })
  );
  self.skipWaiting();
});

// Activation - clean old caches
self.addEventListener('activate', event => {
  event.waitUntil(
    caches.keys().then(cacheNames => {
      return Promise.all(
        cacheNames.filter(name => name !== CACHE_NAME).map(name => caches.delete(name))
      );
    })
  );
  self.clients.claim();
});

// Network-first fetch strategy
self.addEventListener('fetch', event => {
  if (event.request.method !== 'GET') return;
  
  // Skip API/polling calls - always go to network
  if (event.request.url.includes('check-new-reservations') || 
      event.request.url.includes('/api/') ||
      event.request.url.includes('csrf')) {
    return;
  }

  event.respondWith(
    fetch(event.request)
      .then(response => {
        if (response.ok) {
          const responseClone = response.clone();
          caches.open(CACHE_NAME).then(cache => {
            cache.put(event.request, responseClone);
          });
        }
        return response;
      })
      .catch(() => {
        return caches.match(event.request);
      })
  );
});

// ===== NOTIFICATION SYSTEM =====

// Handle messages from the client (polling detected new reservations)
self.addEventListener('message', event => {
  if (event.data && event.data.type === 'SHOW_NOTIFICATION') {
    const title = event.data.title || '🚕 Taxi DUE - Nouvelle Réservation';
    const options = {
      body: event.data.body || 'Nouvelle réservation reçue!',
      icon: '/image/image2.png',
      badge: '/image/image2.png',
      vibrate: [300, 100, 300, 100, 300],
      tag: 'taxi-reservation-' + Date.now(),
      renotify: true,
      requireInteraction: true,
      silent: false,
      data: {
        url: event.data.url || '/admin/due',
        timestamp: Date.now()
      },
      actions: [
        {
          action: 'open',
          title: '📋 Voir',
          icon: '/image/image2.png'
        },
        {
          action: 'dismiss',
          title: '✕ Fermer'
        }
      ]
    };

    event.waitUntil(
      self.registration.showNotification(title, options)
    );
  }

  // Background polling command from the client
  if (event.data && event.data.type === 'START_POLLING') {
    // Store the polling config
    self.pollingConfig = {
      url: event.data.url,
      interval: event.data.interval || 10000,
      lastCheck: event.data.lastCheck
    };
  }

  // Update last check timestamp
  if (event.data && event.data.type === 'UPDATE_LAST_CHECK') {
    if (self.pollingConfig) {
      self.pollingConfig.lastCheck = event.data.lastCheck;
    }
  }
});

// Handle notification click
self.addEventListener('notificationclick', event => {
  event.notification.close();

  if (event.action === 'dismiss') return;

  const targetUrl = event.notification.data?.url || '/admin/due';

  event.waitUntil(
    clients.matchAll({ type: 'window', includeUncontrolled: true }).then(clientList => {
      // Try to focus an existing window
      for (const client of clientList) {
        if (client.url.includes('/admin') && 'focus' in client) {
          client.postMessage({ type: 'RELOAD_DATA' });
          return client.focus();
        }
      }
      // Open a new window if none found
      return clients.openWindow(targetUrl);
    })
  );
});

// Handle notification close
self.addEventListener('notificationclose', event => {
  console.log('[SW] Notification closed');
});

// Background sync (optional - for when connection is restored)
self.addEventListener('sync', event => {
  if (event.tag === 'check-reservations') {
    event.waitUntil(checkForNewReservations());
  }
});

// Periodic background sync (for newer browsers)
self.addEventListener('periodicsync', event => {
  if (event.tag === 'check-reservations-periodic') {
    event.waitUntil(checkForNewReservations());
  }
});

// Check for new reservations from the Service Worker itself
async function checkForNewReservations() {
  if (!self.pollingConfig) return;

  try {
    const url = `${self.pollingConfig.url}?last_check=${encodeURIComponent(self.pollingConfig.lastCheck)}`;
    const response = await fetch(url, {
      headers: { 'Accept': 'application/json' }
    });

    if (!response.ok) return;

    const data = await response.json();

    if (data.new_count > 0) {
      // Show the notification
      await self.registration.showNotification('🚕 Taxi DUE - Nouvelle Réservation', {
        body: `${data.new_count} nouvelle(s) réservation(s) reçue(s)!`,
        icon: '/image/image2.png',
        badge: '/image/image2.png',
        vibrate: [300, 100, 300, 100, 300],
        tag: 'taxi-reservation-bg-' + Date.now(),
        renotify: true,
        requireInteraction: true,
        silent: false,
        data: { url: '/admin/due', timestamp: Date.now() },
        actions: [
          { action: 'open', title: '📋 Voir' },
          { action: 'dismiss', title: '✕ Fermer' }
        ]
      });

      // Update the last check time
      if (data.timestamp) {
        self.pollingConfig.lastCheck = data.timestamp;
      }

      // Notify all clients to refresh
      const allClients = await clients.matchAll();
      allClients.forEach(client => {
        client.postMessage({ type: 'RELOAD_DATA', new_count: data.new_count });
      });
    }
  } catch (error) {
    console.error('[SW] Background check failed:', error);
  }
}
