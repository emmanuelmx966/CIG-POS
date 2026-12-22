# TASK-BOOTSTRAP-001 — Reporte de ejecución

## 1. Metadatos

| Campo | Valor |
|-------|-------|
| ID de tarea | TASK-BOOTSTRAP-001 |
| Proyecto | CIG-POS (Point of Sale System) |
| Versión entregada | 0.1.0-dev.1 |
| Fecha de ejecución | 2026-12-22 |
| Autor y copyright | Emmanuel Caballero De La Rosa |
| Agente ejecutor | Asistente de IA de z.ai |
| Entorno | Sandbox aislado en la nube (Debian 13, x86_64) |
| Stack verificado | PHP 8.4.28 (≥8.2) · PostgreSQL 17.12 (≥15) · PHPUnit 10.5.67 · Composer 2.11.4 · ES2022 nativo |

## 2. Resumen

Bootstrap completo de CIG-POS v0.1.0-dev.1: microkernel PHP 8 vanilla con
arquitectura hexagonal (Domain / Application / Infrastructure / Presentation),
contenedor IoC, router HTTP con parámetros, bus de eventos, capa de seguridad
(CSRF, sanitización, escape), abstracción PDO con dialectos SQL, módulo
Changelog obligatorio con tabla `system_changelog` inmutable en PostgreSQL,
frontend vanilla con ES Modules, Web Components, temas claro/oscuro, i18n ES/EN,
PWA (Service Worker + manifest) y suite de tests con PHPUnit.

Todo el sistema quedó **instalado, migrado, sembrado con las 10 entradas reales
de la v0.1.0-dev.1, arrancado y verificado en vivo** (endpoints HTTP, cabeceras
de seguridad, navegador real con tema, idioma, SPA y Service Worker).

## 3. Criterios de aceptación (Sección 4 del paquete de tarea)

### 4.1 Estructura y archivos
- [x] Todos los archivos de la Sección 2 existen en sus rutas correctas.
- [x] El archivo `VERSION` contiene exactamente `0.1.0-dev.1`.
- [x] El archivo `CHANGELOG.md` existe y tiene la sección `[0.1.0-dev.1] - 2026-12-22`.
- [x] El archivo `LICENSE` tiene el copyright de Emmanuel Caballero De La Rosa.
- [x] El archivo `composer.json` tiene el autoload PSR-4 correcto.

### 4.2 PHP
- [x] TODO archivo PHP tiene `declare(strict_types=1);` como primera línea (32 archivos).
- [x] TODO archivo PHP tiene el header de copyright completo.
- [x] TODO método público tiene PHPDoc con `@param`, `@return`, `@throws`.
- [x] `php -l` no reporta errores en ningún archivo (32/32 OK).
- [x] `composer validate` pasa sin errores.
- [x] `composer dump-autoload` genera el autoload correctamente (23 clases).

### 4.3 Core
- [x] `Application` puede instanciarse sin errores.
- [x] `Container` resuelve bindings y singletons correctamente (5 tests PHPUnit OK).
- [x] `Router` despacha rutas con parámetros `{param}` (verificado: `/api/changelog/{version}`).
- [x] `EventBus` permite registrar y disparar eventos.
- [x] `Session` inicia con cookies seguras (HttpOnly + SameSite=Strict).
- [x] `Csrf` genera y valida tokens (hash_equals + expiración).
- [x] `InputSanitizer` y `OutputEscaper` funcionan.
- [x] `Connection` y `ConnectionFactory` crean conexiones PDO (PostgreSQL 17 activo).
- [x] `PostgresDialect` implementa `DialectInterface`.

### 4.4 Módulo Changelog
- [x] La migración SQL crea la tabla `system_changelog` (con CHECK de categorías, índices y comentarios).
- [x] `PostgresChangelogRepository` inserta y consulta entradas (10 filas reales verificadas).
- [x] `RecordChangeUseCase` registra cambios correctamente (usado por el seed).
- [x] `ListChangesUseCase` lista cambios por versión y categoría (verificado vía API).
- [x] `ChangelogController` responde en `/api/changelog` con JSON (total: 10).
- [x] `ChangelogController` responde en `/changelog` con HTML (HTTP 200).
- [x] El Web Component `cig-changelog-view` se renderiza (10 `<li>` en Shadow DOM, datos de PostgreSQL).

