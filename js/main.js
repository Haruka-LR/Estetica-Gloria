/**
 * Script Principal - Estética Gloria
 * Maneja navegación, header dinámico, menú móvil y carrusel responsivo.
 */

document.addEventListener('DOMContentLoaded', () => {
    /* ==========================================================================
       1. Header Dinámico y Menú Hamburguesa
       ========================================================================== */
    const header = document.querySelector('.site-header');
    const menuToggle = document.getElementById('menuToggle');
    const mainNav = document.getElementById('mainNav');
    const navLinks = document.querySelectorAll('.navigation a');

    const checkScroll = () => {
        if (!header) return;
        header.classList.toggle('scrolled', window.scrollY > 50);
    };

    window.addEventListener('scroll', checkScroll, { passive: true });
    checkScroll();

    const setMenuState = (isOpen) => {
        if (!menuToggle || !mainNav) return;
        mainNav.classList.toggle('active', isOpen);
        menuToggle.classList.toggle('active', isOpen);
        menuToggle.setAttribute('aria-expanded', String(isOpen));
        menuToggle.setAttribute('aria-label', isOpen ? 'Cerrar menú' : 'Abrir menú');
    };

    if (menuToggle && mainNav) {
        menuToggle.addEventListener('click', () => {
            const isOpen = !mainNav.classList.contains('active');
            setMenuState(isOpen);
        });

        navLinks.forEach((link) => {
            link.addEventListener('click', () => setMenuState(false));
        });

        document.addEventListener('click', (event) => {
            if (mainNav.classList.contains('active') && header && !header.contains(event.target)) {
                setMenuState(false);
            }
        });

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && mainNav.classList.contains('active')) {
                setMenuState(false);
                menuToggle.focus();
            }
        });
    }

    /* ==========================================================================
       2. Carrusel Interactivo
       ========================================================================== */
    const carousel = document.getElementById('heroCarousel');
    const track = carousel ? carousel.querySelector('.carousel-track') : null;

    if (carousel && track) {
        const slides = Array.from(track.children);
        const prevButton = carousel.querySelector('.carousel-btn.prev');
        const nextButton = carousel.querySelector('.carousel-btn.next');
        const indicatorsContainer = carousel.querySelector('.carousel-indicators');
        const trackContainer = carousel.querySelector('.carousel-track-container');

        if (slides.length === 0) return;

        let currentIndex = 0;
        let autoplayInterval = null;

        if (indicatorsContainer) {
            slides.forEach((_, idx) => {
                const btn = document.createElement('button');
                btn.type = 'button';
                btn.setAttribute('aria-label', `Ir a la imagen ${idx + 1}`);
                if (idx === 0) btn.classList.add('active');
                btn.addEventListener('click', () => moveToSlide(idx));
                indicatorsContainer.appendChild(btn);
            });
        }

        const indicators = indicatorsContainer ? Array.from(indicatorsContainer.children) : [];

        function updateTrack() {
            track.style.transform = `translateX(-${currentIndex * 100}%)`;

            indicators.forEach((btn, idx) => {
                const isActive = idx === currentIndex;
                btn.classList.toggle('active', isActive);
                btn.setAttribute('aria-current', isActive ? 'true' : 'false');
            });
        }

        function stopAutoplay() {
            if (autoplayInterval) {
                clearInterval(autoplayInterval);
                autoplayInterval = null;
            }
        }

        function startAutoplay() {
            stopAutoplay();
            if (slides.length > 1) {
                autoplayInterval = setInterval(() => moveToSlide(currentIndex + 1, false), 4000);
            }
        }

        function moveToSlide(index, resetTimer = true) {
            currentIndex = (index + slides.length) % slides.length;
            updateTrack();
            if (resetTimer) startAutoplay();
        }

        if (prevButton) prevButton.addEventListener('click', () => moveToSlide(currentIndex - 1));
        if (nextButton) nextButton.addEventListener('click', () => moveToSlide(currentIndex + 1));

        carousel.addEventListener('keydown', (event) => {
            if (event.key === 'ArrowLeft') moveToSlide(currentIndex - 1);
            if (event.key === 'ArrowRight') moveToSlide(currentIndex + 1);
        });

        carousel.addEventListener('mouseenter', stopAutoplay);
        carousel.addEventListener('mouseleave', startAutoplay);

        document.addEventListener('visibilitychange', () => {
            if (document.hidden) {
                stopAutoplay();
            } else {
                startAutoplay();
            }
        });

        if (trackContainer) {
            let startX = 0;
            let startY = 0;

            trackContainer.addEventListener('touchstart', (event) => {
                startX = event.touches[0].clientX;
                startY = event.touches[0].clientY;
                stopAutoplay();
            }, { passive: true });

            trackContainer.addEventListener('touchend', (event) => {
                const diffX = startX - event.changedTouches[0].clientX;
                const diffY = startY - event.changedTouches[0].clientY;

                // Solo cambiar slide si el gesto fue claramente horizontal
                if (Math.abs(diffX) > 40 && Math.abs(diffX) > Math.abs(diffY)) {
                    moveToSlide(currentIndex + (diffX > 0 ? 1 : -1));
                } else {
                    startAutoplay();
                }
            }, { passive: true });
        }

        updateTrack();
        startAutoplay();
    }
});
