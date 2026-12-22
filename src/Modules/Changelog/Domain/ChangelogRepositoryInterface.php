<?php
declare(strict_types=1);
/**
 * CIG-POS - Interfaz del repositorio de Changelog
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
 * Puerto (Repository) para el dominio Changelog.
 *
 * Define el contrato que debe cumplir cualquier implementación
 * (PostgreSQL, MySQL, archivo, etc.).
 */
interface ChangelogRepositoryInterface
{
    /**
     * Registra una nueva entrada (inmutable).
     *
     * @param ChangelogEntry $entry Entrada.
     *
     * @return void
     */
    public function record(ChangelogEntry $entry): void;

    /**
     * Lista entradas por rango de versiones.
     *
     * @param string|null $fromVersion Versión inicial (inclusive).
     * @param string|null $toVersion   Versión final (inclusive).
     *
     * @return ChangelogEntry[]
     */
    public function listByRange(?string $fromVersion = null, ?string $toVersion = null): array;

    /**
     * Lista entradas por categoría.
     *
     * @param string $category Categoría.
     *
     * @return ChangelogEntry[]
     */
    public function listByCategory(string $category): array;

    /**
     * Lista todas las entradas.
     *
     * @return ChangelogEntry[]
     */
    public function listAll(): array;

    /**
     * Obtiene entradas de una versión específica.
     *
     * @param string $version Versión.
     *
     * @return ChangelogEntry[]
     */
    public function listByVersion(string $version): array;

    /**
     * Genera el changelog en formato Markdown.
     *
     * @return string
     */
    public function generateMarkdownChangelog(): string;
}
