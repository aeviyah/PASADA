// PASADA Station Hall controller. Adapted from the E-Barangay room-navigation interaction;
// all walls and links remain PASADA-specific and are populated by Blade's live queries.
(() => {
  'use strict';
  const hall = document.querySelector('[data-hall]');
  if (!hall) return;
  const room = hall.querySelector('.psd-room');
  const walls = [...room.querySelectorAll('.psd-wall')];
  const nav = hall.parentElement.querySelector('.psd-pills');
  if (!room || !walls.length || !nav) return;
  const labels = walls.map((wall, i) => wall.dataset.name || ['Hall','Trips','Routes','Fleet','Track','Help'][i] || `Wall ${i+1}`);
  const reduce = matchMedia('(prefers-reduced-motion: reduce)').matches;
  const mobile = matchMedia('(max-width: 720px)');
  let index = 0, startX = null, startY = null;
  const buttons = labels.map((label, i) => {
    const button = document.createElement('button');
    button.type = 'button'; button.textContent = label;
    button.setAttribute('aria-controls', `pasada-hall-wall-${i+1}`);
    button.addEventListener('click', () => go(i));
    nav.appendChild(button);
    walls[i].id = `pasada-hall-wall-${i+1}`;
    return button;
  });
  const go = next => {
    index = (next + walls.length) % walls.length;
    const isMobile = mobile.matches || reduce;
    hall.classList.toggle('is-3d', !isMobile);
    if (!isMobile) room.style.transform = `translateZ(-270px) rotateY(${-index * 60}deg)`;
    else room.style.transform = 'none';
    walls.forEach((wall, i) => {
      wall.setAttribute('aria-hidden', String(!isMobile && i !== index));
      if (!isMobile) wall.inert = i !== index;
      else wall.inert = false;
    });
    buttons.forEach((button, i) => {
      button.setAttribute('aria-current', String(i === index));
      button.tabIndex = i === index ? 0 : -1;
    });
  };
  buttons.forEach((button, i) => button.addEventListener('keydown', event => {
    if (!['ArrowRight','ArrowLeft','Home','End'].includes(event.key)) return;
    event.preventDefault();
    const next = event.key === 'Home' ? 0 : event.key === 'End' ? walls.length - 1 :
      (i + (event.key === 'ArrowRight' ? 1 : walls.length - 1)) % walls.length;
    go(next); buttons[next].focus();
  }));
  hall.addEventListener('pointerdown', event => {
    if (mobile.matches || reduce) return;
    startX = event.clientX; startY = event.clientY;
  });
  hall.addEventListener('pointerup', event => {
    if (startX === null || startY === null) return;
    const dx = event.clientX - startX, dy = event.clientY - startY;
    if (Math.abs(dx) > 55 && Math.abs(dx) > Math.abs(dy) * 1.2) go(index + (dx < 0 ? 1 : -1));
    startX = startY = null;
  });
  hall.addEventListener('pointercancel', () => { startX = startY = null; });
  mobile.addEventListener?.('change', () => go(index));
  go(0);
})();
