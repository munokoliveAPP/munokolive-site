self.addEventListener('install', function (e) { self.skipWaiting(); });
self.addEventListener('activate', function (e) { e.waitUntil(self.clients.claim()); });

self.addEventListener('push', function (e) {
  var data = {};
  try { data = e.data ? e.data.json() : {}; } catch (err) { data = { body: e.data ? e.data.text() : '' }; }
  var isEn = data.lang === 'en' || /[?&]lang=en(?:&|$)/.test((data.url || '') + '') || /[?&]lang=en(?:&|$)/.test(location.search || '');
  var title = data.title || (isEn ? 'Munokolive Chat' : 'Munokolive Tchat');
  var options = {
    body: data.body || (isEn ? 'New message' : 'Nouveau message'),
    icon: data.icon || '/wp-content/themes/munokolive-theme/assets/img/avatar-default.svg',
    badge: data.badge || '/wp-content/themes/munokolive-theme/assets/img/avatar-default.svg',
    tag: data.tag || 'mk-chat',
    renotify: true,
    data: { url: data.url || '/tchat/' }
  };
  e.waitUntil(self.registration.showNotification(title, options));
});

self.addEventListener('notificationclick', function (e) {
  e.notification.close();
  var url = (e.notification.data && e.notification.data.url) || '/tchat/';
  e.waitUntil(
    self.clients.matchAll({ type: 'window', includeUncontrolled: true }).then(function (clients) {
      for (var i = 0; i < clients.length; i++) {
        if (clients[i].url.indexOf(url) !== -1 && 'focus' in clients[i]) {
          return clients[i].focus();
        }
      }
      if (self.clients.openWindow) return self.clients.openWindow(url);
    })
  );
});
