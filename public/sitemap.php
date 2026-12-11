<?php
/**
 * Sitemap XML Dinámico - Estética Gloria
 * Cumple con el estándar oficial de sitemaps.org y Google Search Central
 */

// Evitar apertura de sesión para respetar cabeceras de caché pública XML
define('SKIP_SESSION', true);

// 1. Inclusión de Configuración (compatible con estructura MVC raíz o public_html)
$config_file = dirname(__DIR__) . '/config/config.php';
if (!file_exists($config_file)) {
    $config_file = __DIR__ . '/config/config.php';
}
require_once $config_file;

// 2. Cabeceras estrictas XML y Cache
header('Content-Type: application/xml; charset=utf-8');
header('Cache-Control: public, max-age=86400'); // Cache de 24 horas

// 3. Fecha dinámica en formato ISO 8601
$today = date('Y-m-d');

// 4. Limpieza de URL Base (sin slash sobrante al final si aplica)
$baseUrl = rtrim(BASE_URL, '/') . '/';

// 5. Configuración de la URL única indexable con sus imágenes para SEO local
$page = [
    'loc'        => $baseUrl,
    'lastmod'    => $today,
    'changefreq' => 'weekly',
    'priority'   => '1.0',
    'images'     => [
        [
            'loc'     => $baseUrl . 'images/1.jpeg',
            'title'   => 'Corte de cabello profesional en Estética Gloria',
            'caption' => 'Servicio de corte y estilismo personalizado'
        ],
        [
            'loc'     => $baseUrl . 'images/2.jpg',
            'title'   => 'Colorimetría y Balayage en Estética Gloria',
            'caption' => 'Tratamientos avanzados de tinte y color'
        ],
        [
            'loc'     => $baseUrl . 'images/3.jpg',
            'title'   => 'Peinados y tratamientos capilares',
            'caption' => 'Estilismo profesional para eventos'
        ]
    ]
];

// 6. Generación de XML
echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9"
        xmlns:image="http://www.google.com/schemas/sitemap-image/1.1">
    <url>
        <loc><?php echo htmlspecialchars($page['loc'], ENT_XML1, 'UTF-8'); ?></loc>
        <lastmod><?php echo $page['lastmod']; ?></lastmod>
        <changefreq><?php echo $page['changefreq']; ?></changefreq>
        <priority><?php echo $page['priority']; ?></priority>
        <?php foreach ($page['images'] as $img): ?>
        <image:image>
            <image:loc><?php echo htmlspecialchars($img['loc'], ENT_XML1, 'UTF-8'); ?></image:loc>
            <image:title><?php echo htmlspecialchars($img['title'], ENT_XML1, 'UTF-8'); ?></image:title>
            <image:caption><?php echo htmlspecialchars($img['caption'], ENT_XML1, 'UTF-8'); ?></image:caption>
        </image:image>
        <?php endforeach; ?>
    </url>
</urlset>