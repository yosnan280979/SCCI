<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class BackupVerificado extends Command
{
    protected $signature = 'scci:backup-verificado';
    protected $description = 'Genera un backup de la BD y verifica que contenga las tablas clave';

    public function handle(): int
    {
        $cfg = config('database.connections.mysql');
        $dir = '/root/scci-backups-verificados';
        if (!is_dir($dir)) mkdir($dir, 0700, true);
        $file = $dir.'/scci_db_'.date('Ymd_His').'.sql';
        $cmd = sprintf('MYSQL_PWD=%s mysqldump -u %s -h %s %s > %s 2>/dev/null',
            escapeshellarg($cfg['password']), escapeshellarg($cfg['username']),
            escapeshellarg($cfg['host']), escapeshellarg($cfg['database']), escapeshellarg($file));
        shell_exec($cmd);

        if (!is_file($file) || filesize($file) < 1000000) {
            $this->error('Backup no generado o demasiado pequeño.');
            return self::FAILURE;
        }
        $contenido = (string) file_get_contents($file);
        $tablas = ['Solicitudes','Contratos','Nomenclador Proveedores','aduana_bills_of_lading','ai_alertas','ai_sugerencias'];
        $faltan = [];
        foreach ($tablas as $t) if (stripos($contenido, 'INSERT INTO `'.$t.'`') === false) $faltan[]=$t;
        shell_exec('gzip -f '.escapeshellarg($file));
        $ok = !$faltan;
        $informe = [
            'fecha'=>now()->toIso8601String(), 'archivo'=>$file.'.gz',
            'tamano'=>filesize($file.'.gz'), 'tablas_verificadas'=>$tablas,
            'faltantes'=>$faltan, 'resultado'=>$ok?'OK':'FALLO',
        ];
        file_put_contents($dir.'/ultimo_verificado.json', json_encode($informe, JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE));
        if ($ok) $this->info('Backup verificado: '.$file.'.gz ('.round(filesize($file.'.gz')/1048576,1).' MB)');
        else $this->warn('Faltan tablas: '.implode(', ',$faltan));
        return $ok?self::SUCCESS:self::FAILURE;
    }
}
