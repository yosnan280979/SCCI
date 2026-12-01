<?php

namespace App\Console\Commands;

use App\Services\SemanticSearchService;
use Illuminate\Console\Command;

class IndexarBusqueda extends Command
{
    protected $signature = 'scci:indexar-busqueda';
    protected $description = 'Construye el indice semantico del buscador global';

    public function handle(): int
    {
        if (!app(SemanticSearchService::class)->available()) {
            $this->warn('Servicio de embeddings no disponible.');
            return self::FAILURE;
        }
        $n = app(SemanticSearchService::class)->build();
        $this->info("Registros indexados: {$n}");
        return self::SUCCESS;
    }
}
