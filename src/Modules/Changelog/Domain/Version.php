<?php
declare(strict_types=1);
/**
 * CIG-POS - Value Object Version
 *
 * @category  Modules\Changelog\Domain
 * @package   CIG\Modules\Changelog\Domain
 * @author    Emmanuel Caballero De La Rosa
 * @copyright Copyright (c) 2026 Emmanuel Caballero De La Rosa
 * @license   LICENSE (Propietaria)
 * @version   0.1.0-dev.1
 * @since     0.1.0-dev.1
 */

namespace CIG\Modules\Changelog\Domain;

/**
 * Value Object que representa una versión SemVer.
 */
final class Version
{
    /** @var string */
    private string $value;

    /**
     * Constructor.
     *
     * @param string $value Versión (ej. '0.1.0-dev.1').
     *
     * @throws \InvalidArgumentException Si el formato es inválido.
     */
    public function __construct(string $value)
    {
        $pattern = '/^\d+\.\d+\.\d+(-[a-z]+\.\d+)?(\+[a-z0-9\.]+)?$/i';
        if (!preg_match($pattern, $value)) {
            throw new \InvalidArgumentException("Versión inválida: $value");
        }
        $this->value = $value;
    }

    /** @return string */
    public function getValue(): string
    {
        return $this->value;
    }

    /** @return string */
    public function __toString(): string
    {
        return $this->value;
    }

    /**
     * Compara con otra versión.
     *
     * @param Version $other Otra versión.
     *
     * @return bool
     */
    public function equals(Version $other): bool
    {
        return $this->value === $other->value;
    }
}
