<?php
declare(strict_types=1);
/**
 * CIG-POS - Router HTTP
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
 * Router HTTP basado en patrones.
 */
class Router
{
    /** @var array<string, array<string, array{handler: callable, middlewares: array}>> */
    private array $routes = [];

    /**
     * Registra una ruta GET.
     *
     * @param string   $path    Ruta (ej. '/changelog').
     * @param callable $handler Manejador.
     *
     * @return void
     */
    public function get(string $path, callable $handler): void
    {
        $this->addRoute('GET', $path, $handler);
    }

    /**
     * Registra una ruta POST.
     *
     * @param string   $path    Ruta.
     * @param callable $handler Manejador.
     *
     * @return void
     */
    public function post(string $path, callable $handler): void
    {
        $this->addRoute('POST', $path, $handler);
    }

    /**
     * Registra una ruta para cualquier método.
     *
     * @param string   $path    Ruta.
     * @param callable $handler Manejador.
     *
     * @return void
     */
    public function any(string $path, callable $handler): void
    {
        foreach (['GET', 'POST', 'PUT', 'DELETE', 'PATCH'] as $method) {
            $this->addRoute($method, $path, $handler);
        }
    }

    /**
     * Añade una ruta interna.
     *
     * @param string   $method  Método HTTP.
     * @param string   $path    Ruta.
     * @param callable $handler Manejador.
     *
     * @return void
     */
    private function addRoute(string $method, string $path, callable $handler): void
    {
        $this->routes[$method][$path] = [
            'handler' => $handler,
        ];
    }

    /**
     * Despacha una petición.
     *
     * @param Request $request Petición.
     *
     * @return Response
     */
    public function dispatch(Request $request): Response
    {
        $method = $request->getMethod();
        $path = $request->getPath();

        // 1. Buscar ruta exacta
        if (isset($this->routes[$method][$path])) {
            return $this->callHandler($this->routes[$method][$path]['handler'], $request);
        }

        // 2. Buscar ruta con parámetros
        foreach ($this->routes[$method] ?? [] as $pattern => $route) {
            $regex = $this->patternToRegex($pattern);
            if (preg_match($regex, $path, $matches)) {
                $params = array_filter($matches, 'is_string', ARRAY_FILTER_USE_KEY);
                $request->setRouteParams($params);
                return $this->callHandler($route['handler'], $request);
            }
        }

        // 3. 404
        return new Response('Not Found', 404, ['Content-Type' => 'text/plain']);
    }

    /**
     * Convierte un patrón con {param} a regex.
     *
     * @param string $pattern Patrón.
     *
     * @return string
     */
    private function patternToRegex(string $pattern): string
    {
        $regex = preg_replace('/\{([a-zA-Z_]+)\}/', '(?P<$1>[^/]+)', $pattern);
        return '#^' . $regex . '$#';
    }

    /**
     * Ejecuta un handler.
     *
     * @param callable $handler Handler.
     * @param Request  $request Petición.
     *
     * @return Response
     */
    private function callHandler(callable $handler, Request $request): Response
    {
        $result = $handler($request);
        if ($result instanceof Response) {
            return $result;
        }
        if (is_string($result)) {
            return new Response($result);
        }
        if (is_array($result) || is_object($result)) {
            return new Response(
                json_encode($result, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE),
                200,
                ['Content-Type' => 'application/json; charset=utf-8']
            );
        }
        return new Response((string) $result);
    }
}
