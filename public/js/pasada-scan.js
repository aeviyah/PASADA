// Camera scanning loads html5-qrcode on demand (needs internet and HTTPS or localhost).
// Manual entry of the TKT- reference always works.
window.pasadaScan = (onToken) => {
    const start = () => {
        const scanner = new Html5QrcodeScanner('psd-reader', { fps: 10, qrbox: 220 });
        scanner.render((token) => {
            scanner.clear();
            onToken(token);
        });
    };
    if (window.Html5QrcodeScanner) return start();
    const script = document.createElement('script');
    script.src = 'https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js';
    script.onload = start;
    script.onerror = () => alert('Camera scanner unavailable offline. Type the TKT- reference instead.');
    document.head.appendChild(script);
};
