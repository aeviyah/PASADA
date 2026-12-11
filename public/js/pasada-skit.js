/* PASADA skit renderer (same drawing as components/pasada/skit.blade.php) + gallery studio for Alpine. */
(function () {
  'use strict';
  var DEF = { nickname: '', material: 'bamboo', canopy: 'flat', seats: 'benches', headlight: 'round', taillight: 'round', wheels: 'spoked', tone: 'silver', paint: 'natural', decal: '' };
  var TONE = { silver: '#547FAF', graphite: '#294B75', white: '#F6F4F4', gold: '#E0A93B', leaf: '#3F9160', coral: '#D9593B' };
  var PAINT = { leaf: '#4FA36B', ocean: '#3DA5C7', coral: '#E2674A', sun: '#F2BA4B', night: '#1E2A44' };
  var MAT = { bamboo: '#B98A4E', wood: '#7A4E2E', steel: '#2B3441' };
  function esc(s) { return String(s == null ? '' : s).replace(/[&<>"']/g, function (c) { return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]; }); }
  function svg(cfg, o) {
    o = o || {}; var c = Object.assign({}, DEF, cfg || {}), tone = TONE[c.tone] || TONE.silver, body = PAINT[c.paint] || MAT[c.material] || MAT.bamboo, h = '';
    h += '<svg class="psd-skit' + (o.running ? ' is-running' : '') + (o.lit === false ? '' : ' is-lit') + '" viewBox="0 0 320 190" role="img" aria-label="' + esc(o.label || 'Rail skit') + '">';
    h += '<g stroke="#3a3a40" stroke-width="6">'; for (var x = -40; x <= 360; x += 32) h += '<line x1="' + x + '" y1="172" x2="' + (x - 8) + '" y2="184"/>'; h += '</g>';
    h += '<line x1="0" y1="170" x2="320" y2="170" stroke="#547FAF" stroke-width="4"/><g class="psd-body"><polygon class="psd-beam" points="268,112 320,88 320,150" fill="#FFFFFF"/>';
    if (c.canopy !== 'none') { h += '<path d="M70 100V45M250 100V45" stroke="' + tone + '" stroke-width="5"/><path d="' + (c.canopy === 'curved' ? 'M55 50Q160 8 265 50Z' : 'M55 38H265V50H55Z') + '" fill="' + tone + '"/>'; }
    if (c.seats === 'front') [95, 145, 195].forEach(function (x) { h += '<path d="M' + x + ' 112V78M' + x + ' 100h22" stroke="' + tone + '" stroke-width="7" fill="none"/>'; });
    else h += '<path d="M85 98h150M95 98v14M225 98v14" stroke="' + tone + '" stroke-width="8" fill="none"/>';
    h += '<rect x="50" y="112" width="220" height="22" rx="4" fill="' + body + '" stroke="' + tone + '" stroke-width="3"/>';
    if (c.material === 'bamboo') for (var b = 70; b <= 250; b += 30) h += '<line x1="' + b + '" y1="114" x2="' + b + '" y2="132" stroke="' + tone + '" stroke-width="2"/>';
    else if (c.material === 'wood') h += '<path d="M54 119h212M54 127h212" stroke="' + tone + '" stroke-width="1.5"/>';
    if (c.decal) h += '<text x="160" y="128" text-anchor="middle" font-size="13" font-weight="700" fill="#FFFFFF">' + esc(c.decal) + '</text>';
    h += '<circle class="psd-lamp" cx="268" cy="118" r="6" fill="#FFFFFF"/><circle class="psd-lamp" cx="52" cy="118" r="4" fill="#547FAF"/></g>';
    [90, 230].forEach(function (x) { h += '<g class="psd-wheel" style="transform-origin:' + x + 'px 150px"><circle cx="' + x + '" cy="150" r="18" fill="' + (c.wheels === 'solid' ? '#3a3a40' : '#0A0A0B') + '" stroke="#547FAF" stroke-width="4"/><path d="M' + (x - 18) + ' 150h36M' + x + ' 132v36" stroke="#F6F4F4" stroke-width="2"/></g>'; });
    return h + '</svg>';
  }
  var PRESETS = [
    { name: 'Coconut Grove', c: { material: 'bamboo', canopy: 'curved', seats: 'benches', tone: 'leaf', paint: 'leaf', wheels: 'spoked', headlight: 'lantern' } },
    { name: 'Sunrise Express', c: { material: 'wood', canopy: 'flat', seats: 'front', tone: 'gold', paint: 'sun', wheels: 'spoked', headlight: 'round' } },
    { name: 'Ocean Breeze', c: { material: 'steel', canopy: 'curved', seats: 'benches', tone: 'white', paint: 'ocean', wheels: 'solid', headlight: 'square' } },
    { name: 'Coral Classic', c: { material: 'bamboo', canopy: 'curved', seats: 'benches', tone: 'coral', paint: 'coral', wheels: 'spoked', headlight: 'round' } },
    { name: 'Midnight Runner', c: { material: 'steel', canopy: 'flat', seats: 'front', tone: 'silver', paint: 'night', wheels: 'solid', headlight: 'square' } },
    { name: 'Natural Bamboo', c: { material: 'bamboo', canopy: 'flat', seats: 'benches', tone: 'silver', paint: 'natural', wheels: 'spoked', headlight: 'round' } }
  ];
  function summary(cfg, labels) {
    return ['material', 'canopy', 'tone', 'paint'].map(function (k) { var v = cfg[k]; return { k: k, v: v, sw: k === 'tone' ? TONE[v] : (k === 'paint' ? (PAINT[v] || MAT[cfg.material]) : null) }; });
  }
  function validTextConfig(cfg) {
    var valid = /^[A-Za-z0-9 ]{0,20}$/;
    return valid.test(String(cfg.nickname || '')) && valid.test(String(cfg.decal || ''));
  }
  window.PasadaSkit = { presets: PRESETS, svg: svg, DEF: DEF, TONE: TONE, PAINT: PAINT };

  /* Alpine component: pick a skit, tweak it live, (admin) publish it. */
  window.skitStudio = function (d) {
    return {
      skits: d.skits, options: d.options, labels: d.labels, canEdit: !!d.canEdit, filter: 'all', selId: null, cfg: {}, busy: false, saved: '',
      get statuses() { return Array.from(new Set(this.skits.map(function (s) { return s.status; }))); },
      get shown() { var f = this.filter; return this.skits.filter(function (s) { return f === 'all' || s.status === f; }); },
      get sel() { var id = this.selId; return this.skits.filter(function (s) { return s.id === id; })[0] || null; },
      draw: function (cfg, s, run) { return svg(cfg, { running: !!run, lit: s ? s.lit : true, label: s ? s.code : 'Skit' }); },
      pick: function (s) { this.selId = s.id; this.cfg = Object.assign({}, DEF, s.config); this.saved = ''; this.$nextTick(function () { var el = document.getElementById('sk-detail'); if (el && el.scrollIntoView) el.scrollIntoView({ behavior: 'smooth', block: 'nearest' }); }); },
      presets: PRESETS,
      preset: function (p) { this.cfg = Object.assign({}, this.cfg, p.c); this.saved = ''; },
      get sum() { return summary(this.cfg); },
      set: function (k, v) { this.cfg[k] = v; this.saved = ''; },
      reset: function () { if (this.sel) this.cfg = Object.assign({}, DEF, this.sel.config); this.saved = ''; },
      swatch: function (k, v) { return k === 'tone' ? TONE[v] : (k === 'paint' ? (PAINT[v] || MAT[this.cfg.material] || MAT.bamboo) : null); },
      view360: function () { var s = this.sel; if (!s || !window.PasadaViewer) return; PasadaViewer({ title: s.nick || s.code, sub: 'Fleet ' + s.fleet + ' · ' + s.status, svg: svg(this.cfg, { lit: s.lit }), capacity: s.capacity, occupied: 0, trigger: document.activeElement,
        facts: [['Status', s.status], ['Seats', s.capacity], ['Model', s.model || '-'], ['Fleet no.', s.fleet]] }); },
      publish: function () { var self = this, s = this.sel; if (!s || !this.canEdit) return; if (!validTextConfig(this.cfg)) { this.saved = 'Nickname and decal can use up to 20 letters, numbers, and spaces.'; return; } this.busy = true;
        this.$wire.saveLook(s.id, this.cfg).then(function (ok) { self.busy = false; if (ok) { s.config = Object.assign({}, self.cfg); self.saved = 'Published. Everyone sees this look now.'; } else self.saved = 'Could not save. Check the nickname and decal (letters and numbers only).'; }); }
    };
  };

  /* Alpine component for one skit (driver page): same editor, sends/saves through Livewire. */
  window.skitEditor = function (d) {
    return {
      cfg: Object.assign({}, DEF, d.config), start: Object.assign({}, DEF, d.config), options: d.options, labels: d.labels, presets: PRESETS, code: d.code, fleet: d.fleet, capacity: d.capacity, lit: d.lit !== false, busy: false, msg: '',
      draw: function (c) { return svg(c, { lit: this.lit, label: this.code }); },
      get sum() { return summary(this.cfg); },
      swatch: function (k, v) { return k === 'tone' ? TONE[v] : (k === 'paint' ? (PAINT[v] || MAT[this.cfg.material] || MAT.bamboo) : null); },
      set: function (k, v) { this.cfg[k] = v; this.msg = ''; },
      preset: function (p) { this.cfg = Object.assign({}, this.cfg, p.c); this.msg = ''; },
      reset: function () { this.cfg = Object.assign({}, this.start); this.msg = ''; },
      view360: function () { if (window.PasadaViewer) PasadaViewer({ title: this.cfg.nickname || this.code, sub: 'Fleet ' + this.fleet, svg: svg(this.cfg, { lit: this.lit }), capacity: this.capacity, occupied: 0, trigger: document.activeElement, facts: [['Skit', this.code], ['Seats', this.capacity]] }); },
      send: function (submit) { var self = this; if (!validTextConfig(this.cfg)) { this.msg = 'Nickname and decal can use up to 20 letters, numbers, and spaces.'; return; } this.busy = true; this.$wire.submitLook(this.cfg, submit).then(function (ok) { self.busy = false; self.msg = ok ? (submit ? 'Sent to the admin for approval.' : 'Draft saved.') : 'Could not save. Check the nickname and decal, then try again.'; }); }
    };
  };
})();
