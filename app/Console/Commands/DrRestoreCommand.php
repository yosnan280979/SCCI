<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

/** Simulacro de restauración: restaura el último backup en una base temporal y la descarta. */
class DrRestoreCommand extends Command
{
    protected $signature = 'scci:dr-restore';
    protected $description = 'Verifica que el último backup se puede restaurar';

    public function handle(): int
    {
        $pass = env('DB_ROOT_PASSWORD', env('DB_PASSWORD'));
        $dirs = glob('/var/backups/scci/20*', GLOB_ONLYDIR);
        if (!$dirs) {
            $this->log('fallido', 'No hay backups disponibles');
            $this->error('No hay backups');
            return self::FAILURE;
        }
        rsort($dirs);
        $archivo = $dirs[0] . '/scci_db.sql.gz';
        if (!is_file($archivo)) {
            $this->log('fallido', 'Falta scci_db.sql.gz en ' . $dirs[0]);
            return self::FAILURE;
        }
        $db = 'scci_dr_test';
        $pw = escapeshellarg($pass);
        try {
            shell_exec("mysql -uroot -p$pw -e \"DROP DATABASE IF EXISTS $db; CREATE DATABASE $db\" 2>&1");
            $cmd = "gunzip -c " . escapeshellarg($archivo) . " | mysql -uroot -p$pw $db 2>&1";
            shell_exec($cmd);
            $salida = shell_exec("mysql -uroot -p$pw -N -e \"SELECT COUNT(*) FROM information_schema.tables WHERE table_schema='$db'\" 2>&1");
            $n = (int) trim((string) $salida);
            shell_exec("mysql -uroot -p$pw -e \"DROP DATABASE IF EXISTS $db\" 2>&1");
            $ok = $n > 20;
            $this->log($ok ? 'ok' : 'fallido', 'Tablas restauradas: ' . $n . ' desde ' . $dirs[0]);
            $this->info($ok ? "DR OK: $n tablas" : "DR fallido: $n tablas");
            return $ok ? self::SUCCESS : self::FAILURE;
        } catch (\Throwable $e) {
            $this->log('fallido', $e->getMessage());
            return self::FAILURE;
        }
    }

    private function log(string $estado, string $detalles): void
    {
        DB::table('backup_drills')->insert([
            'fecha' => now(), 'estado' => $estado, 'detalles' => $detalles,
            'created_at' => now(), 'updated_at' => now(),
        ]);
    }
}
