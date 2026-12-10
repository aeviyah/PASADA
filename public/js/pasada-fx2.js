/* PASADA premium feel: cursor glow, click ripples, animated numbers. No dependencies. */
(function () {
  'use strict';
  var reduce = matchMedia('(prefers-reduced-motion: reduce)').matches;
  var GLOW = '.fi-section,.fi-ta-ctn,.fi-wi-stats-overview-stat,.sk-card';
  var RIP = '.fi-btn,.pz-btn,.pb-btn,.psd-btn,.sk-chip,.sk-preset,.pz-fleet-tools button,button.pz-row,.fi-sidebar-item>a,.pz-ico,.pb-icon,.psd-exp';
  document.addEventListener('pointermove', function (e) {
    var el = e.target.closest && e.target.closest(GLOW); if (!el) return;
    var r = el.getBoundingClientRect(); el.style.setProperty('--mx', (e.clientX - r.left) + 'px'); el.style.setProperty('--my', (e.clientY - r.top) + 'px');
  }, { passive: true });
  document.addEventListener('pointerdown', function (e) {
    if (reduce) return; var el = e.target.closest && e.target.closest(RIP); if (!el) return;
    el.classList.add('fx-has-rip'); var r = el.getBoundingClientRect(), d = Math.max(r.width, r.height) * 2, s = document.createElement('span');
    s.className = 'fx-rip'; s.style.width = s.style.height = d + 'px'; s.style.left = (e.clientX - r.left - d / 2) + 'px'; s.style.top = (e.clientY - r.top - d / 2) + 'px';
    el.appendChild(s); setTimeout(function () { s.remove(); }, 700);
  }, { passive: true });
  /* count-up for dashboard numbers */
  function count(el) {
    var t = (el.textContent || '').trim(); if (el.dataset.fx === t) return;
    var m = t.match(/^(\D*?)([\d,]*\.?\d+)(.*)$/); if (!m || reduce) { el.dataset.fx = t; return; }
    var to = parseFloat(m[2].replace(/,/g, '')), dec = (m[2].split('.')[1] || '').length, t0 = performance.now();
    el.dataset.fx = t; if (!isFinite(to) || to === 0) return;
    (function step(now) {
      var p = Math.min(1, (now - t0) / 900), v = to * (1 - Math.pow(1 - p, 3));
      el.textContent = m[1] + v.toLocaleString('en-US', { minimumFractionDigits: dec, maximumFractionDigits: dec }) + m[3];
      if (p < 1) requestAnimationFrame(step); else el.dataset.fx = el.textContent.trim();
    })(t0);
  }
  function scan() { document.querySelectorAll('.fi-wi-stats-overview-stat-value,.pd-stat b,[data-count-up]').forEach(count); }
  var tm; new MutationObserver(function () { clearTimeout(tm); tm = setTimeout(scan, 120); }).observe(document.documentElement, { childList: true, subtree: true });
  document.addEventListener('DOMContentLoaded', scan);
})();
