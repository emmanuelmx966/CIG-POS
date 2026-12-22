<?php
declare(strict_types=1);
/**
 * CIG-POS - Front Controller
 *
 * Punto de entrada único de la aplicación.
 *
 * @category  Public
 * @package   CIG\Public
 * @author    Emmanuel Caballero De La Rosa
 * @copyright Copyright (c) 2026 Emmanuel Caballero De La Rosa
 * @license   LICENSE (Propietaria)
 * @version   0.1.0-dev.1
 * @since     0.1.0-dev.1
 */

// 0. Servidor embebido de PHP (`php -S localhost:8000 -t public public/index.php`):
//    - Archivos estáticos existentes bajo public/ se sirven tal cual (return false).
//    - Los componentes web de los módulos (/src/Modules/**/components/*.js) se sirven
//      aquí con el MIME correcto, ya que el docroot es public/ y /src queda fuera.
if (php_sapi_name() === 'cli-server') {
    $devPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
    if ($devPath === '/index.php') {
        $devPath = '/';
    }
    // Rechazar intentos de traversal
    if (str_contains($devPath, '..')) {
        http_response_code(400);
        exit;
    }
    // Archivo estático dentro de public/
    if ($devPath !== '/' && is_file(__DIR__ . $devPath)) {
        return false;
    }
    // Módulos de frontend servidos desde src/ (solo extensiones seguras)
    if (str_starts_with($devPath, '/src/')) {
        $devFile = realpath(dirname(__DIR__) . $devPath);
        $srcRoot = realpath(dirname(__DIR__) . '/src');
        $ext = strtolower(pathinfo((string) $devFile, PATHINFO_EXTENSION));
        if ($devFile !== false && $srcRoot !== false && str_starts_with($devFile, $srcRoot)
            && in_array($ext, ['js', 'mjs', 'css', 'json'], true)) {
            $mime = match ($ext) {
                'js', 'mjs' => 'application/javascript; charset=utf-8',
                'css'      => 'text/css; charset=utf-8',
                default    => 'application/json; charset=utf-8',
            };
            header('Content-Type: ' . $mime);
            header('X-Content-Type-Options: nosniff');
            header('Cache-Control: no-cache');
            readfile($devFile);
            exit;
        }
        http_response_code(404);
        exit;
    }
}

// 1. Cargar autoloader de Composer
require_once __DIR__ . '/../vendor/autoload.php';

// 2. Cargar helpers globales
require_once __DIR__ . '/../src/Core/helpers.php';

// 3. Cargar variables de entorno
$envFile = dirname(__DIR__) . '/.env';
if (file_exists($envFile)) {
    $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        $line = trim($line);
        if ($line === '' || str_starts_with($line, '#')) {
            continue;
        }
        if (str_contains($line, '=')) {
            [$key, $value] = explode('=', $line, 2);
            $key = trim($key);
            $value = trim($value, " \t\n\r\"'");
            if (!array_key_exists($key, $_ENV)) {
                $_ENV[$key] = $value;
                putenv("$key=$value");
            }
        }
    }
}

// 4. Configurar zona horaria
date_default_timezone_set('America/Mexico_City');

// 5. Reporte de errores según entorno
if (cig_config('app.debug')) {
    error_reporting(E_ALL);
    ini_set('display_errors', '1');
} else {
    error_reporting(0);
    ini_set('display_errors', '0');
}

// 6. Cabeceras de seguridad (ISO 27001 / OWASP)
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');
header('X-XSS-Protection: 1; mode=block');
header('Referrer-Policy: strict-origin-when-cross-origin');
header("Permissions-Policy: camera=(), microphone=(), geolocation=()");
header("Content-Security-Policy: default-src 'self'; script-src 'self'; style-src 'self' 'unsafe-inline'; img-src 'self' data:; font-src 'self'; frame-ancestors 'none'; base-uri 'self'; form-action 'self'");

// 7. Iniciar aplicación
try {
    $app = new \CIG\Core\Application();
    $app->boot();
    $response = $app->handle(
        \CIG\Core\Request::createFromGlobals()
    );
    $response->send();
} catch (\Throwable $e) {
    http_response_code(500);
    if (cig_config('app.debug')) {
        echo '<h1>Error</h1>';
        echo '<pre>' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8') . '</pre>';
        echo '<pre>' . htmlspecialchars($e->getTraceAsString(), ENT_QUOTES, 'UTF-8') . '</pre>';
    } else {
        echo '<h1>Error interno del servidor</h1>';
        echo '<p>Por favor, contacte al administrador.</p>';
    }
    error_log('[CIG-POS] ' . $e->getMessage() . ' in ' . $e->getFile() . ':' . $e->getLine());
}
