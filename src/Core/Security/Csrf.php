<?php
declare(strict_types=1);
/**
 * CIG-POS - Protección CSRF
 *
 * @category  Core\Security
 * @package   CIG\Core\Security
 * @author    Emmanuel Caballero De La Rosa
 * @copyright Copyright (c) 2026 Emmanuel Caballero De La Rosa
 * @license   LICENSE (Propietaria)
 * @version   0.1.0-dev.1
 * @since     0.1.0-dev.1
 */

namespace CIG\Core\Security;

use CIG\Core\Session;

/**
 * Generador y validador de tokens CSRF.
 */
class Csrf
{
    /** @var string */
    private const FIELD_NAME = '_csrf_token';

    /** @var Session */
    private Session $session;

    /** @var int */
    private int $lifetime;

    /**
     * Constructor.
     *
     * @param Session $session  Manejador de sesión.
     * @param int     $lifetime Tiempo de vida del token en segundos.
     */
    public function __construct(Session $session, int $lifetime = 3600)
    {
        $this->session = $session;
        $this->lifetime = $lifetime;
    }

    /**
     * Genera o recupera el token CSRF actual.
     *
     * @return string
     */
    public function token(): string
    {
        $stored = $this->session->get('csrf_token');
        $expires = $this->session->get('csrf_expires', 0);
        if ($stored && $expires > time()) {
            return $stored;
        }
        $token = bin2hex(random_bytes(32));
        $this->session->set('csrf_token', $token);
        $this->session->set('csrf_expires', time() + $this->lifetime);
        return $token;
    }

    /**
     * Genera el campo HTML oculto para formularios.
     *
     * @return string
     */
    public function field(): string
    {
        return sprintf(
            '<input type="hidden" name="%s" value="%s">',
            e(self::FIELD_NAME),
            e($this->token())
        );
    }

    /**
     * Valida el token recibido.
     *
     * @param string|null $token Token recibido.
     *
     * @return bool
     */
    public function validate(?string $token): bool
    {
        if ($token === null || $token === '') {
            return false;
        }
        $stored = $this->session->get('csrf_token');
        return is_string($stored) && hash_equals($stored, $token);
    }

    /**
     * Valida el token desde un array (ej. $_POST).
     *
     * @param array $data Datos.
     *
     * @return bool
     */
    public function validateFrom(array $data): bool
    {
        return $this->validate($data[self::FIELD_NAME] ?? null);
    }
}
