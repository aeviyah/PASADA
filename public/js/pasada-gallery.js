(() => {
    const rail = document.querySelector('.psd-rail');
    if (!rail) return;
    const items = [...rail.querySelectorAll('.psd-rail-item')];
    const info = document.getElementById('psd-info');
    let index = 0;
    let startX = null;
    let startScroll = 0;
    let dragged = false;

    function select(next) {
        if (!items.length) return;
        index = Math.max(0, Math.min(items.length - 1, next));
        items.forEach((item, i) => {
            item.classList.toggle('is-selected', i === index);
            item.setAttribute('aria-pressed', String(i === index));
        });
        const item = items[index];
        rail.scrollTo({ left: item.offsetLeft - rail.offsetLeft - (rail.clientWidth - item.clientWidth) / 2, behavior: 'smooth' });
        info.hidden = false;
        info.querySelectorAll('[data-field]').forEach((node) => { node.textContent = item.dataset[node.dataset.field]; });
    }

    items.forEach((item, i) => item.addEventListener('click', () => { if (!dragged) select(i); }));
    document.querySelectorAll('[data-rail]').forEach((b) => b.addEventListener('click', () => select(index + Number(b.dataset.rail))));
    rail.addEventListener('keydown', (event) => {
        if (event.key !== 'ArrowLeft' && event.key !== 'ArrowRight') return;
        event.preventDefault();
        select(index + (event.key === 'ArrowRight' ? 1 : -1));
    });
    // Mouse drag (touch screens already swipe natively).
    rail.addEventListener('pointerdown', (event) => {
        dragged = false;
        if (event.pointerType !== 'mouse') return;
        startX = event.clientX;
        startScroll = rail.scrollLeft;
    });
    window.addEventListener('pointermove', (event) => {
        if (startX === null) return;
        if (Math.abs(event.clientX - startX) > 5) dragged = true;
        rail.scrollLeft = startScroll - (event.clientX - startX);
    });
    window.addEventListener('pointerup', () => { startX = null; });
})();
