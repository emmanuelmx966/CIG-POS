<?php
declare(strict_types=1);
/**
 * CIG-POS - Manejador de sesiones
 *
 * @category  Core
 * @package   CIG\Core
 * @author    Emmanuel Caballero De La Rosa
 * @copyright Copyright (c) 2026 Emmanuel Caballero De La Rosa
 * @license   LICENSE (Propietaria)
 * @version   0.1.0-dev.1
 * @since     0.1.0-dev.1
 */

namespace CIG\Core;

/**
 * Manejador seguro de sesiones PHP.
 */
class Session
{
    /** @var bool */
    private bool $started = false;

    /**
     * Inicia la sesión con configuración segura.
     *
     * @return void
     */
    public function start(): void
    {
        if ($this->started || session_status() === PHP_SESSION_ACTIVE) {
            $this->started = true;
            return;
        }
        $config = cig_config('app.session', []);
        session_set_cookie_params([
            'lifetime' => (int) ($config['lifetime'] ?? 7200),
            'path'     => $config['path'] ?? '/',
            'domain'   => $config['domain'] ?? '',
            'secure'   => (bool) ($config['secure'] ?? false),
            'httponly'  => (bool) ($config['httponly'] ?? true),
            'samesite'  => $config['samesite'] ?? 'Strict',
        ]);
        session_name('CIGPOSSESSID');
        session_start();
        $this->started = true;
    }

    /**
     * Obtiene un valor de sesión.
     *
     * @param string $key     Clave.
     * @param mixed  $default Default.
     *
     * @return mixed
     */
    public function get(string $key, mixed $default = null): mixed
    {
        $this->start();
        return $_SESSION[$key] ?? $default;
    }

    /**
     * Establece un valor en sesión.
     *
     * @param string $key   Clave.
     * @param mixed  $value Valor.
     *
     * @return void
     */
    public function set(string $key, mixed $value): void
    {
        $this->start();
        $_SESSION[$key] = $value;
    }

    /**
     * Elimina un valor de sesión.
     *
     * @param string $key Clave.
     *
     * @return void
     */
    public function remove(string $key): void
    {
        $this->start();
        unset($_SESSION[$key]);
    }

    /**
     * Regenera el ID de sesión (anti session fixation).
     *
     * @return void
     */
    public function regenerate(): void
    {
        $this->start();
        session_regenerate_id(true);
    }

    /**
     * Destruye la sesión.
     *
     * @return void
     */
    public function destroy(): void
    {
        $this->start();
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                $params['secure'],
                $params['httponly']
            );
        }
        session_destroy();
        $this->started = false;
    }
}
