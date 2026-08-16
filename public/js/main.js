/**
 * Script Principal - Estética Gloria
 * Maneja navegación, header dinámico, menú móvil y carrusel.
 */

document.addEventListener('DOMContentLoaded', () => {

    /* ==========================================================================
       1. Header Dinámico y Menú Hamburguesa
       ========================================================================== */
    const header = document.querySelector('.site-header');
    const menuToggle = document.getElementById('menuToggle');
    const mainNav = document.getElementById('mainNav');
    const navLinks = document.querySelectorAll('.navigation a');

    // Función para alternar el estilo del header según el scroll
    const checkScroll = () => {
        if (header) {
            if (window.scrollY > 50) {
                header.classList.add('scrolled');
            } else {
                header.classList.remove('scrolled');
            }
        }
    };

    // Escuchar el evento de scroll y ejecutar de inicio por si la página ya está desglosada
    window.addEventListener('scroll', checkScroll);
    checkScroll();

    // Abrir / Cerrar Menú Hamburguesa en Móvil
    if (menuToggle && mainNav) {
        menuToggle.addEventListener('click', () => {
            mainNav.classList.toggle('active');
        });

        // Cerrar menú al hacer clic en cualquier enlace
        navLinks.forEach(link => {
            link.addEventListener('click', () => {
                mainNav.classList.remove('active');
            });
        });
    }


    /* ==========================================================================
       2. Carrusel Interactivo
       ========================================================================== */
    const track = document.querySelector('.carousel-track');

    if (track) {
        const slides = Array.from(track.children);
        const prevButton = document.querySelector('.carousel-btn.prev');
        const nextButton = document.querySelector('.carousel-btn.next');
        const indicatorsContainer = document.querySelector('.carousel-indicators');
        let currentIndex = 0;
        let autoplayInterval = null;

        // Crear indicadores si existe el contenedor
        if (indicatorsContainer) {
            slides.forEach((_, idx) => {
                const btn = document.createElement('button');
                if (idx === 0) btn.classList.add('active');
                btn.addEventListener('click', () => moveToSlide(idx));
                indicatorsContainer.appendChild(btn);
            });
        }

        const indicators = indicatorsContainer ? Array.from(indicatorsContainer.children) : [];

        function updateTrack() {
            if (!track.parentElement) return;
            const width = track.parentElement.getBoundingClientRect().width;
            track.style.transform = `translateX(-${currentIndex * width}px)`;
            
            if (indicators.length) {
                indicators.forEach((b, i) => b.classList.toggle('active', i === currentIndex));
            }
        }

        function moveToSlide(index) {
            currentIndex = (index + slides.length) % slides.length;
            updateTrack();
            resetAutoplay();
        }

        if (prevButton) prevButton.addEventListener('click', () => moveToSlide(currentIndex - 1));
        if (nextButton) nextButton.addEventListener('click', () => moveToSlide(currentIndex + 1));

        // Autoplay
        function startAutoplay() {
            autoplayInterval = setInterval(() => moveToSlide(currentIndex + 1), 4000);
        }

        function resetAutoplay() {
            if (autoplayInterval) clearInterval(autoplayInterval);
            startAutoplay();
        }

        // Reajustar tamaño al rotar teléfono o redimensionar ventana
        window.addEventListener('resize', updateTrack);

        // Touch Swipe para Móviles
        let startX = 0;
        track.parentElement.addEventListener('touchstart', e => {
            startX = e.touches[0].clientX;
        }, { passive: true });

        track.parentElement.addEventListener('touchend', e => {
            const endX = e.changedTouches[0].clientX;
            const diff = startX - endX;
            if (Math.abs(diff) > 40) {
                moveToSlide(currentIndex + (diff > 0 ? 1 : -1));
            }
        });

        // Inicializar carrusel
        updateTrack();
        startAutoplay();
    }
});