<?php

namespace App\Console\Commands;

use App\Services\DeduplicacionService;
use Illuminate\Console\Command;

class RevisarDuplicados extends Command
{
    protected $signature = 'scci:revisar-duplicados';
    protected $description = 'La IA revisa clientes, proveedores y contratos en busqueda de duplicados';

    public function handle(): int
    {
        $r = app(DeduplicacionService::class)->analyze();
        $this->info("Nuevas propuestas: {$r['nuevas']} · Pendientes de revisión: {$r['pendientes']}");
        return self::SUCCESS;
    }
}
