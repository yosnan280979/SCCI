<?php

namespace App\Http\Controllers;

use App\Services\ContractLifecycleService;
use App\Services\ProcurementService;
use App\Services\SpendService;
use App\Services\SupplierRiskService;
use App\Services\TradeComplianceService;
use App\Services\WorkflowService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/** Módulos de las tres olas de madurez empresarial. */
class WavesController extends Controller
{
    public function __construct() { $this->middleware('auth'); }

    private function usuario(): string { return (string) (auth()->user()->Usuario ?? 'sistema'); }

    private function render(string $titulo, string $descripcion, array $secciones, array $formularios = [])
    {
        return view('waves.show', [
            'titulo' => $titulo, 'descripcion' => $descripcion,
            'secciones' => $secciones, 'formularios' => $formularios,
            'en' => session('scci_locale') === 'en',
        ]);
    }

    // ---------- Ola 1: cumplimiento comercial ----------
    public function cumplimiento()
    {
        $eval = DB::table('scci_trade_assessments')->orderByDesc('id')->limit(40)->get()
            ->map(fn($r) => [$r->created_at, $r->descripcion, $r->pais_origen, $r->landed_cost, $r->decision])->all();
        $screen = DB::table('scci_sanction_screens')->orderByDesc('id')->limit(40)->get()
            ->map(fn($r) => [$r->created_at, $r->nombre, $r->tipo, $r->resultado, $r->coincidencia])->all();
        $lic = DB::table('scci_trade_licenses')->orderBy('fecha_vencimiento')->limit(40)->get()
            ->map(fn($r) => [$r->numero, $r->tipo, $r->entidad, $r->fecha_vencimiento, $r->estado])->all();
        $hs = DB::table('scci_hs_codes')->where('activo', 1)->orderBy('codigo')->get()
            ->map(fn($r) => [$r->codigo, $r->descripcion, $r->arancel_cuc, $r->arancel_cup])->all();
        return $this->render('Cumplimiento comercial', 'Clasificación HS, aranceles, costo de importación y cribado de sanciones.', [
            ['titulo' => 'Evaluaciones', 'columnas' => ['Fecha', 'Descripción', 'Origen', 'Costo total (CUC)', 'Decisión'], 'filas' => $eval],
            ['titulo' => 'Cribados', 'columnas' => ['Fecha', 'Nombre', 'Tipo', 'Resultado', 'Coincidencia'], 'filas' => $screen],
            ['titulo' => 'Licencias y permisos', 'columnas' => ['Número', 'Tipo', 'Entidad', 'Vence', 'Estado'], 'filas' => $lic],
            ['titulo' => 'Catálogo HS', 'columnas' => ['Código', 'Descripción', 'Arancel CUC %', 'Arancel CUP %'], 'filas' => $hs],
        ], [
            ['titulo' => 'Evaluar importación', 'action' => route('waves.assess'), 'boton' => 'Calcular', 'campos' => [
                ['name' => 'descripcion', 'label' => 'Producto o descripción', 'col' => 4, 'required' => true],
                ['name' => 'valor_cuc', 'label' => 'Valor CUC', 'tipo' => 'number', 'col' => 2, 'required' => true],
                ['name' => 'pais_origen', 'label' => 'País de origen', 'col' => 2],
                ['name' => 'criterio_origen', 'label' => 'Criterio de origen', 'col' => 2],
                ['name' => 'hs_code', 'label' => 'Código HS (opcional)', 'col' => 2],
            ]],
            ['titulo' => 'Cribar entidad', 'action' => route('waves.screen'), 'boton' => 'Cribar', 'campos' => [
                ['name' => 'nombre', 'label' => 'Nombre a cribar', 'col' => 4, 'required' => true],
                ['name' => 'tipo', 'label' => 'Tipo', 'col' => 2, 'tipo' => 'select', 'opciones' => ['cliente' => 'Cliente', 'proveedor' => 'Proveedor', 'banco' => 'Banco', 'buque' => 'Buque']],
                ['name' => 'referencia_id', 'label' => 'ID referencia', 'tipo' => 'number', 'col' => 2],
            ]],
            ['titulo' => 'Registrar licencia', 'action' => route('waves.license'), 'boton' => 'Guardar', 'campos' => [
                ['name' => 'numero', 'label' => 'Número', 'col' => 2, 'required' => true],
                ['name' => 'tipo', 'label' => 'Tipo', 'col' => 2, 'required' => true],
                ['name' => 'entidad', 'label' => 'Entidad', 'col' => 3],
                ['name' => 'pais', 'label' => 'País', 'col' => 2],
                ['name' => 'fecha_vencimiento', 'label' => 'Vence', 'tipo' => 'date', 'col' => 3],
            ]],
        ]);
    }

