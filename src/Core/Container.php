<?php
declare(strict_types=1);
/**
 * CIG-POS - Contenedor de Inyección de Dependencias (DIC)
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

use Closure;

/**
 * Contenedor IoC mínimo.
 *
 * Soporta bindings simples, singletons y resolución automática por reflexión.
 */
class Container
{
    /** @var array<string, Closure> */
    private array $bindings = [];

    /** @var array<string, object> */
    private array $instances = [];

    /**
     * Registra un binding.
     *
     * @param string  $abstract Identificador.
     * @param Closure $factory  Factoría.
     *
     * @return void
     */
    public function bind(string $abstract, Closure $factory): void
    {
        $this->bindings[$abstract] = $factory;
    }

    /**
     * Registra un singleton.
     *
     * @param string  $abstract Identificador.
     * @param Closure $factory  Factoría.
     *
     * @return void
     */
    public function singleton(string $abstract, Closure $factory): void
    {
        $this->bindings[$abstract] = function () use ($abstract, $factory) {
            if (!isset($this->instances[$abstract])) {
                $this->instances[$abstract] = $factory($this);
            }
            return $this->instances[$abstract];
        };
    }

    /**
     * Registra una instancia existente.
     *
     * @param string $abstract Identificador.
     * @param object $instance Instancia.
     *
     * @return void
     */
    public function instance(string $abstract, object $instance): void
    {
        $this->instances[$abstract] = $instance;
        $this->bindings[$abstract] = fn() => $instance;
    }

    /**
     * Resuelve un binding.
     *
     * @param string $abstract Identificador.
     *
     * @return mixed
     *
     * @throws \RuntimeException Si no hay binding ni se puede auto-resolver.
     */
    public function get(string $abstract): mixed
    {
        if (isset($this->bindings[$abstract])) {
            return ($this->bindings[$abstract])();
        }
        // Auto-resolución por reflexión
        if (class_exists($abstract)) {
            return $this->build($abstract);
        }
        throw new \RuntimeException("No se puede resolver: $abstract");
    }

    /**
     * Verifica si un binding existe.
     *
     * @param string $abstract Identificador.
     *
     * @return bool
     */
    public function has(string $abstract): bool
    {
        return isset($this->bindings[$abstract]) || isset($this->instances[$abstract]);
    }

    /**
     * Construye una instancia por reflexión.
     *
     * @param string $class Nombre de clase.
     *
     * @return object
     */
    private function build(string $class): object
    {
        $reflector = new \ReflectionClass($class);
        if (!$reflector->isInstantiable()) {
            throw new \RuntimeException("Clase $class no es instanciable.");
        }
        $constructor = $reflector->getConstructor();
        if ($constructor === null) {
            return new $class();
        }
        $params = [];
        foreach ($constructor->getParameters() as $param) {
            $type = $param->getType();
            if ($type instanceof \ReflectionNamedType && !$type->isBuiltin()) {
                $params[] = $this->get($type->getName());
            } elseif ($param->isDefaultValueAvailable()) {
                $params[] = $param->getDefaultValue();
            } else {
                throw new \RuntimeException(
                    "No se puede resolver el parámetro \${$param->getName()} de $class"
                );
            }
        }
        return $reflector->newInstanceArgs($params);
    }
}
