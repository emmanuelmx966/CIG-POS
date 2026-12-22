# CIG-POS - Estándares de Código

## 1. PHP

### 1.1 General
- PHP 8.2+ obligatorio.
- `declare(strict_types=1);` en TODO archivo PHP, primera línea después de `<?php`.
- Codificación UTF-8 sin BOM.
- Fin de línea Unix (LF).
- Sin tag de cierre `?>` en archivos PHP puros.

### 1.2 Estándar base
- PSR-1 (Basic Coding Standard)
- PSR-4 (Autoloading)
- PSR-12 (Extended Coding Style)
- PSR-3 (Logger Interface) — para futuras implementaciones

### 1.3 Nomenclatura
| Elemento          | Estilo           | Ejemplo                    |
|-------------------|------------------|----------------------------|
| Namespace         | StudlyCaps       | `CIG\Core\Database`        |
| Clase             | StudlyCaps       | `ConnectionFactory`        |
| Interfaz          | StudlyCaps + Ifx | `ChangelogRepositoryInterface` |
| Trait             | StudlyCaps       | `HasTimestamps`            |
| Método            | camelCase        | `findById()`               |
| Propiedad         | camelCase        | `$userName`                |
| Constante clase   | UPPER_SNAKE      | `MAX_RETRIES`              |
| Constante global  | UPPER_SNAKE      | `APP_ENV`                  |
| Variable          | camelCase        | `$totalItems`              |
| Función global    | snake_case       | `cig_get_version()`        |

### 1.4 PHPDoc obligatorio

```php
/**
 * Breve descripción (una línea).
 *
 * Descripción extendida si es necesaria.
 *
 * @param string $name    Descripción del parámetro
 * @param int    $timeout Descripción del parámetro
 *
 * @return bool Descripción del retorno
 *
 * @throws \InvalidArgumentException Si $name está vacío
 * @throws \RuntimeException         Si falla la operación
 *
 * @since 0.1.0
 */
public function execute(string $name, int $timeout = 30): bool
```

### 1.5 Header de copyright obligatorio

```php
<?php
declare(strict_types=1);
/**
 * CIG-POS - [Nombre del archivo]
 *
 * @category  [Categoría]
 * @package   CIG\[Subsistema]\[Módulo]
 * @author    Emmanuel Caballero De La Rosa
 * @copyright Copyright (c) 2026 Emmanuel Caballero De La Rosa
 * @license   LICENSE (Propietaria)
 * @version   0.1.0-dev.1
 * @since     0.1.0-dev.1
 *
 * Este archivo es parte de CIG-POS.
 * Queda prohibida su distribución sin autorización escrita del autor.
 */
```

## 2. JavaScript (ES2022+)

### 2.1 Reglas
- ES Modules nativos (`import`/`export`).
- `'use strict';` implícito en módulos.
- `const` por defecto, `let` solo si es necesario, NUNCA `var`.
- Nombres en camelCase.
- Clases en StudlyCaps.
- JSDoc en funciones públicas.

### 2.2 Estructura de módulo

```javascript
/**
 * Descripción del módulo.
 *
 * @module core/router
 * @version 0.1.0-dev.1
 * @since 0.1.0-dev.1
 */

/**
 * Descripción de la clase.
 */
export class Router {
    /**
     * Constructor.
     * @param {Object} config Configuración.
     */
    constructor(config) { /* ... */ }

    /**
     * Descripción del método.
     * @param {string} path Ruta.
     * @returns {void}
     */
    navigate(path) { /* ... */ }
}
```

## 3. CSS

### 3.1 Reglas
- BEM para componentes: `bloque__elemento--modificador`.
- Prefijo `cig-` para todos los componentes.
- Variables CSS para temas (no valores hardcoded).
- Unidades relativas (`rem`, `em`, `%`) sobre absolutas (`px`).

## 4. SQL

### 4.1 Reglas
- Palabras clave en MAYÚSCULAS.
- Identificadores en snake_case.
- Toda tabla tiene `id`, `created_at`.
- Toda tabla modificable tiene `updated_at`.
- Índices para columnas buscadas frecuentemente.
- Comentarios en tablas y columnas críticas.
