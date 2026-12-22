<?php
declare(strict_types=1);
/**
 * CIG-POS - Entidad ChangelogEntry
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
 * Entidad que representa una entrada del changelog.
 */
final class ChangelogEntry
{
    /** @var string|null */
    private ?string $id;

    /** @var Version */
    private Version $version;

    /** @var \DateTimeImmutable */
    private \DateTimeImmutable $releaseDate;

    /** @var string */
    private string $category;

    /** @var string|null */
    private ?string $scope;

    /** @var string */
    private string $description;

    /** @var string */
    private string $author;

    /** @var \DateTimeImmutable */
    private \DateTimeImmutable $createdAt;

    /** @var array<string, string> Categorías válidas */
    public const CATEGORIES = [
        'added', 'changed', 'deprecated', 'removed', 'fixed', 'security'
    ];

    /**
     * Constructor.
     *
     * @param string|null          $id          ID (null si es nuevo).
     * @param Version              $version     Versión.
     * @param \DateTimeImmutable   $releaseDate Fecha de lanzamiento.
     * @param string               $category    Categoría.
     * @param string               $description Descripción.
     * @param string               $author      Autor.
     * @param string|null          $scope       Alcance.
     * @param \DateTimeImmutable|null $createdAt Fecha de creación.
     */
    public function __construct(
        ?string $id,
        Version $version,
        \DateTimeImmutable $releaseDate,
        string $category,
        string $description,
        string $author,
        ?string $scope = null,
        ?\DateTimeImmutable $createdAt = null
    ) {
        if (!in_array($category, self::CATEGORIES, true)) {
            throw new \InvalidArgumentException("Categoría inválida: $category");
        }
        if (trim($description) === '') {
            throw new \InvalidArgumentException('La descripción no puede estar vacía.');
        }
        $this->id = $id;
        $this->version = $version;
        $this->releaseDate = $releaseDate;
        $this->category = $category;
        $this->description = $description;
        $this->author = $author;
        $this->scope = $scope;
        $this->createdAt = $createdAt ?? new \DateTimeImmutable();
    }

    /** @return string|null */
    public function getId(): ?string { return $this->id; }

    /** @return Version */
    public function getVersion(): Version { return $this->version; }

    /** @return \DateTimeImmutable */
    public function getReleaseDate(): \DateTimeImmutable { return $this->releaseDate; }

    /** @return string */
    public function getCategory(): string { return $this->category; }

    /** @return string|null */
    public function getScope(): ?string { return $this->scope; }

    /** @return string */
    public function getDescription(): string { return $this->description; }

    /** @return string */
    public function getAuthor(): string { return $this->author; }

    /** @return \DateTimeImmutable */
    public function getCreatedAt(): \DateTimeImmutable { return $this->createdAt; }

    /**
     * Convierte a array.
     *
     * @return array
     */
    public function toArray(): array
    {
        return [
            'id'           => $this->id,
            'version'      => $this->version->getValue(),
            'release_date' => $this->releaseDate->format('Y-m-d'),
            'category'     => $this->category,
            'scope'        => $this->scope,
            'description'  => $this->description,
            'author'       => $this->author,
            'created_at'   => $this->createdAt->format('c'),
        ];
    }
}
