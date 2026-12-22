<?php
declare(strict_types=1);
/**
 * CIG-POS - Fábrica de conexiones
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

/**
 * Crea conexiones PDO según la configuración.
 */
class ConnectionFactory
{
    /**
     * Crea una conexión según la configuración activa.
     *
     * @param string|null $connection Nombre de conexión (null = default).
     *
     * @return Connection
     */
    public function make(?string $connection = null): Connection
    {
        $config = require cig_base_path('config/database.php');
        $name = $connection ?? $config['default'];
        $params = $config['connections'][$name] ?? null;
        if ($params === null) {
            throw new \RuntimeException("Conexión '$name' no configurada.");
        }
        $dsn = $this->buildDsn($params);
        $pdo = new PDO(
            $dsn,
            $params['username'] ?? null,
            $params['password'] ?? null,
            [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
                PDO::ATTR_STRINGIFY_FETCHES  => false,
            ]
        );
        return new Connection($pdo, $params['driver']);
    }

    /**
     * Construye el DSN según el driver.
     *
     * @param array $params Parámetros.
     *
     * @return string
     */
    private function buildDsn(array $params): string
    {
        return match ($params['driver']) {
            'pgsql'  => sprintf(
                'pgsql:host=%s;port=%s;dbname=%s',
                $params['host'],
                $params['port'],
                $params['database']
            ),
            'mysql'  => sprintf(
                'mysql:host=%s;port=%s;dbname=%s;charset=%s',
                $params['host'],
                $params['port'],
                $params['database'],
                $params['charset'] ?? 'utf8mb4'
            ),
            'sqlite' => sprintf('sqlite:%s', $params['database']),
            default  => throw new \RuntimeException("Driver no soportado: {$params['driver']}"),
        };
    }
}
