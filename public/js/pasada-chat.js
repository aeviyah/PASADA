(() => {
    const root = document.getElementById('psd-chat');
    if (!root) return;
    const box = root.querySelector('.psd-chat-box');
    const log = root.querySelector('.psd-chat-log');
    const form = root.querySelector('form');
    const messageInput = form.elements.namedItem('message');
    const toggle = root.querySelector('.psd-chat-toggle');
    const support = root.querySelector('[data-support]');
    let lastQuestion = '';
    let lastAnswer = '';
    const headers = { 'Content-Type': 'application/json', Accept: 'application/json', 'X-CSRF-TOKEN': root.dataset.token };

    messageInput.addEventListener('input', () => {
        messageInput.setCustomValidity(messageInput.value.trim().length < 2 ? 'Enter at least 2 characters.' : '');
    });

    const add = (text, who) => {
        const p = document.createElement('p');
        p.className = who;
        p.textContent = text; // never innerHTML: replies may contain user data
        log.appendChild(p);
        log.scrollTop = log.scrollHeight;
    };

    toggle.addEventListener('click', () => {
        box.hidden = !box.hidden;
        toggle.setAttribute('aria-expanded', String(!box.hidden));
    });

    form.addEventListener('submit', async (event) => {
        event.preventDefault();
        messageInput.setCustomValidity(messageInput.value.trim().length < 2 ? 'Enter at least 2 characters.' : '');
        if (!form.reportValidity()) return;
        const message = form.message.value.trim();
        if (!message) return;
        form.reset();
        messageInput.setCustomValidity('');
        lastQuestion = message;
        add(message, 'me');
        try {
            const response = await fetch(root.dataset.url, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', Accept: 'application/json', 'X-CSRF-TOKEN': root.dataset.token },
                body: JSON.stringify({ message }),
            });
            if (!response.ok) throw new Error(response.status);
            const result = await response.json();
            lastAnswer = result.reply || '';
            box.querySelector('header small').textContent = result.engine || 'Local Assistant';
            add(lastAnswer, 'bot');
        } catch (error) {
            try {
                const faqResponse = await fetch(root.dataset.faqUrl, { cache: 'force-cache' });
                const entries = await faqResponse.json();
                const normalized = message.toLowerCase();
                const match = entries.find((entry) => entry.keywords.split(',').some((keyword) => keyword.trim() && normalized.includes(keyword.trim().toLowerCase())));
                add(match ? match.body : 'Offline: I could not find a reliable answer. Please reconnect or contact the station office.', 'bot');
                box.querySelector('header small').textContent = 'Offline FAQ';
            } catch (faqError) { add('Hindi maabot ang server. Please reconnect and try again.', 'bot'); }
        }
    });

    support?.addEventListener('click', async () => {
        if (!lastQuestion) { add('Send your question first so the station team knows what you need.', 'bot'); return; }
        support.disabled = true;
        try {
            const response = await fetch(root.dataset.supportUrl, { method: 'POST', headers, body: JSON.stringify({ subject: 'PASADA chatbot assistance', message: 'Question: ' + lastQuestion + '\nAssistant reply: ' + lastAnswer }) });
            if (!response.ok) throw new Error(response.status);
            const result = await response.json();
            add('Support request created: ' + result.reference, 'bot');
        } catch (error) { add('Could not create the support request. Please try again.', 'bot'); }
        finally { support.disabled = false; }
    });
})();