### 4.5 Frontend
- [x] `core.css` carga sin errores (HTTP 200).
- [x] Los temas `light.css` y `dark.css` definen variables CSS (verificado pixel a pixel en capturas).
- [x] `app.js` se carga como ES Module.
- [x] `router.js` navega entre rutas (SPA verificada: `/` ↔ `/changelog`).
- [x] `i18n.js` traduce textos ES/EN (autodetección del navegador + persistencia localStorage).
- [x] `theme.js` alterna claro/oscuro y persiste en localStorage (`cig-pos-theme`).
- [x] `sw.js` registra el Service Worker (estado `activated`, precache + stale-while-revalidate).
- [x] `manifest.json` es JSON válido (con iconos 192/512 reales generados).

### 4.6 Ejecución
- [x] El servidor arranca sin errores (`php -S localhost:8000 -t public public/index.php`).
- [x] `http://localhost:8000/` muestra la home (con versión obtenida de `/api/version`).
- [x] `http://localhost:8000/changelog` muestra la vista HTML.
- [x] `http://localhost:8000/api/changelog` devuelve JSON (10 entradas).
- [x] `http://localhost:8000/api/version` devuelve la versión (`{"version":"0.1.0-dev.1"}`).
- [x] El botón de tema cambia claro/oscuro (verificado en navegador con capturas).
- [x] El botón de idioma cambia ES/EN (verificado en navegador: "Bienvenido a CIG-POS" ↔ "Welcome to CIG-POS").

### 4.7 Git y versionado
- [x] Commit inicial: `chore(bootstrap): inicializar proyecto CIG-POS v0.1.0-dev.1`.
- [x] Tag Git: `v0.1.0-dev.1`.
- [x] Todos los commits siguen Conventional Commits.

## 4. Evidencia de verificación

### Endpoints probados (HTTP)

| Endpoint | Resultado |
|----------|-----------|
| `GET /` | 200 · text/html · shell con `v0.1.0-dev.1` |
| `GET /changelog` | 200 · text/html |
| `GET /api/version` | 200 · `{"name":"CIG-POS","version":"0.1.0-dev.1","env":"development"}` |
| `GET /api/changelog` | 200 · `{"total":10,...}` |
| `GET /api/changelog/0.1.0-dev.1` | 200 · 10 entradas |
| `GET /api/changelog/9.9.9` | 404 |
| `GET /noexiste` | 404 |
| `/assets/**` (CSS, JS, i18n, iconos), `/sw.js`, `/manifest.json`, `/favicon.ico` | 200 |
| `GET /src/Modules/**/cig-changelog-view.js` | 200 · `application/javascript` |
| Traversal `/../.env` | Bloqueado (404/400) |

### Cabeceras de seguridad (OWASP / ISO 27001)

`X-Content-Type-Options: nosniff` · `X-Frame-Options: DENY` ·
`Referrer-Policy: strict-origin-when-cross-origin` · `Permissions-Policy` ·
`Content-Security-Policy` (script-src 'self') — todas presentes en las respuestas.

### Tests

```
PHPUnit 10.5.67 · PHP 8.4.28 — OK (5 tests, 6 assertions)
```

## 5. Desviaciones y correcciones sobre el paquete de tarea

El paquete permite mejorar implementaciones respetando interfaces y contratos.
Estas son todas las desviaciones, con su justificación:

1. **`router.js` — ruta de import del Web Component corregida.** El paquete
   usa `../../src/...` (resuelve a `/assets/src/...`, inexistente). Corregido a
   `../../../src/Modules/Changelog/Presentation/components/cig-changelog-view.js`.
   Además, `#renderChangelog` conserva el componente pre-renderizado por el
   servidor si ya está en el outlet.