    public function assess(Request $r)
    {
        $v = $r->validate(['descripcion' => 'required|string|max:250', 'valor_cuc' => 'required|numeric',
            'pais_origen' => 'nullable|string|max:80', 'criterio_origen' => 'nullable|string|max:120', 'hs_code' => 'nullable|string|max:20']);
        $res = app(TradeComplianceService::class)->assess($v, $this->usuario());
        return back()->with('success', 'Costo total: ' . number_format($res['landed_cost'], 2) . ' CUC · ' . $res['decision']);
    }

    public function screen(Request $r)
    {
        $v = $r->validate(['nombre' => 'required|string|max:200', 'tipo' => 'required|string|max:40', 'referencia_id' => 'nullable|integer']);
        $res = app(TradeComplianceService::class)->screen($v['nombre'], $v['tipo'], $v['referencia_id'] ?? null, $this->usuario());
        return back()->with($res['resultado'] === 'alerta' ? 'error' : 'success',
            $res['resultado'] === 'alerta' ? 'Alerta: ' . $res['coincidencia'] : 'Sin coincidencias en la lista local.');
    }

    public function license(Request $r)
    {
        $v = $r->validate(['numero' => 'required|string|max:60', 'tipo' => 'required|string|max:60',
            'entidad' => 'nullable|string|max:150', 'pais' => 'nullable|string|max:80', 'fecha_vencimiento' => 'nullable|date']);
        DB::table('scci_trade_licenses')->insert($v + ['created_at' => now(), 'updated_at' => now()]);
        return back()->with('success', 'Licencia registrada.');
    }

    // ---------- Ola 1: obligaciones contractuales ----------
    public function obligaciones()
    {
        $ob = app(ContractLifecycleService::class);
        $filas = collect($ob->obligacionesPendientes())->map(fn($r) => [
            '#' . $r->contrato_id, $r->titulo, $r->responsable, $r->fecha_limite, $r->estado,
        ])->all();
        $ren = collect($ob->renovacionesPendientes())->map(fn($r) => [
            '#' . $r->contrato_id, $r->fecha_renovacion, $r->preaviso_dias, $r->estado,
        ])->all();
        return $this->render('Obligaciones y renovaciones', 'Responsables, fechas límite, evidencia y renovaciones de contratos.', [
            ['titulo' => 'Obligaciones pendientes', 'columnas' => ['Contrato', 'Obligación', 'Responsable', 'Fecha límite', 'Estado'], 'filas' => $filas],
            ['titulo' => 'Renovaciones', 'columnas' => ['Contrato', 'Renovación', 'Preaviso (días)', 'Estado'], 'filas' => $ren],
        ], [
            ['titulo' => 'Nueva obligación', 'action' => route('waves.obligacion'), 'boton' => 'Guardar', 'campos' => [
                ['name' => 'contrato_id', 'label' => 'ID contrato', 'tipo' => 'number', 'col' => 2, 'required' => true],
                ['name' => 'titulo', 'label' => 'Obligación', 'col' => 4, 'required' => true],
                ['name' => 'responsable', 'label' => 'Responsable', 'col' => 2],
                ['name' => 'fecha_limite', 'label' => 'Fecha límite', 'tipo' => 'date', 'col' => 2],
                ['name' => 'dias_recordatorio', 'label' => 'Recordatorio (días)', 'tipo' => 'number', 'col' => 2],
            ]],
            ['titulo' => 'Nueva renovación', 'action' => route('waves.renovacion'), 'boton' => 'Guardar', 'campos' => [
                ['name' => 'contrato_id', 'label' => 'ID contrato', 'tipo' => 'number', 'col' => 3, 'required' => true],
                ['name' => 'fecha_renovacion', 'label' => 'Fecha renovación', 'tipo' => 'date', 'col' => 3, 'required' => true],
                ['name' => 'preaviso_dias', 'label' => 'Preaviso (días)', 'tipo' => 'number', 'col' => 3],
            ]],
        ]);
    }

