<?php
/**
 * Archivo de Configuración General - Estética Gloria
 * Regula las variables del entorno del servidor, rutas y seguridad.
 */

// 1. Detección de protocolo seguro (compatible con proxy inverso como Vercel/Cloudflare)
$isHttps = (
    (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ||
    (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https') ||
    ((int) ($_SERVER['SERVER_PORT'] ?? 80) === 443)
);

// 2. Configuración de Seguridad de la Sesión (omitida en endpoints estáticos/XML o CLI)
if (PHP_SAPI !== 'cli' && !defined('SKIP_SESSION') && session_status() === PHP_SESSION_NONE) {
    ini_set('session.cookie_httponly', '1');
    ini_set('session.use_only_cookies', '1');
    ini_set('session.cookie_samesite', 'Lax');

    if ($isHttps) {
        ini_set('session.cookie_secure', '1');
    }

    session_start();
}

// 3. Control de Errores según entorno (local vs producción)
$host = $_SERVER['HTTP_HOST'] ?? 'localhost';
$hostname = explode(':', $host)[0];
$isLocal = in_array($hostname, ['localhost', '127.0.0.1', '::1'], true) || getenv('APP_ENV') === 'local';

define('DEV_MODE', $isLocal);

if (DEV_MODE) {
    error_reporting(E_ALL);
    ini_set('display_errors', '1');
} else {
    error_reporting(0);
    ini_set('display_errors', '0');
}

// 4. Definición de Rutas Absolutas del Sistema
define('ROOT_PATH', dirname(__DIR__) . '/');
define('VIEWS_PATH', ROOT_PATH . 'views/');

// 5. URL Base del Proyecto (se adapta automáticamente a local, subcarpeta o producción)
$protocol = $isHttps ? 'https://' : 'http://';
$scriptName = $_SERVER['SCRIPT_NAME'] ?? '/';
$basePath = preg_replace('#/(public|api)/(index|sitemap)\.php$|/(index|sitemap)\.php$#', '', $scriptName);
$basePath = rtrim((string) $basePath, '/');

define('BASE_URL', $protocol . $host . ($basePath !== '' ? $basePath . '/' : '/'));

// 6. Configuración de la Base de Datos (reservada para futura integración)
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'estetica_gloria_db');
define('DB_CHARSET', 'utf8mb4');
