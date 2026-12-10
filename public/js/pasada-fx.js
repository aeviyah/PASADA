// PASADA Red/Black interaction layer.
// Adapted interaction patterns: E-Barangay FLIP transitions, theme/sidebar persistence,
// pointer spotlight, reveal/count-up and accessible modal/navigation behavior.
// No E-Barangay business logic, data, branding, or PHP modules are imported.
(() => {
  'use strict';
  const doc = document;
  const html = doc.documentElement;
  const body = doc.body;
  const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  // Mobile public navigation
  const burger = doc.getElementById('pz-burger');
  const links = doc.getElementById('pz-links');
  burger?.addEventListener('click', () => {
    const open = links?.classList.toggle('is-open') ?? false;
    burger.setAttribute('aria-expanded', String(open));
  });

  // Dark / light theme: persist locally and, for authenticated users, post to the
  // existing preference endpoint exposed by the layout's meta tag.
  const themeButton = doc.getElementById('psd-theme');
  const themeUrl = doc.querySelector('meta[name="theme-url"]')?.content;
  const csrf = doc.querySelector('meta[name="csrf-token"]')?.content;
  const getTheme = () => {
    let value = html.dataset.theme || 'dark';
    try { value = localStorage.getItem('theme') || value; } catch (_) {}
    if (value === 'system') value = matchMedia('(prefers-color-scheme: light)').matches ? 'light' : 'dark';
    return value === 'light' ? 'light' : 'dark';
  };
  const applyTheme = value => {
    const next = value === 'light' ? 'light' : 'dark';
    html.dataset.theme = next;
    try { localStorage.setItem('theme', next); } catch (_) {}
    if (themeButton) {
      themeButton.setAttribute('aria-pressed', String(next === 'light'));
      themeButton.setAttribute('aria-label', `Switch to ${next === 'dark' ? 'light' : 'dark'} mode`);
      themeButton.title = `Switch to ${next === 'dark' ? 'light' : 'dark'} mode`;
      themeButton.textContent = next === 'dark' ? '☼' : '☾';
    }
    if (themeUrl && csrf) {
      fetch(themeUrl, {
        method: 'POST',
        credentials: 'same-origin',
        headers: {'Content-Type':'application/json','X-CSRF-TOKEN':csrf,'Accept':'application/json'},
        body: JSON.stringify({theme_preference: next})
      }).catch(() => {});
    }
  };
  applyTheme(getTheme());
  themeButton?.addEventListener('click', () => applyTheme(html.dataset.theme === 'dark' ? 'light' : 'dark'));

  // Pause/resume ambient motion (also respects the operating-system reduced-motion setting).
  const motionButton = doc.getElementById('psd-motion');
  const setPaused = paused => {
    body.classList.toggle('psd-paused', paused);
    motionButton?.setAttribute('aria-pressed', String(paused));
    if (motionButton) motionButton.textContent = paused ? (motionButton.dataset.resume || 'Resume') : (motionButton.dataset.pause || 'Pause');
    try { localStorage.setItem('pz-paused', paused ? '1' : '0'); } catch (_) {}
  };
  let paused = false;
  try { paused = localStorage.getItem('pz-paused') === '1'; } catch (_) {}
  setPaused(paused || reduce);
  motionButton?.addEventListener('click', () => setPaused(!body.classList.contains('psd-paused')));

  // Accessible role tabs on the public landing page.
  doc.querySelectorAll('[data-tabs]').forEach(box => {
    const tabs = [...box.querySelectorAll('[role="tab"]')];
    const panes = [...box.querySelectorAll('.pz-pane')];
    if (!tabs.length || tabs.length !== panes.length) return;
    const show = index => {
      tabs.forEach((tab, i) => {
        tab.setAttribute('aria-selected', String(i === index));
        tab.tabIndex = i === index ? 0 : -1;
      });
      panes.forEach((pane, i) => {
        pane.classList.toggle('is-on', i === index);
        pane.hidden = i !== index;
      });
      try { localStorage.setItem('pz-role', String(index)); } catch (_) {}
    };
    tabs.forEach((tab, i) => {
      tab.addEventListener('click', () => show(i));
      tab.addEventListener('keydown', event => {
        if (!['ArrowRight','ArrowLeft','Home','End'].includes(event.key)) return;
        event.preventDefault();
        const next = event.key === 'Home' ? 0 : event.key === 'End' ? tabs.length - 1 :
          (i + (event.key === 'ArrowRight' ? 1 : tabs.length - 1)) % tabs.length;
        show(next); tabs[next].focus();
      });
    });
    let initial = 0;
    try { initial = Math.max(0, Math.min(tabs.length - 1, Number(localStorage.getItem('pz-role')) || 0)); } catch (_) {}
    show(initial);
  });

  // E-Barangay-inspired scroll reveal + count-up, adapted for PASADA live query values.
  const reveal = [...doc.querySelectorAll('.rv')];
  if (reduce || !('IntersectionObserver' in window)) reveal.forEach(el => el.classList.add('in'));
  else {
    const observer = new IntersectionObserver(entries => entries.forEach(entry => {
      if (entry.isIntersecting) { entry.target.classList.add('in'); observer.unobserve(entry.target); }
    }), {threshold:.12});
    reveal.forEach((el, i) => { el.style.transitionDelay = `${(i % 4) * 60}ms`; observer.observe(el); });
  }

  const animateCount = el => {
    if (el.dataset.counted) return;
    el.dataset.counted = '1';
    const raw = el.dataset.count || '';
    const end = Number(raw), decimals = (raw.split('.')[1] || '').length, prefix = el.dataset.prefix || '';
    if (!Number.isFinite(end)) return;
    if (reduce) { el.textContent = prefix + end.toFixed(decimals); return; }
    const start = performance.now(), duration = 1050;
    const tick = now => {
      const progress = Math.min(1, (now - start) / duration);
      const eased = 1 - Math.pow(1 - progress, 3);
      el.textContent = prefix + (end * eased).toFixed(decimals);
      if (progress < 1) requestAnimationFrame(tick);
    };
    requestAnimationFrame(tick);
  };
  const counters = [...doc.querySelectorAll('[data-count]')];
  if ('IntersectionObserver' in window && !reduce) {
    const counterObserver = new IntersectionObserver(entries => entries.forEach(entry => {
      if (entry.isIntersecting) { animateCount(entry.target); counterObserver.unobserve(entry.target); }
    }), {threshold:.35});
    counters.forEach(el => counterObserver.observe(el));
  } else counters.forEach(animateCount);

  // Pointer-follow glass spotlight (desktop only).
  if (!reduce && matchMedia('(hover:hover) and (pointer:fine)').matches) {
    doc.addEventListener('pointermove', event => {
      const card = event.target.closest?.('.pz-spot');
      if (!card) return;
      const rect = card.getBoundingClientRect();
      card.style.setProperty('--mx', `${event.clientX - rect.left}px`);
      card.style.setProperty('--my', `${event.clientY - rect.top}px`);
    }, {passive:true});

    // Gentle 3D tilt for explicitly marked hero surfaces only; never affects forms/buttons.
    doc.querySelectorAll('.pz-tilt').forEach(card => {
      card.addEventListener('pointermove', event => {
        const r = card.getBoundingClientRect();
        const x = (event.clientX - r.left) / r.width - .5;
        const y = (event.clientY - r.top) / r.height - .5;
        card.style.setProperty('--tilt-x', `${(-y * 3).toFixed(2)}deg`);
        card.style.setProperty('--tilt-y', `${(x * 4).toFixed(2)}deg`);
        card.classList.add('is-tilting');
      });
      card.addEventListener('pointerleave', () => {
        card.classList.remove('is-tilting');
        card.style.removeProperty('--tilt-x');
        card.style.removeProperty('--tilt-y');
      });
    });
  }

  // Pause ambient animation while the tab is hidden to reduce background work.
  doc.addEventListener('visibilitychange', () => body.classList.toggle('psd-paused-bg', doc.hidden));
})();
