/* Public-site theme, motion and connectivity helpers. Authenticated driver actions use the dedicated protected offline module. */
(() => {
  const root = document.documentElement;
  window.pasadaOnline = navigator.onLine;
  window.addEventListener('online', () => { window.pasadaOnline = true; document.dispatchEvent(new Event('pasada-online')); });
  window.addEventListener('offline', () => { window.pasadaOnline = false; document.dispatchEvent(new Event('pasada-offline')); });
  window.pasadaTogglePause = () => {
    root.classList.toggle('paused');
    try { localStorage.setItem('pz-pause', root.classList.contains('paused') ? '1' : '0'); } catch (e) {}
  };
  try { if (localStorage.getItem('pz-pause') === '1') root.classList.add('paused'); } catch (e) {}
  if ('serviceWorker' in navigator) navigator.serviceWorker.register('/sw.js').catch(() => {});
})();
