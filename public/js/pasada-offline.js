(() => {
    const root = document.getElementById('psd-offline');
    if (!root) return;

    const $ = (id) => document.getElementById(id);
    const trips = JSON.parse($('psd-manifest').textContent);
    const queueKey = 'psd-queue-' + root.dataset.user;
    let memory = [];
    let syncing = false;

    const read = () => {
        try { return JSON.parse(sessionStorage.getItem(queueKey) || '[]'); } catch (e) { return memory; }
    };
    const write = (queue) => {
        memory = queue;
        try { sessionStorage.setItem(queueKey, JSON.stringify(queue)); } catch (e) {}
        render();
    };
    const newKey = () => (window.crypto?.randomUUID ? crypto.randomUUID() : Date.now() + '-' + Math.random().toString(36).slice(2));
    const trip = () => trips.find((t) => String(t.id) === $('psd-trip').value);

    const option = (select, value, text) => {
        const node = document.createElement('option');
        node.value = value;
        node.textContent = text;
        select.appendChild(node);
    };

    const log = (text) => {
        const item = document.createElement('li');
        item.textContent = text;
        $('psd-results').prepend(item);
    };

    function add(type, extra) {
        const current = trip();
        if (!current) {
            $('psd-trip').reportValidity();
            return;
        }
        if (!$('psd-station').value) {
            $('psd-station').reportValidity();
            return;
        }
        const queue = read();
        queue.push({ key: newKey(), type, trip_id: current.id, station_id: Number($('psd-station').value), at: new Date().toISOString(), ...extra });
        write(queue);
        sync();
    }

    function render() {
        const queue = read();
        $('psd-net').textContent = navigator.onLine ? 'Online' : 'Offline';
        $('psd-pending').textContent = 'Pending sync: ' + queue.length;

        const holder = $('psd-riders');
        holder.textContent = '';
        const riders = trip()?.riders ?? [];
        if (!riders.length) holder.textContent = 'No paid riders on this trip.';

        riders.forEach((rider) => {
            const boardQueued = queue.some((a) => a.type === 'board' && a.code === rider.code);
            const alightQueued = queue.some((a) => a.type === 'alight' && a.rider_id === rider.id);
            const row = document.createElement('p');
            const state = alightQueued || boardQueued ? 'pending sync' : rider.state.replace('_', ' ');
            row.append(`${rider.name} (${rider.code}): ${state} `);

            const next = rider.state === 'alighted' || alightQueued ? null
                : (rider.state === 'on_board' || boardQueued ? 'alight' : 'board');
            if (next) {
                const button = document.createElement('button');
                button.type = 'button';
                button.className = 'psd-btn';
                button.textContent = next === 'board' ? 'Board' : 'Alight';
                button.addEventListener('click', () => add(next, next === 'board' ? { code: rider.code } : { rider_id: rider.id }));
                row.appendChild(button);
            }
            holder.appendChild(row);
        });
    }

    function stations() {
        $('psd-station').textContent = '';
        option($('psd-station'), '', 'Choose a station');
        (trip()?.stations ?? []).forEach((s) => option($('psd-station'), s.id, s.name));
        render();
    }

    async function sync() {
        if (syncing || !navigator.onLine || !read().length) return;
        syncing = true;
        try {
            const headers = { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' };
            const tokenResponse = await fetch(root.dataset.tokenUrl, { headers, cache: 'no-store' });
            if (!tokenResponse.ok) throw new Error('Please sign in again.');
            const { token } = await tokenResponse.json();

            const batch = read().slice(0, 100);
            const response = await fetch(root.dataset.sync, {
                method: 'POST',
                headers: { ...headers, 'Content-Type': 'application/json', 'X-CSRF-TOKEN': token },
                body: JSON.stringify({ actions: batch }),
            });
            if (!response.ok) throw new Error('Server refused the sync (' + response.status + ').');
            const { results } = await response.json();

            results.forEach((result) => {
                const action = batch.find((a) => a.key === result.key);
                if (!action) return;
                if (result.accepted) {
                    const riders = trips.find((t) => t.id === action.trip_id)?.riders ?? [];
                    const rider = riders.find((r) => r.id === action.rider_id || r.code === action.code);
                    if (rider) rider.state = action.type === 'board' ? 'on_board' : 'alighted';
                }
                log(`${action.type}: ${result.accepted ? 'OK' : 'Rejected'} - ${result.message}`);
            });

            const done = new Set(results.map((r) => r.key));
            write(read().filter((a) => !done.has(a.key)));
        } catch (error) {
            // Keep the queue; it is retried later.
            log('Not synced yet: ' + error.message);
        } finally {
            syncing = false;
        }
    }

    option($('psd-trip'), '', 'Choose a trip');
    trips.forEach((t) => option($('psd-trip'), t.id, t.label));
    $('psd-trip').addEventListener('change', stations);
    $('psd-sync').addEventListener('click', sync);
    $('psd-checkpoint').addEventListener('click', () => add('checkpoint', {}));
    $('psd-code-form').addEventListener('submit', (event) => {
        event.preventDefault();
        if (!$('psd-trip').value) { $('psd-trip').reportValidity(); return; }
        if (!$('psd-station').value) { $('psd-station').reportValidity(); return; }
        const code = $('psd-code').value.trim();
        if (code) add('board', { code: code.toUpperCase().startsWith('TKT-') ? code.toUpperCase() : code });
        $('psd-code').value = '';
    });
    // Keep pending actions only for this browser tab/session, not permanently on the device.
    document.querySelectorAll('form[action*="logout"], a[href*="logout"]').forEach((el) => {
        el.addEventListener('submit', () => sessionStorage.removeItem(queueKey));
        el.addEventListener('click', () => sessionStorage.removeItem(queueKey));
    });
    window.addEventListener('online', () => { render(); sync(); });
    window.addEventListener('offline', render);
    setInterval(sync, 30000);
    stations();
    sync();

})();
