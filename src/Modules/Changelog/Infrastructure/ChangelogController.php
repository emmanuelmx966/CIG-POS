<?php
declare(strict_types=1);
/**
 * CIG-POS - Controlador HTTP de Changelog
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

use CIG\Core\Request;
use CIG\Core\Response;
use CIG\Modules\Changelog\Application\ListChangesUseCase;
use CIG\Modules\Changelog\Domain\ChangelogRepositoryInterface;

/**
 * Controlador HTTP del módulo Changelog.
 */
class ChangelogController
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
     * GET /api/changelog - Lista todas las entradas (JSON).
     *
     * @param Request $request Petición.
     *
     * @return Response
     */
    public function index(Request $request): Response
    {
        $useCase = new ListChangesUseCase($this->repository);
        $entries = $useCase->all();
        $data = array_map(fn($e) => $e->toArray(), $entries);
        return Response::json(['data' => $data, 'total' => count($data)]);
    }

    /**
     * GET /api/changelog/{version} - Detalle de versión (JSON).
     *
     * @param Request $request Petición.
     *
     * @return Response
     */
    public function show(Request $request): Response
    {
        $version = $request->route('version');
        if (!$version) {
            return Response::json(['error' => 'Versión requerida'], 400);
        }
        $useCase = new ListChangesUseCase($this->repository);
        $entries = $useCase->byVersion($version);
        if (empty($entries)) {
            return Response::json(['error' => 'Versión no encontrada'], 404);
        }
        $data = array_map(fn($e) => $e->toArray(), $entries);
        return Response::json(['version' => $version, 'data' => $data]);
    }

    /**
     * GET /changelog - Vista HTML.
     *
     * @param Request $request Petición.
     *
     * @return Response
     */
    public function view(Request $request): Response
    {
        $viewFile = dirname(__DIR__) . '/Presentation/views/index.php';
        ob_start();
        include $viewFile;
        $html = ob_get_clean();
        return Response::html($html);
    }
}
