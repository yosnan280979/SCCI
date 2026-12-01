<?php

namespace App\Console\Commands;

use App\Services\AutoCorreccionService;
use Illuminate\Console\Command;

class AutoCorregirDatos extends Command
{
    protected $signature = 'scci:autocorregir-datos {--solo-analizar : No aplica correcciones automáticas}';
    protected $description = 'Genera propuestas de IA y aplica automáticamente las correcciones seguras';

    public function handle(): int
    {
        $servicio = app(AutoCorreccionService::class);
        $r = $servicio->analyze();
        $this->info("Nuevas propuestas: {$r['nuevas']} · Pendientes: {$r['pendientes']}");

        if ($this->option('solo-analizar')) {
            $this->comment('Modo análisis: no se aplicaron correcciones.');
            return self::SUCCESS;
        }

        $a = $servicio->applyAutomaticas('sistema');
        $this->info("Correcciones automáticas: {$a['aplicadas']} aplicadas de {$a['evaluadas']} evaluadas · Omitidas {$a['omitidas']}");
        $cerradas = app(\App\Services\AnomalyService::class)->sincronizarResueltas();
        $this->info("Alertas cerradas automáticamente: {$cerradas}");
        $this->comment('El resto se revisa en /ai/sugerencias');
        return self::SUCCESS;
    }
}