    public function obligacion(Request $r)
    {
        $v = $r->validate(['contrato_id' => 'required|integer', 'titulo' => 'required|string|max:200',
            'responsable' => 'nullable|string|max:80', 'fecha_limite' => 'nullable|date', 'dias_recordatorio' => 'nullable|integer']);
        DB::table('scci_contract_obligations')->insert($v + ['created_at' => now(), 'updated_at' => now()]);
        return back()->with('success', 'Obligación registrada.');
    }

    public function renovacion(Request $r)
    {
        $v = $r->validate(['contrato_id' => 'required|integer', 'fecha_renovacion' => 'required|date', 'preaviso_dias' => 'nullable|integer']);
        DB::table('scci_contract_renewals')->insert($v + ['created_at' => now(), 'updated_at' => now()]);
        return back()->with('success', 'Renovación registrada.');
    }

    public function obligacionCompletar(int $id, Request $r)
    {
        app(ContractLifecycleService::class)->completar($id, $r->input('evidencia'), $this->usuario());
        return back()->with('success', 'Obligación marcada como completada.');
    }

    // ---------- Ola 2: compras ----------
    public function compras()
    {
        $pos = DB::table('scci_purchase_orders')->orderByDesc('id')->limit(40)->get()
            ->map(fn($r) => [$r->numero, $r->fecha, $r->proveedor_id, $r->estado, number_format($r->total, 2)])->all();
        $inv = DB::table('scci_invoices')->orderByDesc('id')->limit(40)->get()
            ->map(fn($r) => [$r->numero, $r->fecha, $r->proveedor_id, $r->valor, $r->estado])->all();
        $exc = DB::table('scci_invoice_exceptions')->orderByDesc('id')->limit(40)->get()
            ->map(fn($r) => ['#' . $r->invoice_id, $r->tipo, $r->diferencia, $r->estado])->all();
        return $this->render('Órdenes y facturación', 'Orden de compra, recepción, matching 2/3 vías y excepciones.', [
            ['titulo' => 'Órdenes de compra', 'columnas' => ['Número', 'Fecha', 'Proveedor ID', 'Estado', 'Total'], 'filas' => $pos],
            ['titulo' => 'Facturas', 'columnas' => ['Número', 'Fecha', 'Proveedor ID', 'Valor', 'Estado'], 'filas' => $inv],
            ['titulo' => 'Excepciones de matching', 'columnas' => ['Factura', 'Tipo', 'Diferencia', 'Estado'], 'filas' => $exc],
        ], [
            ['titulo' => 'Nueva orden de compra', 'action' => route('waves.po'), 'boton' => 'Crear OC', 'campos' => [
                ['name' => 'proveedor_id', 'label' => 'Proveedor ID', 'tipo' => 'number', 'col' => 2, 'required' => true],
                ['name' => 'contrato_id', 'label' => 'Contrato ID', 'tipo' => 'number', 'col' => 2],
                ['name' => 'solicitud_id', 'label' => 'Solicitud ID', 'tipo' => 'number', 'col' => 2],
                ['name' => 'producto', 'label' => 'Producto', 'col' => 3, 'required' => true],
                ['name' => 'cantidad', 'label' => 'Cantidad', 'tipo' => 'number', 'col' => 1, 'required' => true],
                ['name' => 'precio', 'label' => 'Precio', 'tipo' => 'number', 'col' => 2, 'required' => true],
            ]],
            ['titulo' => 'Registrar factura', 'action' => route('waves.invoice'), 'boton' => 'Guardar', 'campos' => [
                ['name' => 'numero', 'label' => 'Número', 'col' => 3, 'required' => true],
                ['name' => 'po_id', 'label' => 'OC ID', 'tipo' => 'number', 'col' => 2, 'required' => true],
                ['name' => 'proveedor_id', 'label' => 'Proveedor ID', 'tipo' => 'number', 'col' => 2],
                ['name' => 'valor', 'label' => 'Valor', 'tipo' => 'number', 'col' => 2, 'required' => true],
                ['name' => 'fecha', 'label' => 'Fecha', 'tipo' => 'date', 'col' => 3],
            ]],
        ]);
    }

