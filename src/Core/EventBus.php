<?php
declare(strict_types=1);
/**
 * CIG-POS - Bus de eventos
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
 * Bus de eventos para comunicación entre módulos.
 *
 * Los módulos NO se llaman entre sí directamente; emiten eventos.
 */
class EventBus
{
    /** @var array<string, list<callable>> */
    private array $listeners = [];

    /**
     * Registra un listener para un evento.
     *
     * @param string   $event    Nombre del evento.
     * @param callable $listener Listener.
     *
     * @return void
     */
    public function listen(string $event, callable $listener): void
    {
        $this->listeners[$event][] = $listener;
    }

    /**
     * Dispara un evento.
     *
     * @param string $event   Nombre del evento.
     * @param mixed  $payload Datos del evento.
     *
     * @return void
     */
    public function dispatch(string $event, mixed $payload = null): void
    {
        foreach ($this->listeners[$event] ?? [] as $listener) {
            $listener($payload, $event);
        }
    }

    /**
     * Verifica si un evento tiene listeners.
     *
     * @param string $event Nombre del evento.
     *
     * @return bool
     */
    public function hasListeners(string $event): bool
    {
        return !empty($this->listeners[$event]);
    }
}
