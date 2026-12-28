// Drag songs into place in your own list, with a mouse, a finger or the arrow keys.
(() => {
    const list = document.getElementById('sortable');
    const message = document.getElementById('order-message');
    const rows = () => [...list.children];
    const order = () => rows().map((row) => row.dataset.song);
    let saved = order().join(), saving = Promise.resolve();
    let row = null, pointerY = 0;

    const renumber = () => rows().forEach((item, index) => { item.querySelector('[data-number]').textContent = index + 1; });

    // One save at a time, so that an older order can never overwrite a newer one.
    const save = (done) => {
        saving = saving.then(async () => {
            const songs = order();
            if (songs.join() === saved) return;
            try {
                const answer = await fetch(list.dataset.url, {
                    method: 'PUT',
                    headers: { 'Content-Type': 'application/json', Accept: 'application/json', 'X-CSRF-TOKEN': list.dataset.token },
                    body: JSON.stringify({ songs }),
                });
                if (!answer.ok) throw new Error(answer.status);
                saved = songs.join();
                message.textContent = done;
            } catch {
                message.textContent = 'The new order could not be saved. Reload the page and try again.';
            }
        });
    };

    const place = (item) => `${item.dataset.title} is now number ${rows().indexOf(item) + 1}. Order saved.`;

    // The neighbors move around the dragged row. It stays in the page itself, so the drag is not lost.
    const follow = () => {
        const middle = (item) => { const box = item.getBoundingClientRect(); return box.top + box.height / 2; };
        while (row.nextElementSibling && pointerY > middle(row.nextElementSibling)) row.before(row.nextElementSibling);
        while (row.previousElementSibling && pointerY < middle(row.previousElementSibling)) row.after(row.previousElementSibling);
        renumber();
    };

    // Near the top or bottom of the screen, the page scrolls along.
    const scroll = () => {
        if (!row) return;
        const speed = pointerY < 70 ? -10 : pointerY > innerHeight - 70 ? 10 : 0;
        if (speed) {
            scrollBy({ top: speed, behavior: 'instant' });
            follow();
        }
        requestAnimationFrame(scroll);
    };

    const drop = () => {
        if (!row) return;
        const item = row;
        row = null;
        item.classList.remove('dragging');
        save(place(item));
    };

    list.querySelectorAll('[data-handle]').forEach((handle) => {
        const item = handle.closest('li');

        handle.addEventListener('pointerdown', (event) => {
            if (event.button || row) return;
            event.preventDefault();
            handle.focus({ preventScroll: true });
            handle.setPointerCapture(event.pointerId);
            list.removeAttribute('data-rise'); // Rows that move must not play their entrance again
            row = item;
            pointerY = event.clientY;
            row.classList.add('dragging');
            requestAnimationFrame(scroll);
        });
        handle.addEventListener('pointermove', (event) => {
            if (row !== item) return;
            pointerY = event.clientY;
            follow();
        });
        ['pointerup', 'pointercancel', 'lostpointercapture'].forEach((name) => handle.addEventListener(name, drop));

        handle.addEventListener('keydown', (event) => {
            const other = { ArrowUp: item.previousElementSibling, ArrowDown: item.nextElementSibling }[event.key];
            if (other === undefined) return;
            event.preventDefault();
            if (!other || row) return;
            list.removeAttribute('data-rise');
            event.key === 'ArrowUp' ? item.after(other) : item.before(other);
            renumber();
            item.scrollIntoView({ block: 'nearest', behavior: 'instant' });
            save(place(item));
        });
    });
})();
