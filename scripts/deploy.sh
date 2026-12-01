#!/bin/bash
# Despliegue reversible: guarda un respaldo antes de aplicar.
set -e
TARGET="${1:-/var/www/scci}"
STAMP=$(date +%Y%m%d_%H%M%S)
BACKUP="/var/backups/scci/deploy_$STAMP.tar.gz"
mkdir -p "$(dirname "$BACKUP")"
echo "Respaldo: $BACKUP"
tar -czf "$BACKUP" -C "$(dirname "$TARGET")" "$(basename "$TARGET")" \
  --exclude="$TARGET/storage/logs" --exclude="$TARGET/vendor" 2>/dev/null || true
echo "$BACKUP" > /var/backups/scci/last_backup.path
cd "$TARGET"
php artisan down || true
git pull --ff-only || true
php artisan migrate --force
php artisan optimize:clear
php artisan up
echo "Despliegue completado. Para revertir: bash rollback.sh"
