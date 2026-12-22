<?php
declare(strict_types=1);
/**
 * CIG-POS - Conexión PDO wrapper
 *
 * @category  Core\Database
 * @package   CIG\Core\Database
 * @author    Emmanuel Caballero De La Rosa
 * @copyright Copyright (c) 2026 Emmanuel Caballero De La Rosa
 * @license   LICENSE (Propietaria)
 * @version   0.1.0-dev.1
 * @since     0.1.0-dev.1
 */

namespace CIG\Core\Database;

use PDO;
use PDOStatement;

/**
 * Wrapper de PDO con métodos de conveniencia.
 */
class Connection
{
    /** @var PDO */
    private PDO $pdo;

    /** @var string */
    private string $driver;

    /**
     * Constructor.
     *
     * @param PDO    $pdo    Instancia PDO.
     * @param string $driver Driver (pgsql, mysql, sqlite).
     */
    public function __construct(PDO $pdo, string $driver)
    {
        $this->pdo = $pdo;
        $this->driver = $driver;
    }

    /**
     * Obtiene el PDO subyacente.
     *
     * @return PDO
     */
    public function getPdo(): PDO
    {
        return $this->pdo;
    }

    /**
     * Obtiene el driver.
     *
     * @return string
     */
    public function getDriver(): string
    {
        return $this->driver;
    }

    /**
     * Ejecuta una consulta con parámetros.
     *
     * @param string $sql    SQL.
     * @param array  $params Parámetros.
     *
     * @return PDOStatement
     */
    public function query(string $sql, array $params = []): PDOStatement
    {
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    }

    /**
     * Obtiene todos los registros.
     *
     * @param string $sql    SQL.
     * @param array  $params Parámetros.
     *
     * @return array
     */
    public function fetchAll(string $sql, array $params = []): array
    {
        return $this->query($sql, $params)->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Obtiene un registro.
     *
     * @param string $sql    SQL.
     * @param array  $params Parámetros.
     *
     * @return array|false
     */
    public function fetchOne(string $sql, array $params = []): array|false
    {
        return $this->query($sql, $params)->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Obtiene un único valor (primera columna de la primera fila).
     *
     * @param string $sql    SQL.
     * @param array  $params Parámetros.
     *
     * @return mixed
     */
    public function fetchColumn(string $sql, array $params = []): mixed
    {
        return $this->query($sql, $params)->fetchColumn();
    }

    /**
     * Ejecuta una sentencia (INSERT/UPDATE/DELETE).
     *
     * @param string $sql    SQL.
     * @param array  $params Parámetros.
     *
     * @return int Filas afectadas.
     */
    public function execute(string $sql, array $params = []): int
    {
        return $this->query($sql, $params)->rowCount();
    }

    /**
     * Inicia una transacción.
     *
     * @return bool
     */
    public function beginTransaction(): bool
    {
        return $this->pdo->beginTransaction();
    }

    /**
     * Confirma la transacción.
     *
     * @return bool
     */
    public function commit(): bool
    {
        return $this->pdo->commit();
    }

    /**
     * Revierte la transacción.
     *
     * @return bool
     */
    public function rollBack(): bool
    {
        return $this->pdo->rollBack();
    }

    /**
     * Ejecuta un callback dentro de una transacción.
     *
     * @param callable $callback Callback.
     *
     * @return mixed Resultado del callback.
     *
     * @throws \Throwable
     */
    public function transaction(callable $callback): mixed
    {
        $this->beginTransaction();
        try {
            $result = $callback($this);
            $this->commit();
            return $result;
        } catch (\Throwable $e) {
            $this->rollBack();
            throw $e;
        }
    }

    /**
     * Obtiene el último ID insertado.
     *
     * @return string
     */
    public function lastInsertId(): string
    {
        return $this->pdo->lastInsertId();
    }
}
