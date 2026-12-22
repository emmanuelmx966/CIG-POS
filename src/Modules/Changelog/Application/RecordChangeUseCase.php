<?php
declare(strict_types=1);
/**
 * CIG-POS - Caso de uso: Registrar cambio
 *
 * @category  Modules\Changelog\Application
 * @package   CIG\Modules\Changelog\Application
 * @author    Emmanuel Caballero De La Rosa
 * @copyright Copyright (c) 2026 Emmanuel Caballero De La Rosa
 * @license   LICENSE (Propietaria)
 * @version   0.1.0-dev.1
 * @since     0.1.0-dev.1
 */

namespace CIG\Modules\Changelog\Application;

use CIG\Modules\Changelog\Domain\ChangelogEntry;
use CIG\Modules\Changelog\Domain\ChangelogRepositoryInterface;
use CIG\Modules\Changelog\Domain\Version;

/**
 * Caso de uso para registrar un nuevo cambio en el sistema.
 */
class RecordChangeUseCase
{
    /** @var ChangelogRepositoryInterface */
    private ChangelogRepositoryInterface $repository;

    /**
     * Constructor.
     *
     * @param ChangelogRepositoryInterface $repository Repositorio.
     */
    public function __construct(ChangelogRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    /**
     * Ejecuta el caso de uso.
     *
     * @param string      $version     Versión.
     * @param string      $category    Categoría.
     * @param string      $description Descripción.
     * @param string      $author      Autor.
     * @param string|null $scope       Alcance.
     *
     * @return void
     */
    public function execute(
        string $version,
        string $category,
        string $description,
        string $author,
        ?string $scope = null
    ): void {
        $entry = new ChangelogEntry(
            id: null,
            version: new Version($version),
            releaseDate: new \DateTimeImmutable(),
            category: $category,
            description: $description,
            author: $author,
            scope: $scope
        );
        $this->repository->record($entry);
    }
}
