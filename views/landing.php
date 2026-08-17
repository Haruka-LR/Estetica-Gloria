<?php
/**
 * Vista: Landing Page Principal - Estética Gloria
 * Ensambla de forma segura todos los componentes desde el servidor.
 */

// Incluir el encabezado de forma segura
require_once VIEWS_PATH . 'layout/header.php';
?>

<!-- Carga de la biblioteca Glass Component y Google Symbols -->
<script type="module" src="js/glass-element.js"></script>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" />

<main class="main-content">
    <!-- Watermark / Logo de Fondo Fijo -->
    <div class="background-watermark">
        <img src="images/Logo.png" alt="Estética Gloria Watermark">
    </div>

    <section id="inicio" class="hero-section">
        <div class="hero-split">

            <!-- 1. TARJETA IZQUIERDA CON EFECTO GLASS -->
            <glass-element
                class="left-card-glass"
                style="position: relative; z-index: 2; width: 100%; display: block;"
                radius="24"
                depth="10"
                blur="12"
                strength="80"
                background-color="rgba(255, 255, 255, 0.15)"
                contrast-observer
                chromatic-aberration="10">
                
                <aside class="left-card" style="padding: 2.5rem;">
                    <div class="hero-text-container">
                        <h1>El Éxito Depende De la Actualización y El Aprendizaje</h1>
                        <p>Descubre una experiencia única de estilismo, color y cuidado personal diseñada exclusivamente para ti.</p>
                        <a href="#contacto" class="btn-primary">Agendar una Cita</a>
                    </div>
                </aside>
            </glass-element>

            <!-- 2. CARRUSEL DERECHO CON EFECTO GLASS -->
            <glass-element
                margin-top="100px"
                class="right-carousel-glass"
                style="position: relative; z-index: 2; width: 100%; display: block;"
                radius="24"
                depth="10"
                blur="12"
                strength="80"
                background-color="rgba(255, 255, 255, 0.15)"
                contrast-observer
                chromatic-aberration="10">

                <div class="right-carousel" style="padding: 1.5rem;">
                    <div class="carousel" id="heroCarousel">
                        <button class="carousel-btn prev" aria-label="Anterior">‹</button>
                        <div class="carousel-track-container">
                            <ul class="carousel-track">
                                <li class="carousel-slide"><img src="images/3.jpg" alt="Inspiración 1" style="max-width: 80%; width: 460px; height: 460px; margin-left: auto; margin-right: auto;"></li>
                                <li class="carousel-slide"><img src="images/2.jpg" alt="Inspiración 2" style="max-width: 80%; width: 460px; height: 460px; margin-left: auto; margin-right: auto;"></li>
                                <li class="carousel-slide"><img src="images/1.jpeg" alt="Inspiración 3" style="max-width: 80%; width: 460px; height: 460px; margin-left: auto; margin-right: auto;"></li>
                                <li class="carousel-slide"><img src="images/6.jpg" alt="Inspiración 3" style="max-width: 80%; width: 460px; height: 460px; margin-left: auto; margin-right: auto;"></li>
                                <li class="carousel-slide"><img src="images/5.jpeg" alt="Inspiración 3" style="max-width: 80%; width: 460px; height: 460px; margin-left: auto; margin-right: auto;"></li>
                            </ul>
                        </div>
                        <button class="carousel-btn next" aria-label="Siguiente">›</button>
                        <div class="carousel-indicators"></div>
                    </div>
                </div>
            </glass-element>

        </div>
    </section>

    <section id="servicios" class="services-section">
        <div class="section-title">
            <h2>Nuestros Servicios</h2>
            <div class="title-line"></div>
        </div>
        
        <div class="services-grid">
            <div class="service-card">
                <div class="service-icon">✂️</div>
                <h3>Corte y Estilismo</h3>
                <p>Cortes modernos y personalizados que se adaptan a tus facciones y estilo de vida.</p>
            </div>
            
            <div class="service-card">
                <div class="service-icon">🎨</div>
                <h3>Estilizado y Color</h3>
                <p>Decoloración • Tintes • Extensiones • Permanentes • Semi-Hondulados  </p>
            </div>
            
            <div class="service-card">
                <div class="service-icon">💆‍♀️</div>
                <h3>Tratamientos Capilares</h3>
                <p>Hidratación y restauración para un cabello sano y brillante.</p>
            </div>
        </div>
    </section>

    <!-- 3. Sección de Galería / Portafolio Visual -->
    <section id="galeria" class="gallery-section">
        <div class="gallery-card-container">
            <div class="gallery-card-bg"></div>
            
            <div class="gallery-card-content">
                <div class="gallery-card-header">
                    <h2>Nuestro Trabajo</h2>
                    <div class="title-line"></div>
                    <h3>Tendencias e Inspiración</h3>
                    <p>Cada corte y color es una obra de arte diseñada para reflejar tu personalidad.</p>
                </div>
                
                <div class="gallery-grid">
                    <div class="gallery-item">
                        <img src="images/1.jpg" alt="Corte de cabello profesional" width="460" height="460" loading="lazy">
                    </div>
                    <div class="gallery-item">
                        <img src="images/2.jpeg" alt="Trabajo de colorometría" width="860" height="860" loading="lazy">
                    </div>
                    <div class="gallery-item">
                        <img src="images/3.jpg" alt="Peinado de noche elegante" width="460" height="460" loading="lazy">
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
                <p><strong>Estilista:</strong> Gloria Gonzalez</p>
                <p><strong>Dirección:</strong> Calle Tulipanes, MZ 48, LOTE 31</p>
                <p><strong>Teléfono:</strong> +52 5540115893</p>
                <p><strong>Horarios:</strong> Lunes a Sábado: 11:00 AM - 8:00 PM</p>
                <p><strong>Horarios:</strong> Domingo de 11:00 AM - 6:00 PM</p>
            </div>
            
            <div class="contact-form-container">
                <h3>Envíanos un mensaje</h3>
                <form id="contactForm" method="POST" class="secure-form">
                    <div class="form-group">
                        <label for="nombre">Nombre Completo</label>
                        <input type="text" id="nombre" name="nombre" required placeholder="Ej. María López">
                    </div>
                    <div class="form-group">
                        <label for="telefono">Número de Teléfono</label>
                        <input type="tel" id="telefono" name="telefono" required placeholder="Ej. 5512345678">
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

    <!-- Overlay para la animación a pantalla completa -->
    <div id="fullScreenLoader" class="loader-overlay">
        <div class="loader-content">
            <div class="spinner"></div>
            <p id="loaderText">Enviando mensaje...</p>
        </div>
    </div>
</main>

<script src="js/mensaje.js"></script>

<?php
// Incluir el pie de página de forma segura
require_once VIEWS_PATH . 'layout/footer.php';
?>