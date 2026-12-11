(function () {
    const splash = document.getElementById('pz-startup');

    document.documentElement.classList.remove('no-js');

    if (!splash) return;

    try {
        if (sessionStorage.getItem('pasada-startup-seen-v2') === '1') {
            splash.remove();
            return;
        }

        sessionStorage.setItem('pasada-startup-seen-v2', '1');
    } catch (error) {
        // The intro still dismisses automatically when storage is unavailable.
    }

    const previousOverflow = document.documentElement.style.overflow;
    document.documentElement.style.overflow = 'hidden';
    let handleKeydown;

    const close = () => {
        if (!splash.isConnected || splash.classList.contains('is-closing')) return;

        splash.classList.add('is-closing');
        document.documentElement.style.overflow = previousOverflow;
        if (handleKeydown) document.removeEventListener('keydown', handleKeydown);
        window.setTimeout(() => splash.remove(), 420);
    };

    const startButton = splash.querySelector('[data-startup-dismiss]');
    startButton?.addEventListener('click', close);
    startButton?.focus({ preventScroll: true });
    handleKeydown = (event) => {
        if (event.key === 'Escape') close();
        if (event.key === 'Tab') {
            event.preventDefault();
            startButton?.focus();
        }
    };
    document.addEventListener('keydown', handleKeydown);

})();
