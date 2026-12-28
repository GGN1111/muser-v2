{{--
    Drop the needle on the record to rate. Needs $value (0 when not rated yet)
    and $cover (a picture for the record's label, or null).
    The range input holds the real value, so the keyboard and screen readers
    work, and without JavaScript it is simply shown as a slider.
--}}
@use('App\Support\Rating')
<div id="rater" class="flex flex-col sm:flex-row items-center gap-x-10 gap-y-4">
    <svg id="record" viewBox="0 0 320 300" class="hidden w-full max-w-[340px] shrink-0 cursor-pointer select-none" aria-hidden="true">
        <defs><clipPath id="label-clip"><circle cx="140" cy="150" r="42"/></clipPath></defs>
        <circle cx="140" cy="150" r="134" fill="#0f0d1a" stroke="#f5f3ff" stroke-width="5"/>
        <g id="grooves" fill="none" stroke-width="5.6"></g>
        <g id="record-label">
            <circle cx="140" cy="150" r="42" fill="#e8b647"/>
            @if ($cover)
                <image href="{{ $cover }}" x="98" y="108" width="84" height="84" preserveAspectRatio="xMidYMid slice" clip-path="url(#label-clip)"/>
            @else
                <circle cx="140" cy="122" r="4" fill="#0f0d1a"/>
            @endif
            <circle cx="140" cy="150" r="6" fill="#0f0d1a" stroke="#f5f3ff" stroke-width="1.5"/>
        </g>
        <g id="burst" stroke="#ffffff" stroke-width="6" stroke-linecap="round"></g>
        <line id="arm" x1="290" y1="28" stroke="#cbd5e1" stroke-width="6" stroke-linecap="round"/>
        <circle cx="290" cy="28" r="16" fill="#475569"/><circle cx="290" cy="28" r="6" fill="#cbd5e1"/>
        <g id="needle">
            <circle r="26" fill="transparent"/>
            <circle r="11" fill="#f5f3ff" stroke="#14181c" stroke-width="3"/>
        </g>
    </svg>

    <div class="w-full text-center sm:text-left">
        <label for="rating" class="block text-sm font-medium text-slate-300">Your rating</label>
        <p id="rating-score" class="hidden text-4xl font-bold text-white mt-2" aria-hidden="true"></p>
        <p id="rating-word" class="hidden text-lg text-[#e8b647] mt-1" aria-hidden="true"></p>
        <input type="range" id="rating" name="rating" min="0" max="5" step="0.5" value="{{ $value }}" aria-describedby="rating-hint rating-error" class="w-full mt-2 accent-[#e8b647]">
        <div id="rating-steps" class="hidden gap-3 mt-4 justify-center sm:justify-start">
            <button type="button" data-step="-0.5" aria-label="Half a point less" class="w-11 h-11 text-xl border border-slate-600 rounded-md text-slate-200 hover:border-[#e8b647] hover:text-[#e8b647] transition">&minus;</button>
            <button type="button" data-step="0.5" aria-label="Half a point more" class="w-11 h-11 text-xl border border-slate-600 rounded-md text-slate-200 hover:border-[#e8b647] hover:text-[#e8b647] transition">+</button>
        </div>
        <p id="rating-hint" class="text-sm text-slate-400 mt-4">Drag the needle onto the record, or tap a groove. Closer to the center is better.</p>
        <p id="rating-error" class="text-sm text-red-400 mt-2" aria-live="polite"></p>
    </div>
</div>

<style>
    #rater.ready #rating { position: absolute; width: 1px; height: 1px; opacity: 0; pointer-events: none; }
    #rater:has(#rating:focus-visible) #record { outline: 2px solid #e8b647; outline-offset: 4px; border-radius: 12px; }
    #record { touch-action: pan-y; }
    #needle { touch-action: none; cursor: grab; }
    #record.dragging, #record.dragging #needle { cursor: grabbing; }
    #record-label { transform-origin: 140px 150px; animation: record-spin 4s linear infinite paused; }
    #record.playing #record-label { animation-play-state: running; }
    #burst line { opacity: 0; }
    #burst.go line { animation: record-burst .7s ease-out; }
    @keyframes record-spin { to { transform: rotate(360deg); } }
    @keyframes record-burst { from { opacity: 1; stroke-dasharray: 0 60; } to { opacity: 0; stroke-dasharray: 22 60; stroke-dashoffset: -34; } }
    @media (prefers-reduced-motion: reduce) { #record-label, #burst.go line { animation: none; } }
</style>
<script>
    (() => {
        const el = (id) => document.getElementById(id);
        const words = @json(Rating::WORDS);
        const input = el('rating'), record = el('record'), needle = el('needle'), arm = el('arm'), burst = el('burst');
        const center = [140, 150], pivot = [290, 28], armLength = 185;
        const outer = 124, gap = 8, parked = 152; // Groove distances from the center
        const reach = Math.hypot(pivot[0] - center[0], pivot[1] - center[1]);
        const toCenter = Math.atan2(center[1] - pivot[1], center[0] - pivot[0]);
        const clamp = (n, low, high) => Math.min(high, Math.max(low, n));
        const draw = (parent, tag, attributes) => {
            const node = document.createElementNS('http://www.w3.org/2000/svg', tag);
            Object.entries(attributes).forEach(([name, value]) => node.setAttribute(name, value));
            return el(parent).appendChild(node);
        };

        // One groove for each half point, the best in the middle.
        const grooves = words.map((_, i) => draw('grooves', 'circle', { cx: center[0], cy: center[1], r: outer - i * gap }));
        for (let i = 0; i < 16; i++) {
            const angle = i * Math.PI / 8, at = (r) => [center[0] + r * Math.cos(angle), center[1] + r * Math.sin(angle)];
            const [x1, y1] = at(48), [x2, y2] = at(108);
            draw('burst', 'line', { x1, y1, x2, y2 });
        }

        const distanceFor = (value) => value ? outer - (value * 2 - 1) * gap : parked;
        const valueFor = (distance) => distance > outer + gap ? 0 : clamp(Math.round((outer - distance) / gap) + 1, 1, 10) / 2;

        const swing = (distance) => {
            const cos = (armLength ** 2 + reach ** 2 - distance ** 2) / (2 * armLength * reach);
            const angle = toCenter - Math.acos(clamp(cos, -1, 1));
            const x = pivot[0] + armLength * Math.cos(angle), y = pivot[1] + armLength * Math.sin(angle);
            arm.setAttribute('x2', x);
            arm.setAttribute('y2', y);
            needle.setAttribute('transform', `translate(${x} ${y})`);
        };

        const show = (value) => {
            input.value = value;
            const word = value ? words[value * 2 - 1] : 'Not rated yet';
            input.setAttribute('aria-valuetext', value ? `${value} out of 5, ${word}` : word);
            el('rating-score').textContent = value ? `${value} / 5` : '– / 5';
            el('rating-word').textContent = word;
            if (value) el('rating-error').textContent = '';
            grooves.forEach((groove, i) => groove.setAttribute('stroke', i < value * 2 ? '#e8b647' : '#2e2a4a'));
            record.classList.toggle('playing', value > 0);
        };

        const settle = (value, celebrate = false) => {
            show(value);
            swing(distanceFor(value));
            burst.classList.remove('go');
            if (celebrate && value === 5) {
                burst.getBoundingClientRect(); // Lets the burst play again
                burst.classList.add('go');
            }
        };

        let before = null; // The value when a drag began, or null
        const follow = (event) => {
            const point = new DOMPoint(event.clientX, event.clientY).matrixTransform(record.getScreenCTM().inverse());
            const distance = Math.hypot(point.x - center[0], point.y - center[1]);
            show(valueFor(distance));
            swing(clamp(distance, distanceFor(5), parked));
        };
        record.addEventListener('pointerdown', (event) => {
            if (event.button) return;
            before = Number(input.value);
            record.setPointerCapture(event.pointerId);
            record.classList.add('dragging');
            // A finger on the record may be scrolling, so wait for it to move or lift.
            // Holding the needle itself should not make it jump either.
            if (event.pointerType === 'mouse' && !needle.contains(event.target)) follow(event);
        });
        let moved = false;
        record.addEventListener('pointermove', (event) => {
            if (before === null) return;
            moved = true;
            follow(event);
        });
        record.addEventListener('pointerup', (event) => {
            if (before === null) return;
            if (moved || !needle.contains(event.target)) follow(event);
            const changed = Number(input.value) !== before;
            before = null;
            moved = false;
            record.classList.remove('dragging');
            settle(Number(input.value), changed);
        });
        record.addEventListener('pointercancel', () => {
            if (before === null) return;
            settle(before);
            before = null;
            moved = false;
            record.classList.remove('dragging');
        });

        input.addEventListener('input', () => settle(Number(input.value), true));
        el('rating-steps').addEventListener('click', (event) => {
            const step = Number(event.target.dataset.step);
            if (step) settle(clamp(Number(input.value) + step, 0, 5), step > 0);
        });
        input.form.addEventListener('submit', (event) => {
            if (Number(input.value)) return;
            event.preventDefault();
            el('rating-error').textContent = 'Drop the needle on the record to choose a rating first.';
            input.focus();
        });

        el('rater').classList.add('ready');
        ['record', 'rating-score', 'rating-word'].forEach((id) => el(id).classList.remove('hidden'));
        el('rating-steps').classList.replace('hidden', 'flex');
        settle(Number(input.value));
    })();
</script>
