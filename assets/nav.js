(function () {

    const coreContainer = document.getElementById('coreContainer');
    const coreBtn = document.getElementById('core');
    const satellites = document.querySelectorAll('.satellite');

    let open = false;
    let animationFrame = null;

    // =========================================
    // RESPONSIVE CONFIG
    // =========================================
    function getResponsiveRadius() {
        const vw = window.innerWidth;

        // Dynamic scaling
        return Math.max(90, Math.min(vw * 0.11, 180));
    }

    function getResponsiveLift() {
        const vh = window.innerHeight;

        return Math.max(80, Math.min(vh * 0.14, 140));
    }

    let coreLift = getResponsiveLift();

    // =========================================
    // POSITION CALCULATION
    // =========================================
    function getCoreCenter() {
        const rect = coreBtn.getBoundingClientRect();

        return {
            x: rect.left + rect.width / 2 + window.scrollX,
            y: rect.top + rect.height / 2 + window.scrollY
        };
    }

    function getSatellitePosition(index, total, centerX, centerY) {

        const radius = getResponsiveRadius();

        // Wider screens = wider orbit spread
        const viewportFactor = Math.min(window.innerWidth / 1920, 1);

        // Responsive arc spread
        const totalArc = 180 + (viewportFactor * 80);

        const angle =
            90 -
            (totalArc / 2) +
            (index * (totalArc / (total - 1)));

        const rad = angle * (Math.PI / 180);

        return {
            x: centerX + radius * Math.cos(rad),
            y: centerY - radius * Math.sin(rad)
        };
    }

    // =========================================
    // LIVE POSITION UPDATES
    // =========================================
    function updateSatellitePositions() {

        if (!open) {
            return;
        }

        const center = getCoreCenter();
        const total = satellites.length;

        satellites.forEach((sat, i) => {

            const pos = getSatellitePosition(
                i,
                total,
                center.x,
                center.y
            );

            sat.style.left = pos.x + 'px';
            sat.style.top = pos.y + 'px';
        });

        animationFrame = requestAnimationFrame(updateSatellitePositions);
    }

    function startPositionTracking() {

        if (animationFrame) {
            cancelAnimationFrame(animationFrame);
        }

        animationFrame = requestAnimationFrame(updateSatellitePositions);
    }

    function stopPositionTracking() {

        if (animationFrame) {
            cancelAnimationFrame(animationFrame);
            animationFrame = null;
        }
    }

    // =========================================
    // INITIAL STATE
    // =========================================
    function resetSatellites() {

        const center = getCoreCenter();

        satellites.forEach((sat) => {

            sat.style.left = center.x + 'px';
            sat.style.top = center.y + 'px';

            sat.style.opacity = '0';
            sat.style.transform = 'translate(-50%, -50%) scale(0.4)';
        });
    }

    resetSatellites();

    // =========================================
    // OPEN MENU
    // =========================================
    function openMenu() {

        if (open) {
            return;
        }

        open = true;

        coreLift = getResponsiveLift();

        coreBtn.setAttribute('aria-expanded', 'true');

        satellites.forEach((s) => {
            s.setAttribute('tabindex', '0');
        });

        coreContainer.classList.remove('pulse');

        // Lift core upward
        gsap.to(coreContainer, {
            y: -coreLift,
            duration: 0.4,
            ease: "power3.out",

            onComplete: () => {

                const center = getCoreCenter();
                const total = satellites.length;

                satellites.forEach((sat, i) => {

                    const pos = getSatellitePosition(
                        i,
                        total,
                        center.x,
                        center.y
                    );

                    gsap.set(sat, {
                        left: center.x,
                        top: center.y,
                        opacity: 0,
                        scale: 0.4,
                        transform: "translate(-50%, -50%) scale(0.4)"
                    });

                    gsap.to(sat, {
                        left: pos.x,
                        top: pos.y,
                        opacity: 1,
                        scale: 1,
                        duration: 0.7,
                        delay: i * 0.06,
                        ease: "elastic.out(1, 0.8)",
                        transform: "translate(-50%, -50%) scale(1)",

                        onComplete: () => {

                            // Start RAF tracking once all are placed
                            if (i === total - 1) {
                                startPositionTracking();
                            }
                        }
                    });
                });

                setTimeout(() => {
                    satellites[0]?.focus();
                }, 300);
            }
        });

        gsap.to(coreBtn, {
            rotate: 15,
            duration: 0.4,
            ease: "power3.out"
        });
    }

    // =========================================
    // CLOSE MENU
    // =========================================
    window.closeOrbitalNav = function (focusCore = true) {

        if (!open) {
            return;
        }

        open = false;

        stopPositionTracking();

        coreBtn.setAttribute('aria-expanded', 'false');

        satellites.forEach((s) => {
            s.setAttribute('tabindex', '-1');
        });

        const center = getCoreCenter();

        satellites.forEach((sat, i) => {

            gsap.to(sat, {
                left: center.x,
                top: center.y,
                opacity: 0,
                scale: 0.4,
                duration: 0.4,
                delay: i * 0.03,
                ease: "back.in(2)",
                transform: "translate(-50%, -50%) scale(0.4)"
            });
        });

        gsap.to(coreContainer, {
            y: 0,
            duration: 0.4,
            delay: 0.1,
            ease: "power3.out"
        });

        gsap.to(coreBtn, {
            rotate: 0,
            duration: 0.4,
            ease: "power3.out"
        });

        coreContainer.classList.add('pulse');

        if (focusCore) {
            coreBtn.focus();
        }
    };

    // =========================================
    // RESPONSIVE RECALC
    // =========================================
    window.addEventListener('resize', () => {

        coreLift = getResponsiveLift();

        if (!open) {
            resetSatellites();
            return;
        }

        const center = getCoreCenter();
        const total = satellites.length;

        satellites.forEach((sat, i) => {

            const pos = getSatellitePosition(
                i,
                total,
                center.x,
                center.y
            );

            gsap.set(sat, {
                left: pos.x,
                top: pos.y
            });
        });
    });

    // =========================================
    // EVENT LISTENERS
    // =========================================
    coreBtn.addEventListener('click', () => {

        if (open) {
            window.closeOrbitalNav();
        } else {
            openMenu();
        }
    });

    document.addEventListener('click', (e) => {

        if (
            open &&
            !e.target.closest('.core-container') &&
            !e.target.closest('.satellite')
        ) {
            window.closeOrbitalNav();
        }
    });

    document.addEventListener('keydown', (e) => {

        if (e.key === 'Escape' && open) {

            window.closeOrbitalNav();

            e.preventDefault();
        }
    });

    // =========================================
    // KEYBOARD NAVIGATION
    // =========================================
    document.addEventListener('keydown', (e) => {

        if (!open) {
            return;
        }

        const current = document.activeElement;

        const idx = Array.prototype.indexOf.call(
            satellites,
            current
        );

        if (idx === -1) {
            return;
        }

        if (
            e.key === 'ArrowRight' ||
            e.key === 'ArrowDown'
        ) {

            e.preventDefault();

            satellites[
                (idx + 1) % satellites.length
            ].focus();

        } else if (
            e.key === 'ArrowLeft' ||
            e.key === 'ArrowUp'
        ) {

            e.preventDefault();

            satellites[
                (idx - 1 + satellites.length) %
                satellites.length
            ].focus();

        } else if (e.key === 'Home') {

            e.preventDefault();

            satellites[0].focus();

        } else if (e.key === 'End') {

            e.preventDefault();

            satellites[
                satellites.length - 1
            ].focus();
        }
    });

    // =========================================
    // SATELLITE CLICK
    // =========================================
    satellites.forEach((link) => {

        link.addEventListener('click', () => {
            window.closeOrbitalNav(false);
        });
    });

    // =========================================
    // HOVER ANIMATION
    // =========================================
    satellites.forEach((sat) => {

        sat.addEventListener('mouseenter', () => {

            if (!open) {
                return;
            }

            gsap.to(sat, {
                scale: 1.15,
                duration: 0.2,
                ease: "power1.out"
            });
        });

        sat.addEventListener('mouseleave', () => {

            if (!open) {
                return;
            }

            gsap.to(sat, {
                scale: 1,
                duration: 0.15,
                ease: "power1.out"
            });
        });
    });

})();