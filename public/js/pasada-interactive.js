/* PASADA interactive public widgets: trip detail zoom, clickable stations + fare, 360 skit viewer, fleet filters. No dependencies. */
(function () {
  'use strict';
  var reduce = matchMedia('(prefers-reduced-motion: reduce)').matches;
  function esc(s) { return String(s == null ? '' : s).replace(/[&<>"']/g, function (c) { return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]; }); }
  var PERSON = '<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><circle cx="12" cy="7.5" r="4"/><path d="M4 21c0-4.4 3.6-7 8-7s8 2.6 8 7z"/></svg>';

  /* ---------- modal ---------- */
  var modal, last, spin;
  function ensureModal() {
    if (modal) return modal;
    modal = document.createElement('div'); modal.className = 'pz-modal'; modal.hidden = true;
    modal.innerHTML = '<div class="pz-modal-card" role="dialog" aria-modal="true" tabindex="-1"><button type="button" class="pz-modal-x" aria-label="Close">&times;</button><div data-body></div></div>';
    document.body.appendChild(modal);
    modal.addEventListener('click', function (e) { if (e.target === modal || e.target.closest('.pz-modal-x')) close(); });
    document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && !modal.hidden) close(); });
    return modal;
  }
  function open(html, trigger) {
    ensureModal(); last = trigger || document.activeElement;
    modal.querySelector('[data-body]').innerHTML = html; modal.hidden = false; document.documentElement.style.overflow = 'hidden';
    modal.querySelector('.pz-modal-card').focus();
    return modal.querySelector('[data-body]');
  }
  function close() {
    if (!modal) return; cancelAnimationFrame(spin); modal.hidden = true; document.documentElement.style.overflow = '';
    if (last && last.focus) last.focus();
  }

  /* ---------- seat map ---------- */
  function seatMap(cap, taken) {
    var h = '<div class="pz-seatmap" role="img" aria-label="' + taken + ' of ' + cap + ' seats taken">';
    for (var i = 0; i < cap && i < 40; i++) h += i < taken ? '<div class="pz-seat x" title="Occupied">' + PERSON + '</div>' : '<div class="pz-seat" title="Open">' + (i + 1) + '</div>';
    return h + '</div><div class="pz-legend"><span><i style="border:1.5px dashed var(--nt-leaf)"></i>Open</span><span><i style="background:var(--nt-coral)"></i>Occupied</span></div>';
  }

  /* ---------- 360 viewer ---------- */
  function viewer(opt) {
    var cap = +opt.capacity || 0, taken = Math.min(+opt.occupied || 0, cap);
    var facts = (opt.facts || []).map(function (f) { return '<div><span>' + esc(f[0]) + '</span><b>' + esc(f[1]) + '</b></div>'; }).join('');
    var body = open('<h3>' + esc(opt.title) + '</h3><p class="sub">' + esc(opt.sub || '') + '</p><div class="pz-viewer"><div>' +
      '<div class="pz-3d" data-3d aria-label="Drag to rotate the skit"><div class="pz-3d-stage" data-stage>' +
      '<div style="transform:translateZ(-16px);opacity:.55">' + opt.svg + '</div><div style="transform:translateZ(0)">' + opt.svg + '</div><div style="transform:translateZ(16px);opacity:.55">' + opt.svg + '</div></div></div>' +
      '<div class="pz-3d-ctl"><button type="button" data-rot="-30" aria-label="Rotate left">&#9664;</button><button type="button" data-auto aria-pressed="true">Auto-rotate</button><button type="button" data-rot="30" aria-label="Rotate right">&#9654;</button></div></div>' +
      '<div><div class="pz-facts">' + facts + '</div><strong>Seats</strong>' + seatMap(cap, taken) + '</div></div>', opt.trigger);
    var stage = body.querySelector('[data-stage]'), box = body.querySelector('[data-3d]'), auto = !reduce, ry = -25, drag = false, x0 = 0, r0 = 0, btn = body.querySelector('[data-auto]');
    function paint() { stage.style.setProperty('--ry', ry + 'deg'); }
    function tick() { if (auto && !drag) { ry += .5; paint(); } spin = requestAnimationFrame(tick); }
    paint(); cancelAnimationFrame(spin); tick();
    box.addEventListener('pointerdown', function (e) { drag = true; x0 = e.clientX; r0 = ry; box.setPointerCapture(e.pointerId); });
    box.addEventListener('pointermove', function (e) { if (drag) { ry = r0 + (e.clientX - x0) * .6; paint(); } });
    box.addEventListener('pointerup', function () { drag = false; }); box.addEventListener('pointercancel', function () { drag = false; });
    body.querySelectorAll('[data-rot]').forEach(function (b) { b.addEventListener('click', function () { ry += +b.dataset.rot; paint(); }); });
    btn.addEventListener('click', function () { auto = !auto; btn.setAttribute('aria-pressed', String(auto)); });
  }
  window.PasadaViewer = viewer;

  /* ---------- trip rows (home board, trips page) ---------- */
  document.addEventListener('click', function (e) {
    var row = e.target.closest('[data-pz-trip]'); if (!row) return;
    var t; try { t = JSON.parse(row.dataset.pzTrip); } catch (x) { return; }
    var cap = +t.capacity || 0, left = Math.max(0, +t.left || 0), taken = Math.max(0, cap - left);
    var line = (t.stations || []).map(function (s) { return '<li>' + esc(s.name) + ' <small>(+' + esc(s.min) + ' min)</small></li>'; }).join('');
    open('<h3>' + esc(t.route) + '</h3><p class="sub">' + esc(t.ref) + ' &middot; ' + esc(t.departs) + '</p><div class="pz-viewer"><div><div class="pz-facts">' +
      '<div><span>Departs</span><b>' + esc(t.time) + '</b></div><div><span>Skit</span><b>' + esc(t.skit || '-') + '</b></div>' +
      '<div><span>Open seats</span><b>' + left + ' / ' + cap + '</b></div><div><span>Status</span><b>' + esc(t.status || 'Scheduled') + '</b></div></div>' +
      '<strong>Seat map</strong>' + seatMap(cap, taken) + '</div><div><strong>Stops</strong><ol style="line-height:1.9;padding-left:1.1rem;margin:.4rem 0 1rem">' + line + '</ol>' +
      '<a class="pz-btn lg" href="' + esc(t.book || '/passenger/login') + '">' + (left ? 'Sign in to book' : 'Full') + '</a></div></div>', row);
  });

  /* ---------- routes: clickable stations + fare between two stations ---------- */
  document.querySelectorAll('[data-pz-route]').forEach(function (root) {
    var base = +root.dataset.base || 0, per = +root.dataset.per || 0, sts = [].slice.call(root.querySelectorAll('button.pz-st')),
        info = root.querySelector('[data-info]'), from = null, to = null;
    function fare(a, b) { var hops = Math.abs(+b.dataset.seq - +a.dataset.seq); return base + per * Math.max(0, hops - 1); }
    function php(n) { return '&#8369;' + n.toFixed(2); }
    function paint() {
      sts.forEach(function (s) { s.classList.toggle('is-from', s === from); s.classList.toggle('is-to', s === to); });
      var cur = to || from; if (!cur) { info.hidden = true; return; }
      var h = '<h4>' + esc(cur.dataset.name) + '</h4>' + (cur.dataset.landmark ? '<p>' + esc(cur.dataset.landmark) + '</p>' : '') +
        '<div class="row"><span class="tag">Stop ' + esc(cur.dataset.seq) + ' of ' + sts.length + '</span><span class="tag time">+' + esc(cur.dataset.min) + ' min from start</span>' +
        (base ? '<span class="tag fare">From start: ' + php(fare(sts[0], cur)) + '</span>' : '') + '</div>';
      if (from && to && from !== to) h += '<div class="trip">' + esc(from.dataset.name) + ' &rarr; ' + esc(to.dataset.name) + ': ' + Math.abs(+to.dataset.seq - +from.dataset.seq) + ' stop(s), about ' + Math.abs(+to.dataset.min - +from.dataset.min) + ' min' + (base ? ', fare ' + php(fare(from, to)) : '') + '</div>';
      h += '<p class="pz-hintline">' + (from && !to ? 'Tap another station to see the fare and travel time.' : 'Tap a station to start a new trip.') + '</p>';
      info.innerHTML = h; info.hidden = false;
    }
    sts.forEach(function (s) { s.addEventListener('click', function () {
      if (!from || (from && to)) { from = s; to = null; } else if (s === from) { from = null; } else { to = s; }
      paint();
    }); });
  });

  /* ---------- fleet: filter chips + 360 for selected skit ---------- */
  var fleetTools = document.querySelector('[data-fleet-tools]');
  if (fleetTools) {
    var items = [].slice.call(document.querySelectorAll('.psd-rail-item'));
    fleetTools.addEventListener('click', function (e) {
      var b = e.target.closest('[data-filter]'); if (!b) return;
      fleetTools.querySelectorAll('[data-filter]').forEach(function (x) { x.setAttribute('aria-pressed', String(x === b)); });
      items.forEach(function (it) { it.hidden = b.dataset.filter !== 'all' && it.dataset.status !== b.dataset.filter; });
    });
    var v = fleetTools.querySelector('[data-360]');
    if (v) v.addEventListener('click', function () {
      var it = document.querySelector('.psd-rail-item.is-selected') || items.filter(function (i) { return !i.hidden; })[0]; if (!it) return;
      var svg = it.querySelector('svg'); if (!svg) return;
      viewer({ title: it.dataset.code, sub: it.dataset.model + ' · Fleet ' + it.dataset.fleet, svg: svg.outerHTML, capacity: it.dataset.capacity, occupied: 0, trigger: v,
        facts: [['Status', it.dataset.status], ['Capacity', it.dataset.capacity], ['Model', it.dataset.model], ['Fleet no.', it.dataset.fleet]] });
    });
  }
})();