    public function po(Request $r)
    {
        $v = $r->validate(['proveedor_id' => 'required|integer', 'contrato_id' => 'nullable|integer',
            'solicitud_id' => 'nullable|integer', 'producto' => 'required|string|max:200',
            'cantidad' => 'required|numeric', 'precio' => 'required|numeric']);
        $id = app(ProcurementService::class)->crearOrden($v + ['items' => [[
            'producto' => $v['producto'], 'cantidad' => $v['cantidad'], 'precio' => $v['precio'],
        ]]], $this->usuario());
        return back()->with('success', 'Orden de compra #' . $id . ' creada.');
    }

    public function invoice(Request $r)
    {
        $v = $r->validate(['numero' => 'required|string|max:60', 'po_id' => 'required|integer',
            'proveedor_id' => 'nullable|integer', 'valor' => 'required|numeric', 'fecha' => 'nullable|date']);
        $id = DB::table('scci_invoices')->insertGetId([
            'numero' => $v['numero'], 'po_id' => $v['po_id'], 'proveedor_id' => $v['proveedor_id'] ?? null,
            'valor' => $v['valor'], 'fecha' => $v['fecha'] ?? now()->toDateString(),
            'created_at' => now(), 'updated_at' => now(),
        ]);
        return back()->with('success', 'Factura registrada. ID ' . $id);
    }

    public function match(int $id)
    {
        $res = app(ProcurementService::class)->matching($id);
        return back()->with($res['estado'] === 'conciliada' ? 'success' : 'error',
            'Matching: ' . $res['estado'] . ' · diferencia ' . number_format($res['diferencia'], 2));
    }

    public function receive(int $id, Request $r)
    {
        app(ProcurementService::class)->recibir([
            'po_id' => $id, 'recibido_por' => $this->usuario(),
            'items' => $r->input('items', []),
        ]);
        return back()->with('success', 'Recepción registrada.');
    }

