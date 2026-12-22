<?php
declare(strict_types=1);
/**
 * CIG-POS - Funciones helper globales
 *
 * @category  Core
 * @package   CIG\Core
 * @author    Emmanuel Caballero De La Rosa
 * @copyright Copyright (c) 2026 Emmanuel Caballero De La Rosa
 * @license   LICENSE (Propietaria)
 * @version   0.1.0-dev.1
 * @since     0.1.0-dev.1
 */

if (!function_exists('env')) {
    /**
     * Obtiene una variable de entorno.
     *
     * @param string $key     Clave.
     * @param mixed  $default Valor por defecto.
     *
     * @return mixed
     */
    function env(string $key, mixed $default = null): mixed
    {
        $value = $_ENV[$key] ?? getenv($key);
        if ($value === false || $value === null) {
            return $default;
        }
        // Convertir valores booleanos y nulos
        return match (strtolower((string) $value)) {
            'true', '(true)'   => true,
            'false', '(false)' => false,
            'null', '(null)'   => null,
            'empty', '(empty)' => '',
            default            => $value,
        };
    }
}

if (!function_exists('cig_config')) {
    /**
     * Obtiene un valor de configuración usando notación con puntos.
     *
     * @param string $key     Clave (ej. 'app.debug').
     * @param mixed  $default Valor por defecto.
     *
     * @return mixed
     */
    function cig_config(string $key, mixed $default = null): mixed
    {
        static $cache = [];
        $parts = explode('.', $key, 2);
        if (count($parts) !== 2) {
            return $default;
        }
        [$file, $path] = $parts;
        if (!isset($cache[$file])) {
            $configFile = dirname(__DIR__, 2) . "/config/{$file}.php";
            $cache[$file] = file_exists($configFile) ? require $configFile : [];
        }
        $value = $cache[$file];
        foreach (explode('.', $path) as $segment) {
            if (!is_array($value) || !array_key_exists($segment, $value)) {
                return $default;
            }
            $value = $value[$segment];
        }
        return $value;
    }
}

if (!function_exists('e')) {
    /**
     * Escapa una cadena para salida HTML segura (previene XSS).
     *
     * @param string|null $value Valor a escapar.
     *
     * @return string
     */
    function e(?string $value): string
    {
        return htmlspecialchars($value ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}

if (!function_exists('cig_version')) {
    /**
     * Obtiene la versión actual del sistema.
     *
     * @return string
     */
    function cig_version(): string
    {
        static $version = null;
        if ($version === null) {
            $file = dirname(__DIR__, 2) . '/VERSION';
            $version = file_exists($file) ? trim((string) file_get_contents($file)) : 'unknown';
        }
        return $version;
    }
}

if (!function_exists('cig_base_path')) {
    /**
     * Obtiene la ruta base del proyecto.
     *
     * @param string $path Ruta relativa opcional.
     *
     * @return string
     */
    function cig_base_path(string $path = ''): string
    {
        return dirname(__DIR__, 2) . ($path ? DIRECTORY_SEPARATOR . ltrim($path, '/\\') : '');
    }
}
