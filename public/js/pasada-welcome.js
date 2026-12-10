/* PASADA welcome: flip cards, chatty chibis, pointer parallax, enter animation, then the portal. */
(function () {
  'use strict';
  var root = document.querySelector('[data-welcome]'); if (!root) return;
  var portal = root.dataset.portal, reduce = matchMedia('(prefers-reduced-motion: reduce)').matches, entering = false;
  function enter() {
    if (entering) return; entering = true;
    if (reduce) { location.href = portal; return; }
    document.body.classList.add('wl-go');
    setTimeout(function () { location.href = portal; }, 2600);
  }
  document.querySelector('[data-enter]').addEventListener('click', enter);
  document.addEventListener('keydown', function (e) { if (e.key === 'Enter' && !e.target.closest('a,button')) enter(); });
  var wheel = 0; window.addEventListener('wheel', function (e) { wheel += e.deltaY; if (wheel > 80) enter(); }, { passive: true });
  var ty = null; window.addEventListener('touchstart', function (e) { ty = e.touches[0].clientY; }, { passive: true });
  window.addEventListener('touchend', function (e) { if (ty !== null && ty - e.changedTouches[0].clientY > 70) enter(); ty = null; }, { passive: true });
  /* flip cards */
  document.querySelectorAll('.wl-card').forEach(function (c) { c.addEventListener('click', function () { c.setAttribute('aria-pressed', String(c.getAttribute('aria-pressed') !== 'true')); }); });
  /* chibis talk */
  var say = ['Sakay na!', 'Tara, mag-book!', 'Maligayang pagdating!', 'Ride · Track · Book', 'Kita-kits sa station!', 'Hop on!'], bubble = document.querySelector('[data-bubble]'), bt;
  document.addEventListener('click', function (e) {
    var c = e.target.closest('[data-chibi]'); if (!c) return;
    c.classList.remove('hi'); void c.offsetWidth; c.classList.add('hi');
    var r = c.getBoundingClientRect(); bubble.textContent = say[Math.floor(Math.random() * say.length)]; bubble.hidden = false;
    bubble.style.left = Math.max(8, r.left + r.width / 2 - bubble.offsetWidth / 2) + 'px'; bubble.style.top = (r.top - 46) + 'px';
    clearTimeout(bt); bt = setTimeout(function () { bubble.hidden = true; }, 1600);
  });
  /* parallax */
  if (!reduce) window.addEventListener('pointermove', function (e) { root.style.setProperty('--px', (e.clientX / innerWidth - .5).toFixed(3)); root.style.setProperty('--py', (e.clientY / innerHeight - .5).toFixed(3)); }, { passive: true });
})();
