-- ═══════════════════════════════════════════════════════
-- CIG-POS - Migración 001
-- Crea la tabla inmutable system_changelog
-- ═══════════════════════════════════════════════════════

CREATE TABLE IF NOT EXISTS system_changelog (
    id              UUID PRIMARY KEY DEFAULT gen_random_uuid(),
    version         VARCHAR(32) NOT NULL,
    release_date    DATE NOT NULL DEFAULT CURRENT_DATE,
    category        VARCHAR(16) NOT NULL
                    CHECK (category IN ('added','changed','deprecated',
                                        'removed','fixed','security')),
    scope           VARCHAR(64),
    description     TEXT NOT NULL,
    author          VARCHAR(128) NOT NULL,
    created_at      TIMESTAMP WITH TIME ZONE NOT NULL DEFAULT NOW(),

    -- Metadatos de auditoría
    created_by_user UUID,
    ip_address      INET
);

-- Índices
CREATE INDEX IF NOT EXISTS idx_changelog_version ON system_changelog(version DESC);
CREATE INDEX IF NOT EXISTS idx_changelog_date ON system_changelog(release_date DESC);
CREATE INDEX IF NOT EXISTS idx_changelog_category ON system_changelog(category);

-- Comentarios
COMMENT ON TABLE system_changelog IS 'Registro inmutable de cambios del sistema CIG-POS';
COMMENT ON COLUMN system_changelog.id IS 'Identificador único (UUID v4)';
COMMENT ON COLUMN system_changelog.version IS 'Versión SemVer (ej. 0.1.0-dev.1)';
COMMENT ON COLUMN system_changelog.category IS 'Categoría del cambio (added, changed, deprecated, removed, fixed, security)';
COMMENT ON COLUMN system_changelog.scope IS 'Alcance del cambio (core, pos, inventory, etc.)';

-- POLÍTICA DE INMUTABILIDAD:
-- Esta tabla SOLO admite INSERT. Ni UPDATE ni DELETE están permitidos.
-- A nivel de aplicación, los repositorios solo exponen métodos de lectura y creación.
