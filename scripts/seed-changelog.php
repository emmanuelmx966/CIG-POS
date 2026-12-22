<?php
declare(strict_types=1);
/**
 * CIG-POS - Carga inicial del registro de cambios (seed)
 *
 * Registra en system_changelog las entradas reales de la versión
 * 0.1.0-dev.1 documentadas en CHANGELOG.md, usando las entidades
 * y el repositorio del módulo Changelog (arquitectura hexagonal).
 *
 * Uso: php scripts/seed-changelog.php
 *
 * @category  Scripts
 * @package   CIG\Scripts
 * @author    Emmanuel Caballero De La Rosa
 * @copyright Copyright (c) 2026 Emmanuel Caballero De La Rosa
 * @license   LICENSE (Propietaria)
 * @version   0.1.0-dev.1
 * @since     0.1.0-dev.1
 */

use CIG\Core\Database\ConnectionFactory;
use CIG\Modules\Changelog\Domain\ChangelogEntry;
use CIG\Modules\Changelog\Domain\Version;
use CIG\Modules\Changelog\Infrastructure\PostgresChangelogRepository;

// 1. Autoloader de Composer
require_once dirname(__DIR__) . '/vendor/autoload.php';

// 2. Cargar variables de entorno desde .env
$envFile = dirname(__DIR__) . '/.env';
if (is_file($envFile)) {
    $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        $line = trim($line);
        if ($line === '' || str_starts_with($line, '#')) {
            continue;
        }
        if (str_contains($line, '=')) {
            [$key, $value] = explode('=', $line, 2);
            $key = trim($key);
            $value = trim($value, " \t\n\r\"'");
            if (!array_key_exists($key, $_ENV)) {
                $_ENV[$key] = $value;
                putenv("$key=$value");
            }
        }
    }
}

// 3. Construir el repositorio (Infrastructure) sobre la conexión PDO
$repository = new PostgresChangelogRepository(
    (new ConnectionFactory())->make()
);

// 4. Idempotencia: no duplicar si ya existe la versión
$version = '0.1.0-dev.1';
$existing = $repository->listByVersion($version);
if ($existing !== []) {
    echo '✓ La versión ' . $version . ' ya tiene ' . count($existing) . ' entrada(s). Nada que hacer.' . PHP_EOL;
    exit(0);
}

// 5. Entradas reales de CHANGELOG.md [0.1.0-dev.1] - 2026-12-22
$descriptions = [
    'Bootstrap inicial del proyecto CIG-POS.',
    'Microkernel PHP 8 con DIC (Container), Router y Event Bus.',
    'Capa de abstracción de BD con PDO + Dialectos (PostgreSQL como implementación inicial).',
    'Sistema de seguridad base: CSRF, sanitización de entrada, escape de salida.',
    'Sistema de temas claro/oscuro con variables CSS.',
    'Internacionalización ES/EN con persistencia en localStorage.',
    'PWA básica con Service Worker y Web App Manifest.',
    'Módulo obligatorio Changelog para trazabilidad inmutable del sistema.',
    'Documentación de estándares (versionado, código, seguridad).',
    'Arquitectura Decision Record inicial (ADR-0001).',
];

$releaseDate = new DateTimeImmutable('2026-12-22');
$count = 0;
foreach ($descriptions as $description) {
    $repository->record(new ChangelogEntry(
        id: null,
        version: new Version($version),
        releaseDate: $releaseDate,
        category: 'added',
        description: $description,
        author: 'Emmanuel Caballero De La Rosa'
    ));
    $count++;
}

echo "✓ {$count} entradas registradas para la versión {$version}" . PHP_EOL;
