(() => {
 const script = document.currentScript;
 if ('serviceWorker' in navigator && script?.dataset.worker) {
   window.addEventListener('load', () => navigator.serviceWorker.register(script.dataset.worker).catch(() => {}));
 }
 let prompt;
 const buttons = () => document.querySelectorAll('[data-install]');
 window.addEventListener('beforeinstallprompt', event => {
   event.preventDefault(); prompt = event;
   buttons().forEach(button => { button.hidden = false; });
 });
 document.addEventListener('click', async event => {
   if(!event.target.closest('[data-install]')) return;
   if(prompt) {
     await prompt.prompt(); await prompt.userChoice; prompt = null;
   } else {
     const help = document.querySelector('[data-install-help]');
     if(help) help.hidden = false;
   }
 });
 window.addEventListener('appinstalled', () => { prompt = null; buttons().forEach(button => { button.hidden = true; }); });
})();

