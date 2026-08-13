
(function(){
  'use strict';
  if ('serviceWorker' in navigator) {
    window.addEventListener('load', function(){
      navigator.serviceWorker.register('service-worker.js').catch(function(){});
    });
  }
  let deferredPrompt=null;
  window.addEventListener('beforeinstallprompt', function(e){
    e.preventDefault(); deferredPrompt=e;
    document.querySelectorAll('[data-install-app]').forEach(function(btn){btn.classList.remove('d-none');});
  });
  document.addEventListener('click', async function(e){
    const btn=e.target.closest('[data-install-app]');
    if(!btn||!deferredPrompt)return;
    deferredPrompt.prompt(); await deferredPrompt.userChoice; deferredPrompt=null; btn.classList.add('d-none');
  });
  document.querySelectorAll('.table-responsive').forEach(function(el){el.setAttribute('tabindex','0');el.setAttribute('aria-label','Scrollable table');});
})();
