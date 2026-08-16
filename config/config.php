<?php
/**
 * Archivo de Configuración General - Estética Gloria
 * Regula las variables del entorno del servidor y seguridad.
 */

// 1. Configuración de Seguridad de la Sesión (Solo Servidor)
if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.cookie_httponly', 1); // Impide que JavaScript acceda a las cookies de sesión
    ini_set('session.use_only_cookies', 1); // Fuerza a que la sesión use solo cookies y no URLs
    
    // Si tienes SSL activo en Hostinger, descomenta la siguiente línea:
    // ini_set('session.cookie_secure', 1); 
    
    session_start();
}

// 2. Control de Errores (Cambiar a false cuando se suba a Hostinger)
define('DEV_MODE', true);

if (DEV_MODE) {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(0);
    ini_set('display_errors', 0);
}

// 3. Definición de Rutas Absolutas del Sistema
define('ROOT_PATH', dirname(__DIR__) . '/');
define('VIEWS_PATH', ROOT_PATH . 'views/');
define('APP_PATH', ROOT_PATH . 'app/');

// 4. URL Base del Proyecto (Se adapta automáticamente local o remoto)
$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' || $_SERVER['SERVER_PORT'] == 443) ? "https://" : "http://";
$scriptName = isset($_SERVER['SCRIPT_NAME']) ? $_SERVER['SCRIPT_NAME'] : '/';
$basePath = str_replace('/public/index.php', '', $scriptName);
$basePath = str_replace('/index.php', '', $basePath);
$basePath = rtrim($basePath, '/');
if ($basePath === '') {
    $basePath = '/';
}
define('BASE_URL', $protocol . $_SERVER['HTTP_HOST'] . $basePath . '/');

// 5. Configuración de la Base de Datos (Para el futuro en Hostinger)
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'estetica_gloria_db');
define('DB_CHARSET', 'utf8mb4');