// =========================================
// 2026 OPTIMIZED: SCRIPT LOADING
// =========================================
document.addEventListener('DOMContentLoaded', () => {

    // =========================================
    // PERFORMANCE: Cache DOM queries
    // =========================================
    const wave = (() => {
        const layer = document.createElement('div');
        layer.className = 'transition-layer';
        const w = document.createElement('div');
        w.className = 'transition-wave';
        layer.appendChild(w);
        document.body.prepend(layer);
        return w;
    })();

    // =========================================
    // PERFORMANCE: Use transform3d for GPU acceleration
    // =========================================
    gsap.set(wave, {
        yPercent: 110,
        force3D: true
    });

    // =========================================
    // PERFORMANCE: Debounced nav close
    // =========================================
    let closeNavTimeout;
    function closeNav() {
        clearTimeout(closeNavTimeout);
        closeNavTimeout = setTimeout(() => {
            window.closeOrbitalNav?.(false);
        }, 0);
    }

    // =========================================
    // OPTIMIZATION: Prefetch next pages on hover
    // =========================================
    function setupPrefetch() {
        const links = document.querySelectorAll('a[href^="/"]');
        const prefetched = new Set();

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const href = entry.target.getAttribute('href');
                    if (href && !prefetched.has(href)) {
                        prefetched.add(href);
                        barba.prefetch(href);
                    }
                }
            });
        }, { rootMargin: '200px' });

        links.forEach(link => observer.observe(link));

        links.forEach(link => {
            link.addEventListener('mouseenter', () => {
                const href = link.getAttribute('href');
                if (href && !prefetched.has(href)) {
                    prefetched.add(href);
                    barba.prefetch(href);
                }
            }, { once: true });
        });
    }

    // =========================================
    // BARBA INITIALIZATION
    // =========================================

    barba.init({
        sync: true,
        debug: false,
        timeout: 5000,
        prefetchIgnore: false,

        prevent: ({ el }) => (
            el.target === '_blank' ||
            el.hasAttribute('data-no-barba') ||
            (el.href && (
                !el.href.startsWith(window.location.origin) ||
                el.href.includes('#')
            ))
        ),

        transitions: [{
            name: 'blue-water',

            leave(data) {
                closeNav();
                return gsap.timeline()
                    .to(data.current.container, {
                        opacity: 0,
                        duration: 0.35,
                        ease: 'power2.in'
                    }, 0)
                    .to(wave, {
                        yPercent: 0,
                        duration: 0.9,
                        ease: 'power2.inOut',
                        force3D: true
                    }, 0.08)
                    .then();
            },

            enter(data) {
                // New page is fully visible behind the wave
                gsap.set(data.next.container, { opacity: 1 });

                return gsap.timeline()
                    // Wave continues past and falls down
                    .to(wave, {
                        yPercent: 110,    // Falls back down below viewport
                        duration: 1.0,
                        ease: 'power2.inOut',
                        force3D: true
                    }, 0)
                    .then(() => {
                        // Reset for next transition
                        gsap.set(wave, { yPercent: 110 });
                        window.scrollTo({ top: 0, behavior: 'instant' });
                    });
            }
        }],

        views: [{
            namespace: 'home',
            beforeEnter() {
                document.title = 'Tiger Blues – Korean Fusion with Bite';
            },
            afterEnter() {
                requestIdleCallback(() => {
                    const video = document.querySelector('#home video');
                    if (video?.paused) {
                        video.play().catch(() => {});
                    }
                });
            }
        }, {
            namespace: 'events',
            beforeEnter() {
                document.title = 'Events – Tiger Blues';
            }
        }, {
            namespace: 'press',
            beforeEnter() {
                document.title = 'Press & Partnerships – Tiger Blues';
            }
        }, {
            namespace: 'contact',
            beforeEnter() {
                document.title = 'Dining In & Contact – Tiger Blues';
            }
        }, {
            namespace: 'team',
            beforeEnter() {
                document.title = 'Team – Tiger Blues';
            }
        }, {
            namespace: 'faq',
            beforeEnter() {
                document.title = 'FAQ – Tiger Blues';
            }
        }, {
            namespace: 'menu',
            beforeEnter() {
                document.title = 'Menu – Tiger Blues';
            },
            afterEnter() {
                // Re-initialize menu tabs after Barba transition
                requestIdleCallback(() => {
                    try {
                        if (typeof window.initMenuTabs === 'function') {
                            window.initMenuTabs();
                        }
                    } catch (e) {
                        console.warn('Menu initialization failed:', e);
                    }
                });
            }
        }]
    }); // ← THIS CLOSES barba.init()

    // Initialize prefetching
    setupPrefetch();

    if (window.location.hostname === 'localhost') {
        console.log('🌊 Blue wave transitions ready');
    }
});