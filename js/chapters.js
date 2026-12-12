(() => {
    const moduleURL = new URL('sculptures.js', document.currentScript.src);
    moduleURL.search = new URL(document.currentScript.src).search;
    const reduced = matchMedia('(prefers-reduced-motion: reduce)');
    const ritual = document.querySelector('#chapter-spotlight');
    const steps = [...document.querySelectorAll('[data-ml-ritual-step]')];
    const quotes = [...document.querySelectorAll('.ml-testimonials__grid figure')];
    const controls = document.querySelector('.field-quote-controls');
    const shelf = document.querySelector('.range');
    const number = n => String(n).padStart(2, '0');
    let current = 0;
    function review(index) {
        current = (index + quotes.length) % quotes.length;
        quotes.forEach((quote,i) => quote.hidden = current !== i);
        controls.querySelector('span').textContent = number(current+1) + ' / ' + number(quotes.length);
    }
    if (controls && quotes.length) {
        controls.hidden = false;
        controls.querySelectorAll('button').forEach((button,i) =>
            button.addEventListener('click', () => review(current + (i ? 1 : -1))));
        review(0);
    }
    function count() {
        const count = document.querySelector('.shelf-count');
        const controls = shelf.previousElementSibling;
        controls.classList.toggle('fits', shelf.scrollWidth <= shelf.clientWidth + 1);
        const left = shelf.getBoundingClientRect().left;
        const visible = [...shelf.children].map((item,i) => {
            const x = item.getBoundingClientRect().left - left;
            return x >= -2 && x + item.offsetWidth / 2 < shelf.clientWidth ? number(i+1) : null;
        }).filter(Boolean);
        if (!visible.length) return;
        const label = visible[0] + (visible.length>1 ? '–'+visible.at(-1) : '') + ' / ' + number(shelf.children.length);
        if (count.textContent !== label) count.textContent = label;
    }
    if (shelf) {
        shelf.addEventListener('scroll',count,{passive:true});
        window.addEventListener('resize',count);
        count();
    }
    if (!ritual || !window.IntersectionObserver) return;
    const visible = new Set(), models = new Map();
    let pending = false, last = -1, pointer = 0;
    const clamp = n => Math.max(0, Math.min(1,n));
    function draw() {
        pending = false;
        if (reduced.matches) return;
        visible.forEach(section => {
            const rect = section.getBoundingClientRect();
            const p = clamp((innerHeight - rect.top)/(innerHeight + rect.height));
            section.style.setProperty('--pass',p.toFixed(4));
            if (section === ritual) {
                const travel = rect.height - section.firstElementChild.offsetHeight;
                if (travel > 1) {
                    const step = Math.round(clamp(-rect.top/travel)*(steps.length-1));
                    if (step !== last) {
                        last = step;
                        if (steps[step].getAttribute('aria-pressed') !== 'true') steps[step].click();
                    }
                }
            }
            const canvas = section.querySelector('[data-sculpture]');
            if (!canvas) return;
            if (!models.has(canvas)) {
                models.set(canvas,null);
                import(moduleURL.href).then(module => {
                    models.set(canvas,module.sculpture(canvas));
                    schedule();
                }).catch(() => canvas.parentElement.classList.remove('field-ready'));
            }
            const model = models.get(canvas);
            if (model) model(p,pointer);
        });
    }
    function schedule() {
        if (!pending) { pending = true; requestAnimationFrame(draw); }
    }
    const observer = new IntersectionObserver(entries => {
        for (const entry of entries) {
            if (entry.isIntersecting) visible.add(entry.target);
            else visible.delete(entry.target);
        }
        schedule();
    },{rootMargin:'160px'});
    document.querySelectorAll('.ml-chapter,.me-grid,.me-story,.garden-shelf').forEach(el => observer.observe(el));
    function layout() {
        ritual.classList.toggle('scrub',!reduced.matches);
        if (ritual.firstElementChild.offsetHeight > innerHeight + 2) ritual.classList.remove('scrub');
        if (reduced.matches) document.querySelectorAll('.ml-chapter,.me-grid,.me-story,.garden-shelf').forEach(el => el.style.removeProperty('--pass'));
        schedule();
    }
    reduced.addEventListener('change',layout);
    addEventListener('resize',layout);
    addEventListener('scroll',schedule,{passive:true});
    addEventListener('pointermove',e => {
        if (e.pointerType === 'mouse' && [...visible].some(s => s.querySelector('[data-sculpture]'))) {
            pointer = e.clientX/innerWidth - .5;
            schedule();
        }
    },{passive:true});
    layout();
})();
