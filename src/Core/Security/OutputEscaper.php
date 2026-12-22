<?php
declare(strict_types=1);
/**
 * CIG-POS - Escape de salida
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
 * Escapa datos para salida segura (previene XSS).
 */
class OutputEscaper
{
    /**
     * Escapa para HTML.
     *
     * @param string|null $value Valor.
     *
     * @return string
     */
    public function html(?string $value): string
    {
        return htmlspecialchars($value ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }

    /**
     * Escapa para atributos HTML.
     *
     * @param string|null $value Valor.
     *
     * @return string
     */
    public function attribute(?string $value): string
    {
        return htmlspecialchars($value ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }

    /**
     * Escapa para JavaScript (dentro de comillas).
     *
     * @param string|null $value Valor.
     *
     * @return string
     */
    public function js(?string $value): string
    {
        return json_encode($value ?? '', JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP);
    }

    /**
     * Escapa para contexto URL.
     *
     * @param string|null $value Valor.
     *
     * @return string
     */
    public function url(?string $value): string
    {
        return rawurlencode($value ?? '');
    }
}
