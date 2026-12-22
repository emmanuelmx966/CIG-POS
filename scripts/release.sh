#!/usr/bin/env bash
# ═══════════════════════════════════════════════════════
# CIG-POS - Script de lanzamiento
# Uso: ./scripts/release.sh <version>
# Ejemplo: ./scripts/release.sh 0.1.0-alpha.1
# ═══════════════════════════════════════════════════════
set -euo pipefail

if [[ $# -ne 1 ]]; then
    echo "Uso: $0 <version>"
    echo "Ejemplo: $0 0.1.0-alpha.1"
    exit 1
fi

NEW_VERSION="$1"
DATE=$(date +%Y-%m-%d)

# Validar formato SemVer
if ! echo "$NEW_VERSION" | grep -Eq '^[0-9]+\.[0-9]+\.[0-9]+(-[a-z]+\.[0-9]+)?$'; then
    echo "ERROR: Versión inválida. Formato esperado: MAJOR.MINOR.PATCH[-prerelease.X]"
    exit 1
fi

# Actualizar archivo VERSION
echo "$NEW_VERSION" > VERSION
echo "✓ VERSION actualizado a $NEW_VERSION"

# Actualizar .env si existe
if [[ -f .env ]]; then
    sed -i.bak "s/^APP_VERSION=.*/APP_VERSION=$NEW_VERSION/" .env
    rm -f .env.bak
    echo "✓ .env actualizado"
fi

# Crear tag Git
if command -v git &> /dev/null && git rev-parse --is-inside-work-tree &> /dev/null; then
    git add VERSION CHANGELOG.md
    git commit -m "chore(release): v$NEW_VERSION" || echo "Sin cambios para commitear"
    git tag -a "v$NEW_VERSION" -m "Release $NEW_VERSION ($DATE)"
    echo "✓ Tag Git creado: v$NEW_VERSION"
else
    echo "⚠ Git no disponible, omitiendo tag"
fi

echo ""
echo "═══════════════════════════════════════════════════════"
echo " Release v$NEW_VERSION completado"
echo " Fecha: $DATE"
echo "═══════════════════════════════════════════════════════"
