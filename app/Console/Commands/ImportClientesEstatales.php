<?php

namespace App\Console\Commands;

use App\Imports\ClientesEstatalesImport;
use Illuminate\Console\Command;
use Maatwebsite\Excel\Facades\Excel;

class ImportClientesEstatales extends Command
{
    protected $signature = 'import:clientes-estatales {file}';
    protected $description = 'Importar clientes estatales desde Excel';

    public function handle()
    {
        $file = $this->argument('file');
        if (!file_exists($file)) {
            $this->error("Archivo no encontrado: $file");
            return 1;
        }
        Excel::import(new ClientesEstatalesImport, $file);
        $this->info("✅ Importación completada.");
        return 0;
    }
}