<?php
namespace App\Console\Commands;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
class ApplyAuditGrants extends Command
{
    protected $signature = 'scci:audit-grants {--apply : Ejecuta los cambios (por defecto solo dry-run)}';
    protected $description = 'Muestra/aplica hardening de grants para scci_audit_log. Requiere ventana de mantenimiento y credenciales admin MySQL.';

    public function handle(): int
    {
        $this->warn('Este comando es para ventana de mantenimiento. Por defecto es dry-run.');
        $this->line('Estrategia recomendada: DB separada scci_audit + usuario scci_audit_writer con INSERT/SELECT.');
        $this->line('Script: scripts/mysql-audit-grants-maintenance.sql');
        $dbUser = config('database.connections.mysql.username');
        $dbHost = config('database.connections.mysql.host');
        $dbName = config('database.connections.mysql.database');
        $this->line("App DB user: {$dbUser}@{$dbHost} db={$dbName}");
        try {
            $grants = DB::select("SHOW GRANTS FOR '{$dbUser}'@'localhost'");
            foreach ($grants as $g) { foreach ((array)$g as $v) $this->line((string)$v); }
        } catch (\Throwable $e) { $this->warn('No se pudieron leer grants: '.$e->getMessage()); }
        $this->warn('No se aplican cambios automaticamente: grant ALL a nivel DB impide recorte por tabla. Usar Alternativa A del script SQL.');
        if ($this->option('apply')) {
            $this->error('Aplicacion automatica bloqueada por seguridad. Ejecutar manualmente el script SQL en ventana de mantenimiento.');
            return self::FAILURE;
        }
        return self::SUCCESS;
    }
}
