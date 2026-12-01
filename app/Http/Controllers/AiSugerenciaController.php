<?php

namespace App\Http\Controllers;

use App\Models\AiSugerencia;
use App\Services\AutoCorreccionService;
use App\Services\AiScopeService;
use Illuminate\Http\Request;

class AiSugerenciaController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request)
    {
        $q = AiSugerencia::query();
        $tablas = AiScopeService::tablesFor(auth()->user());
        if (!AiScopeService::isAdmin(auth()->user()) && $tablas && !in_array('*', $tablas, true)) {
            $q->whereIn('tabla', $tablas);
        }
        if ($request->filled('estado')) {
            $q->where('estado', $request->estado);
        } else {
            $q->where('estado', 'pendiente');
        }
        if ($request->filled('tipo')) {
            $q->where('tipo', $request->tipo);
        }
        $sugerencias = $q->orderByDesc('confianza')->orderByDesc('id')->paginate(25)->withQueryString();
        $base = AiSugerencia::query();
        if (!AiScopeService::isAdmin(auth()->user()) && $tablas && !in_array('*', $tablas, true)) {
            $base->whereIn('tabla', $tablas);
        }
        $conteo = [
            'pendientes' => (clone $base)->pendientes()->count(),
            'aplicadas' => (clone $base)->where('estado', 'aplicada')->count(),
            'rechazadas' => (clone $base)->where('estado', 'rechazada')->count(),
        ];
        return view('ai.sugerencias', compact('sugerencias', 'conteo'));
    }

    public function analizar()
    {
        $r = app(AutoCorreccionService::class)->analyze();
        return redirect()->route('ai.sugerencias.index')
            ->with('success', "Análisis completado: {$r['nuevas']} nuevas propuestas. {$r['pendientes']} pendientes de revisión.");
    }

    /** Aplica sin revisión solo las correcciones seguras y de alta confianza. */
    public function auto()
    {
        if (!AiScopeService::isAdmin(auth()->user())) {
            abort(403, 'Solo el administrador puede aplicar correcciones automáticas.');
        }
        $r = app(AutoCorreccionService::class)->applyAutomaticas(auth()->user()->Usuario ?? 'sistema');
        $cerradas = app(\App\Services\AnomalyService::class)->sincronizarResueltas();
        return back()->with('success', "Correcciones automáticas aplicadas: {$r['aplicadas']} de {$r['evaluadas']} evaluadas. Alertas cerradas: {$cerradas}.");
    }

    public function aplicar(Request $request)
    {
        $ids = $this->scopedIds(array_filter((array) $request->input('ids', [])));
        if (!$ids) return back()->with('error', 'Selecciona al menos una sugerencia de tu alcance.');
        $r = app(AutoCorreccionService::class)->apply($ids, auth()->user()->Usuario ?? 'sistema');
        return back()->with('success', "Aplicadas {$r['aplicadas']}. Omitidas {$r['omitidas']} (cambiaron desde el análisis).");
    }

    public function rechazar(Request $request)
    {
        $ids = $this->scopedIds(array_filter((array) $request->input('ids', [])));
        if (!$ids) return back()->with('error', 'Selecciona al menos una sugerencia de tu alcance.');
        $n = app(AutoCorreccionService::class)->reject($ids, auth()->user()->Usuario ?? 'sistema');
        return back()->with('success', "Rechazadas {$n} sugerencias.");
    }

    private function scopedIds(array $ids): array
    {
        $tablas = AiScopeService::tablesFor(auth()->user());
        if (AiScopeService::isAdmin(auth()->user()) || !$tablas || in_array('*', $tablas, true)) {
            return $ids;
        }
        return AiSugerencia::whereIn('id', $ids)->whereIn('tabla', $tablas)->pluck('id')->all();
    }
}
