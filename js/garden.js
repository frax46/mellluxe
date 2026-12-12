(function () {
    'use strict';

    const ready = (callback) => {
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', callback, { once: true });
        } else {
            callback();
        }
    };

    ready(() => {
        const body = document.body;
        const menu = document.getElementById('ml-mobile-nav');
        const cart = document.getElementById('cart-sidebar');
        const scrim = document.querySelector('.ml-panel-scrim');
        const menuToggle = document.querySelector('.ml-menu-toggle');
        const menuClose = document.querySelector('.ml-menu-close');
        const cartToggle = document.querySelector('.ml-cart-toggle');
        const cartClose = document.querySelector('.ml-cart-close');
        const searchToggle = document.querySelector('.ml-search-toggle');
        const searchPanel = document.getElementById('ml-search-panel');
        const searchField = document.getElementById('ml-product-search-field');
        const desktopShop = document.querySelector('.ml-nav-shop');
        const desktopShopToggle = document.querySelector('.ml-nav-shop__toggle');
        const mobileShopToggle = document.querySelector('.ml-mobile-shop__toggle');
        const mobileShopMenu = document.getElementById('ml-mobile-shop-menu');
        let activePanel = null;

        if (window.lucide) {
            window.lucide.createIcons({ attrs: { 'aria-hidden': 'true' } });
        }

        const setPanelState = (panel, toggle, open) => {
            if (!panel) return;
            panel.classList.toggle('is-open', open);
            panel.classList.toggle('active', open && panel === cart);
            panel.setAttribute('aria-hidden', open ? 'false' : 'true');
            if (toggle) toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        };

        const closePanels = (restoreFocus) => {
            const previousToggle = activePanel === menu ? menuToggle : activePanel === cart ? cartToggle : null;
            setPanelState(menu, menuToggle, false);
            setPanelState(cart, cartToggle, false);
            activePanel = null;
            body.classList.remove('ml-panel-open');
            if (scrim) scrim.hidden = true;
            if (restoreFocus && previousToggle) previousToggle.focus();
        };

        const openPanel = (panel, toggle) => {
            closePanels(false);
            activePanel = panel;
            setPanelState(panel, toggle, true);
            body.classList.add('ml-panel-open');
            if (scrim) scrim.hidden = false;
            const focusTarget = panel.querySelector('button, a, input');
            if (focusTarget) window.setTimeout(() => focusTarget.focus(), 50);
        };

        menuToggle?.addEventListener('click', () => openPanel(menu, menuToggle));
        menuClose?.addEventListener('click', () => closePanels(true));
        cartToggle?.addEventListener('click', () => openPanel(cart, cartToggle));
        cartClose?.addEventListener('click', () => closePanels(true));
        scrim?.addEventListener('click', () => closePanels(false));

        menu?.querySelectorAll('a').forEach((link) => {
            link.addEventListener('click', () => closePanels(false));
        });

        const setShopOpen = (open) => {
            desktopShop?.classList.toggle('is-open', open);
            desktopShopToggle?.setAttribute('aria-expanded', String(open));
        };
        desktopShopToggle?.addEventListener('click', () => {
            setShopOpen(!desktopShop.classList.contains('is-open'));
        });
        desktopShop?.addEventListener('focusout', (event) => {
            if (!desktopShop.contains(event.relatedTarget)) setShopOpen(false);
        });

        mobileShopToggle?.addEventListener('click', () => {
            const open = mobileShopToggle.getAttribute('aria-expanded') !== 'true';
            mobileShopToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
            if (mobileShopMenu) mobileShopMenu.hidden = !open;
        });

        const closeSearch = () => {
            if (!searchPanel || !searchToggle) return;
            searchPanel.hidden = true;
            searchToggle.setAttribute('aria-expanded', 'false');
        };

        searchToggle?.addEventListener('click', () => {
            if (!searchPanel) return;
            const shouldOpen = searchPanel.hidden;
            searchPanel.hidden = !shouldOpen;
            searchToggle.setAttribute('aria-expanded', shouldOpen ? 'true' : 'false');
            if (shouldOpen) window.setTimeout(() => searchField?.focus(), 30);
        });

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') {
                if (desktopShop?.classList.contains('is-open')) {
                    setShopOpen(false);
                    desktopShopToggle?.focus();
                }
                closePanels(true);
                closeSearch();
            }
        });

        document.addEventListener('click', (event) => {
            if (!searchPanel || searchPanel.hidden || !searchToggle) return;
            if (!searchPanel.contains(event.target) && !searchToggle.contains(event.target)) closeSearch();
        });

        document.addEventListener('click', (event) => {
            if (!desktopShop?.classList.contains('is-open') || desktopShop.contains(event.target)) return;
            setShopOpen(false);
        });

        window.addEventListener('pageshow', () => {
            closePanels(false);
            body.classList.remove('ml-panel-open');
        });

        window.addEventListener('pagehide', () => {
            body.classList.remove('ml-panel-open');
            body.style.overflow = '';
        });

        if (window.jQuery) {
            window.jQuery(document.body).on('added_to_cart', function () {
                if (cart && cartToggle) openPanel(cart, cartToggle);
            });
        }

        const ritualDescriptions = [
            'Small-batch vegan care, composed as a daily ritual for skin and senses.',
            'Begin with a gentle reset that leaves comfort intact.',
            'Layer botanical oils where your skin asks for more.',
            'Seal in softness with mineral-rich creams and butters.',
            'Step out with skin that feels quietly, naturally luminous.',
        ];
        const setupCauseSlider = () => {
            const root = document.querySelector('[data-ml-cause-slider]');
            if (!root) return;
            const slides = [...root.querySelectorAll('[data-ml-cause-slide]')];
            const dots = [...root.querySelectorAll('[data-ml-cause-dot]')];
            const prev = root.querySelector('[data-ml-cause-prev]');
            const next = root.querySelector('[data-ml-cause-next]');
            if (!slides.length) return;
            let index = Math.max(0, slides.findIndex((s) => s.classList.contains('is-active')));

            const go = (nextIndex) => {
                index = (nextIndex + slides.length) % slides.length;
                slides.forEach((slide, i) => {
                    const on = i === index;
                    slide.classList.toggle('is-active', on);
                    if (on) slide.removeAttribute('hidden');
                    else slide.setAttribute('hidden', '');
                });
                dots.forEach((dot, i) => {
                    const on = i === index;
                    dot.classList.toggle('is-active', on);
                    if (on) dot.setAttribute('aria-current', 'true');
                    else dot.removeAttribute('aria-current');
                });
            };

            prev && prev.addEventListener('click', () => { go(index - 1); });
            next && next.addEventListener('click', () => { go(index + 1); });
            dots.forEach((dot) => {
                dot.addEventListener('click', () => {
                    const i = Number(dot.getAttribute('data-ml-cause-dot') || 0);
                    go(i);

                });
            });
            go(index);

        };

        setupCauseSlider();

        // Keep the step descriptions accessible without scroll locking.
        const steps = [...document.querySelectorAll('[data-ml-ritual-step]')];
        steps.forEach((step, i) => step.addEventListener('click', () => {
            steps.forEach((button, j) => button.setAttribute('aria-pressed', String(i === j)));
            for (const attr of ['title', 'background']) {
                document.querySelectorAll('[data-ml-spotlight-' + attr + ']').forEach((el, j) => {
                    el.classList.toggle('is-active', i === j);
                    el.setAttribute('aria-hidden', String(i !== j));
                });
            }
            document.querySelector('[data-ml-spotlight-status]').textContent = '0' + (i + 1) + ' / 05';
            document.querySelector('[data-ml-spotlight-description]').textContent = ritualDescriptions[i];
        }));

        const gallery = document.querySelector('.garden-gallery');
        if (gallery) {
            const photos = [...gallery.children];
            const controls = document.querySelector('.garden-controls');
            let current = 0;
            controls.querySelectorAll('button').forEach((btn, i) => btn.addEventListener('click', () => {
                current = (current + photos.length + (i ? 1 : -1)) % photos.length;
                photos.forEach((photo, j) => {
                    photo.classList.toggle('current', current === j);
                    photo.setAttribute('aria-hidden', String(current !== j));
                });
                controls.querySelector('span').textContent = String(current + 1).padStart(2, '0');
                controls.querySelector('progress').value = current + 1;
            }));
        }
        const shelf = document.querySelector('.range');
        document.querySelectorAll('.shelf-controls button').forEach((btn, i) => {
            btn.addEventListener('click', () => {
                const distance = shelf.children[1].offsetLeft - shelf.children[0].offsetLeft;
                const limit = shelf.scrollWidth - shelf.clientWidth;
                const pos = shelf.scrollLeft;
                shelf.scrollLeft = i ? (pos >= limit - 2 ? 0 : pos + distance) : (pos <= 2 ? limit : pos - distance);
            });
        });

        document.addEventListener('keydown', event => {
            if (!activePanel || event.key !== 'Tab') return;
            const items = [...activePanel.querySelectorAll('a[href],button,input')].filter(el => el.offsetWidth && !el.disabled);
            const first = items[0], last = items.at(-1);
            if (event.shiftKey && document.activeElement === first) { event.preventDefault(); last.focus(); }
            if (!event.shiftKey && document.activeElement === last) { event.preventDefault(); first.focus(); }
        });

        document.querySelectorAll('.ml-content-shell table').forEach((table) => {
            if (table.parentElement?.classList.contains('ml-table-scroll')) return;
            const wrapper = document.createElement('div');
            wrapper.className = 'ml-table-scroll';
            table.parentNode.insertBefore(wrapper, table);
            wrapper.appendChild(table);
        });
    });
})();

