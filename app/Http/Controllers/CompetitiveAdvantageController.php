<?php

namespace App\Http\Controllers;

use App\Services\CompetitiveAdvantageService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CompetitiveAdvantageController extends Controller
{
    public function __construct(private CompetitiveAdvantageService $svc) { $this->middleware('auth'); }

    public function index()
    {
        $alerts = DB::table('scci_predictive_alerts')->orderByDesc('id')->limit(50)->get();
        $drafts = DB::table('scci_ai_drafts')->orderByDesc('id')->limit(30)->get();
        $rules = DB::table('scci_compliance_rules')->orderByDesc('id')->limit(30)->get();
        $checks = DB::table('scci_compliance_checks')->orderByDesc('id')->limit(30)->get();
        $dossiers = DB::table('scci_operation_dossiers')->orderByDesc('id')->limit(30)->get();
        $simulations = DB::table('scci_landed_cost_simulations')->orderByDesc('id')->limit(20)->get();
        $playbooks = DB::table('scci_exception_playbooks')->orderByDesc('id')->limit(20)->get();
        $playEvents = DB::table('scci_exception_events')->orderByDesc('id')->limit(20)->get();
        $quality = DB::table('scci_data_quality_scores')->orderByDesc('updated_at')->limit(60)->get()->map(function($q){
            $q->entidad_nombre = null;
            $q->entidad_email = null;
            if ($q->entidad_tipo === 'proveedor' && Schema::hasTable('Nomenclador Proveedores')) {
                $p = DB::table('Nomenclador Proveedores')->where('Id Proveedor', $q->entidad_id)->first();
                $q->entidad_nombre = $p->{'Proveedor'} ?? $p->nombre ?? null;
                $q->entidad_email = trim((string) ($p->{'Correo'} ?? $p->email ?? '')) ?: null;
            } elseif ($q->entidad_tipo === 'contrato' && Schema::hasTable('Contratos')) {
                $c = DB::table('Contratos')->where('Id Ctto', $q->entidad_id)->first();
                $q->entidad_nombre = $c->{'No Ctto'} ?? null;
            } elseif ($q->entidad_tipo === 'solicitud') {
                $tbl = Schema::hasTable('Solicitudes') ? 'Solicitudes' : (Schema::hasTable('Solicitud Pedido') ? 'Solicitud Pedido' : null);
                if ($tbl) { $s = DB::table($tbl)->where('Id Solicitud', $q->entidad_id)->first(); $q->entidad_nombre = $s->{'No Solicitud'} ?? null; }
            } elseif ($q->entidad_tipo === 'bl' && Schema::hasTable('aduana_bills_of_lading')) {
                $b = DB::table('aduana_bills_of_lading')->where('id', $q->entidad_id)->first();
                $q->entidad_nombre = $b->numero ?? null;
            } elseif ($q->entidad_tipo === 'cliente' && Schema::hasTable('Nomenclador Clientes')) {
                $c = DB::table('Nomenclador Clientes')->where('Id Cliente', $q->entidad_id)->first();
                $q->entidad_nombre = $c->Cliente ?? null;
            }
            $issues = json_decode($q->issues ?? '[]', true) ?: [];
            $map = [
                'email_invalido'=>'Email inválido','email_vacio'=>'Email vacío','nombre_vacio'=>'Nombre vacío','telefono_invalido'=>'Teléfono inválido',
                'no_contrato_vacio'=>'No. contrato vacío','proveedor_faltante'=>'Proveedor faltante','moneda_faltante'=>'Moneda faltante','valor_invalido'=>'Valor inválido','estado_inconsistente'=>'Estado inconsistente',
                'no_solicitud_vacio'=>'No. solicitud vacío','fecha_solicitud_faltante'=>'Fecha solicitud faltante','descripcion_vacia'=>'Descripción vacía','estado_faltante'=>'Estado faltante',
                'numero_bl_vacio'=>'Número B/L vacío','fecha_embarque_faltante'=>'Fecha embarque faltante','cliente_faltante'=>'Cliente faltante','fechas_incoherentes'=>'Fechas incoherentes',
            ];
            $q->issues_legibles = collect($issues)->map(function($i) use ($map){
                if (isset($map[$i])) return $map[$i];
                if (str_starts_with($i, 'email_invalido:')) return 'Email inválido (' . substr($i, strlen('email_invalido:')) . ')';
                if (str_starts_with($i, 'telefono_invalido:')) return 'Teléfono inválido (' . substr($i, strlen('telefono_invalido:')) . ')';
                return str_replace('_',' ', $i);
            })->implode(', ');
            return $q;
        });
        $qualityRuns = Schema::hasTable('scci_data_quality_runs') ? DB::table('scci_data_quality_runs')->orderByDesc('id')->limit(12)->get() : collect();
        $qualitySummary = collect();
        if ($qualityRuns->count()) {
            $last = json_decode($qualityRuns->first()->resumen ?? '{}', true) ?: [];
            foreach ($last as $k=>$v) $qualitySummary->push((object)['tipo'=>$k,'total'=>$v['total']??0,'con_issues'=>$v['con_issues']??0,'score'=>$v['score']??100]);
        }
        $benchmarks = DB::table('scci_benchmarks')->orderByDesc('updated_at')->limit(30)->get();
        $integrations = DB::table('scci_integrations')->orderByDesc('id')->get();
        $intEvents = DB::table('scci_integration_events')->orderByDesc('id')->limit(30)->get();
        $fieldOps = DB::table('scci_field_operations')->orderByDesc('id')->limit(30)->get();
        $scans = DB::table('scci_traceability_scans')->orderByDesc('id')->limit(30)->get();
        $portalUsers = DB::table('scci_supplier_portal_users')->orderByDesc('id')->limit(30)->get();
        $portalQuotes = DB::table('scci_supplier_portal_rfq_quotes')->orderByDesc('id')->limit(30)->get();
        $linajeTipo = request('linaje_tipo');
        $linajeId = request('linaje_id');
        $lq = DB::table('scci_data_lineage')->orderByDesc('id');
        if ($linajeTipo) $lq->where('entidad_tipo', $linajeTipo);
        if ($linajeId) $lq->where('entidad_id', $linajeId);
        $lineage = $lq->limit(60)->get();
        $traceTipo = request('trace_tipo');
        $traceId = request('trace_id');
        $trace = ($traceTipo && $traceId) ? $this->svc->traceEndToEnd($traceTipo, $traceId) : null;
        $reconciliations = Schema::hasTable('scci_reconciliations') ? DB::table('scci_reconciliations')->orderByRaw("FIELD(severidad,'alta','media','baja')")->orderByDesc('id')->limit(80)->get() : collect();
        $reconSummary = Schema::hasTable('scci_reconciliations') ? [
            'abiertos'=>DB::table('scci_reconciliations')->where('estado','abierto')->count(),
            'cerrados'=>DB::table('scci_reconciliations')->where('estado','cerrado')->count(),
            'alta'=>DB::table('scci_reconciliations')->where('estado','abierto')->where('severidad','alta')->count(),
        ] : ['abiertos'=>0,'cerrados'=>0,'alta'=>0];
        return view('ai.ventaja', compact('alerts','drafts','rules','checks','dossiers','simulations','playbooks','playEvents','quality','qualityRuns','qualitySummary','benchmarks','integrations','intEvents','fieldOps','scans','portalUsers','portalQuotes','lineage','linajeTipo','linajeId','trace','traceTipo','traceId','reconciliations','reconSummary'));
    }

    public function predict()
    {
        $r = $this->svc->generatePredictiveAlerts();
        return back()->with('success', 'Alertas predictivas generadas: ' . $r['created']);
    }

    public function alertStatus(Request $request, $id)
    {
        DB::table('scci_predictive_alerts')->where('id',$id)->update(['estado'=>$request->input('estado','cerrada'),'updated_at'=>now()]);
        return back()->with('success', 'Alerta actualizada.');
    }

    public function ruleStore(Request $request)
    {
        $data = $request->validate(['nombre'=>'required|string|max:120','objeto'=>'required|string','campo'=>'required|string','operador'=>'required|string','valor'=>'required|string','accion'=>'required|string','severidad'=>'required|string','mensaje'=>'nullable|string','activo'=>'nullable']);
        $data['activo'] = $request->boolean('activo', true);
        $data['created_at']=now(); $data['updated_at']=now();
        DB::table('scci_compliance_rules')->insert($data);
        return back()->with('success', 'Regla de cumplimiento creada.');
    }

    public function ruleToggle($id)
    {
        $r = DB::table('scci_compliance_rules')->where('id',$id)->first();
        if ($r) DB::table('scci_compliance_rules')->where('id',$id)->update(['activo'=>$r->activo?0:1,'updated_at'=>now()]);
        return back();
    }

    public function simulateLandedCost(Request $request)
    {
        $data = $request->validate(['nombre'=>'nullable|string','valor_mercancia'=>'required|numeric','flete'=>'nullable|numeric','seguro'=>'nullable|numeric','otros'=>'nullable|numeric','arancel_pct'=>'nullable|numeric','impuesto_pct'=>'nullable|numeric','pais_origen'=>'nullable|string','incoterm'=>'nullable|string']);
        $r = $this->svc->landedCost($data);
        return back()->with('success', 'Simulación de costo en destino creada. Total: $' . number_format($r['total'],2));
    }

    public function draftStore(Request $request)
    {
        $data = $request->validate(['tipo'=>'required|string','titulo'=>'required|string','contenido'=>'required|string']);
        $id = $this->svc->createDraft($data['tipo'], $data['titulo'], $data['contenido'], [], $request->input('entidad_tipo'), $request->input('entidad_id'));
        $this->svc->recordLineage($request->input('entidad_tipo') ?: 'ai_draft', $request->input('entidad_id') ?: $id, 'scci_ai_drafts', 'Borrador IA creado', ['draft_id'=>$id,'tipo'=>$data['tipo']]);
        return back()->with('success', 'Borrador creado. Requiere aprobación humana antes de ejecutarse.');
    }

    public function draftApprove($id)
    {
        $r = $this->svc->approveDraft((int)$id, true);
        $msg = $r['executed'] ? ('Borrador aprobado y ejecutado: '.($r['action'] ?? '')) : 'Borrador aprobado.';
        if (!empty($r['message']) && !$r['executed'] && ($r['action'] ?? null)) $msg .= ' ('.$r['message'].')';
        return back()->with('success', $msg);
    }
    public function draftReject($id)
    {
        $this->svc->approveDraft((int)$id, false);
        return back()->with('success', 'Borrador rechazado.');
    }

    public function playbookStore(Request $request)
    {
        $data = $request->validate(['nombre'=>'required|string','disparador'=>'required|string','descripcion'=>'nullable|string','activo'=>'nullable']);
        $acciones = [];
        if ($request->filled('accion_tipo')) {
            $acciones[] = ['tipo'=>$request->input('accion_tipo'),'titulo'=>$request->input('accion_titulo'),'aprobador'=>$request->input('accion_aprobador'),'dias'=>(int)$request->input('accion_dias',2)];
        }
        DB::table('scci_exception_playbooks')->insert([
            'nombre'=>$data['nombre'],'disparador'=>$data['disparador'],'descripcion'=>$data['descripcion'] ?? null,
            'acciones'=>json_encode($acciones, JSON_UNESCAPED_UNICODE),'activo'=>$request->boolean('activo',true),
            'created_at'=>now(),'updated_at'=>now(),
        ]);
        return back()->with('success', 'Playbook de excepción creado.');
    }

    public function playbookRun(Request $request)
    {
        $n = $this->svc->runExceptionPlaybooks($request->input('disparador','manual'),'manual',null,['usuario'=>auth()->user()->Usuario ?? 'sistema']);
        return back()->with('success', "Playbooks ejecutados: {$n}");
    }

    public function qualityCompute()
    {
        $r = $this->svc->computeDataQuality();
        \App\Services\AuditService::log('quality_compute','data_quality',null,null,$r);
        return back()->with('success', 'Calidad de datos calculada: ' . json_encode($r, JSON_UNESCAPED_UNICODE));
    }

    public function benchmarkCompute()
    {
        $r = $this->svc->computeBenchmarks();
        \App\Services\AuditService::log('benchmark_compute','benchmark',null,null,['ok'=>true]);
        return back()->with('success', 'Benchmarks calculados.');
    }

    public function reconciliationCompute()
    {
        $r = $this->svc->computeReconciliations();
        \App\Services\AuditService::log('reconciliation_compute','reconciliation',null,null,$r);
        $msg = 'Conciliación calculada: ' . ($r['total'] ?? 0) . ' diferencias detectadas, ' . ($r['abiertos'] ?? 0) . ' abiertas.';
        return back()->with('success', $msg);
    }

    public function reconciliationResolve(Request $request, $id)
    {
        $data = $request->validate([
            'estado' => 'required|in:abierto,en_proceso,cerrado,ignorado',
            'asignado_a' => 'nullable|string|max:120',
            'motivo_cierre' => 'nullable|string|max:255',
            'evidencia' => 'nullable|string|max:2000',
        ]);
        $before = DB::table('scci_reconciliations')->where('id',$id)->first();
        $payload = [
            'estado'=>$data['estado'],
            'asignado_a'=>$data['asignado_a'] ?? ($before->asignado_a ?? null),
            'motivo_cierre'=>$data['motivo_cierre'] ?? null,
            'evidencia'=>$data['evidencia'] ?? null,
            'resolved_at'=>in_array($data['estado'],['cerrado','ignorado']) ? now() : null,
            'resolved_by'=>in_array($data['estado'],['cerrado','ignorado']) ? (auth()->user()->Usuario ?? 'sistema') : null,
            'updated_at'=>now(),
        ];
        DB::table('scci_reconciliations')->where('id',$id)->update($payload);
        \App\Services\AuditService::log('reconciliation_resolve','reconciliation',$id,$before,$payload);
        return back()->with('success', 'Conciliación actualizada.');
    }

    public function sloDashboard()
    {
        $latest = \Illuminate\Support\Facades\Schema::hasTable('observabilidad')
            ? DB::table('observabilidad')->where('tipo','slo_check')->orderByDesc('id')->first() : null;
        $history = \Illuminate\Support\Facades\Schema::hasTable('observabilidad')
            ? DB::table('observabilidad')->where('tipo','slo_check')->orderByDesc('id')->limit(20)->get() : collect();
        return view('ai.slo', compact('latest','history'));
    }

    public function sloRun()
    {
        \Illuminate\Support\Facades\Artisan::call('scci:slo-check');
        return back()->with('success', 'SLO check ejecutado.');
    }

    public function integrationStore(Request $request)
    {
        $data = $request->validate(['nombre'=>'required|string','tipo'=>'required|string','direccion'=>'required|string','endpoint'=>'nullable|string','activo'=>'nullable']);
        $id = DB::table('scci_integrations')->insertGetId([
            'nombre'=>$data['nombre'],'tipo'=>$data['tipo'],'direccion'=>$data['direccion'],
            'endpoint'=>$data['endpoint'] ?? null,'token'=>Str::random(40),
            'activo'=>$request->boolean('activo',true),'created_at'=>now(),'updated_at'=>now(),
        ]);
        $this->svc->recordLineage('integracion', $id, 'scci_integrations', 'Integración registrada', ['nombre'=>$data['nombre'],'tipo'=>$data['tipo']]);
        return back()->with('success', 'Integración registrada.');
    }

    public function integrationToggle($id)
    {
        $r = DB::table('scci_integrations')->where('id',$id)->first();
        if ($r) DB::table('scci_integrations')->where('id',$id)->update(['activo'=>$r->activo?0:1,'updated_at'=>now()]);
        return back();
    }

    public function fieldOpStore(Request $request)
    {
        $data = $request->validate(['tipo'=>'required|string','referencia_tipo'=>'nullable|string','referencia_id'=>'nullable|integer','estado'=>'required|string','latitud'=>'nullable|numeric','longitud'=>'nullable|numeric','notas'=>'nullable|string']);
        $data['inspector'] = auth()->user()->Usuario ?? 'sistema';
        $data['payload'] = json_encode($request->except('_token'), JSON_UNESCAPED_UNICODE);
        $data['fecha'] = now(); $data['sync_estado'] = 'pendiente'; $data['created_at']=now(); $data['updated_at']=now();
        $id = DB::table('scci_field_operations')->insertGetId($data);
        $this->svc->addDossier($data['referencia_tipo'] ?: 'field_op', $data['referencia_id'] ?: $id, 'operacion_campo', $data);
        return back()->with('success', 'Operación de campo registrada (lista para sync offline).');
    }

    public function scanStore(Request $request)
    {
        $data = $request->validate(['codigo'=>'required|string','tipo'=>'required|string','entidad_tipo'=>'nullable|string','entidad_id'=>'nullable|integer','ubicacion'=>'nullable|string','resultado'=>'nullable|string']);
        $data['usuario'] = auth()->user()->Usuario ?? 'sistema';
        $data['created_at']=now(); $data['updated_at']=now();
        $scanId = DB::table('scci_traceability_scans')->insertGetId($data);
        $this->svc->recordLineage($data['entidad_tipo'] ?: 'scan', $data['entidad_id'] ?: $scanId, 'scci_traceability_scans', 'Escaneo de trazabilidad', ['codigo'=>$data['codigo'],'tipo'=>$data['tipo']]);
        $this->svc->addDossier($data['entidad_tipo'] ?: 'scan', $data['entidad_id'] ?: 0, 'trazabilidad_scan', $data);
        return back()->with('success', 'Escaneo de trazabilidad registrado.');
    }

    public function dossierStore(Request $request)
    {
        $data = $request->validate(['entidad_tipo'=>'required|string','entidad_id'=>'required|integer','evento'=>'required|string','documento'=>'nullable|string']);
        $this->svc->addDossier($data['entidad_tipo'],$data['entidad_id'],$data['evento'],[], $data['documento'] ?? null);
        return back()->with('success', 'Evento agregado al expediente con cadena de custodia.');
    }
}
