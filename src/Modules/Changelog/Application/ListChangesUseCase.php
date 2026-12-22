<?php
declare(strict_types=1);
/**
 * CIG-POS - Caso de uso: Listar cambios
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

/**
 * Caso de uso para listar cambios del sistema.
 */
class ListChangesUseCase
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
     * Lista todos los cambios.
     *
     * @return ChangelogEntry[]
     */
    public function all(): array
    {
        return $this->repository->listAll();
    }

    /**
     * Lista cambios de una versión.
     *
     * @param string $version Versión.
     *
     * @return ChangelogEntry[]
     */
    public function byVersion(string $version): array
    {
        return $this->repository->listByVersion($version);
    }

    /**
     * Lista cambios por categoría.
     *
     * @param string $category Categoría.
     *
     * @return ChangelogEntry[]
     */
    public function byCategory(string $category): array
    {
        return $this->repository->listByCategory($category);
    }

    /**
     * Genera el changelog en Markdown.
     *
     * @return string
     */
    public function asMarkdown(): string
    {
        return $this->repository->generateMarkdownChangelog();
    }
}
