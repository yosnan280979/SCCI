<?php

namespace App\Console\Commands;

use App\Services\CompetitiveAdvantageService;
use App\Services\WorkflowService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class VentajaCommand extends Command
{
    protected $signature = 'scci:ventaja {--full : También recalcula calidad de datos y benchmarks}';
    protected $description = 'Genera alertas predictivas, ejecuta playbooks y notifica casos excepcionales';

    public function handle(): int
    {
        $svc = app(CompetitiveAdvantageService::class);
        $wf = app(WorkflowService::class);

        $before = Schema::hasTable('scci_predictive_alerts') ? DB::table('scci_predictive_alerts')->count() : 0;
        $res = $svc->generatePredictiveAlerts();
        $this->info('Alertas predictivas creadas: ' . ($res['created'] ?? 0));

        // Ejecutar playbooks para alertas de alto riesgo abiertas
        $playbooks = 0;
        if (Schema::hasTable('scci_predictive_alerts') && Schema::hasTable('scci_exception_playbooks')) {
            $high = DB::table('scci_predictive_alerts')
                ->where('estado', 'abierta')->where('riesgo', '>=', 70)
                ->where('created_at', '>=', now()->subDay())
                ->get();
            foreach ($high as $a) {
                $already = DB::table('scci_exception_events')
                    ->where('disparador', 'alerta_alto_riesgo')
                    ->where('entidad_tipo', $a->entidad_tipo)
                    ->where('entidad_id', $a->entidad_id)
                    ->where('created_at', '>=', now()->subDay())
                    ->exists();
                if ($already) continue;
                $playbooks += $svc->runExceptionPlaybooks('alerta_alto_riesgo', $a->entidad_tipo, $a->entidad_id, [
                    'alerta_id' => $a->id, 'tipo' => $a->tipo, 'riesgo' => $a->riesgo, 'titulo' => $a->titulo,
                ]);
            }
        }
        $this->info('Playbooks ejecutados: ' . $playbooks);

        // Auto-resolución IA: crea borradores/acciones y marca en_proceso/resuelto
        $auto = ['drafts'=>0,'resueltas'=>0,'procesadas'=>0,'omitidas'=>0];
        try { $auto = $svc->autoResolveAlerts(40); } catch (\Throwable $e) { $this->warn('Auto-resolve: ' . $e->getMessage()); }
        $this->info('Auto-resueltas IA: ' . ($auto['resueltas'] ?? 0) . ', Borradores IA: ' . ($auto['drafts'] ?? 0));

        // Notificar excepciones (alertas alto riesgo nuevas)
        $notificados = 0;
        if (Schema::hasTable('scci_predictive_alerts')) {
            $nuevas = DB::table('scci_predictive_alerts')
                ->where('estado', 'abierta')->where('riesgo', '>=', 70)
                ->where('created_at', '>=', now()->subMinutes(70))
                ->orderByDesc('riesgo')->limit(20)->get();
            $admins = DB::table('Nomenclador Usuarios')->where('Activo', 1)->where('Id Tipo Usuario', 1)->pluck('Usuario');
            foreach ($nuevas as $a) {
                foreach ($admins as $u) {
                    $exists = DB::table('notifications')
                        ->where('notifiable_id', $u)
                        ->where('data', 'like', '%"alerta_id":' . $a->id . '%')
                        ->where('created_at', '>=', now()->subDay())
                        ->exists();
                    if ($exists) continue;
                    try {
                        $wf->notificar($u, '[Alerta predictiva] ' . $a->titulo . ' (riesgo ' . (int) $a->riesgo . '%)', '/ventaja');
                        $notificados++;
                    } catch (\Throwable $e) {}
                }
            }
        }
        $this->info('Notificaciones enviadas: ' . $notificados);

        if ($this->option('full')) {
            try { $q = $svc->computeDataQuality(); $this->info('Calidad de datos: ' . json_encode($q)); } catch (\Throwable $e) { $this->warn('Calidad: ' . $e->getMessage()); }
            try { $b = $svc->computeBenchmarks(); $this->info('Benchmarks: ' . json_encode($b)); } catch (\Throwable $e) { $this->warn('Benchmarks: ' . $e->getMessage()); }
        }

        $after = Schema::hasTable('scci_predictive_alerts') ? DB::table('scci_predictive_alerts')->count() : 0;
        $this->info('Total alertas: ' . $after . ' (antes ' . $before . ')');
        return self::SUCCESS;
    }
}
