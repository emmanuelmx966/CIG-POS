<?php
declare(strict_types=1);
/**
 * CIG-POS - Sanitizador de entrada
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

/**
 * Sanitiza datos de entrada del usuario.
 */
class InputSanitizer
{
    /**
     * Sanitiza una cadena.
     *
     * @param string $input Entrada.
     *
     * @return string
     */
    public function string(string $input): string
    {
        return trim($input);
    }

    /**
     * Sanitiza un entero.
     *
     * @param mixed $input Entrada.
     *
     * @return int
     */
    public function int(mixed $input): int
    {
        return (int) filter_var($input, FILTER_VALIDATE_INT) ?: 0;
    }

    /**
     * Sanitiza un float.
     *
     * @param mixed $input Entrada.
     *
     * @return float
     */
    public function float(mixed $input): float
    {
        return (float) filter_var($input, FILTER_VALIDATE_FLOAT) ?: 0.0;
    }

    /**
     * Sanitiza un email.
     *
     * @param string $input Entrada.
     *
     * @return string
     */
    public function email(string $input): string
    {
        $result = filter_var($input, FILTER_VALIDATE_EMAIL);
        return $result === false ? '' : $result;
    }

    /**
     * Sanitiza una URL.
     *
     * @param string $input Entrada.
     *
     * @return string
     */
    public function url(string $input): string
    {
        $result = filter_var($input, FILTER_VALIDATE_URL);
        return $result === false ? '' : $result;
    }

    /**
     * Elimina etiquetas HTML.
     *
     * @param string $input Entrada.
     *
     * @return string
     */
    public function stripTags(string $input): string
    {
        return strip_tags($input);
    }
}
