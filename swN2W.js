var CACHE_NAME = 'n2w-cache-v1';
var urlsToCache = [
    
    'swN2W.js',
    'manifesto.json',
    'scripts/base.js',
	'scripts/suporte.js',
    'favicon.png',
    'icone_1x.png',
    'icone_2x.png',
	'icone_3x.png',
    'icone_4x.png',
	'icone_10x.png'
	    
];
//console.log('loading sw');

self.addEventListener('install', function(event) {
    // Perform install steps
    //console.log('installing sw');
    event.waitUntil(
        caches.open(CACHE_NAME).then(function(cache) {
                //console.log('Opened cache');
                var x = cache.addAll(urlsToCache);
                console.log('cache added');
                return x;
            })
    );
});

self.addEventListener('fetch', function(event) {

    event.respondWith(
        caches.match(event.request).then(function(response) {
                    // Cache hit - return response
                    if (response) {
                        return response;
                    }
                    return fetch(event.request);
                }
            )
    );
});


/*self.addEventListener('push', function(event) {
  var title = 'Yay a message.';
  var body = 'We have received a push message.';
  var icon = 'icone_1x.png';
  var tag = 'simple-push-example-tag';
  event.waitUntil(
    self.registration.showNotification(title, {
      body: body,
      icon: icon,
      tag: tag
    })
  );
});*/

self.addEventListener('push', function(event) {
  console.log('[Service Worker] Push Received.');
  console.log('[Service Worker] Push had this data: "${event.data.text()}"');

  const title = 'Push Codelab';
  const options = {
    body: 'Yay it works.',
    icon: 'icone_1x.png',
    badge: 'icone_2x.png'
  };

  event.waitUntil(self.registration.showNotification(title, options));
});

self.addEventListener('notificationclick', function(event) {
  console.log('[Service Worker] Notification click Received.');

  event.notification.close();

  event.waitUntil(
    clients.openWindow('https://n2w.com.br/gec')
  );
});