<?php

namespace App\Http\Controllers;

use App\Services\TradeComplianceService;
use App\Services\WavesAiService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class WavesAiController extends Controller
{
    public function __construct() { $this->middleware('auth'); }

    public function index()
    {
        $insights = DB::table('scci_ai_insights')->orderByDesc('id')->limit(80)->get();
        $pendientes = [
            'evaluaciones' => DB::table('scci_trade_assessments')->where('decision', 'not like', '%IA:%')->count(),
            'excepciones' => DB::table('scci_invoice_exceptions')->where('estado', 'pendiente')->whereNull('notas')->count(),
            'ofertas' => DB::table('scci_rfq_bids')->where('puntaje', '>', 0)->whereNull('notas')->count(),
            'hallazgos' => DB::table('scci_risk_findings')->where('estado', 'abierto')->whereNull('evidencia')->count(),
        ];
        return view('waves.ai', compact('insights', 'pendientes'));
    }

    public function clasificar(Request $r)
    {
        $v = $r->validate(['descripcion' => 'required|string|max:250', 'pais_origen' => 'nullable|string|max:80']);
        $res = app(WavesAiService::class)->clasificarHs($v['descripcion'], $v['pais_origen'] ?? null);
        app(TradeComplianceService::class)->assess([
            'descripcion' => $v['descripcion'], 'pais_origen' => $v['pais_origen'] ?? null,
            'hs_code' => $res['codigo'], 'valor_cuc' => (float) $r->input('valor_cuc', 0),
        ], auth()->user()->Usuario ?? 'sistema');
        return back()->with('success', 'HS ' . ($res['codigo'] ?? 'sin código') . ' · ' . $res['razon']);
    }

    public function obligaciones(Request $r)
    {
        $v = $r->validate(['contrato_id' => 'required|integer']);
        $n = app(WavesAiService::class)->extraerObligaciones((int) $v['contrato_id']);
        return back()->with('success', $n ? "{$n} obligaciones extraídas por IA." : 'No se extrajeron obligaciones (IA no disponible o sin detalle).');
    }

    public function excepcion(Request $r)
    {
        $v = $r->validate(['exception_id' => 'required|integer']);
        $t = app(WavesAiService::class)->resolverExcepcion((int) $v['exception_id']);
        return back()->with('success', $t ? 'Excepción diagnosticada por IA.' : 'IA no disponible.');
    }

    public function adjudicacion(Request $r)
    {
        $v = $r->validate(['event_id' => 'required|integer']);
        $t = app(WavesAiService::class)->justificarAdjudicacion((int) $v['event_id']);
        return back()->with('success', $t ? 'Adjudicación justificada por IA.' : 'IA no disponible.');
    }

    public function riesgo(Request $r)
    {
        $v = $r->validate(['finding_id' => 'required|integer']);
        $t = app(WavesAiService::class)->clasificarHallazgo((int) $v['finding_id']);
        return back()->with('success', $t ? 'Hallazgo evaluado por IA.' : 'IA no disponible.');
    }

    public function spend(Request $r)
    {
        $anio = (int) $r->input('anio', date('Y'));
        $t = app(WavesAiService::class)->resumenSpend($anio);
        return back()->with('success', $t ? 'Resumen generado por IA.' : 'IA no disponible o sin datos.');
    }
}
