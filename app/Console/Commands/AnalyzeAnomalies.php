<?php

namespace App\Console\Commands;

use App\Models\AiAlerta;
use App\Services\AnomalyService;
use App\Services\RecipientService;
use Illuminate\Console\Command;

class AnalyzeAnomalies extends Command
{
    protected $signature = 'scci:analizar-anomalias {--notify : Enviar correo con el resumen}';
    protected $description = 'Detecta anomalias y genera alertas predictivas';

    public function handle(): int
    {
        $r = app(AnomalyService::class)->analyze();
        $this->info("Nuevas alertas: {$r['creadas']} · Abiertas: {$r['abiertas']}");

        if ($this->option('notify') && $r['creadas'] > 0) {
            $porter = app(RecipientService::class);
            $porModulo = AiAlerta::abiertas()->select('modulo', 'titulo', 'mensaje')
                ->get()->groupBy('modulo');
            foreach ($porModulo as $modulo => $alertas) {
                $lineas = $alertas->take(10)->map(fn($a) => '• ' . $a->titulo . ': ' . $a->mensaje)->all();
                $cuerpo = "SCCI · Alertas del módulo {$modulo}\n\n" . implode("\n", $lineas)
                    . "\n\nTotal abiertas: {$r['abiertas']}. Revise Anomalías e IA.";
                $res = $porter->queue(
                    $porter->for($modulo),
                    "SCCI - Alertas de {$modulo}",
                    $cuerpo
                );
                $this->info("Módulo {$modulo}: " . count($res['enviados']) . " correos enviados"
                    . (count($res['fallidos']) ? ', ' . count($res['fallidos']) . ' fallidos' : ''));
            }
        }
        return self::SUCCESS;
    }
}
