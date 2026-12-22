# CIG-POS

> Sistema empresarial modular de punto de venta, desarrollado en PHP 8 vanilla,
> sin frameworks ni ORMs, con arquitectura hexagonal y visión multi-tenant.

![Version](https://img.shields.io/badge/version-0.1.0--dev.1-orange)
![PHP](https://img.shields.io/badge/PHP-8.2%2B-777BB4)
![License](https://img.shields.io/badge/license-Proprietary-red)

## Estado actual

**v0.1.0-dev.1** — Bootstrap inicial del proyecto.

## Características

- ✅ PHP 8.2+ vanilla (cero frameworks)
- ✅ Arquitectura Hexagonal (Puertos y Adaptadores)
- ✅ Microkernel con DIC, Router y Event Bus
- ✅ Agnóstico a BD (PostgreSQL como implementación inicial)
- ✅ Frontend vanilla con ES Modules + Web Components
- ✅ PWA con Service Worker
- ✅ i18n ES/EN
- ✅ Temas claro/oscuro con variables CSS
- ✅ Módulo Changelog obligatorio (trazabilidad inmutable)
- ✅ Cumplimiento ISO 27001 / OWASP Top 10

## Requisitos

- PHP 8.2+
- PostgreSQL 15+
- Composer 2.x
- Navegador moderno con soporte ES2022

## Instalación

```bash
git clone <repo>
cd cig-pos
cp .env.example .env
# Editar .env con credenciales de BD
composer install
bash scripts/db-migrate.sh
php scripts/seed-changelog.php
php -S localhost:8000 -t public public/index.php
```

> **Nota:** con el servidor embebido de PHP es necesario pasar `public/index.php`
> como script de enrutador para que las rutas de la aplicación (p. ej. `/changelog`)
> se resuelvan a través del Front Controller, y para que los componentes web de
> los módulos (`/src/Modules/**/components/*.js`) se sirvan con el MIME correcto.

## Rutas disponibles

| Ruta                      | Descripción                                   |
|---------------------------|-----------------------------------------------|
| `/`                       | Shell de la aplicación (SPA)                  |
| `/changelog`              | Vista HTML del registro de cambios            |
| `/api/changelog`          | API JSON: todas las entradas del changelog    |
| `/api/changelog/{version}`| API JSON: entradas de una versión específica  |
| `/api/version`            | API JSON: versión actual del sistema           |

## Documentación

- [Estándar de versionado](docs/standards/VERSIONING-STANDARD.md)
- [Estándares de código](docs/standards/CODING-STANDARDS.md)
- [Política de seguridad](docs/standards/SECURITY-POLICY.md)
- [ADR-0001: Arquitectura Hexagonal](docs/adr/0001-hexagonal-architecture.md)
- [Changelog](CHANGELOG.md)

## Licencia

Copyright © 2026 Emmanuel Caballero De La Rosa. Todos los derechos reservados.
Licencia propietaria. Ver [LICENSE](LICENSE).
