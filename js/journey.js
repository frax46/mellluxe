(() => {
    'use strict';
    const track = document.querySelector('.journey-track');
    if (!track) return;
    const header = document.querySelector('#masthead');
    const stage = track.querySelector('.me-hero');
    const canvas = track.querySelector('canvas');
    const panels = [...track.querySelectorAll('.journey-panel')];
    const photos = [...track.querySelectorAll('.garden-gallery img')];
    const controls = track.querySelector('.garden-controls');
    const reduced = matchMedia('(prefers-reduced-motion:reduce)');
    const phone = matchMedia('(max-width:760px)');
    const clamp = v => Math.min(1, Math.max(0, v));
    const smooth = v => clamp(v) ** 2 * (3 - 2 * clamp(v));
    let bar = 0, active = 0, travel = 0, pin = 0, scheduled = 0, visible = true;
    // Keep button navigation stable while the browser scrolls a focused control into view.
    let settled = 0, settleTimer;
    let needsSize = true;
    let world, loading = false, x = 0, y = 0, desiredX = 0, desiredY = 0;

    function show(index) {
        if (active === index) return;
        active = index;
        clearTimeout(settleTimer);
        settleTimer = setTimeout(() => { settled = index; }, 180);
        panels.forEach((panel, i) => { panel.hidden = i !== index; });
        photos.forEach((image, i) => image.classList.toggle('current', i === index));
        controls.querySelector('span').textContent = '0' + (index + 1);
        controls.querySelector('progress').value = index + 1;
    }

    function stills() {
        canvas.style.opacity = '0';
        for (const image of photos) {
            image.style.removeProperty('opacity');
            image.style.removeProperty('transform');
            image.style.removeProperty('filter');
        }
    }

    function schedule() {
        if (!scheduled && travel && visible) scheduled = requestAnimationFrame(render);
    }

    function render() {
        scheduled = 0;
        if (!travel || !visible) return;
        const top = track.getBoundingClientRect().top;
        const progress = clamp((pin - top) / travel);
        show(progress < .245 ? 0 : progress < .715 ? 1 : 2);
        x += (desiredX - x) * .13;
        y += (desiredY - y) * .13;
        const enter = smooth((progress - .06) / .29);
        const close = smooth((progress - .58) / .35);
        const slide = smooth((progress - .18) / .28);
        track.style.setProperty('--extend', Math.min(Math.max(0, pin + bar - top), bar) + 'px');
        const [garden, collection, flowers] = photos;
        garden.style.transform = 'scale(' + (1 + .19 * enter) + ')';
        garden.style.transformOrigin = '73% 48%';
        garden.style.opacity = 1 - enter;
        collection.style.opacity = world ? 0 : slide * (1 - close);
        flowers.style.opacity = world ? enter * (.54 - .29 * close) : close;
        flowers.style.transform = 'scale(' + (1.12 + .27 * progress) + ') translate(' + (-4 * progress + x) + '%, ' + (2 * close + y) + '%)';
        flowers.style.filter = world ? 'blur(5px)' : '';
        if (world) {
            // Bring the glass model into focus as the still fades.
            canvas.style.opacity = smooth((progress - .26) / .12);
            if (progress <= .26) needsSize = true;
            else {
                if (needsSize) world.resize();
                needsSize = false;
                world.draw(clamp((progress - .26) / .74), x, y);
            }
        }
        if (Math.abs(x - desiredX) + Math.abs(y - desiredY) > .005) schedule();
    }

    async function prepare() {
        if (loading || world || reduced.matches) return;
        loading = true;
        try {
            const module = await import(canvas.dataset.module);
            if (!travel) { loading = false; return; }
            world = await module.createWorld(canvas);
            needsSize = true;
            schedule();
        } catch {
            // Native scroll and photo controls remain usable without WebGL.
            world = null;
            schedule();
        }
    }

    function layout() {
        pin = header.offsetHeight + (parseFloat(getComputedStyle(header).top) || 0);
        bar = document.querySelector('.me-values').offsetHeight;
        const room = innerHeight - pin;
        const tall = !phone.matches && room > innerWidth * .84;
        track.classList.toggle('is-tall', tall);
        const frame = Math.max(phone.matches ? 572 : 429, room - bar);
        track.style.setProperty('--extra', Math.max(0,room - frame) + 'px');
        const available = phone.matches ? room >= 572 : room >= 429;
        track.classList.toggle('is-wide', !phone.matches && innerWidth / frame > 2.56);
        travel = !reduced.matches && available ? Math.round(frame * 1.95) : 0;
        track.style.setProperty('--frame', frame + 'px');
        track.style.setProperty('--travel', travel + 'px');
        track.style.setProperty('--pin', pin + 'px');
        track.classList.toggle('is-running', !!travel);
        if (!travel) { stills(); return; }
        needsSize = true;
        prepare();
        schedule();
    }

    controls.querySelectorAll('button').forEach((btn, i) => btn.addEventListener('click', () => {
        const index = (settled + (i ? 1 : -1) + panels.length) % panels.length;
        clearTimeout(settleTimer);
        settled = index;
        if (!travel) { show(index); return; }
        const start = scrollY + track.getBoundingClientRect().top - pin;
        window.scrollTo({top: index ? start + travel * (index === 1 ? .5 : 1) : 0, behavior:'smooth'});
    }));
    stage.addEventListener('pointermove', event => {
        if (event.pointerType !== 'mouse' || !travel || !active) return;
        const rect = stage.getBoundingClientRect();
        desiredX = 2 * (event.clientX - rect.left) / rect.width - 1;
        desiredY = 2 * (event.clientY - rect.top) / rect.height - 1;
        schedule();
    });
    stage.addEventListener('pointerleave', () => { desiredX = desiredY = 0; schedule(); });
    canvas.addEventListener('webglcontextlost', () => { world = null; canvas.style.opacity = '0'; schedule(); });
    if ('IntersectionObserver' in window) {
        new IntersectionObserver(([entry]) => {
            visible = entry.isIntersecting;
            if (visible) schedule();
        }).observe(track);
    }
    window.addEventListener('scroll', schedule, {passive:true});
    window.addEventListener('pageshow', layout);
    window.addEventListener('resize', layout);
    reduced.addEventListener('change', layout);
    if ('ResizeObserver' in window) new ResizeObserver(layout).observe(header);
    layout();
})();
