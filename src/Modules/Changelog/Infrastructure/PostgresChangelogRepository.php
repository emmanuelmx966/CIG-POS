<?php
declare(strict_types=1);
/**
 * CIG-POS - Repositorio PostgreSQL de Changelog
 *
 * @category  Modules\Changelog\Infrastructure
 * @package   CIG\Modules\Changelog\Infrastructure
 * @author    Emmanuel Caballero De La Rosa
 * @copyright Copyright (c) 2026 Emmanuel Caballero De La Rosa
 * @license   LICENSE (Propietaria)
 * @version   0.1.0-dev.1
 * @since     0.1.0-dev.1
 */

namespace CIG\Modules\Changelog\Infrastructure;

use CIG\Core\Database\Connection;
use CIG\Modules\Changelog\Domain\ChangelogEntry;
use CIG\Modules\Changelog\Domain\ChangelogRepositoryInterface;
use CIG\Modules\Changelog\Domain\Version;

/**
 * Implementación PostgreSQL del repositorio de Changelog.
 */
class PostgresChangelogRepository implements ChangelogRepositoryInterface
{
    /** @var Connection */
    private Connection $connection;

    /**
     * Constructor.
     *
     * @param Connection $connection Conexión.
     */
    public function __construct(Connection $connection)
    {
        $this->connection = $connection;
    }

    /** @inheritDoc */
    public function record(ChangelogEntry $entry): void
    {
        $sql = <<<SQL
            INSERT INTO system_changelog
                (version, release_date, category, scope, description, author, created_at)
            VALUES
                (:version, :release_date, :category, :scope, :description, :author, :created_at)
        SQL;

        $this->connection->execute($sql, [
            ':version'      => $entry->getVersion()->getValue(),
            ':release_date' => $entry->getReleaseDate()->format('Y-m-d'),
            ':category'     => $entry->getCategory(),
            ':scope'        => $entry->getScope(),
            ':description'  => $entry->getDescription(),
            ':author'       => $entry->getAuthor(),
            ':created_at'   => $entry->getCreatedAt()->format('Y-m-d H:i:s'),
        ]);
    }

    /** @inheritDoc */
    public function listByRange(?string $fromVersion = null, ?string $toVersion = null): array
    {
        $sql = 'SELECT * FROM system_changelog WHERE 1=1';
        $params = [];
        if ($fromVersion !== null) {
            $sql .= ' AND version >= :from';
            $params[':from'] = $fromVersion;
        }
        if ($toVersion !== null) {
            $sql .= ' AND version <= :to';
            $params[':to'] = $toVersion;
        }
        $sql .= ' ORDER BY release_date DESC, created_at DESC';
        return $this->hydrateAll($this->connection->fetchAll($sql, $params));
    }

    /** @inheritDoc */
    public function listByCategory(string $category): array
    {
        $sql = 'SELECT * FROM system_changelog WHERE category = :cat ORDER BY release_date DESC';
        return $this->hydrateAll($this->connection->fetchAll($sql, [':cat' => $category]));
    }

    /** @inheritDoc */
    public function listAll(): array
    {
        $sql = 'SELECT * FROM system_changelog ORDER BY release_date DESC, created_at DESC';
        return $this->hydrateAll($this->connection->fetchAll($sql));
    }

    /** @inheritDoc */
    public function listByVersion(string $version): array
    {
        $sql = 'SELECT * FROM system_changelog WHERE version = :ver ORDER BY category, created_at';
        return $this->hydrateAll($this->connection->fetchAll($sql, [':ver' => $version]));
    }

    /** @inheritDoc */
    public function generateMarkdownChangelog(): string
    {
        $entries = $this->listAll();
        $grouped = [];
        foreach ($entries as $entry) {
            $key = $entry->getVersion()->getValue() . '||' . $entry->getReleaseDate()->format('Y-m-d');
            $grouped[$key][] = $entry;
        }
        $md = "# Changelog\n\n";
        foreach ($grouped as $key => $items) {
            [$version, $date] = explode('||', $key);
            $md .= "## [$version] - $date\n\n";
            $byCategory = [];
            foreach ($items as $item) {
                $byCategory[$item->getCategory()][] = $item;
            }
            foreach (ChangelogEntry::CATEGORIES as $cat) {
                if (!isset($byCategory[$cat])) {
                    continue;
                }
                $md .= '### ' . ucfirst($cat) . "\n";
                foreach ($byCategory[$cat] as $item) {
                    $scope = $item->getScope() ? "({$item->getScope()}) " : '';
                    $md .= "- {$scope}{$item->getDescription()}\n";
                }
                $md .= "\n";
            }
        }
        return $md;
    }

    /**
     * Hidrata filas de BD a entidades.
     *
     * @param array $rows Filas.
     *
     * @return ChangelogEntry[]
     */
    private function hydrateAll(array $rows): array
    {
        return array_map(fn(array $row) => $this->hydrate($row), $rows);
    }

    /**
     * Hidrata una fila a entidad.
     *
     * @param array $row Fila.
     *
     * @return ChangelogEntry
     */
    private function hydrate(array $row): ChangelogEntry
    {
        return new ChangelogEntry(
            id: $row['id'],
            version: new Version($row['version']),
            releaseDate: new \DateTimeImmutable($row['release_date']),
            category: $row['category'],
            description: $row['description'],
            author: $row['author'],
            scope: $row['scope'] ?? null,
            createdAt: new \DateTimeImmutable($row['created_at'])
        );
    }
}
