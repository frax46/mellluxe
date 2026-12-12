(() => {
    'use strict';
    const header = document.querySelector('.ml-header');
    const progress = header?.querySelector('.mx-progress');
    const reduced = matchMedia('(prefers-reduced-motion: reduce)');
    const here = location.pathname.replace(/\/$/, '');
    document.querySelectorAll('.ml-nav > a, .ml-mobile-nav a').forEach(link => {
        if (link.pathname.replace(/\/$/, '') === here) link.setAttribute('aria-current', 'page');
    });

    // A compact index keeps long care policies readable without hiding their text.
    const policy = document.querySelector('.ml-policy-content, .ml-cookie-policy .ml-content-shell, .ml-article-content');
    const headings = policy?.querySelectorAll('h2');
    if (headings?.length >= 3) {
        const index = document.createElement('details');
        index.className = 'mx-policy-links';
        const title = document.createElement('summary');
        title.textContent = 'On this page';
        const nav = document.createElement('nav');
        nav.setAttribute('aria-label', title.textContent);
        headings.forEach((heading, i) => {
            if (!heading.id) heading.id = 'mx-section-' + i;
            const link = document.createElement('a');
            link.href = '#' + heading.id;
            link.textContent = heading.textContent;
            nav.append(link);
        });
        index.append(title,nav);
        policy.prepend(index);
    }

    // Keep checkout, cart, account and other forms steady during input.
    const still = document.body.matches('.woocommerce-checkout,.woocommerce-cart,.woocommerce-account') ||
        document.querySelector('.ml-auth-layout,.um');
    const images = still ? [] : [...document.querySelectorAll(
        '.ml-page-hero--image > img, .me-grid img, .ml-pillar__media img, .ml-story-cta > img, .ml-finale__bg img, .ml-journal-card__image img'
    )];
    const visible = new Set();
    const wide = matchMedia('(min-width: 768px)');
    let queued = false;
    function render() {
        queued = false;
        const y = window.scrollY;
        const range = document.documentElement.scrollHeight - innerHeight;
        const positions = [];
        if (!reduced.matches && wide.matches) {
            for (const img of visible) {
                const box = img.parentElement.getBoundingClientRect();
                const fraction = (innerHeight - box.top) / (innerHeight + box.height);
                positions.push([img, Math.max(-5, Math.min(5, (fraction - .5) * 10))]);
            }
        }
        header?.classList.toggle('mx-scrolled', y > 44);
        progress?.style.setProperty('--read', range > 0 ? Math.min(1, Math.max(0, y / range)) : 0);
        for (const [img, offset] of positions) {
            img.style.translate = '0 ' + offset.toFixed(2) + '%';
            img.style.scale = '1.12';
        }
    }
    function schedule() {
        if (!queued) {
            queued = true;
            requestAnimationFrame(render);
        }
    }
    function reset() {
        for (const img of images) {
            img.style.removeProperty('translate');
            img.style.removeProperty('scale');
        }
        schedule();
    }
    if ('IntersectionObserver' in window) {
        const media = new IntersectionObserver(entries => {
            entries.forEach(({target,isIntersecting}) => isIntersecting ? visible.add(target) : visible.delete(target));
            schedule();
        }, {rootMargin:'100px'});
        images.forEach(img => media.observe(img));
        if (!still) {
            const reveal = new IntersectionObserver(entries => {
                for (const {target,isIntersecting} of entries) {
                    if (!isIntersecting) continue;
                    reveal.unobserve(target);
                    if (!reduced.matches && target.animate && !target.matches(':focus-within')) {
                        target.animate([{opacity:.52,translate:'0 18px'},{opacity:1,translate:'0 0'}],
                            {duration:600,easing:'cubic-bezier(.22,.7,.18,1)'});
                    }
                }
            });
            document.querySelectorAll('.ml-page-hero__content,.me-heading,.me-grid a,.me-story > div,.ml-editorial-columns > div,.ml-search-results article,.ml-wc-product,.ml-faq-list details,.ml-journal-card:not([data-ml-reveal]),.ml-policy-content section,.ml-impact-grid article').forEach(el=>reveal.observe(el));
        }
    }
    addEventListener('scroll', schedule, {passive:true});
    addEventListener('resize', schedule);
    addEventListener('pageshow', schedule);
    reduced.addEventListener('change',reset);
    wide.addEventListener('change',reset);
    if ('ResizeObserver' in window) new ResizeObserver(schedule).observe(document.body);
    render();
})();
