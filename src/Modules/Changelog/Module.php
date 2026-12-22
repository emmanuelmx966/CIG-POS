<?php
declare(strict_types=1);
/**
 * CIG-POS - Módulo Changelog
 *
 * @category  Modules\Changelog
 * @package   CIG\Modules\Changelog
 * @author    Emmanuel Caballero De La Rosa
 * @copyright Copyright (c) 2026 Emmanuel Caballero De La Rosa
 * @license   LICENSE (Propietaria)
 * @version   0.1.0-dev.1
 * @since     0.1.0-dev.1
 */

namespace CIG\Modules\Changelog;

use CIG\Core\Container;
use CIG\Core\Router;
use CIG\Modules\Changelog\Domain\ChangelogRepositoryInterface;
use CIG\Modules\Changelog\Infrastructure\PostgresChangelogRepository;
use CIG\Modules\Changelog\Infrastructure\ChangelogController;

/**
 * Módulo Changelog - Registro inmutable de cambios del sistema.
 */
class Module
{
    /** @var Container */
    private Container $container;

    /**
     * Constructor.
     *
     * @param Container $container Contenedor IoC.
     */
    public function __construct(Container $container)
    {
        $this->container = $container;
    }

    /**
     * Arranca el módulo: registra dependencias.
     *
     * @return void
     */
    public function boot(): void
    {
        $this->container->singleton(
            ChangelogRepositoryInterface::class,
            fn() => new PostgresChangelogRepository(
                $this->container->get(\CIG\Core\Database\Connection::class)
            )
        );
        $this->container->singleton(
            ChangelogController::class,
            fn() => new ChangelogController(
                $this->container->get(ChangelogRepositoryInterface::class)
            )
        );
    }

    /**
     * Registra las rutas del módulo.
     *
     * @param Router $router Router.
     *
     * @return void
     */
    public function registerRoutes(Router $router): void
    {
        $controller = $this->container->get(ChangelogController::class);

        // API JSON
        $router->get('/api/changelog', [$controller, 'index']);
        $router->get('/api/changelog/{version}', [$controller, 'show']);

        // Vista HTML
        $router->get('/changelog', [$controller, 'view']);
    }
}
