#!/bin/bash
# Restaura el último respaldo de despliegue.
set -e
TARGET="${1:-/var/www/scci}"
BACKUP=$(cat /var/backups/scci/last_backup.path)
echo "Restaurando $BACKUP sobre $TARGET"
cd "$(dirname "$TARGET")"
rm -rf "${TARGET}.old"
mv "$TARGET" "${TARGET}.old"
tar -xzf "$BACKUP"
cd "$TARGET"
php artisan optimize:clear
sudo systemctl reload php8.4-fpm 2>/dev/null || true
echo "Rollback completado. El directorio anterior quedó en ${TARGET}.old"
