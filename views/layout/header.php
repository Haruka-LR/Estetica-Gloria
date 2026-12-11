<?php
/**
 * Componente: Encabezado Global - Estética Gloria
 * Carga de forma segura meta-datos, fuentes y navegación.
 */
$safeBaseUrl = htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Estética Gloria - Salón de Belleza. Corte, color, peinado y tratamientos capilares. ¡Agenda tu cita!">
    <meta name="keywords" content="salón de belleza, corte de cabello, colorimetría, peinado, estilismo, Gloria Gonzalez">
    <meta name="author" content="Estética Gloria">
    <meta name="theme-color" content="#ff2b2b">
    <meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1">
    <link rel="canonical" href="<?php echo $safeBaseUrl; ?>">
    <meta name="google-site-verification" content="6TeN-py8lYBBC2JbeN0uC7NpvfTM1QJjl33_aTLTvi4">
    <link rel="sitemap" type="application/xml" href="<?php echo $safeBaseUrl; ?>sitemap.xml">

    <!-- Open Graph para redes sociales -->
    <meta property="og:type" content="website">
    <meta property="og:title" content="Estética Gloria | Salón de Belleza">
    <meta property="og:description" content="Salón de Belleza. Servicios profesionales de corte, color y peinado.">
    <meta property="og:image" content="<?php echo $safeBaseUrl; ?>images/Logo.png">
    <meta property="og:url" content="<?php echo $safeBaseUrl; ?>">
    <meta property="og:locale" content="es_MX">

    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="Estética Gloria | Salón de Belleza">
    <meta name="twitter:description" content="Salón de Belleza. Corte, color y peinado profesionales.">
    <meta name="twitter:image" content="<?php echo $safeBaseUrl; ?>images/Logo.png">

    <!-- Ícono y favicon -->
    <link rel="icon" type="image/png" href="<?php echo $safeBaseUrl; ?>images/Logo.png">
    <link rel="apple-touch-icon" href="<?php echo $safeBaseUrl; ?>images/Logo.png">

    <title>Estética Gloria | Salón de Belleza</title>

    <link rel="stylesheet" href="<?php echo $safeBaseUrl; ?>css/styles.css" media="all">

    <!-- Preconexión a recursos externos -->
    <link rel="dns-prefetch" href="https://fonts.googleapis.com">
    <link rel="dns-prefetch" href="https://fonts.gstatic.com">
    <link rel="dns-prefetch" href="https://wa.me">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400..900;1,400..900&family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
</head>
<body>

    <header class="site-header">
        <div class="header-container">
            <div class="logo">
                <a href="<?php echo $safeBaseUrl; ?>">Estética Gloria</a>
            </div>

            <!-- Botón Hamburguesa para Móviles -->
            <button type="button" class="menu-toggle" id="menuToggle" aria-label="Abrir menú" aria-expanded="false" aria-controls="mainNav">
                <span></span>
                <span></span>
                <span></span>
            </button>

            <nav class="navigation" id="mainNav" aria-label="Navegación principal">
                <ul>
                    <li><a href="#inicio">Inicio</a></li>
                    <li><a href="#servicios">Servicios</a></li>
                    <li><a href="#galeria">Galería</a></li>
                    <li><a href="#contacto">Contacto</a></li>
                </ul>
            </nav>
        </div>
    </header>
