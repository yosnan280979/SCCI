# SCCI - Sistema de Control de Contratacion e Importaciones

Documentacion operativa y funcional. IMECO, La Habana.

## Arquitectura
- Laravel 12 / PHP 8.4 / MySQL (MariaDB) / Nginx + PHP-FPM.
- Cache y sesiones: Redis. Colas: sync (configurable).
- Frontend: Blade + Bootstrap 5, FontAwesome, DataTables, Select2 y Chart.js,
  todos auto-hospedados en `public/vendor/` (sin dependencia de CDNs).

## Modulos principales
- Solicitudes, contratos, suministros, SOE/CC, logistica, finanzas,
  proveedores, clientes, nomencladores y control de usuarios.
- Inteligencia Comercial: KPIs, pronosticos, cross-selling y tendencias (`/intelligence`).
- Administracion: usuarios, roles, permisos por modulo e infraestructura (`/infra`).

## Funciones nuevas
- `/health` - health check JSON (BD, storage, cache).
- `/auditoria` - bitacora de altas, cambios y borrados en modelos clave.
- `/notificaciones` - notificaciones in-app; la campana del encabezado muestra las no leidas.
- `/buscar` - busqueda global de solicitudes, contratos, proveedores y clientes.
- `/documentos` - gestion documental con descarga controlada por permisos.
- `/vencimientos` - alerta de vigencia de CC de proveedores (30/90 dias).
- `/estados` - flujo de estados de solicitudes con transiciones validadas y notificacion a administradores.
- `/api` - API REST con tokens Sanctum. Obtener token con POST /api/token y enviar
  cabecera `Authorization: Bearer <token>` en /api/solicitudes, /api/contratos y /api/proveedores.
- Exportacion de solicitudes por chunks (1000 filas) para evitar consumo excesivo de memoria.
- Seguridad: bloqueo temporal tras 5 intentos fallidos y aviso de contraseña con mas de 90 dias.

## Permisos
Helpers en `app/Helpers/Permissions.php`: canView, canCreate, canEdit, canDelete.
Middleware `CheckPermissions`; los usuarios de Informatica tienen acceso total.

## Operacion
- Backups: `/usr/local/bin/scci-backup.sh`, cron diario 02:00, retencion 7 dias en `/var/backups/scci`.
- Logs: `storage/logs/laravel-YYYY-MM-DD.log` (nivel error, rotacion diaria).
- Tras cambios de rutas/config/vistas: `php artisan optimize`.
- Tests: `php artisan test`.

## Restauracion
1. `systemctl stop nginx php8.4-fpm`
2. Restaurar `app.tar.gz` sobre `/var/www/scci`.
3. `gunzip < db.sql.gz | mysql -uscci -p scci_db`
4. `php artisan optimize` y `systemctl start nginx php8.4-fpm`.

## Puntos de atencion
- Tablas legacy con espacios en nombres de columnas: usar backticks en SQL crudo.
- La PK de `Nomenclador Usuarios` es `PWD` (hash), no un id numerico.
- No ejecutar los scripts retirados a `/root/scci-legacy-20261117` salvo mantenimiento puntual.
