<?php
declare(strict_types=1);
/**
 * CIG-POS - Configuración general de la aplicación
 *
 * @category  Config
 * @package   CIG\Config
 * @author    Emmanuel Caballero De La Rosa
 * @copyright Copyright (c) 2026 Emmanuel Caballero De La Rosa
 * @license   LICENSE (Propietaria)
 * @version   0.1.0-dev.1
 * @since     0.1.0-dev.1
 */

return [
    'name'           => env('APP_NAME', 'CIG-POS'),
    'env'            => env('APP_ENV', 'development'),
    'debug'          => (bool) env('APP_DEBUG', false),
    'url'            => env('APP_URL', 'http://localhost:8000'),
    'version'        => env('APP_VERSION', '0.1.0-dev.1'),
    'secret'         => env('APP_SECRET', 'CHANGE_ME'),
    'timezone'       => 'America/Mexico_City',
    'locale'         => env('DEFAULT_LOCALE', 'es'),
    'fallback_locale' => 'en',
    'supported_locales' => explode(',', env('SUPPORTED_LOCALES', 'es,en')),
    'theme'          => env('DEFAULT_THEME', 'light'),
    'session'        => [
        'lifetime' => (int) env('SESSION_LIFETIME', 7200),
        'path'     => '/',
        'domain'   => '',
        'secure'   => false,
        'httponly'  => true,
        'samesite'  => 'Strict',
    ],
    'csrf' => [
        'token_lifetime' => (int) env('CSRF_TOKEN_LIFETIME', 3600),
    ],
    'log' => [
        'level' => env('LOG_LEVEL', 'debug'),
        'path'  => env('LOG_PATH', __DIR__ . '/../logs/app.log'),
    ],
];
