<?php
declare(strict_types=1);
/**
 * CIG-POS - Interfaz de Dialecto SQL
 *
 * @category  Core\Database\Dialect
 * @package   CIG\Core\Database\Dialect
 * @author    Emmanuel Caballero De La Rosa
 * @copyright Copyright (c) 2026 Emmanuel Caballero De La Rosa
 * @license   LICENSE (Propietaria)
 * @version   0.1.0-dev.1
 * @since     0.1.0-dev.1
 */

namespace CIG\Core\Database\Dialect;

/**
 * Contrato para dialectos SQL específicos de cada motor.
 *
 * Permite que el Core sea agnóstico a la BD mientras cada
 * implementación adapta las particularidades del motor.
 */
interface DialectInterface
{
    /**
     * Nombre del dialecto.
     *
     * @return string
     */
    public function getName(): string;

    /**
     * Genera un UUID nativo (SQL).
     *
     * @return string Expresión SQL.
     */
    public function uuidExpression(): string;

    /**
     * Obtiene la fecha/hora actual (SQL).
     *
     * @return string Expresión SQL.
     */
    public function nowExpression(): string;

    /**
     * Escapa un identificador (tabla/columna).
     *
     * @param string $identifier Identificador.
     *
     * @return string
     */
    public function quoteIdentifier(string $identifier): string;

    /**
     * Limita resultados.
     *
     * @param int      $limit  Límite.
     * @param int|null $offset Desplazamiento.
     *
     * @return string Fragmento SQL.
     */
    public function limit(int $limit, ?int $offset = null): string;

    /**
     * Soporta JSONB nativo.
     *
     * @return bool
     */
    public function supportsJsonb(): bool;
}
