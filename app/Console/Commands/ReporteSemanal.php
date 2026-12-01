<?php

namespace App\Console\Commands;

use App\Services\CommercialIntelligenceService;
use App\Services\LocalAiService;
use App\Services\RecipientService;
use Illuminate\Console\Command;

class ReporteSemanal extends Command
{
    protected $signature = 'scci:reporte-semanal {--ia : Redactar el resumen con el modelo local}';
    protected $description = 'Envia un informe ejecutivo semanal por correo';

    public function handle(): int
    {
        $r = app(CommercialIntelligenceService::class)->getOverview()['resumen'];
        $base = sprintf(
            "SCCI · Informe semanal\n\nSolicitudes: %s (%s%% aprobadas)\nContratos: %s por %s USD\nTicket promedio: %s USD\nClientes: %s | Proveedores: %s\nB/L: %s | Contenedores: %s\nAlertas IA abiertas: %s",
            number_format($r['total_solicitudes'], 0, ',', '.'),
            $r['tasa_aprobacion'],
            number_format($r['total_contratos'], 0, ',', '.'),
            number_format($r['valor_contratos_cuc'], 0, ',', '.'),
            number_format($r['ticket_promedio_cuc'], 0, ',', '.'),
            number_format($r['total_clientes'], 0, ',', '.'),
            number_format($r['total_proveedores'], 0, ',', '.'),
            number_format($r['total_bl'], 0, ',', '.'),
            number_format($r['total_contenedores'], 0, ',', '.'),
            \App\Models\AiAlerta::conteoAbiertas()
        );

        $cuerpo = $base;
        if ($this->option('ia') && app(LocalAiService::class)->available()) {
            $resp = app(LocalAiService::class)->chat([
                ['role' => 'system', 'content' => 'Redacta un párrafo ejecutivo breve en español para la dirección, usando solo estos datos. No inventes cifras.'],
                ['role' => 'user', 'content' => $base],
            ], [], 220);
            $texto = $resp['choices'][0]['message']['content'] ?? '';
            if (trim((string) $texto) !== '') $cuerpo = $texto . "\n\n" . $base;
        }

        $porter = app(RecipientService::class);
        $res = $porter->queue($porter->for('general'), 'SCCI - Informe semanal', $cuerpo);
        $this->info('Informe enviado a ' . count($res['enviados']) . ' destinatarios'
            . (count($res['fallidos']) ? ' · fallidos: ' . count($res['fallidos']) : ''));
        return self::SUCCESS;
    }
}
