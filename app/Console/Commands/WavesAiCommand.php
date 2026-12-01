<?php

namespace App\Console\Commands;

use App\Services\WavesAiService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class WavesAiCommand extends Command
{
    protected $signature = 'scci:waves-ai {--limit=5 : Elementos por tipo en cada ejecución}';
    protected $description = 'Aplica los agentes de IA local a las tres olas de madurez';

    public function handle(): int
    {
        $ai = app(WavesAiService::class);
        $lim = max(1, (int) $this->option('limit'));

        $n = 0;
        foreach (DB::table('scci_trade_assessments')->orderByDesc('id')->limit($lim)->get() as $a) {
            if (DB::table('scci_ai_insights')->where('tipo', 'comercio')->where('referencia_id', $a->id)->exists()) continue;
            try { $ai->explicarEvaluacion((array) $a); $n++; } catch (\Throwable $e) {}
        }
        $this->info('Evaluaciones comerciales explicadas: ' . $n);

        $n = 0;
        foreach (DB::table('scci_invoice_exceptions')->where('estado', 'pendiente')->whereNull('notas')
            ->limit($lim)->pluck('id') as $id) {
            try { $ai->resolverExcepcion((int) $id); $n++; } catch (\Throwable $e) {}
        }
        $this->info('Excepciones diagnosticadas: ' . $n);

        $n = 0;
        foreach (DB::table('scci_rfq_bids')->where('puntaje', '>', 0)->whereNull('notas')
            ->select('event_id')->distinct()->limit($lim)->pluck('event_id') as $id) {
            try { $ai->justificarAdjudicacion((int) $id); $n++; } catch (\Throwable $e) {}
        }
        $this->info('Adjudicaciones justificadas: ' . $n);

        $n = 0;
        foreach (DB::table('scci_risk_findings')->where('estado', 'abierto')->whereNull('evidencia')
            ->limit($lim)->pluck('id') as $id) {
            try { $ai->clasificarHallazgo((int) $id); $n++; } catch (\Throwable $e) {}
        }
        $this->info('Hallazgos evaluados: ' . $n);

        $n = 0;
        foreach (DB::table('Descripcion Contrato')->select('Id Ctto')->distinct()->limit($lim)->pluck('Id Ctto') as $id) {
            try { $n += $ai->extraerObligaciones((int) $id); } catch (\Throwable $e) {}
        }
        $this->info('Obligaciones extraídas: ' . $n);

        try { $ai->resumenSpend((int) date('Y')); } catch (\Throwable $e) {}
        $this->info('Resumen de gasto generado.');
        return self::SUCCESS;
    }
}
