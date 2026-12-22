<?php
declare(strict_types=1);
/**
 * CIG-POS - Dialecto PostgreSQL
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
 * Dialecto para PostgreSQL.
 */
class PostgresDialect implements DialectInterface
{
    /** @inheritDoc */
    public function getName(): string
    {
        return 'pgsql';
    }

    /** @inheritDoc */
    public function uuidExpression(): string
    {
        return 'gen_random_uuid()';
    }

    /** @inheritDoc */
    public function nowExpression(): string
    {
        return 'NOW()';
    }

    /** @inheritDoc */
    public function quoteIdentifier(string $identifier): string
    {
        return '"' . str_replace('"', '""', $identifier) . '"';
    }

    /** @inheritDoc */
    public function limit(int $limit, ?int $offset = null): string
    {
        $sql = " LIMIT $limit";
        if ($offset !== null) {
            $sql .= " OFFSET $offset";
        }
        return $sql;
    }

    /** @inheritDoc */
    public function supportsJsonb(): bool
    {
        return true;
    }
}
