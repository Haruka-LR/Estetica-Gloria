<?php
/**
 * Punto de Entrada Único - Front Controller
 * Todo el tráfico del cliente pasa estrictamente por aquí.
 */

// Cargar configuración global (compatible con estructura MVC raíz y despliegue en public_html)
$configFile = dirname(__DIR__) . '/config/config.php';
if (!file_exists($configFile)) {
    $configFile = __DIR__ . '/config/config.php';
}

if (!file_exists($configFile)) {
    http_response_code(500);
    echo 'Error Interno del Servidor: Archivo de configuración no encontrado.';
    exit;
}

require_once $configFile;

if (file_exists(VIEWS_PATH . 'landing.php')) {
    require_once VIEWS_PATH . 'landing.php';
} else {
    http_response_code(500);
    echo 'Error Interno del Servidor: Estructura base comprometida.';
    exit;
}