2. **`cig-changelog-view.js` — import de `App` corregido.** El paquete usa
   `../../../../public/assets/...` (resuelve a `/src/public/...`, 404). Como el
   docroot es `public/`, la URL correcta es `/assets/...`; se usa
   `../../../../../assets/js/core/app.js`. Fue el único bug funcional real
   detectado en pruebas con navegador (el resto del módulo no cargaba por él).
3. **`Application::registerCoreRoutes()` (mejora).** El checklist exige que
   `GET /` muestre la home y que `GET /api/version` devuelva la versión, pero el
   paquete no define esas rutas. Se añadieron junto con el shell
   `src/Core/Presentation/app-shell.php`.
4. **`public/index.php` — soporte del servidor embebido de PHP (mejora).** Con
   `-t public` el servidor embebido no enruta `/changelog` al Front Controller
   ni sirve `/src/**` (fuera del docroot). Se añadieron: `return false` para
   estáticos de `public/`, servicio de componentes de módulos desde `/src/`
   con MIME correcto (solo `.js/.mjs/.css/.json`, con contención `realpath`),
   y rechazo de traversal. El comando de arranque pasa a ser
   `php -S localhost:8000 -t public public/index.php` (documentado en README).
5. **Vista `index.php` del módulo — script externo `shell.js` (corrección CSP).**
   El `<script type="module">` inline del paquete es bloqueado por la propia
   CSP (`script-src 'self'`). Se mueve el cableado de los botones de tema e
   idioma a `public/assets/js/core/shell.js`.
6. **i18n — clave `changelog.loading` añadida** (usada por el Web Component,
   ausente en el paquete) y `document.documentElement.lang` se actualiza al
   detectar el idioma.
7. **Iconos binarios generados**: `favicon.ico` (16/32/48) e
   `icon-192.png`/`icon-512.png` referenciados por el manifest y las vistas.
8. **`scripts/seed-changelog.php` (mejora).** Carga las 10 entradas reales de
   `CHANGELOG.md [0.1.0-dev.1]` en `system_changelog` usando las entidades del
   Domain y el repositorio PostgreSQL (idempotente).
9. **README — invocación corregida** de `db-migrate.sh` (`bash scripts/db-migrate.sh`,
   no `php scripts/db-migrate.sh`).
10. **composer.lock commiteado** (buena práctica para aplicaciones: builds reproducibles).

## 6. Log de commits (Conventional Commits)

```
9af086a chore(bootstrap): inicializar proyecto CIG-POS v0.1.0-dev.1
8e27fe0 docs: añadir estándares de versionado, código y seguridad
849aa24 docs(adr): registrar decisión de arquitectura hexagonal
7c47ca7 feat(core): microkernel con Container, Router, EventBus, Request y Response
016bb00 feat(security): protección CSRF, sanitización de entrada y escape de salida
1b05d67 feat(db): capa de abstracción PDO con dialectos SQL
585808d feat(core): orquestador Application con rutas núcleo y shell HTML
5612ec4 feat(changelog): módulo obligatorio de trazabilidad inmutable
6e6b6d5 feat(ui): frontend vanilla con temas, i18n, PWA y componentes web
385ccdb chore: añadir scripts de release, migración y seed de BD
258a815 test(core): tests unitarios del Container
f4509d2 build: fijar dependencias de desarrollo en composer.lock
```

Tag: `v0.1.0-dev.1` (anotado, apunta al commit final).

## 7. Instrucciones de ejecución

```bash
# 1. Dependencias
composer install

# 2. Configuración
cp .env.example .env        # editar credenciales de BD

# 3. Migraciones (PostgreSQL 15+)
bash scripts/db-migrate.sh

# 4. Carga inicial del changelog (10 entradas de la v0.1.0-dev.1)
php scripts/seed-changelog.php

# 5. Servidor de desarrollo
php -S localhost:8000 -t public public/index.php

# 6. Tests
vendor/bin/phpunit --bootstrap tests/bootstrap.php tests/Unit/
```

## 8. Resultado

**TASK-BOOTSTRAP-001: COMPLETADA — todos los criterios de aceptación verificados.**
