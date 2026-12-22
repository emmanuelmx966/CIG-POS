# CIG-POS - Estándar de Versionado y Lanzamiento

## 1. Sistema de Versionado: Semantic Versioning 2.0.0 (SemVer)

Toda versión del sistema seguirá estrictamente el formato:

    MAJOR.MINOR.PATCH[-PRERELEASE][+BUILD]

### 1.1 Reglas de incremento

| Componente | Se incrementa cuando...                                  | Ejemplo       |
|------------|----------------------------------------------------------|---------------|
| MAJOR      | Hay cambios incompatibles en API pública o módulos       | 1.0.0 → 2.0.0 |
| MINOR      | Se añade funcionalidad nueva compatible (hacia atrás)    | 1.0.0 → 1.1.0 |
| PATCH      | Se corrigen errores sin cambiar API                      | 1.0.0 → 1.0.1 |

### 1.2 Pre-releases (etapas de madurez)

| Etapa     | Sufijo        | Significado                                           |
|-----------|---------------|-------------------------------------------------------|
| Dev       | -dev.X        | Código en desarrollo activo, inestable                |
| Alpha     | -alpha.X      | Funcionalidades core presentes, bugs esperados        |
| Beta      | -beta.X       | Feature-complete, enfocado en estabilidad             |
| RC        | -rc.X         | Release Candidate, solo correcciones críticas         |
| Estable   | (sin sufijo)  | Versión lista para producción                         |

Ejemplo de ciclo de vida:
    0.1.0-dev.1 → 0.1.0-alpha.1 → 0.1.0-beta.1 → 0.1.0-rc.1 → 0.1.0

### 1.3 Canales de distribución

| Canal       | Rama Git   | Destino           | Estabilidad |
|-------------|------------|-------------------|------------|
| development | `develop`  | Entorno local/dev | Baja        |
| staging     | `staging`  | Pruebas/QA        | Media       |
| production  | `main`     | Producción real   | Alta        |

### 1.4 Versiones LTS (Long Term Support)

Una versión MAJOR se declara LTS cuando:
- Tiene al menos 3 meses en producción estable.
- Se documenta en `docs/LTS-DECLARATIONS.md`.
- Recibe solo PATCH de seguridad por mínimo 24 meses.
- Formato de etiqueta: `v2.5.0-lts`

### 1.5 Metadatos de build (opcional)

Para builds específicos se usa el sufijo `+`:
    1.0.0+build.20261222.sha.abc1234

## 2. Conventional Commits (Obligatorio)

Cada commit DEBE seguir el estándar https://www.conventionalcommits.org/

    <tipo>[alcance opcional]: <descripción corta>

    [cuerpo opcional]

    [pie de página opcional]

### 2.1 Tipos permitidos

| Tipo       | Descripción                                       | ¿Afecta versión? |
|------------|---------------------------------------------------|------------------|
| feat       | Nueva funcionalidad                               | MINOR            |
| fix        | Corrección de error                               | PATCH            |
| docs       | Solo documentación                                | No               |
| style      | Formato, espacios, sin cambiar lógica             | No               |
| refactor   | Cambio que no arregla bug ni añade feature        | No               |
| perf       | Mejora de rendimiento                             | PATCH            |
| test       | Añadir/corregir tests                             | No               |
| build      | Cambios en build o dependencias                   | No               |
| ci         | Cambios en configuración CI/CD                    | No               |
| chore      | Otras tareas de mantenimiento                     | No               |
| security   | Parche de seguridad (CRÍTICO)                     | PATCH            |
| BREAKING   | (en pie de página) Cambio incompatible            | MAJOR            |

### 2.2 Alcances (scopes) permitidos

Core: `core`, `kernel`, `db`, `auth`, `security`
Módulos: `pos`, `inventory`, `suppliers`, `changelog`, ...
Frontend: `ui`, `pwa`, `i18n`, `theme`
Docs: `docs`, `adr`

Ejemplo: `feat(pos): añadir pantalla de cobro rápido`

## 3. CHANGELOG.md (Estándar Keep a Changelog)

Todo cambio visible DEBE documentarse en `CHANGELOG.md` siguiendo:
https://keepachangelog.com/es-ES/1.1.0/

### 3.1 Categorías obligatorias

- **Added** (Añadido): Nuevas funcionalidades.
- **Changed** (Cambiado): Cambios en funcionalidades existentes.
- **Deprecated** (Deprecado): Funcionalidades que serán eliminadas.
- **Removed** (Eliminado): Funcionalidades eliminadas.
- **Fixed** (Corregido): Corrección de errores.
- **Security** (Seguridad): Vulnerabilidades corregidas.

### 3.2 Reglas

- El changelog es para **humanos**, no para máquinas.
- Cada versión tiene su sección con fecha ISO 8601: `## [0.1.0] - 2026-12-22`
- La versión "Unreleased" siempre existe al inicio.
- Los enlaces de comparación van al final del archivo.
- NO se registran detalles de implementación interna, solo lo observable.

## 4. Flujo de lanzamiento

1. Desarrollador hace commits en `develop` siguiendo Conventional Commits.
2. Al cerrar un hito, se ejecuta `scripts/release.sh <version>`.
3. El script:
   - Actualiza `VERSION` (archivo de texto plano en raíz).
   - Actualiza `CHANGELOG.md` moviendo "Unreleased" a la nueva versión.
   - Crea tag Git: `v0.1.0`.
   - Genera `release-notes.md` automático.
4. Merge a `staging` para QA.
5. Merge a `main` para producción.
