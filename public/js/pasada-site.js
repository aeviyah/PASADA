document.getElementById('psd-theme')?.addEventListener('click', () => {
    const next = document.documentElement.dataset.theme === 'light' ? 'dark' : 'light';
    document.documentElement.dataset.theme = next;
    try { localStorage.setItem('theme', next); } catch (e) {}
    const url = document.querySelector('meta[name=theme-url]')?.content;
    if (url) {
        fetch(url, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content },
            body: JSON.stringify({ theme: next }),
        }).catch(() => {});
    }
});

document.getElementById('psd-motion')?.addEventListener('click', (event) => {
    const paused = document.body.classList.toggle('psd-paused');
    event.currentTarget.setAttribute('aria-pressed', String(paused));
    event.currentTarget.textContent = paused ? event.currentTarget.dataset.resume : event.currentTarget.dataset.pause;
});
