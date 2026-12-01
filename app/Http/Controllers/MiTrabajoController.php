<?php

namespace App\Http\Controllers;

use App\Models\AiAlerta;
use App\Models\AiDuplicado;
use App\Models\AiSugerencia;
use App\Models\Aprobacion;
use App\Services\AiScopeService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MiTrabajoController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $user = auth()->user();
        $admin = AiScopeService::isAdmin($user);

        $aprobaciones = Aprobacion::pendientes()
            ->when(!$admin, fn($q) => $q->where('aprobador', $user->Usuario)->orWhere('solicitado_por', $user->Usuario))
            ->orderByDesc('id')->limit(8)->get();
        $alertasQ = AiAlerta::abiertas()
            ->when(!$admin && !in_array('*', AiScopeService::modulesFor($user), true),
                fn($q) => $q->whereIn('modulo', AiScopeService::modulesFor($user)));
        $conteoAlertas = (clone $alertasQ)->count();
        $alertas = (clone $alertasQ)->orderByDesc('id')->limit(8)->get();
        $vencimientos = DB::table('Nomenclador Proveedores')
            ->whereNotNull('Vigencia CC')
            ->whereBetween('Vigencia CC', [now()->toDateTimeString(), now()->addDays(30)->toDateTimeString()])
            ->orderBy('Vigencia CC')->limit(8)
            ->get(['Id Proveedor', 'Proveedor', 'Vigencia CC'])
            ->map(fn($v) => ['id' => $v->{'Id Proveedor'}, 'proveedor' => $v->Proveedor, 'vigencia' => $v->{'Vigencia CC'}])->all();
        $blIncompletos = DB::table('aduana_bills_of_lading')->whereNull('deleted_at')
            ->where(function ($q) {
                $q->whereNull('cliente_id')->orWhereNull('proveedor_id')
                  ->orWhereNull('pais_origen')->orWhere('pais_origen', '')
                  ->orWhereNull('producto')->orWhere('producto', '');
            })->orderByDesc('id')->limit(8)
            ->get(['id', 'numero', 'cliente_id', 'proveedor_id', 'pais_origen', 'producto']);
        $sugerencias = AiSugerencia::pendientes()
            ->when(!$admin && AiScopeService::tablesFor($user) && !in_array('*', AiScopeService::tablesFor($user), true),
                fn($q) => $q->whereIn('tabla', AiScopeService::tablesFor($user)))
            ->orderByDesc('confianza')->limit(8)->get();
        $duplicados = $admin ? AiDuplicado::pendientes()->orderByDesc('id')->limit(8)->get() : collect();

        $tareas = \Illuminate\Support\Facades\Schema::hasTable('scci_workflow_tasks')
            ? DB::table('scci_workflow_tasks')->whereIn('estado',['pendiente','en_progreso','vencida'])
                ->when(!$admin, fn($q)=>$q->where('aprobador', $user->Usuario))
                ->orderByRaw("FIELD(estado,'vencida','pendiente','en_progreso')")->orderBy('fecha_limite')->limit(8)->get()
            : collect();
        $borradores = \Illuminate\Support\Facades\Schema::hasTable('scci_ai_drafts')
            ? DB::table('scci_ai_drafts')->where('estado','pendiente')->orderByDesc('id')->limit(8)->get()
            : collect();
        $reconAbiertas = \Illuminate\Support\Facades\Schema::hasTable('scci_reconciliations')
            ? DB::table('scci_reconciliations')->where('estado','abierto')->orderByRaw("FIELD(severidad,'alta','media','baja')")->limit(8)->get()
            : collect();

        $conteo = [
            'aprobaciones' => Aprobacion::pendientes()->when(!$admin, fn($q) => $q->where('aprobador', $user->Usuario)->orWhere('solicitado_por', $user->Usuario))->count(),
            'alertas' => $conteoAlertas,
            'vencimientos' => DB::table('Nomenclador Proveedores')->whereNotNull('Vigencia CC')
                ->whereBetween('Vigencia CC', [now()->toDateTimeString(), now()->addDays(30)->toDateTimeString()])->count(),
            'bl' => DB::table('aduana_bills_of_lading')->whereNull('deleted_at')
                ->where(function ($q) {
                    $q->whereNull('cliente_id')->orWhereNull('proveedor_id')
                      ->orWhereNull('pais_origen')->orWhere('pais_origen', '')
                      ->orWhereNull('producto')->orWhere('producto', '');
                })->count(),
            'sugerencias' => AiSugerencia::pendientes()->count(),
            'duplicados' => AiDuplicado::pendientes()->count(),
            'tareas' => \Illuminate\Support\Facades\Schema::hasTable('scci_workflow_tasks') ? DB::table('scci_workflow_tasks')->whereIn('estado',['pendiente','en_progreso','vencida'])->when(!$admin, fn($q)=>$q->where('aprobador', $user->Usuario))->count() : 0,
            'borradores' => \Illuminate\Support\Facades\Schema::hasTable('scci_ai_drafts') ? DB::table('scci_ai_drafts')->where('estado','pendiente')->count() : 0,
            'reconciliacion' => \Illuminate\Support\Facades\Schema::hasTable('scci_reconciliations') ? DB::table('scci_reconciliations')->where('estado','abierto')->count() : 0,
        ];

        return view('mi-trabajo', compact('aprobaciones', 'alertas', 'vencimientos',
            'blIncompletos', 'sugerencias', 'duplicados', 'conteo', 'admin', 'tareas', 'borradores', 'reconAbiertas'));
    }
}