    // ---------- Ola 2: sourcing ----------
    public function sourcing()
    {
        $ev = DB::table('scci_rfq_events')->orderByDesc('id')->limit(40)->get()
            ->map(fn($r) => [$r->numero, $r->titulo, $r->categoria, $r->fecha_limite, $r->estado])->all();
        $bids = DB::table('scci_rfq_bids')->orderByDesc('puntaje')->limit(40)->get()
            ->map(fn($r) => [$r->event_id, $r->proveedor ?: ('#' . $r->proveedor_id), $r->precio, $r->plazo_dias, $r->puntaje, $r->ganador ? 'Sí' : 'No'])->all();
        return $this->render('Sourcing y adjudicación', 'Eventos RFQ/RFP, ofertas comparables y puntaje de adjudicación.', [
            ['titulo' => 'Eventos', 'columnas' => ['Número', 'Título', 'Categoría', 'Fecha límite', 'Estado'], 'filas' => $ev],
            ['titulo' => 'Ofertas evaluadas', 'columnas' => ['Evento', 'Proveedor', 'Precio', 'Plazo (días)', 'Puntaje', 'Ganador'], 'filas' => $bids],
        ], [
            ['titulo' => 'Nuevo evento', 'action' => route('waves.rfq'), 'boton' => 'Crear', 'campos' => [
                ['name' => 'titulo', 'label' => 'Título', 'col' => 4, 'required' => true],
                ['name' => 'categoria', 'label' => 'Categoría', 'col' => 3],
                ['name' => 'fecha_limite', 'label' => 'Fecha límite', 'tipo' => 'date', 'col' => 3],
            ]],
            ['titulo' => 'Registrar oferta', 'action' => route('waves.bid'), 'boton' => 'Guardar', 'campos' => [
                ['name' => 'event_id', 'label' => 'Evento ID', 'tipo' => 'number', 'col' => 2, 'required' => true],
                ['name' => 'proveedor', 'label' => 'Proveedor', 'col' => 3, 'required' => true],
                ['name' => 'precio', 'label' => 'Precio', 'tipo' => 'number', 'col' => 2, 'required' => true],
                ['name' => 'plazo_dias', 'label' => 'Plazo (días)', 'tipo' => 'number', 'col' => 2],
                ['name' => 'calidad', 'label' => 'Calidad 0-100', 'tipo' => 'number', 'col' => 2],
                ['name' => 'riesgo', 'label' => 'Riesgo 0-100', 'tipo' => 'number', 'col' => 2],
            ]],
            ['titulo' => 'Adjudicar evento', 'action' => route('waves.evaluate'), 'boton' => 'Evaluar', 'campos' => [
                ['name' => 'event_id', 'label' => 'Evento ID', 'tipo' => 'number', 'col' => 3, 'required' => true],
            ]],
        ]);
    }

    public function rfq(Request $r)
    {
        $v = $r->validate(['titulo' => 'required|string|max:200', 'categoria' => 'nullable|string|max:100', 'fecha_limite' => 'nullable|date']);
        DB::table('scci_rfq_events')->insert([
            'numero' => 'RFQ-' . date('Y') . '-' . str_pad((string) ((int) DB::table('scci_rfq_events')->max('id') + 1), 5, '0', STR_PAD_LEFT),
        ] + $v + ['creado_por' => $this->usuario(), 'created_at' => now(), 'updated_at' => now()]);
        return back()->with('success', 'Evento creado.');
    }

    public function bid(Request $r)
    {
        $v = $r->validate(['event_id' => 'required|integer', 'proveedor' => 'required|string|max:200',
            'precio' => 'required|numeric', 'plazo_dias' => 'nullable|integer', 'calidad' => 'nullable|integer', 'riesgo' => 'nullable|integer']);
        DB::table('scci_rfq_bids')->insert($v + ['created_at' => now(), 'updated_at' => now()]);
        return back()->with('success', 'Oferta registrada.');
    }

    public function evaluate(Request $r)
    {
        $v = $r->validate(['event_id' => 'required|integer']);
        $res = app(ProcurementService::class)->evaluarOfertas((int) $v['event_id']);
        return back()->with('success', 'Adjudicado: oferta #' . ($res['ganador_id'] ?? '-') . ' con puntaje ' . ($res['puntaje'] ?? 0));
    }

