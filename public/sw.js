const CACHE = 'laju-static-v2-' + new URL('./', self.location.href).pathname;
const base = new URL('./', self.location.href);
const files = [
 'offline.html','manifest.webmanifest','assets/css/bootstrap.min.css',
 'assets/css/bootstrap-icons.min.css','assets/css/fonts.css','assets/css/customer.css',
 'assets/css/laju-extra.css','assets/css/admin.css','assets/css/auth.css','assets/css/laju.css',
 'assets/css/admin-workflow.css','assets/css/handover.css','assets/css/returns.css','assets/css/reports.css',
 'assets/css/fonts/bootstrap-icons.woff2',
 ...[400,500,600,700,800].map(w => 'assets/fonts/inter-'+w+'.woff2'),
 'assets/js/bootstrap.bundle.min.js','assets/js/pwa.js','assets/js/booking.js','assets/js/payment.js',
 'assets/icons/icon-192.png','assets/icons/icon-512.png',
 'assets/images/figma/2dad0a883db7b512644c92bf4802038f5d5edfec.jpg'
];
self.addEventListener('install', event => {
 event.waitUntil(caches.open(CACHE).then(cache => cache.addAll(files.map(f => new URL(f,base).href))).then(() => self.skipWaiting()));
});
self.addEventListener('activate', event => {
 event.waitUntil(caches.keys().then(keys => Promise.all(keys.filter(k => k.startsWith('laju-static-') && k.endsWith(base.pathname) && k !== CACHE).map(k => caches.delete(k)))).then(() => self.clients.claim()));
});
self.addEventListener('fetch', event => {
 const req = event.request;
 const url = new URL(req.url);
 if(req.method !== 'GET' || url.origin !== base.origin || !url.href.startsWith(base.href)) return;
 if(req.mode === 'navigate') {
   event.respondWith(fetch(req).catch(() => caches.match(new URL('offline.html',base).href)));
   return;
 }
 if(files.some(f => new URL(f,base).pathname === url.pathname)) {
   event.respondWith(caches.open(CACHE).then(async cache => (await cache.match(url.pathname, {ignoreSearch:true})) || fetch(req)));
 }
});


