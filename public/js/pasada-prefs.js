/* Global light/dark preference. One source of truth: localStorage 'theme' (shared with Filament's own switcher),
   initialised from the user's saved server value, and written back to the server when signed in. */
(function(){
  var root=document.documentElement, cfg=window.PASADA_PREFS||{};
  function read(){try{return localStorage.getItem('theme')}catch(e){return null}}
  function resolve(t){if(t==='system'||!t)t=(cfg.theme&&cfg.theme!=='system'?cfg.theme:(matchMedia('(prefers-color-scheme: light)').matches?'light':'dark'));return t==='light'?'light':'dark'}
  function apply(t){t=resolve(t);root.dataset.theme=t;root.classList.toggle('dark',t==='dark');return t}
  var sendTimer;
  function save(t){
    try{localStorage.setItem('theme',t)}catch(e){}
    document.cookie='pasada_theme='+t+';path=/;max-age=31536000;SameSite=Lax';
    if(cfg.url&&cfg.token){clearTimeout(sendTimer);sendTimer=setTimeout(function(){
      fetch(cfg.url,{method:'POST',credentials:'same-origin',headers:{'Content-Type':'application/json','X-CSRF-TOKEN':cfg.token,'Accept':'application/json'},body:JSON.stringify({theme:t})}).catch(function(){});},400)}
  }
  var stored=read(); apply(stored||cfg.theme||'dark');
  window.PasadaTheme={toggle:function(){var n=root.dataset.theme==='dark'?'light':'dark';apply(n);save(n);return n}};
  document.addEventListener('click',function(e){var b=e.target.closest&&e.target.closest('[data-theme-toggle]');if(b){e.preventDefault();PasadaTheme.toggle()}});
  // Keep in step when Filament's switcher (class toggle) or another tab changes the theme.
  new MutationObserver(function(){var t=root.classList.contains('dark')?'dark':'light';if(root.classList.contains('fi')&&root.dataset.theme!==t){root.dataset.theme=t;save(t)}}).observe(root,{attributes:true,attributeFilter:['class']});
  addEventListener('storage',function(e){if(e.key==='theme')apply(e.newValue)});
})();
