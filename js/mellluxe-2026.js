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
        const initMotion = () => {
            if (!window.gsap || !window.ScrollTrigger) {
                const spotlight = document.querySelector('[data-ml-spotlight]');
                spotlight?.querySelectorAll('[data-ml-ritual-step]').forEach((button) => {
                    button.addEventListener('click', () => {
                        const index = Number(button.dataset.mlRitualStep);
                        ['[data-ml-spotlight-title]', '[data-ml-spotlight-background]'].forEach(selector => {
                            spotlight.querySelectorAll(selector).forEach((node, nodeIndex) => {
                                node.classList.toggle('is-active', nodeIndex === index);
                                if (node.matches('[data-ml-spotlight-title]')) node.setAttribute('aria-hidden', String(nodeIndex !== index));
                            });
                        });
                        spotlight.querySelectorAll('[data-ml-ritual-step]').forEach(node => node.setAttribute('aria-pressed', String(node === button)));
                        spotlight.querySelector('[data-ml-spotlight-description]').textContent = ritualDescriptions[index];
                        spotlight.querySelector('[data-ml-spotlight-status]').textContent = `0${index + 1} / 05`;
                    });
                });
                return;
            }

            window.gsap.registerPlugin(window.ScrollTrigger);
            window.ScrollTrigger.config({ ignoreMobileResize: true });

            const setupSpotlight = (enableScrub) => {
                const spotlight = document.querySelector('[data-ml-spotlight]');
                if (!spotlight) return;

                const titles = Array.from(spotlight.querySelectorAll('[data-ml-spotlight-title]'));
                const backgrounds = Array.from(spotlight.querySelectorAll('[data-ml-spotlight-background]'));
                const visuals = Array.from(spotlight.querySelectorAll('[data-ml-spotlight-visual]'));
                const dots = Array.from(spotlight.querySelectorAll('[data-ml-spotlight-dot]'));
                const stepButtons = Array.from(spotlight.querySelectorAll('[data-ml-ritual-step]'));
                const foreground = spotlight.querySelector('[data-ml-ritual-flowers]');
                const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
                const status = spotlight.querySelector('[data-ml-spotlight-status]');
                const description = spotlight.querySelector('[data-ml-spotlight-description]');
                const descriptions = ritualDescriptions;
                const stepCount = Math.max(titles.length - 1, 1);
                let activeIndex = -1;

                titles.forEach((title, index) => {
                    window.gsap.set(title, {
                        yPercent: index === 0 ? 0 : 25,
                        scaleY: 1,
                        opacity: index === 0 ? 1 : 0,
                        transformOrigin: index === 0 ? 'top center' : 'bottom center',
                    });
                });
                backgrounds.forEach((background, index) => window.gsap.set(background, { opacity: index === 0 ? 1 : 0, scale: 1.02 }));
                visuals.forEach((visual, index) => window.gsap.set(visual, {
                    opacity: index === 0 ? 1 : 0,
                    scale: index === 0 ? 1 : 0.86,
                    y: index === 0 ? 0 : 24,
                }));

                const setActiveChapter = (index) => {
                    if (index === activeIndex) return;
                    activeIndex = index;
                    titles.forEach((title, titleIndex) => title.setAttribute('aria-hidden', titleIndex === index ? 'false' : 'true'));
                    dots.forEach((dot, dotIndex) => dot.classList.toggle('is-active', dotIndex === index));
                    stepButtons.forEach((button, buttonIndex) => button.setAttribute('aria-pressed', String(buttonIndex === index)));
                    if (status) status.textContent = `${String(index + 1).padStart(2, '0')} / ${String(titles.length).padStart(2, '0')}`;
                    if (description) {
                        if (reducedMotion) {
                            description.textContent = descriptions[index] || descriptions[0];
                            return;
                        }
                        window.gsap.to(description, {
                            opacity: 0,
                            y: 6,
                            duration: 0.12,
                            overwrite: true,
                            onComplete: () => {
                                description.textContent = descriptions[index] || descriptions[0];
                                window.gsap.to(description, { opacity: 1, y: 0, duration: 0.22, overwrite: true });
                            },
                        });
                    }
                };

                const renderSpotlight = (progress) => {
                    const position = progress * stepCount;
                    const current = Math.min(Math.floor(position), stepCount - 1);
                    const local = progress >= 1 ? 1 : position - current;
                    const next = Math.min(current + 1, titles.length - 1);
                    const chapter = Math.min(Math.round(position), titles.length - 1);

                    titles.forEach((title, index) => {
                        if (index === current) {
                            window.gsap.set(title, { yPercent: local * -25, opacity: 1 - local, scaleY: 1 });
                        } else if (index === next) {
                            window.gsap.set(title, { yPercent: (1 - local) * 25, opacity: local, scaleY: 1 });
                        } else {
                            window.gsap.set(title, { yPercent: 25, opacity: 0, scaleY: 1 });
                        }
                    });

                    backgrounds.forEach((background, index) => {
                        const opacity = index === current ? 1 - local : index === next ? local : 0;
                        window.gsap.set(background, { opacity, scale: 1.02 + (index === current ? local * 0.02 : 0) });
                    });

                    visuals.forEach((visual, index) => {
                        let opacity = 0;
                        let scale = 0.86;
                        let y = 24;
                        if (index === current) {
                            opacity = 1 - local;
                            scale = 1 - (local * 0.08);
                            y = local * -24;
                        } else if (index === next) {
                            opacity = local;
                            scale = 0.86 + (local * 0.14);
                            y = (1 - local) * 24;
                        }
                        window.gsap.set(visual, { opacity, scale, y });
                    });

                    setActiveChapter(chapter);
                    if (foreground) window.gsap.set(foreground, { yPercent: reducedMotion ? 0 : progress * -18, rotation: reducedMotion ? 0 : progress * 14 });
                };

                renderSpotlight(0);

                const scrollTrigger = enableScrub ? window.ScrollTrigger.create({
                    trigger: spotlight,
                    start: 'top top',
                    end: 'bottom bottom',
                    scrub: 0.55,
                    invalidateOnRefresh: true,
                    onUpdate: (self) => renderSpotlight(self.progress),
                    onRefresh: (self) => renderSpotlight(self.progress),
                }) : null;
                const selectStep = (event) => {
                    const progress = Number(event.currentTarget.dataset.mlRitualStep) / stepCount;
                    if (scrollTrigger) {
                        window.scrollTo({ top: scrollTrigger.start + (scrollTrigger.end - scrollTrigger.start) * progress, behavior: 'smooth' });
                    } else {
                        renderSpotlight(progress);
                    }
                };
                stepButtons.forEach(button => button.addEventListener('click', selectStep));
                return () => stepButtons.forEach(button => button.removeEventListener('click', selectStep));
            };

            const revealOnce = (scopeSelector) => {
                const root = document.querySelector(scopeSelector) || document;
                const nodes = Array.from(root.querySelectorAll('[data-ml-reveal]'));
                if (!nodes.length) return;

                const heroRoot = document.querySelector('#ml-hero, .ml-campaign');
                const entrance = nodes.filter((el) =>
                    heroRoot && heroRoot.contains(el)
                );
                const rest = nodes.filter((el) => !entrance.includes(el));

                if (entrance.length) {
                    window.gsap.fromTo(entrance,
                        { opacity: 0.65, y: 16 },
                        { autoAlpha: 1, y: 0, duration: 0.6, stagger: 0.08, delay: 0.08, ease: 'power2.out' }
                    );
                }

                // Group remaining reveals by nearest section for gentle stagger
                const groups = new Map();
                rest.forEach((el) => {
                    const section = el.closest('section, article, header, .ml-container') || el.parentElement || el;
                    if (!groups.has(section)) groups.set(section, []);
                    groups.get(section).push(el);
                });

                groups.forEach((group) => {
                    window.gsap.fromTo(group,
                        { opacity: 0.65, y: 16 },
                        {
                            autoAlpha: 1,
                            y: 0,
                            duration: 0.6,
                            stagger: 0.08,
                            ease: 'power2.out',
                            scrollTrigger: {
                                trigger: group[0],
                                start: 'top 88%',
                                once: true,
                            },
                        }
                    );
                });
            };

            const setupDecorativeParallax = () => {
                document.querySelectorAll('[data-ml-parallax], [data-parallax]').forEach((node) => {
                    // Decorative media only — never text or CTAs
                    if (node.matches('a, button, .ml-button, [data-ml-cta]')) return;
                    const target = node.matches('img') ? node : (node.querySelector('img') || null);
                    if (!target || target.closest('.ml-button, a.ml-text-link, [data-ml-cta]')) return;
                    const trigger = node.matches('img') ? node.parentElement || node : node;
                    window.gsap.fromTo(target,
                        { yPercent: -4 },
                        {
                            yPercent: 4,
                            ease: 'none',
                            scrollTrigger: {
                                trigger,
                                start: 'top bottom',
                                end: 'bottom top',
                                scrub: 0.5,
                            },
                        }
                    );
                });
            };

            const setupLayeredHero = () => {
                const hero = document.querySelector('[data-ml-layered-hero]');
                if (!hero) return;
                const timeline = window.gsap.timeline({
                    scrollTrigger: { trigger: hero, start: 'top top', end: 'bottom top', scrub: 0.65, invalidateOnRefresh: true },
                });
                timeline.to(hero.querySelector('[data-ml-depth="scene"]'), { yPercent: 12, scale: 1.045, ease: 'none' }, 0);
                timeline.to(hero.querySelector('[data-ml-depth="flowers"]'), { y: -150, rotation: 16, ease: 'none' }, 0);
                timeline.to(hero.querySelector('[data-ml-hero-progress]'), { scaleX: 1, ease: 'none' }, 0);
            };

            // Reduced motion: no GSAP creates — CSS final state visible
            window.ScrollTrigger.matchMedia({
                '(prefers-reduced-motion: reduce)': () => {
                    // No GSAP creates — CSS final state visible
                    document.querySelectorAll('[data-ml-reveal]').forEach((el) => {
                        el.style.opacity = '1';
                        el.style.transform = 'none';
                        el.style.visibility = 'visible';
                    });
                    document.querySelectorAll(
                        '[data-ml-spotlight-title].is-active, [data-ml-spotlight-background].is-active, [data-ml-spotlight-visual].is-active'
                    ).forEach((el) => {
                        el.style.opacity = '1';
                        el.style.transform = 'none';
                        el.style.visibility = 'visible';
                    });
                    return setupSpotlight(false);
                },

                '(min-width: 768px) and (prefers-reduced-motion: no-preference)': () => {
                    const cleanupSpotlight = setupSpotlight(true);
                    revealOnce('.ml-home');
                    setupDecorativeParallax();
                    setupLayeredHero();
                    return cleanupSpotlight;
                    // Quiet luxury: ZERO stacked pins. Spotlight uses sticky CSS + scrub only.
                },

                '(max-width: 767px) and (prefers-reduced-motion: no-preference)': () => {
                    const cleanupSpotlight = setupSpotlight(false);
                    revealOnce('.ml-home');
                    return cleanupSpotlight;
                },
            });

            window.addEventListener('pageshow', () => {
                window.ScrollTrigger.refresh();
            });
        };


        const setupCauseSlider = () => {
            const root = document.querySelector('[data-ml-cause-slider]');
            if (!root) return;
            const slides = [...root.querySelectorAll('[data-ml-cause-slide]')];
            const dots = [...root.querySelectorAll('[data-ml-cause-dot]')];
            const prev = root.querySelector('[data-ml-cause-prev]');
            const next = root.querySelector('[data-ml-cause-next]');
            if (!slides.length) return;
            let index = Math.max(0, slides.findIndex((s) => s.classList.contains('is-active')));
            let timer = null;
            const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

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

            const arm = () => {
                if (reduce || slides.length < 2) return;
                clearInterval(timer);
                timer = window.setInterval(() => go(index + 1), 7000);
            };

            prev && prev.addEventListener('click', () => { go(index - 1); arm(); });
            next && next.addEventListener('click', () => { go(index + 1); arm(); });
            dots.forEach((dot) => {
                dot.addEventListener('click', () => {
                    const i = Number(dot.getAttribute('data-ml-cause-dot') || 0);
                    go(i);
                    arm();
                });
            });
            root.addEventListener('mouseenter', () => clearInterval(timer));
            root.addEventListener('mouseleave', arm);
            go(index);
            arm();
        };

        initMotion();
        setupCauseSlider();

        // Chapter rail kept in DOM for a11y anchors but not actively chrome-synced (CSS hides it)

        document.querySelectorAll('.ml-content-shell table').forEach((table) => {
            if (table.parentElement?.classList.contains('ml-table-scroll')) return;
            const wrapper = document.createElement('div');
            wrapper.className = 'ml-table-scroll';
            table.parentNode.insertBefore(wrapper, table);
            wrapper.appendChild(table);
        });
    });
})();
