const CACHE='argentsphere-mobile-v40-silverworks-branding';
const STATIC_ASSETS=[
  'assets/feed.css',
  'assets/feed.js',
  'assets/mobile.css',
  'assets/mobile.js',
  'assets/ui-enhancements.css',
  'assets/ui-enhancements.js',
  'assets/ticket-mentions.js',
  'assets/native-charts.js',
  'assets/vendor/bootstrap/bootstrap.min.css?v=5.1.1-local',
  'assets/vendor/bootstrap/bootstrap-compat.css?v=33.1',
  'assets/vendor/bootstrap/bootstrap.bundle.min.js?v=5.1.1-local',
  'assets/vendor/bootstrap-icons/bootstrap-icons.min.css?v=1.11-local',
  'manifest.webmanifest',
  'assets/icon-192.svg',
  'assets/icon-512.svg'
];

self.addEventListener('install',event=>{
  self.skipWaiting();
  event.waitUntil(caches.open(CACHE).then(cache=>cache.addAll(STATIC_ASSETS).catch(()=>{})));
});

self.addEventListener('activate',event=>{
  event.waitUntil(Promise.all([
    caches.keys().then(keys=>Promise.all(keys.filter(key=>key!==CACHE).map(key=>caches.delete(key)))),
    self.clients.claim()
  ]));
});

self.addEventListener('fetch',event=>{
  if(event.request.method!=='GET') return;
  const url=new URL(event.request.url);

  // Never cache authenticated or access-controlled PHP output. This prevents
  // a previous role's dashboard, navigation, ticket, report, or Chat data
  // from being shown after MIS changes the account's access level.
  if(url.pathname.endsWith('.php') || url.pathname.endsWith('/')) {
    event.respondWith(fetch(event.request));
    return;
  }

  event.respondWith(
    fetch(event.request).then(response=>{
      if(response.ok && url.origin===self.location.origin){
        const copy=response.clone();
        caches.open(CACHE).then(cache=>cache.put(event.request,copy));
      }
      return response;
    }).catch(()=>caches.match(event.request))
  );
});