    // ---------- Ola 3: riesgo de proveedores ----------
    public function riesgo()
    {
        $perfiles = DB::table('scci_supplier_profiles')->orderByDesc('id')->limit(40)->get()
            ->map(fn($r) => [$r->proveedor_id, $r->nivel_riesgo, $r->estado, $r->pais, $r->ultima_revision])->all();
        $hallazgos = DB::table('scci_risk_findings')->orderByDesc('id')->limit(40)->get()
            ->map(fn($r) => [$r->proveedor_id, $r->tipo, $r->severidad, $r->hallazgo, $r->estado])->all();
        return $this->render('Riesgo de proveedores', 'Onboarding por niveles, hallazgos y monitoreo continuo.', [
            ['titulo' => 'Perfiles', 'columnas' => ['Proveedor ID', 'Nivel', 'Estado', 'País', 'Última revisión'], 'filas' => $perfiles],
            ['titulo' => 'Hallazgos', 'columnas' => ['Proveedor ID', 'Tipo', 'Severidad', 'Hallazgo', 'Estado'], 'filas' => $hallazgos],
        ], [
            ['titulo' => 'Registrar proveedor', 'action' => route('waves.supplier'), 'boton' => 'Guardar', 'campos' => [
                ['name' => 'proveedor_id', 'label' => 'Proveedor ID', 'tipo' => 'number', 'col' => 3, 'required' => true],
                ['name' => 'nivel_riesgo', 'label' => 'Nivel inicial', 'col' => 3, 'tipo' => 'select', 'opciones' => ['bajo' => 'Bajo', 'medio' => 'Medio', 'alto' => 'Alto']],
                ['name' => 'pais', 'label' => 'País', 'col' => 3],
                ['name' => 'certificaciones', 'label' => 'Certificaciones', 'col' => 3],
            ]],
            ['titulo' => 'Nuevo hallazgo', 'action' => route('waves.finding'), 'boton' => 'Guardar', 'campos' => [
                ['name' => 'proveedor_id', 'label' => 'Proveedor ID', 'tipo' => 'number', 'col' => 2, 'required' => true],
                ['name' => 'tipo', 'label' => 'Tipo', 'col' => 3, 'required' => true],
                ['name' => 'severidad', 'label' => 'Severidad', 'col' => 2, 'tipo' => 'select', 'opciones' => ['bajo' => 'Baja', 'medio' => 'Media', 'alto' => 'Alta']],
                ['name' => 'hallazgo', 'label' => 'Hallazgo', 'col' => 5, 'required' => true],
            ]],
        ]);
    }

    public function supplier(Request $r)
    {
        $v = $r->validate(['proveedor_id' => 'required|integer', 'nivel_riesgo' => 'nullable|string|max:20',
            'pais' => 'nullable|string|max:80', 'certificaciones' => 'nullable|string|max:250']);
        app(SupplierRiskService::class)->registrar((int) $v['proveedor_id'], $v);
        return back()->with('success', 'Perfil registrado.');
    }

    public function finding(Request $r)
    {
        $v = $r->validate(['proveedor_id' => 'required|integer', 'tipo' => 'required|string|max:80',
            'severidad' => 'nullable|string|max:20', 'hallazgo' => 'required|string|max:250']);
        app(SupplierRiskService::class)->hallazgo((int) $v['proveedor_id'], $v['tipo'], $v['severidad'] ?? 'medio', $v['hallazgo']);
        return back()->with('success', 'Hallazgo registrado y nivel recalculado.');
    }

    // ---------- Ola 3: flujos ----------
    public function flujos()
    {
        $reglas = DB::table('scci_workflow_rules')->orderBy('modulo')->orderByDesc('valor')->limit(40)->get();
        $del = DB::table('scci_workflow_delegations')->orderByDesc('id')->limit(40)->get();
        $tareas = DB::table('scci_workflow_tasks')->orderByDesc('id')->limit(60)->get();
        $usuarios = Schema::hasTable('Nomenclador Usuarios')
            ? DB::table('Nomenclador Usuarios')->where('Activo',1)->pluck('Usuario')->filter()->values()->all()
            : [];
        $en = session('scci_locale') === 'en';
        return view('waves.flujos', compact('reglas','del','tareas','usuarios','en'));
    }

