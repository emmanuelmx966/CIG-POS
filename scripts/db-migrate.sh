#!/usr/bin/env bash
# ═══════════════════════════════════════════════════════
# CIG-POS - Script de migraciones de BD
# Ejecuta todos los archivos SQL en migrations/ de todos los módulos
# ═══════════════════════════════════════════════════════
set -euo pipefail

# Cargar variables de entorno
if [[ -f .env ]]; then
    set -a
    source .env
    set +a
fi

PGPASSWORD="${DB_PASSWORD:-}"
export PGPASSWORD

echo "═══════════════════════════════════════════════════════"
echo " CIG-POS - Ejecutando migraciones"
echo " BD: ${DB_DATABASE:-cig_pos} @ ${DB_HOST:-127.0.0.1}:${DB_PORT:-5432}"
echo "═══════════════════════════════════════════════════════"

MIGRATIONS_FOUND=0

# Buscar todos los archivos de migración en módulos
for migration in $(find src/Modules -name "*.sql" -path "*/migrations/*" | sort); do
    echo "→ Ejecutando: $migration"
    psql -h "${DB_HOST:-127.0.0.1}" \
         -p "${DB_PORT:-5432}" \
         -U "${DB_USERNAME:-cig_pos_user}" \
         -d "${DB_DATABASE:-cig_pos}" \
         -f "$migration" \
         --quiet
    MIGRATIONS_FOUND=$((MIGRATIONS_FOUND + 1))
done

if [[ $MIGRATIONS_FOUND -eq 0 ]]; then
    echo "⚠ No se encontraron migraciones"
else
    echo "✓ $MIGRATIONS_FOUND migración(es) ejecutada(s)"
fi
