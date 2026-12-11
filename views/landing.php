<?php
/**
 * Vista: Landing Page Principal - Estética Gloria
 * Ensambla de forma segura todos los componentes desde el servidor.
 */

require_once VIEWS_PATH . 'layout/header.php';
$safeBaseUrl = htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8');
?>

<main class="main-content">
    <!-- Marca de Agua / Logo de Fondo Fijo -->
    <div class="background-watermark" aria-hidden="true">
        <img src="<?php echo $safeBaseUrl; ?>images/Logo.png" alt="">
    </div>

    <section id="inicio" class="hero-section">
        <div class="hero-split">
            <!-- Tarjeta de Presentación con Efecto Liquid Glass -->
            <aside class="left-card">
                <div class="hero-text-container">
                    <h1>El Éxito Depende De la Actualización y El Aprendizaje</h1>
                    <p>Descubre una experiencia única de estilismo, color y cuidado personal diseñada exclusivamente para ti.</p>
                    <a href="#contacto" class="btn-primary">Agendar una Cita</a>
                </div>
            </aside>

            <!-- Carrusel de Trabajos con Efecto Liquid Glass -->
            <div class="right-carousel">
                <div class="carousel" id="heroCarousel" aria-roledescription="carrusel" aria-label="Galería destacada">
                    <button type="button" class="carousel-btn prev" aria-label="Imagen anterior">&#8249;</button>
                    <div class="carousel-track-container">
                        <ul class="carousel-track">
                            <li class="carousel-slide"><img src="<?php echo $safeBaseUrl; ?>images/3.jpg" alt="Inspiración de corte de cabello - Estética Gloria" width="460" height="460" loading="eager"></li>
                            <li class="carousel-slide"><img src="<?php echo $safeBaseUrl; ?>images/2.jpg" alt="Trabajo de colorimetría profesional - Estética Gloria" width="460" height="460" loading="lazy"></li>
                            <li class="carousel-slide"><img src="<?php echo $safeBaseUrl; ?>images/1.jpeg" alt="Peinado elegante de noche - Estética Gloria" width="460" height="460" loading="lazy"></li>
                            <li class="carousel-slide"><img src="<?php echo $safeBaseUrl; ?>images/6.jpg" alt="Inspiración de estilismo - Estética Gloria" width="460" height="460" loading="lazy"></li>
                            <li class="carousel-slide"><img src="<?php echo $safeBaseUrl; ?>images/5.jpeg" alt="Tratamiento capilar profesional - Estética Gloria" width="460" height="460" loading="lazy"></li>
                        </ul>
                    </div>
                    <button type="button" class="carousel-btn next" aria-label="Imagen siguiente">&#8250;</button>
                    <div class="carousel-indicators" aria-label="Indicadores del carrusel"></div>
                </div>
            </div>
        </div>
    </section>

    <section id="servicios" class="services-section">
        <div class="section-title">
            <h2>Nuestros Servicios</h2>
            <div class="title-line"></div>
        </div>

        <div class="services-grid">
            <article class="service-card">
                <div class="service-icon" aria-hidden="true">✂️</div>
                <h3>Corte y Estilismo</h3>
                <p>Cortes modernos y personalizados que se adaptan a tus facciones y estilo de vida.</p>
            </article>

            <article class="service-card">
                <div class="service-icon" aria-hidden="true">🎨</div>
                <h3>Estilizado y Color</h3>
                <p>Decoloración • Tintes • Extensiones • Permanentes • Semi-Ondulados</p>
            </article>

            <article class="service-card">
                <div class="service-icon" aria-hidden="true">💆‍♀️</div>
                <h3>Tratamientos Capilares</h3>
                <p>Hidratación y restauración para un cabello sano y brillante.</p>
            </article>
        </div>
    </section>

    <section id="galeria" class="gallery-section">
        <div class="gallery-card-container">
            <div class="gallery-card-bg" aria-hidden="true"></div>

            <div class="gallery-card-content">
                <div class="gallery-card-header">
                    <h2>Nuestro Trabajo</h2>
                    <div class="title-line"></div>
                    <h3>Tendencias e Inspiración</h3>
                    <p>Cada corte y color es una obra de arte diseñada para reflejar tu personalidad.</p>
                </div>

                <div class="gallery-grid">
                    <div class="gallery-item">
                        <img src="<?php echo $safeBaseUrl; ?>images/1.jpg" alt="Corte de cabello profesional" width="460" height="460" loading="lazy">
                    </div>
                    <div class="gallery-item">
                        <img src="<?php echo $safeBaseUrl; ?>images/2.jpeg" alt="Trabajo de colorimetría" width="860" height="860" loading="lazy">
                    </div>
                    <div class="gallery-item">
                        <img src="<?php echo $safeBaseUrl; ?>images/3.jpg" alt="Peinado de noche elegante" width="460" height="460" loading="lazy">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="contacto" class="contact-section">
        <div class="section-title">
            <h2>Contacto y Ubicación</h2>
            <div class="title-line"></div>
        </div>

        <div class="contact-container">
            <div class="contact-info">
                <h3>¡Visítanos!</h3>
                <ul class="contact-details">
                    <li><strong>Estilista:</strong> Gloria Gonzalez</li>
                    <li><strong>Dirección:</strong> Calle Tulipanes, MZ 48, LOTE 31</li>
                    <li><strong>Teléfono:</strong> <a href="tel:+525540115893">+52 5540115893</a></li>
                    <li>
                        <strong>Horarios:</strong>
                        <span>Lunes a Sábado: 11:00 AM - 8:00 PM</span>
                        <span>Domingo: 11:00 AM - 6:00 PM</span>
                    </li>
                </ul>
            </div>

            <div class="contact-form-container">
                <h3>Envíanos un mensaje</h3>
                <form id="contactForm" class="secure-form">
                    <div class="form-group">
                        <label for="nombre">Nombre Completo</label>
                        <input type="text" id="nombre" name="nombre" required autocomplete="name" placeholder="Ej. María López">
                    </div>
                    <div class="form-group">
                        <label for="telefono">Número de Teléfono</label>
                        <input type="tel" id="telefono" name="telefono" required autocomplete="tel" inputmode="tel" placeholder="Ej. 5512345678">
                    </div>
                    <div class="form-group">
                        <label for="mensaje">¿En qué servicio estás interesada?</label>
                        <textarea id="mensaje" name="mensaje" rows="4" required placeholder="Escribe tu mensaje o dudas aquí..."></textarea>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn-submit">Enviar Solicitud</button>
                        <a href="tel:+525540115893" class="btn-call">📞 Llamar</a>
                    </div>
                </form>
            </div>
        </div>
    </section>

    <!-- Overlay para la animación de envío a pantalla completa -->
    <div id="fullScreenLoader" class="loader-overlay" role="status" aria-live="polite" aria-hidden="true">
        <div class="loader-content">
            <div class="spinner"></div>
            <p id="loaderText">Enviando mensaje...</p>
        </div>
    </div>
</main>

<?php
require_once VIEWS_PATH . 'layout/footer.php';
?>
