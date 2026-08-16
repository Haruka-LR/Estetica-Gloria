<?php
/**
 * Punto de Entrada Único - Front Controller
 * Todo el tráfico del cliente pasa estrictamente por aquí.
 */

// Requerir el archivo de configuración global del servidor
require_once dirname(__DIR__) . '/config/config.php';

// Aquí podríamos meter un enrutador en el futuro. 
// De momento, mandamos a llamar de forma segura la vista de la landing page protegida.
if (file_exists(VIEWS_PATH . 'landing.php')) {
    require_once VIEWS_PATH . 'landing.php';
} else {
    // Respuesta segura en caso de fallo
    http_response_code(500);
    echo "Error Interno del Servidor: Estructura base comprometida.";
    exit;
}   