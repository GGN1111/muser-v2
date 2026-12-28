// The phone menu, the home header, and the animations that CSS cannot do alone.
(() => {
    const toggle = document.getElementById('menu-toggle');
    toggle?.addEventListener('click', () => {
        const open = document.getElementById('menu').classList.toggle('max-lg:hidden') === false;
        toggle.setAttribute('aria-expanded', open);
    });

    // The home header is see-through until the page moves under it.
    const homeNav = document.querySelector('.home-nav');
    if (homeNav) {
        const check = () => homeNav.classList.toggle('scrolled', scrollY > 8);
        addEventListener('scroll', check, { passive: true });
        check();
    }

    if (matchMedia('(prefers-reduced-motion: reduce)').matches) return;

    // Groups below the screen rise when they are scrolled to.
    const seen = new IntersectionObserver((entries) => entries.forEach(({ isIntersecting, target }) => {
        if (!isIntersecting) return;
        target.classList.remove('waiting');
        seen.unobserve(target);
    }));
    document.querySelectorAll('[data-rise]').forEach((group) => {
        if (group.getBoundingClientRect().top < innerHeight) return;
        group.classList.add('waiting');
        seen.observe(group);
    });

    // Big scores count up to their value.
    document.querySelectorAll('[data-count-up]').forEach((node) => {
        const end = Number(node.textContent), start = performance.now();
        const step = (now) => {
            const part = Math.min(1, Math.max(0, (now - start) / 700));
            node.textContent = (end * (1 - (1 - part) ** 3)).toFixed(1);
            if (part < 1) requestAnimationFrame(step);
        };
        requestAnimationFrame(step);
    });
})();
