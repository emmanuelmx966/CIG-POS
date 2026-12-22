<?php
declare(strict_types=1);
/**
 * CIG-POS - Objeto Request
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

/**
 * Representa una petición HTTP.
 */
class Request
{
    /** @var string */
    private string $method;

    /** @var string */
    private string $path;

    /** @var array<string, mixed> */
    private array $query;

    /** @var array<string, mixed> */
    private array $post;

    /** @var array<string, string> */
    private array $headers;

    /** @var array<string, string> */
    private array $routeParams = [];

    /**
     * Constructor.
     *
     * @param string $method  Método HTTP.
     * @param string $path    Ruta.
     * @param array  $query   Parámetros GET.
     * @param array  $post    Parámetros POST.
     * @param array  $headers Cabeceras.
     */
    public function __construct(
        string $method,
        string $path,
        array $query = [],
        array $post = [],
        array $headers = []
    ) {
        $this->method = strtoupper($method);
        $this->path = $path;
        $this->query = $query;
        $this->post = $post;
        $this->headers = $headers;
    }

    /**
     * Crea un Request desde las variables globales de PHP.
     *
     * @return self
     */
    public static function createFromGlobals(): self
    {
        $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
        $uri = $_SERVER['REQUEST_URI'] ?? '/';
        $path = parse_url($uri, PHP_URL_PATH) ?: '/';
        $headers = [];
        foreach ($_SERVER as $key => $value) {
            if (str_starts_with($key, 'HTTP_')) {
                $name = str_replace('_', '-', substr($key, 5));
                $headers[$name] = (string) $value;
            }
        }
        return new self($method, $path, $_GET, $_POST, $headers);
    }

    /** @return string */
    public function getMethod(): string { return $this->method; }

    /** @return string */
    public function getPath(): string { return $this->path; }

    /**
     * Obtiene un parámetro GET.
     *
     * @param string $key     Clave.
     * @param mixed  $default Default.
     *
     * @return mixed
     */
    public function query(string $key, mixed $default = null): mixed
    {
        return $this->query[$key] ?? $default;
    }

    /**
     * Obtiene un parámetro POST.
     *
     * @param string $key     Clave.
     * @param mixed  $default Default.
     *
     * @return mixed
     */
    public function post(string $key, mixed $default = null): mixed
    {
        return $this->post[$key] ?? $default;
    }

    /**
     * Obtiene un parámetro de ruta.
     *
     * @param string $key     Clave.
     * @param mixed  $default Default.
     *
     * @return mixed
     */
    public function route(string $key, mixed $default = null): mixed
    {
        return $this->routeParams[$key] ?? $default;
    }

    /**
     * Establece los parámetros de ruta (usado por el Router).
     *
     * @param array $params Parámetros.
     *
     * @return void
     */
    public function setRouteParams(array $params): void
    {
        $this->routeParams = $params;
    }

    /**
     * Obtiene una cabecera.
     *
     * @param string $name Nombre.
     *
     * @return string|null
     */
    public function header(string $name): ?string
    {
        return $this->headers[strtoupper($name)] ?? null;
    }

    /** @return bool */
    public function isPost(): bool { return $this->method === 'POST'; }

    /** @return bool */
    public function isGet(): bool { return $this->method === 'GET'; }
}
