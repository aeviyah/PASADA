/* PASADA route map: boots maps that appear later (lazy dashboard widgets), full-screen toggle, never covers chat/notifications. */
(function () {
  'use strict';
  function clean(v) { return String(v == null ? '' : v).replace(/[&<>"']/g, ''); }
  function init(el) {
    if (!window.L) { if (!el.dataset.wait) { el.dataset.wait = '1'; window.addEventListener('load', boot, { once: true }); setTimeout(boot, 1200); } return; }
    el.dataset.ready = '1';
    var trips = []; try { trips = JSON.parse(el.dataset.trips || '[]'); } catch (e) {}
    var all = trips.flatMap(function (t) { return (t.points || []).filter(function (p) { return Number.isFinite(p.lat) && Number.isFinite(p.lng); }); });
    if (!all.length) { el.innerHTML = '<div class="psd-map-empty"><strong>Map is ready for station coordinates.</strong><span>Add latitude and longitude in Admin → Stations to plot the actual PASADA routes.</span></div>'; return; }
    var map = L.map(el, { scrollWheelZoom: false }).setView([all[0].lat, all[0].lng], 13); el._map = map;
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { maxZoom: 19, attribution: '&copy; OpenStreetMap' }).addTo(map);
    var bounds = [];
    trips.forEach(function (t) {
      var pts = (t.points || []).filter(function (p) { return Number.isFinite(p.lat) && Number.isFinite(p.lng); }); if (!pts.length) return;
      var ll = pts.map(function (p) { return [p.lat, p.lng]; }); bounds.push.apply(bounds, ll);
      L.polyline(ll, { color: '#3DA5C7', weight: 5, opacity: .9 }).addTo(map).bindPopup(clean(t.route) + ' · ' + clean(t.reference));
      pts.forEach(function (p) { L.circleMarker([p.lat, p.lng], { radius: 7, color: '#2E7A4B', weight: 3, fillColor: '#F2BA4B', fillOpacity: 1 }).addTo(map).bindTooltip(clean(p.name)); });
      var cur = pts.find(function (p) { return p.sequence === Number(t.current_sequence); }) || (Number(t.current_sequence) > 0 ? pts[Math.min(pts.length - 1, Number(t.current_sequence) - 1)] : null);
      if (cur) L.marker([cur.lat, cur.lng]).addTo(map).bindPopup('<b>' + clean(t.reference) + '</b><br>' + clean(t.status) + '<br>' + clean(t.current));
    });
    if (bounds.length) map.fitBounds(bounds, { padding: [24, 24] });
    /* full-screen button */
    var card = el.closest('.psd-map-card'), head = card && card.querySelector('.psd-map-heading');
    if (head && !head.querySelector('.psd-map-full-btn')) {
      var b = document.createElement('button'); b.type = 'button'; b.className = 'psd-map-full-btn'; b.textContent = '⛶ Full screen'; head.appendChild(b);
      var toggle = function (on) { card.classList.toggle('is-full', on); document.documentElement.style.overflow = on ? 'hidden' : ''; b.textContent = on ? '✕ Close' : '⛶ Full screen'; map.scrollWheelZoom[on ? 'enable' : 'disable'](); setTimeout(function () { map.invalidateSize(); if (bounds.length) map.fitBounds(bounds, { padding: [24, 24] }); }, 80); };
      b.addEventListener('click', function () { toggle(!card.classList.contains('is-full')); });
      document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && card.classList.contains('is-full')) toggle(false); });
    }
    setTimeout(function () { map.invalidateSize(); }, 250);
  }
  function boot() { document.querySelectorAll('.psd-route-map:not([data-ready])').forEach(init); }
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', boot); else boot();
  window.addEventListener('load', boot);
  document.addEventListener('livewire:navigated', boot);
  var t; new MutationObserver(function () { clearTimeout(t); t = setTimeout(boot, 150); }).observe(document.documentElement, { childList: true, subtree: true });
})();
