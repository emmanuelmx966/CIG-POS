<?php
declare(strict_types=1);
/**
 * CIG-POS - Test del Container
 *
 * @category  Tests\Unit\Core
 * @package   CIG\Tests\Unit\Core
 * @author    Emmanuel Caballero De La Rosa
 * @copyright Copyright (c) 2026 Emmanuel Caballero De La Rosa
 * @license   LICENSE (Propietaria)
 * @version   0.1.0-dev.1
 * @since     0.1.0-dev.1
 */

namespace CIG\Tests\Unit\Core;

use CIG\Core\Container;
use PHPUnit\Framework\TestCase;

/**
 * Tests unitarios del Container IoC.
 */
class ContainerTest extends TestCase
{
    /** @var Container */
    private Container $container;

    /**
     * Setup.
     */
    protected function setUp(): void
    {
        $this->container = new Container();
    }

    /**
     * Test: bind y get devuelven instancias nuevas.
     */
    public function testBindReturnsNewInstances(): void
    {
        $this->container->bind('foo', fn() => new \stdClass());
        $a = $this->container->get('foo');
        $b = $this->container->get('foo');
        $this->assertNotSame($a, $b);
    }

    /**
     * Test: singleton devuelve la misma instancia.
     */
    public function testSingletonReturnsSameInstance(): void
    {
        $this->container->singleton('foo', fn() => new \stdClass());
        $a = $this->container->get('foo');
        $b = $this->container->get('foo');
        $this->assertSame($a, $b);
    }

    /**
     * Test: instance registra una instancia existente.
     */
    public function testInstanceRegistersExistingInstance(): void
    {
        $obj = new \stdClass();
        $obj->value = 42;
        $this->container->instance('foo', $obj);
        $this->assertSame($obj, $this->container->get('foo'));
    }

    /**
     * Test: has devuelve true si existe.
     */
    public function testHasReturnsTrueForRegistered(): void
    {
        $this->container->bind('foo', fn() => 'bar');
        $this->assertTrue($this->container->has('foo'));
        $this->assertFalse($this->container->has('baz'));
    }

    /**
     * Test: get lanza excepción si no existe.
     */
    public function testGetThrowsOnUnknown(): void
    {
        $this->expectException(\RuntimeException::class);
        $this->container->get('unknown_service');
    }
}
