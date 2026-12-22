<?php
declare(strict_types=1);
/**
 * CIG-POS - Clase Application (orquestador principal)
 *
 * @category  Core
 * @package   CIG\Core
 * @author    Emmanuel Caballero De La Rosa
 * @copyright Copyright (c) 2026 Emmanuel Caballero De La Rosa
 * @license   LICENSE (Propietaria)
 * @version   0.1.0-dev.1
 * @since     0.1.0-dev.1
 */

namespace CIG\Core;

use CIG\Core\Database\ConnectionFactory;
use CIG\Core\Security\Csrf;
use CIG\Core\Security\InputSanitizer;
use CIG\Core\Security\OutputEscaper;

/**
 * Clase Application - Orquestador principal del sistema.
 *
 * Inicializa el contenedor, carga módulos y despacha requests.
 */
class Application
{
    /** @var Container */
    private Container $container;

    /** @var Router */
    private Router $router;

    /** @var EventBus */
    private EventBus $eventBus;

    /** @var array<string, object> Módulos cargados */
    private array $modules = [];

    /** @var bool */
    private bool $booted = false;

    /**
     * Constructor.
     */
    public function __construct()
    {
        $this->container = new Container();
        $this->router = new Router();
        $this->eventBus = new EventBus();
    }

    /**
     * Arranca la aplicación: registra dependencias y carga módulos.
     *
     * @return void
     */
    public function boot(): void
    {
        if ($this->booted) {
            return;
        }

        // 1. Registrar dependencias core
        $this->registerCoreBindings();

        // 2. Registrar rutas del núcleo (shell y API de versión)
        $this->registerCoreRoutes();

        // 3. Cargar módulos
        $this->loadModules();

        // 4. Registrar rutas de módulos
        foreach ($this->modules as $module) {
            if (method_exists($module, 'registerRoutes')) {
                $module->registerRoutes($this->router);
            }
        }

        $this->booted = true;
    }

    /**
     * Registra las dependencias core en el contenedor.
     *
     * @return void
     */
    private function registerCoreBindings(): void
    {
        $this->container->singleton(self::class, fn() => $this);
        $this->container->singleton(Container::class, fn() => $this->container);
        $this->container->singleton(Router::class, fn() => $this->router);
        $this->container->singleton(EventBus::class, fn() => $this->eventBus);
        $this->container->singleton(Session::class, fn() => new Session());
        $this->container->singleton(Csrf::class, fn() => new Csrf(
            $this->container->get(Session::class),
            (int) cig_config('app.csrf.token_lifetime', 3600)
        ));
        $this->container->singleton(InputSanitizer::class, fn() => new InputSanitizer());
        $this->container->singleton(OutputEscaper::class, fn() => new OutputEscaper());
        $this->container->singleton(ConnectionFactory::class, fn() => new ConnectionFactory());

        // Conexión de BD por defecto (lazy)
        $this->container->singleton(
            \CIG\Core\Database\Connection::class,
            fn() => $this->container->get(ConnectionFactory::class)->make()
        );
    }

    /**
     * Registra las rutas del núcleo del sistema.
     *
     * - GET /            : shell HTML de la aplicación (la SPA renderiza la vista).
     * - GET /api/version : versión actual del sistema en JSON.
     *
     * @return void
     */
    private function registerCoreRoutes(): void
    {
        // Shell de la aplicación
        $this->router->get('/', function (Request $request): Response {
            ob_start();
            include __DIR__ . '/Presentation/app-shell.php';
            return Response::html((string) ob_get_clean());
        });

        // API: versión del sistema
        $this->router->get('/api/version', function (Request $request): Response {
            return Response::json([
                'name'    => (string) cig_config('app.name', 'CIG-POS'),
                'version' => cig_version(),
                'env'     => (string) cig_config('app.env', 'development'),
            ]);
        });
    }

    /**
     * Carga los módulos registrados en config/modules.php.
     *
     * @return void
     */
    private function loadModules(): void
    {
        $modulesConfig = require cig_base_path('config/modules.php');
        foreach ($modulesConfig as $name => $config) {
            if (empty($config['enabled'])) {
                continue;
            }
            $moduleClass = $config['namespace'] . '\\Module';
            if (!class_exists($moduleClass)) {
                throw new \RuntimeException("Módulo '$name': clase $moduleClass no encontrada.");
            }
            $module = new $moduleClass($this->container);
            if (method_exists($module, 'boot')) {
                $module->boot();
            }
            $this->modules[$name] = $module;
        }
    }

    /**
     * Maneja una petición HTTP.
     *
     * @param Request $request Petición de entrada.
     *
     * @return Response
     */
    public function handle(Request $request): Response
    {
        return $this->router->dispatch($request);
    }

    /**
     * Obtiene el contenedor.
     *
     * @return Container
     */
    public function getContainer(): Container
    {
        return $this->container;
    }

    /**
     * Obtiene un módulo cargado.
     *
     * @param string $name Nombre del módulo.
     *
     * @return object|null
     */
    public function getModule(string $name): ?object
    {
        return $this->modules[$name] ?? null;
    }
}
