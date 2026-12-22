<?php
declare(strict_types=1);
/**
 * CIG-POS - Registro de módulos activos
 *
 * @category  Config
 * @package   CIG\Config
 * @author    Emmanuel Caballero De La Rosa
 * @copyright Copyright (c) 2026 Emmanuel Caballero De La Rosa
 * @license   LICENSE (Propietaria)
 * @version   0.1.0-dev.1
 * @since     0.1.0-dev.1
 */

return [
    // Módulo obligatorio: trazabilidad del sistema
    'changelog' => [
        'enabled'    => true,
        'namespace'  => 'CIG\\Modules\\Changelog',
        'path'       => __DIR__ . '/../src/Modules/Changelog',
        'priority'   => 0, // Se carga primero
    ],

    // Futuros módulos se añadirán aquí:
    // 'pos' => [...],
    // 'inventory' => [...],
    // 'suppliers' => [...],
    // 'purchasing' => [...],
    // 'sales' => [...],
    // 'shipping' => [...],
    // 'maintenance' => [...],
];
