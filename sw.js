const V='nexora-offline-v1';
self.addEventListener('install',e=>{e.waitUntil(caches.open(V).then(c=>c.add(new Request('offline.html',{cache:'reload'}))).then(()=>self.skipWaiting()))});
self.addEventListener('activate',e=>{e.waitUntil(caches.keys().then(k=>Promise.all(k.filter(x=>x!==V).map(x=>caches.delete(x)))).then(()=>self.clients.claim()))});
self.addEventListener('fetch',e=>{const r=e.request;if(r.mode==='navigate'){e.respondWith(fetch(r).catch(()=>caches.match('offline.html').then(x=>x||new Response('You are offline.',{status:503,headers:{'Content-Type':'text/plain'}}))))}});
