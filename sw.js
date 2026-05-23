// FF MEA FRENCH - Native Service Worker
const CACHE_NAME = 'ff-mea-cache-v1';

// Fichiers statiques de base à mettre en cache
const STATIC_ASSETS = [
  'index.php',
  'style.css',
  'manifest.json',
  'telechargement.php'
];

// Événement d'installation : Mettre en cache les fichiers statiques de base
self.addEventListener('install', (e) => {
  e.waitUntil(
    caches.open(CACHE_NAME).then((cache) => {
      console.log('[Service Worker] Mise en cache des assets statiques');
      return cache.addAll(STATIC_ASSETS);
    }).then(() => self.skipWaiting())
  );
});

// Événement d'activation : Nettoyer les anciens caches
self.addEventListener('activate', (e) => {
  e.waitUntil(
    caches.keys().then((keys) => {
      return Promise.all(
        keys.map((key) => {
          if (key !== CACHE_NAME) {
            console.log('[Service Worker] Suppression de l\'ancien cache:', key);
            return caches.delete(key);
          }
        })
      );
    }).then(() => self.clients.claim())
  );
});

// Événement Fetch : Caching intelligent
self.addEventListener('fetch', (e) => {
  const url = new URL(e.request.url);

  // Ignorer les requêtes vers Firestore, Firebase Auth et les API distantes (laisser le SDK gérer en natif)
  if (url.origin !== self.location.origin || url.pathname.includes('firestore') || url.pathname.includes('googleapis')) {
    return;
  }

  // Stratégie : Cache First pour les assets statiques (CSS, Polices, Images, Manifest)
  if (
    e.request.destination === 'style' ||
    e.request.destination === 'font' ||
    e.request.destination === 'image' ||
    url.pathname.endsWith('.json')
  ) {
    e.respondWith(
      caches.match(e.request).then((cachedResponse) => {
        if (cachedResponse) {
          return cachedResponse;
        }
        return fetch(e.request).then((networkResponse) => {
          return caches.open(CACHE_NAME).then((cache) => {
            cache.put(e.request, networkResponse.clone());
            return networkResponse;
          });
        });
      })
    );
  } else {
    // Stratégie : Network First pour les scripts PHP dynamiques
    e.respondWith(
      fetch(e.request)
        .then((networkResponse) => {
          // Mettre en cache la nouvelle réponse réseau
          return caches.open(CACHE_NAME).then((cache) => {
            cache.put(e.request, networkResponse.clone());
            return networkResponse;
          });
        })
        .catch(() => {
          // Si réseau inaccessible, chercher dans le cache
          return caches.match(e.request).then((cachedResponse) => {
            if (cachedResponse) {
              return cachedResponse;
            }
            // Si pas dans le cache, retourner une page d'accueil d'erreur offline
            return caches.match('telechargement.php');
          });
        })
    );
  }
});

// ==========================================
// INTEGRATION FCM BACKGROUND PUSH
// ==========================================
importScripts('https://www.gstatic.com/firebasejs/10.8.0/firebase-app-compat.js');
importScripts('https://www.gstatic.com/firebasejs/10.8.0/firebase-messaging-compat.js');

const firebaseConfig = {
  apiKey: "AIzaSyB_DNJP6sG1175d_l5zZb9cBxCn8TJRLlU",
  authDomain: "ffmena.firebaseapp.com",
  projectId: "ffmena",
  storageBucket: "ffmena.firebasestorage.app",
  messagingSenderId: "997121393381",
  appId: "1:997121393381:web:4bd673c32333e5559e0a0c"
};

try {
  firebase.initializeApp(firebaseConfig);
  const messaging = firebase.messaging();

  messaging.onBackgroundMessage((payload) => {
    console.log('[sw.js] Notification d\'arrière-plan reçue: ', payload);
    const notificationTitle = payload.notification.title || 'FF MEA FRENCH';
    const notificationOptions = {
      body: payload.notification.body || '',
      icon: 'icons/icon-192.png',
      badge: 'icons/icon-192.png',
      data: {
        url: payload.data ? payload.data.url : 'index.php'
      }
    };
    self.registration.showNotification(notificationTitle, notificationOptions);
  });
} catch (e) {
  console.log("FCM sw initialization skipped or failed: ", e);
}

// Clic sur la notification push
self.addEventListener('notificationclick', (event) => {
  event.notification.close();
  const urlToOpen = event.notification.data ? event.notification.data.url : 'index.php';

  event.waitUntil(
    clients.matchAll({ type: 'window', includeUncontrolled: true }).then((windowClients) => {
      for (var i = 0; i < windowClients.length; i++) {
        var client = windowClients[i];
        if (client.url.indexOf(urlToOpen) !== -1 && 'focus' in client) {
          return client.focus();
        }
      }
      if (clients.openWindow) {
        return clients.openWindow(urlToOpen);
      }
    })
  );
});
