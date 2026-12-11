<?php
/**
 * Componente: Pie de Página Global - Estética Gloria
 */
$safeBaseUrl = htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8');
?>
    <footer class="site-footer">
        <div class="footer-container">
            <p>&copy; <?php echo date('Y'); ?> Estética Gloria. Todos los derechos reservados.</p>
            <div class="footer-actions">
                <a href="https://rjdevelopment.vercel.app/" target="_blank" rel="noopener noreferrer" class="btn-developer" title="Visita el portafolio del desarrollador">👨‍💻 Desarrollador</a>
            </div>
            <p class="footer-subtext">Diseño y desarrollo enfocado en la privacidad y seguridad del cliente.</p>
        </div>
    </footer>

    <!-- Carga de scripts usando rutas absolutas -->
    <script src="<?php echo $safeBaseUrl; ?>js/main.js" defer></script>
    <script src="<?php echo $safeBaseUrl; ?>js/mensaje.js" defer></script>

    <!-- Schema.org Structured Data -->
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "BeautySalon",
        "name": "Estética Gloria",
        "image": "<?php echo $safeBaseUrl; ?>images/Logo.png",
        "description": "Salón de Belleza. Servicios de corte, color y peinado profesionales.",
        "url": "<?php echo $safeBaseUrl; ?>",
        "telephone": "+525540115893",
        "address": {
            "@type": "PostalAddress",
            "streetAddress": "Calle Tulipanes, MZ 48, LOTE 31",
            "addressLocality": "Ciudad de México",
            "addressCountry": "MX"
        },
        "openingHoursSpecification": [
            {
                "@type": "OpeningHoursSpecification",
                "dayOfWeek": ["Monday", "Tuesday", "Wednesday", "Thursday", "Friday", "Saturday"],
                "opens": "11:00",
                "closes": "20:00"
            },
            {
                "@type": "OpeningHoursSpecification",
                "dayOfWeek": "Sunday",
                "opens": "11:00",
                "closes": "18:00"
            }
        ],
        "sameAs": ["https://wa.me/525540115893"]
    }
    </script>
</body>
</html>