(() => {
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

})();
(() => {
    const dialog = document.querySelector('.range-view');
    if (!dialog?.showModal) return;
    const action = dialog.querySelector('a');
    const title = dialog.querySelector('h2');
    document.querySelectorAll('.range-link').forEach(link => {
        link.setAttribute('aria-haspopup', 'dialog');
        link.addEventListener('click', event => {
            if (event.ctrlKey || event.metaKey || event.shiftKey) return;
            event.preventDefault();
            dialog.querySelector('img').src = link.dataset.detail;
            title.textContent = link.firstElementChild.textContent;
            action.href = link.href;
            action.textContent = link.hash === '#enquiries' ? 'Ask about this product' : 'View in shop';
            dialog.showModal();
        });
    });
    let previousDraft = '';
    action.addEventListener('click', event => {
        dialog.close();
        if (action.hash !== '#enquiries') return;
        event.preventDefault();
        const field = document.getElementById('ml-contact-message');
        if (!field.value || field.value === previousDraft) {
            previousDraft = 'I’d like to know more about ' + title.textContent + '. ';
            field.value = previousDraft;
        }
        field.focus();
        field.scrollIntoView({block:'center'});
    });
    dialog.addEventListener('click', event => {
        if (event.target === dialog) dialog.close();
    });
})();