    public function rule(Request $r)
    {
        $v = $r->validate(['modulo' => 'required|string|max:60', 'valor' => 'required|numeric', 'aprobador' => 'required|string|max:80', 'orden' => 'nullable|integer']);
        DB::table('scci_workflow_rules')->insert($v + ['created_at' => now(), 'updated_at' => now()]);
        return back()->with('success', 'Regla creada.');
    }

    public function delegate(Request $r)
    {
        $v = $r->validate(['usuario' => 'required|string|max:50', 'delegado' => 'required|string|max:50', 'desde' => 'required|date', 'hasta' => 'required|date']);
        DB::table('scci_workflow_delegations')->insert($v + ['created_at' => now(), 'updated_at' => now()]);
        return back()->with('success', 'Delegación registrada.');
    }

    public function task(Request $r)
    {
        $v = $r->validate(['modulo' => 'required|string|max:60', 'titulo' => 'required|string|max:200', 'valor' => 'nullable|numeric', 'referencia_id' => 'nullable|integer']);
        app(WorkflowService::class)->tarea($v['modulo'], $v['referencia_id'] ?? null, $v['titulo'], (float) ($v['valor'] ?? 0), $this->usuario());
        return back()->with('success', 'Tarea creada y enrutada.');
    }

    public function taskUpdate(Request $r, $id)
    {
        $v = $r->validate([
            'estado' => 'required|string|in:pendiente,en_progreso,completada,vencida,cancelada',
            'aprobador' => 'nullable|string|max:120',
            'fecha_limite' => 'nullable|date',
            'notas' => 'nullable|string|max:2000',
        ]);
        $payload = [
            'estado' => $v['estado'],
            'aprobador' => $v['aprobador'] ?? null,
            'fecha_limite' => $v['fecha_limite'] ?? null,
            'notas' => $v['notas'] ?? null,
            'updated_at' => now(),
        ];
        if ($v['estado'] !== 'vencida') $payload['recordatorio_enviado'] = false;
        $before = DB::table('scci_workflow_tasks')->where('id', $id)->first();
        DB::table('scci_workflow_tasks')->where('id', $id)->update($payload);
        try { \App\Services\AuditService::log('workflow_task_update','workflow_task',$id,$before,$payload); } catch (\Throwable $e) {}
        return back()->with('success', 'Tarea actualizada.');
    }

    public function workflowEscalar()
    {
        $n = app(WorkflowService::class)->escalar();
        return back()->with('success', "Escalado ejecutado: {$n} tarea(s) vencida(s) notificada(s).");
    }

    // ---------- Ola 3: spend ----------
    public function spend(Request $r)
    {
        $anio = (int) $r->input('anio', date('Y'));
        $resumen = app(SpendService::class)->resumen($anio);
        $cats = DB::table('scci_spend_categories')->orderBy('nombre')->get()
            ->map(fn($c) => [$c->codigo, $c->nombre])->all();
        return $this->render('Gasto por categoría', 'Taxonomía de gasto, analítica por proveedor y categoría.', [
            ['titulo' => 'Gasto ' . $anio, 'columnas' => ['Categoría', 'Total CUC'], 'filas' => array_map(fn($x) => [$x->categoria, number_format($x->total, 2)], $resumen)],
            ['titulo' => 'Taxonomía', 'columnas' => ['Código', 'Categoría'], 'filas' => $cats],
        ], [
            ['titulo' => 'Actualizar agregados', 'action' => route('waves.spend.refresh'), 'boton' => 'Refrescar', 'campos' => [
                ['name' => 'anio', 'label' => 'Año', 'tipo' => 'number', 'col' => 3],
            ]],
        ]);
    }

    public function spendRefresh()
    {
        $n = app(SpendService::class)->refresh();
        return back()->with('success', $n . ' registros de gasto agregados.');
    }
}
