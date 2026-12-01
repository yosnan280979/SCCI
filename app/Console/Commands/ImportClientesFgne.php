<?php

namespace App\Console\Commands;

use App\Imports\ClientesFgneImport;
use Illuminate\Console\Command;
use Maatwebsite\Excel\Facades\Excel;

class ImportClientesFgne extends Command
{
    protected $signature = 'import:clientes-fgne {file : Ruta del archivo Excel}';
    protected $description = 'Importa los datos del Excel de clientes FGNE (por índice)';

    public function handle()
    {
        $file = $this->argument('file');

        if (!file_exists($file)) {
            $this->error("Archivo no encontrado: $file");
            return 1;
        }

        $this->info("Importando $file ...");
        Excel::import(new ClientesFgneImport, $file);

        $this->info("✅ Importación completada.");
        return 0;
    }
}