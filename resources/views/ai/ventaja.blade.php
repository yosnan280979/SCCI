@extends('layouts.app')
@php $en = session('scci_locale') === 'en'; @endphp
@section('title', $en ? 'Competitive Advantage' : 'Ventaja Competitiva')
@section('content')
<div class="container-fluid py-3">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <div>
      <h3 class="mb-0"><i class="fas fa-rocket text-primary"></i> {{ $en ? 'Competitive Advantage Center' : 'Centro de Ventaja Competitiva' }}</h3>
      <small class="text-muted">{{ $en ? 'Predictive intelligence, compliance, automation, traceability and data advantage.' : 'Inteligencia predictiva, cumplimiento, automatización, trazabilidad y ventaja de datos.' }}</small>
    </div>
  </div>

  @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif

  <ul class="nav nav-tabs mb-3" id="vaTabs" role="tablist">
    @foreach([['pred',$en?'Predictive':'Predictivo','fa-chart-line'],['comp',$en?'Compliance':'Cumplimiento','fa-shield-alt'],['auto',$en?'Automation':'Automatización','fa-robot'],['field',$en?'Field/Offline':'Campo/Offline','fa-mobile-alt'],['portal',$en?'Portal/Integrations':'Portal/Integraciones','fa-plug'],['data',$en?'Data/Benchmarks':'Datos/Benchmarks','fa-database'],['recon',$en?'Reconciliation':'Conciliación','fa-balance-scale'],['dossier',$en?'Dossier/Custody':'Expediente/Custodia','fa-folder-open']] as $i=>$t)
    <li class="nav-item"><button class="nav-link {{$i==0?'active':''}}" data-bs-toggle="tab" data-bs-target="#tab-{{$t[0]}}"><i class="fas {{$t[2]}}"></i> {{$t[1]}}</button></li>
    @endforeach
  </ul>

  <div class="tab-content">
    <!-- 1 PREDICTIVE -->
    <div class="tab-pane fade show active" id="tab-pred">
      <div class="card mb-3"><div class="card-body">
        <form method="POST" action="{{ route('ventaja.predict') }}" class="d-inline">@csrf <button class="btn btn-primary"><i class="fas fa-bolt"></i> {{ $en?'Generate predictive alerts':'Generar alertas predictivas' }}</button></form>
        <span class="ms-2 text-muted">{{ $en?'Detects delays, overcosts and stockout risk from operational data.':'Detecta demoras, sobrecostos y riesgo de ruptura desde datos operativos.' }}</span>
      </div></div>
      <div class="card"><div class="card-header">{{ $en?'Predictive alerts':'Alertas predictivas' }}</div><div class="table-responsive"><table class="table table-sm table-striped mb-0"><thead><tr><th>ID</th><th>{{ $en?'Type':'Tipo' }}</th><th>{{ $en?'Entity':'Entidad' }}</th><th>{{ $en?'Title':'Título' }}</th><th>{{ $en?'Risk':'Riesgo' }}</th><th>{{ $en?'Expected':'Prevista' }}</th><th>{{ $en?'Status':'Estado' }}</th><th></th></tr></thead><tbody>
        @forelse($alerts as $a)<tr>
          <td>{{$a->id}}</td><td><span class="badge bg-warning text-dark">{{$a->tipo}}</span></td><td>{{$a->entidad_tipo}} #{{$a->entidad_id}}</td>
          <td>{{$a->titulo}}<br><small class="text-muted">{{$a->detalle}}</small></td><td>{{$a->riesgo}}%</td><td>{{$a->fecha_prevista}}</td><td>{{$a->estado}}</td>
          <td>@if($a->estado==='abierta')<form method="POST" action="{{ route('ventaja.alert.status',$a->id) }}">@csrf<input type="hidden" name="estado" value="cerrada"><button class="btn btn-sm btn-outline-success">{{ $en?'Close':'Cerrar' }}</button></form>@endif</td>
        </tr>@empty<tr><td colspan="8" class="text-muted">{{ $en?'No alerts':'Sin alertas' }}</td></tr>@endforelse
      </tbody></table></div></div>
    </div>

    <!-- 5 COMPLIANCE / LANDED COST -->
    <div class="tab-pane fade" id="tab-comp">
      <div class="row">
        <div class="col-md-6">
          <div class="card mb-3"><div class="card-header">{{ $en?'Compliance rules engine':'Motor de reglas de cumplimiento' }}</div><div class="card-body">
            <form method="POST" action="{{ route('ventaja.rule.store') }}">@csrf
              <div class="row g-2">
                <div class="col-md-6"><input name="nombre" class="form-control form-control-sm" placeholder="{{ $en?'Rule name':'Nombre regla' }}" required></div>
                <div class="col-md-6"><select name="objeto" class="form-select form-select-sm"><option value="todos">todos</option><option>contrato</option><option>proveedor</option><option>bl</option><option>producto</option></select></div>
                <div class="col-md-4"><input name="campo" class="form-control form-control-sm" placeholder="{{ $en?'field':'campo' }}" required></div>
                <div class="col-md-4"><select name="operador" class="form-select form-select-sm">@foreach(['eq','neq','gt','lt','contains','in'] as $op)<option>{{$op}}</option>@endforeach</select></div>
                <div class="col-md-4"><input name="valor" class="form-control form-control-sm" placeholder="{{ $en?'value':'valor' }}" required></div>
                <div class="col-md-4"><select name="accion" class="form-select form-select-sm"><option>bloquear</option><option>avisar</option><option>registrar</option></select></div>
                <div class="col-md-4"><select name="severidad" class="form-select form-select-sm"><option>alta</option><option>media</option><option>baja</option></select></div>
                <div class="col-md-4"><input name="mensaje" class="form-control form-control-sm" placeholder="{{ $en?'Message':'Mensaje' }}"></div>
              </div>
              <button class="btn btn-sm btn-primary mt-2">{{ $en?'Add rule':'Agregar regla' }}</button>
            </form>
          </div></div>
          <div class="card mb-3"><div class="card-header">{{ $en?'Rules':'Reglas' }}</div><div class="table-responsive"><table class="table table-sm mb-0"><thead><tr><th>{{ $en?'Name':'Nombre' }}</th><th>{{ $en?'Condition':'Condición' }}</th><th>{{ $en?'Action':'Acción' }}</th><th></th></tr></thead><tbody>
            @foreach($rules as $r)<tr><td>{{$r->nombre}}</td><td><small>{{$r->objeto}}.{{$r->campo}} {{$r->operador}} {{$r->valor}}</small></td><td>{{$r->accion}}/{{$r->severidad}}</td><td><form method="POST" action="{{ route('ventaja.rule.toggle',$r->id) }}">@csrf<button class="btn btn-sm btn-outline-secondary">{{$r->activo ? ($en ? 'Disable' : 'Desactivar') : ($en ? 'Enable' : 'Activar')}}</button></form></td></tr>@endforeach
          </tbody></table></div></div>
        </div>
        <div class="col-md-6">
          <div class="card mb-3"><div class="card-header">{{ $en?'Landed cost simulator':'Simulador de costo en destino' }}</div><div class="card-body">
            <form method="POST" action="{{ route('ventaja.landed') }}">@csrf
              <div class="row g-2">
                <div class="col-md-6"><input name="nombre" class="form-control form-control-sm" placeholder="{{ $en?'Simulation name':'Nombre simulación' }}"></div>
                <div class="col-md-6"><input name="pais_origen" class="form-control form-control-sm" placeholder="{{ $en?'Origin country':'País origen' }}"></div>
                <div class="col-md-4"><input name="valor_mercancia" type="number" step="0.01" class="form-control form-control-sm" placeholder="{{ $en?'Goods value':'Valor mercancía' }}" required></div>
                <div class="col-md-4"><input name="flete" type="number" step="0.01" class="form-control form-control-sm" placeholder="{{ $en?'Freight':'Flete' }}"></div>
                <div class="col-md-4"><input name="seguro" type="number" step="0.01" class="form-control form-control-sm" placeholder="{{ $en?'Insurance':'Seguro' }}"></div>
                <div class="col-md-4"><input name="arancel_pct" type="number" step="0.01" class="form-control form-control-sm" placeholder="{{ $en?'Tariff %':'Arancel %' }}"></div>
                <div class="col-md-4"><input name="impuesto_pct" type="number" step="0.01" class="form-control form-control-sm" placeholder="{{ $en?'Tax %':'Impuesto %' }}"></div>
                <div class="col-md-4"><input name="otros" type="number" step="0.01" class="form-control form-control-sm" placeholder="{{ $en?'Other':'Otros' }}"></div>
              </div>
              <button class="btn btn-sm btn-primary mt-2">{{ $en?'Simulate':'Simular' }}</button>
            </form>
          </div></div>
          <div class="card"><div class="card-header">{{ $en?'Recent simulations':'Simulaciones recientes' }}</div><div class="table-responsive"><table class="table table-sm mb-0"><thead><tr><th>{{ $en?'Name':'Nombre' }}</th><th>{{ $en?'Goods':'Mercancía' }}</th><th>{{ $en?'Total':'Total' }}</th><th>{{ $en?'By':'Por' }}</th></tr></thead><tbody>
            @foreach($simulations as $s)<tr><td>{{$s->nombre}}</td><td>${{number_format($s->valor_mercancia,2)}}</td><td><strong>${{number_format($s->total,2)}}</strong></td><td>{{$s->creado_por}}</td></tr>@endforeach
          </tbody></table></div></div>
        </div>
      </div>
      <div class="card mt-3"><div class="card-header">{{ $en?'Recent compliance checks':'Chequeos de cumplimiento recientes' }}</div><div class="table-responsive"><table class="table table-sm mb-0"><thead><tr><th>ID</th><th>{{ $en?'Entity':'Entidad' }}</th><th>{{ $en?'Result':'Resultado' }}</th><th>{{ $en?'Detail':'Detalle' }}</th><th>{{ $en?'Date':'Fecha' }}</th></tr></thead><tbody>
        @foreach($checks as $c)<tr><td>{{$c->id}}</td><td>{{$c->entidad_tipo}} #{{$c->entidad_id}}</td><td>{{$c->resultado}}</td><td>{{$c->detalle}}</td><td>{{$c->created_at}}</td></tr>@endforeach
      </tbody></table></div></div>
    </div>

    <!-- 6 AUTOMATION -->
    <div class="tab-pane fade" id="tab-auto">
      <div class="row">
        <div class="col-md-6">
          <div class="card mb-3"><div class="card-header">{{ $en?'Human-in-control AI drafts':'Borradores IA con control humano' }}</div><div class="card-body">
            <form method="POST" action="{{ route('ventaja.draft.store') }}">@csrf
              <div class="row g-2">
                <div class="col-md-4"><select name="tipo" class="form-select form-select-sm">@foreach(['rfq','correo','orden','hs','expediente'] as $t)<option value="{{$t}}">{{$t}}</option>@endforeach</select></div>
                <div class="col-md-8"><input name="titulo" class="form-control form-control-sm" placeholder="{{ $en?'Draft title':'Título borrador' }}" required></div>
                <div class="col-12"><textarea name="contenido" class="form-control form-control-sm" rows="3" placeholder="{{ $en?'Proposed content...':'Contenido propuesto...' }}" required></textarea></div>
              </div>
              <button class="btn btn-sm btn-primary mt-2">{{ $en?'Create draft':'Crear borrador' }}</button>
            </form>
          </div></div>
          <div class="card"><div class="card-header">{{ $en?'Drafts':'Borradores' }}</div><div class="table-responsive"><table class="table table-sm mb-0"><thead><tr><th>{{ $en?'Type':'Tipo' }}</th><th>{{ $en?'Title':'Título' }}</th><th>{{ $en?'Status':'Estado' }}</th><th></th></tr></thead><tbody>
            @foreach($drafts as $d)<tr><td>{{$d->tipo}}</td><td>{{$d->titulo}}<br><small class="text-muted">{{\Illuminate\Support\Str::limit($d->contenido,80)}}</small></td><td>{{$d->estado}}</td><td>
              @if($d->estado==='pendiente')
              <form method="POST" action="{{ route('ventaja.draft.approve',$d->id) }}" class="d-inline">@csrf<button class="btn btn-sm btn-success">{{ $en?'Approve':'Aprobar' }}</button></form>
              <form method="POST" action="{{ route('ventaja.draft.reject',$d->id) }}" class="d-inline">@csrf<button class="btn btn-sm btn-outline-danger">{{ $en?'Reject':'Rechazar' }}</button></form>
              @endif
            </td></tr>@endforeach
          </tbody></table></div></div>
        </div>
        <div class="col-md-6">
          <div class="card mb-3"><div class="card-header">{{ $en?'Exception playbooks':'Playbooks de excepción' }}</div><div class="card-body">
            <form method="POST" action="{{ route('ventaja.playbook.store') }}">@csrf
              <div class="row g-2">
                <div class="col-md-6"><input name="nombre" class="form-control form-control-sm" placeholder="{{ $en?'Playbook name':'Nombre playbook' }}" required></div>
                <div class="col-md-6"><input name="disparador" class="form-control form-control-sm" placeholder="{{ $en?'Trigger (demora/sobrecosto...)':'Disparador' }}" required></div>
                <div class="col-12"><input name="descripcion" class="form-control form-control-sm" placeholder="{{ $en?'Description':'Descripción' }}"></div>
                <div class="col-md-4"><select name="accion_tipo" class="form-select form-select-sm"><option value="alerta">alerta</option><option value="tarea">tarea</option></select></div>
                <div class="col-md-4"><input name="accion_titulo" class="form-control form-control-sm" placeholder="{{ $en?'Action title':'Título acción' }}"></div>
                <div class="col-md-4"><input name="accion_dias" type="number" class="form-control form-control-sm" value="2"></div>
              </div>
              <button class="btn btn-sm btn-primary mt-2">{{ $en?'Create playbook':'Crear playbook' }}</button>
            </form>
            <form method="POST" action="{{ route('ventaja.playbook.run') }}" class="mt-2">@csrf<input type="hidden" name="disparador" value="manual"><button class="btn btn-sm btn-outline-warning">{{ $en?'Run manual playbooks':'Ejecutar playbooks manuales' }}</button></form>
          </div></div>
          <div class="card"><div class="card-header">{{ $en?'Playbooks / Events':'Playbooks / Eventos' }}</div><div class="card-body p-2">
            @foreach($playbooks as $p)<div class="border rounded p-2 mb-1"><strong>{{$p->nombre}}</strong> <span class="badge bg-secondary">{{$p->disparador}}</span> <small class="text-muted">{{$p->descripcion}}</small></div>@endforeach
            <hr>@foreach($playEvents as $e)<div class="small text-muted">#{{$e->id}} {{$e->disparador}} {{$e->entidad_tipo}} {{$e->estado}} {{$e->created_at}}</div>@endforeach
          </div></div>
        </div>
      </div>
    </div>

    <!-- 4 FIELD OPS -->
    <div class="tab-pane fade" id="tab-field">
      <div class="row">
        <div class="col-md-6">
          <div class="card mb-3"><div class="card-header">{{ $en?'Field operation / offline capture':'Operación de campo / captura offline' }}</div><div class="card-body">
            <form method="POST" action="{{ route('ventaja.field.store') }}">@csrf
              <div class="row g-2">
                <div class="col-md-4"><select name="tipo" class="form-select form-select-sm"><option>recepcion</option><option>inspeccion</option><option>incidencia</option><option>entrega</option></select></div>
                <div class="col-md-4"><input name="referencia_tipo" class="form-control form-control-sm" placeholder="{{ $en?'Ref type':'Tipo ref' }}"></div>
                <div class="col-md-4"><input name="referencia_id" type="number" class="form-control form-control-sm" placeholder="{{ $en?'Ref ID':'ID ref' }}"></div>
                <div class="col-md-4"><select name="estado" class="form-select form-select-sm"><option>ok</option><option>observado</option><option>rechazado</option></select></div>
                <div class="col-md-4"><input name="latitud" class="form-control form-control-sm" placeholder="lat"></div>
                <div class="col-md-4"><input name="longitud" class="form-control form-control-sm" placeholder="lng"></div>
                <div class="col-12"><textarea name="notas" class="form-control form-control-sm" rows="2" placeholder="{{ $en?'Notes':'Notas' }}"></textarea></div>
              </div>
              <button class="btn btn-sm btn-primary mt-2">{{ $en?'Register field op':'Registrar operación' }}</button>
            </form>
          </div></div>
          <div class="card mb-3"><div class="card-header">{{ $en?'QR / barcode traceability':'Trazabilidad QR / código de barras' }}</div><div class="card-body">
            <form method="POST" action="{{ route('ventaja.scan.store') }}">@csrf
              <div class="row g-2">
                <div class="col-md-4"><input name="codigo" class="form-control form-control-sm" placeholder="{{ $en?'Code':'Código' }}" required></div>
                <div class="col-md-4"><select name="tipo" class="form-select form-select-sm"><option>qr</option><option>barcode</option></select></div>
                <div class="col-md-4"><input name="ubicacion" class="form-control form-control-sm" placeholder="{{ $en?'Location':'Ubicación' }}"></div>
                <div class="col-md-4"><input name="entidad_tipo" class="form-control form-control-sm" placeholder="{{ $en?'Entity type':'Tipo entidad' }}"></div>
                <div class="col-md-4"><input name="entidad_id" type="number" class="form-control form-control-sm" placeholder="ID"></div>
                <div class="col-md-4"><input name="resultado" class="form-control form-control-sm" placeholder="{{ $en?'Result':'Resultado' }}"></div>
              </div>
              <button class="btn btn-sm btn-primary mt-2">{{ $en?'Register scan':'Registrar escaneo' }}</button>
            </form>
          </div></div>
        </div>
        <div class="col-md-6">
          <div class="card mb-3"><div class="card-header">{{ $en?'Field operations':'Operaciones de campo' }}</div><div class="table-responsive"><table class="table table-sm mb-0"><thead><tr><th>{{ $en?'Type':'Tipo' }}</th><th>Ref</th><th>{{ $en?'Status':'Estado' }}</th><th>{{ $en?'Sync':'Sync' }}</th><th>{{ $en?'Date':'Fecha' }}</th></tr></thead><tbody>
            @foreach($fieldOps as $f)<tr><td>{{$f->tipo}}</td><td>{{$f->referencia_tipo}} #{{$f->referencia_id}}</td><td>{{$f->estado}}</td><td>{{$f->sync_estado}}</td><td>{{$f->fecha}}</td></tr>@endforeach
          </tbody></table></div></div>
          <div class="card"><div class="card-header">{{ $en?'Scans':'Escaneos' }}</div><div class="table-responsive"><table class="table table-sm mb-0"><thead><tr><th>{{ $en?'Code':'Código' }}</th><th>{{ $en?'Type':'Tipo' }}</th><th>{{ $en?'Entity':'Entidad' }}</th><th>{{ $en?'User':'Usuario' }}</th></tr></thead><tbody>
            @foreach($scans as $s)<tr><td>{{$s->codigo}}</td><td>{{$s->tipo}}</td><td>{{$s->entidad_tipo}} #{{$s->entidad_id}}</td><td>{{$s->usuario}}</td></tr>@endforeach
          </tbody></table></div></div>
        </div>
      </div>
    </div>

    <!-- 2+3 PORTAL / INTEGRATIONS -->
    <div class="tab-pane fade" id="tab-portal">
      <div class="row">
        <div class="col-md-6">
          <div class="card mb-3"><div class="card-header">{{ $en?'Integrations ecosystem':'Ecosistema de integraciones' }}</div><div class="card-body">
            <form method="POST" action="{{ route('ventaja.integration.store') }}">@csrf
              <div class="row g-2">
                <div class="col-md-4"><input name="nombre" class="form-control form-control-sm" placeholder="{{ $en?'Name':'Nombre' }}" required></div>
                <div class="col-md-4"><select name="tipo" class="form-select form-select-sm"><option>webhook</option><option>erp</option><option>contabilidad</option><option>firma_digital</option><option>api</option></select></div>
                <div class="col-md-4"><select name="direccion" class="form-select form-select-sm"><option>bidireccional</option><option>entrante</option><option>saliente</option></select></div>
                <div class="col-12"><input name="endpoint" class="form-control form-control-sm" placeholder="Endpoint URL"></div>
              </div>
              <button class="btn btn-sm btn-primary mt-2">{{ $en?'Register integration':'Registrar integración' }}</button>
            </form>
          </div></div>
          <div class="card"><div class="card-header">{{ $en?'Integrations':'Integraciones' }}</div><div class="table-responsive"><table class="table table-sm mb-0"><thead><tr><th>{{ $en?'Name':'Nombre' }}</th><th>{{ $en?'Type':'Tipo' }}</th><th>{{ $en?'Dir':'Dir' }}</th><th>{{ $en?'Active':'Activa' }}</th><th></th></tr></thead><tbody>
            @foreach($integrations as $i)<tr><td>{{$i->nombre}}<br><small class="text-muted">{{$i->endpoint}}</small></td><td>{{$i->tipo}}</td><td>{{$i->direccion}}</td><td>{{$i->activo?'Sí':'No'}}</td><td><form method="POST" action="{{ route('ventaja.integration.toggle',$i->id) }}">@csrf<button class="btn btn-sm btn-outline-secondary">toggle</button></form></td></tr>@endforeach
          </tbody></table></div></div>
        </div>
        <div class="col-md-6">
          <div class="card mb-3"><div class="card-header">{{ $en?'Supplier portal (self-service)':'Portal de proveedores (autoservicio)' }}</div><div class="card-body">
            <p class="small text-muted mb-2">{{ $en?'Portal accounts allow suppliers to view RFQs, upload docs, confirm dates, and check payment/order status. API endpoints: /api/portal/* (token-based).':'Las cuentas portal permiten a proveedores ver RFQ, subir documentos, confirmar fechas y consultar estado de pagos/órdenes. Endpoints API: /api/portal/* (token).' }}</p>
            <div class="table-responsive"><table class="table table-sm mb-0"><thead><tr><th>{{ $en?'Supplier':'Proveedor' }}</th><th>Email</th><th>{{ $en?'Active':'Activo' }}</th></tr></thead><tbody>
              @foreach($portalUsers as $u)<tr><td>{{$u->proveedor_id}}</td><td>{{$u->email}}</td><td>{{$u->activo?'Sí':'No'}}</td></tr>@endforeach
              @if($portalUsers->isEmpty())<tr><td colspan="3" class="text-muted">{{ $en?'No portal users yet. Use API/DB to create.':'Sin usuarios portal aún. Crear por API/BD.' }}</td></tr>@endif
            </tbody></table></div>
          </div></div>
          <div class="card"><div class="card-header">{{ $en?'Integration events':'Eventos de integración' }}</div><div class="table-responsive"><table class="table table-sm mb-0"><thead><tr><th>ID</th><th>{{ $en?'Integration':'Integración' }}</th><th>{{ $en?'Dir':'Dir' }}</th><th>{{ $en?'Status':'Estado' }}</th><th>{{ $en?'Date':'Fecha' }}</th></tr></thead><tbody>
            @foreach($intEvents as $e)<tr><td>{{$e->id}}</td><td>{{$e->integration_id}}</td><td>{{$e->direccion}}</td><td>{{$e->estado}}</td><td>{{$e->created_at}}</td></tr>@endforeach
          </tbody></table></div></div>
        </div>
      </div>
    </div>

    <!-- 7 DATA -->
    <div class="tab-pane fade" id="tab-data">
      <div class="mb-3">
        <form method="POST" action="{{ route('ventaja.quality') }}" class="d-inline">@csrf<button class="btn btn-primary btn-sm"><i class="fas fa-check-double"></i> {{ $en?'Compute data quality':'Calcular calidad de datos' }}</button></form>
        <form method="POST" action="{{ route('ventaja.benchmark') }}" class="d-inline ms-1">@csrf<button class="btn btn-outline-primary btn-sm"><i class="fas fa-chart-bar"></i> {{ $en?'Compute benchmarks':'Calcular benchmarks' }}</button></form>
      </div>

      @if(isset($qualitySummary) && $qualitySummary->count())
      <div class="card mb-3"><div class="card-header">{{ $en?'Data health panel':'Panel de salud de datos' }}</div>
        <div class="card-body">
          <div class="row g-2 mb-3">
            @foreach($qualitySummary as $qs)
            <div class="col-md-2 col-sm-4"><div class="border rounded p-2 text-center">
              <div class="small text-muted text-uppercase">{{ $qs->tipo }}</div>
              <div class="h5 mb-0"><span class="badge {{$qs->score>=90?'bg-success':($qs->score>=70?'bg-warning text-dark':'bg-danger')}}">{{$qs->score}}%</span></div>
              <div class="small text-muted">{{$qs->con_issues}} / {{$qs->total}} {{ $en?'issues':'con issues' }}</div>
            </div></div>
            @endforeach
          </div>
          @if(isset($qualityRuns) && $qualityRuns->count())
          <div class="table-responsive"><table class="table table-sm mb-0"><thead><tr><th>{{ $en?'Date':'Fecha' }}</th><th>{{ $en?'Global score':'Score global' }}</th><th>{{ $en?'Entities':'Entidades' }}</th><th>{{ $en?'Issues':'Issues' }}</th></tr></thead><tbody>
            @foreach($qualityRuns as $run)
            <tr><td><small>{{$run->created_at}}</small></td><td><span class="badge {{$run->score_global>=90?'bg-success':($run->score_global>=70?'bg-warning text-dark':'bg-danger')}}">{{$run->score_global}}%</span></td><td>{{$run->total_entidades}}</td><td>{{$run->total_issues}}</td></tr>
            @endforeach
          </tbody></table></div>
          @endif
        </div>
      </div>
      @endif

      <div class="row">
        <div class="col-md-6">
          <div class="card mb-3"><div class="card-header">{{ $en?'Benchmarks (internal/anonymous)':'Benchmarks (internos/anónimos)' }}</div><div class="table-responsive"><table class="table table-sm mb-0"><thead><tr><th>{{ $en?'Category':'Categoría' }}</th><th>{{ $en?'Key':'Clave' }}</th><th>{{ $en?'Value':'Valor' }}</th><th>{{ $en?'Unit':'Unidad' }}</th></tr></thead><tbody>
            @foreach($benchmarks as $b)<tr><td>{{$b->categoria}}</td><td>{{$b->clave}}</td><td>{{number_format($b->valor,2)}}</td><td>{{$b->unidad}}</td></tr>@endforeach
          </tbody></table></div></div>
          <div class="card"><div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
            <span>{{ $en?'Data lineage':'Linaje de datos' }}</span>
            <form method="GET" action="{{ route('ventaja.index') }}" class="d-flex gap-1">
              <input type="hidden" name="tab" value="data">
              <input name="linaje_tipo" class="form-control form-control-sm" style="width:140px" placeholder="{{ $en?'Type':'Tipo' }}" value="{{ $linajeTipo ?? '' }}">
              <input name="linaje_id" class="form-control form-control-sm" style="width:90px" placeholder="ID" value="{{ $linajeId ?? '' }}">
              <button class="btn btn-sm btn-outline-secondary">{{ $en?'Filter':'Filtrar' }}</button>
            </form>
          </div><div class="table-responsive"><table class="table table-sm mb-0"><thead><tr><th>{{ $en?'Entity':'Entidad' }}</th><th>{{ $en?'Source':'Origen' }}</th><th>{{ $en?'Transformation':'Transformación' }}</th><th>{{ $en?'User':'Usuario' }}</th><th>{{ $en?'Date':'Fecha' }}</th></tr></thead><tbody>
            @foreach($lineage as $l)<tr><td>{{$l->entidad_tipo}} #{{$l->entidad_id}}</td><td>{{$l->fuente ?? $l->origen ?? ''}}</td><td>{{$l->transformacion}}</td><td><small>{{$l->usuario ?? ''}}</small></td><td><small>{{$l->created_at}}</small></td></tr>@endforeach
          </tbody></table></div></div>
        </div>
        <div class="col-md-6">
          <div class="card"><div class="card-header">{{ $en?'Data quality / reliability':'Calidad / confiabilidad de datos' }}</div><div class="table-responsive"><table class="table table-sm mb-0"><thead><tr><th>{{ $en?'Type':'Tipo' }}</th><th>{{ $en?'Entity':'Entidad' }}</th><th>Email</th><th>Score</th><th>{{ $en?'Issues':'Issues' }}</th></tr></thead><tbody>
            @foreach($quality as $q)<tr><td><span class="badge bg-light text-dark">{{$q->entidad_tipo}}</span></td><td>{{ $q->entidad_nombre ?: ($q->entidad_tipo.' #'.$q->entidad_id) }}</td><td><small>{{ $q->entidad_email ?? '—' }}</small></td><td><span class="badge {{$q->score>=80?'bg-success':($q->score>=50?'bg-warning text-dark':'bg-danger')}}">{{$q->score}}</span></td><td><small>{{ $q->issues_legibles ?: $q->issues }}</small></td></tr>@endforeach
          </tbody></table></div></div>
        </div>
      </div>
    </div>


    <!-- RECONCILIATION -->
    <div class="tab-pane fade" id="tab-recon">
      <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <div class="text-muted">{{ $en?'Automatic cross-checks: BL / invoice / contract / customs.':'Cruces automáticos: B/L / factura / contrato / aduana.' }}</div>
        <form method="POST" action="{{ route('ventaja.reconcile') }}">@csrf
          <button class="btn btn-primary btn-sm"><i class="fas fa-balance-scale"></i> {{ $en?'Run reconciliation':'Calcular conciliación' }}</button>
        </form>
      </div>
      <div class="row g-2 mb-3">
        <div class="col-md-3"><div class="border rounded p-2 text-center"><div class="small text-muted">{{ $en?'Open':'Abiertas' }}</div><div class="h4 mb-0">{{ $reconSummary['abiertos'] ?? 0 }}</div></div></div>
        <div class="col-md-3"><div class="border rounded p-2 text-center"><div class="small text-muted">{{ $en?'High severity':'Severidad alta' }}</div><div class="h4 mb-0 text-danger">{{ $reconSummary['alta'] ?? 0 }}</div></div></div>
        <div class="col-md-3"><div class="border rounded p-2 text-center"><div class="small text-muted">{{ $en?'Closed':'Cerradas' }}</div><div class="h4 mb-0">{{ $reconSummary['cerrados'] ?? 0 }}</div></div></div>
      </div>
      <div class="card"><div class="card-header">{{ $en?'Differences':'Diferencias' }}</div>
        <div class="table-responsive"><table class="table table-sm table-striped mb-0">
          <thead><tr><th>{{ $en?'Severity':'Severidad' }}</th><th>{{ $en?'Type':'Tipo' }}</th><th>{{ $en?'Entity':'Entidad' }}</th><th>{{ $en?'Ref':'Ref' }}</th><th>{{ $en?'Difference':'Diferencia' }}</th><th>{{ $en?'Status / Action':'Estado / Acción' }}</th></tr></thead>
          <tbody>
          @forelse($reconciliations as $r)
            @php $badge = $r->severidad==='alta'?'bg-danger':($r->severidad==='media'?'bg-warning text-dark':'bg-secondary'); @endphp
            <tr>
              <td><span class="badge {{$badge}}">{{ $r->severidad }}</span></td>
              <td><small>{{ $r->tipo }}</small></td>
              <td>{{ $r->entidad_tipo }} #{{ $r->entidad_id }}</td>
              <td><small>{{ $r->referencia }}</small></td>
              <td>{{ $r->diferencia }}@if($r->detalle)<br><small class="text-muted">{{ \Illuminate\Support\Str::limit($r->detalle, 120) }}</small>@endif</td>
              <td>
                <form method="POST" action="{{ route('ventaja.reconcile.resolve',$r->id) }}" class="d-flex flex-wrap gap-1">@csrf
                  <select name="estado" class="form-select form-select-sm" style="width:120px">
                    @foreach(['abierto','en_proceso','cerrado','ignorado'] as $st)<option value="{{$st}}" @selected($r->estado===$st)>{{$st}}</option>@endforeach
                  </select>
                  <input name="asignado_a" class="form-control form-control-sm" style="width:110px" placeholder="{{ $en?'Assignee':'Asignado' }}" value="{{ $r->asignado_a ?? '' }}">
                  <input name="motivo_cierre" class="form-control form-control-sm" style="width:140px" placeholder="{{ $en?'Reason':'Motivo' }}" value="{{ $r->motivo_cierre ?? '' }}">
                  <input name="evidencia" class="form-control form-control-sm" style="width:140px" placeholder="{{ $en?'Evidence':'Evidencia' }}" value="{{ $r->evidencia ?? '' }}">
                  <button class="btn btn-sm btn-outline-primary">{{ $en?'Save':'Guardar' }}</button>
                </form>
              </td>
            </tr>
          @empty
            <tr><td colspan="6" class="text-center text-muted py-3">{{ $en?'No reconciliation differences. Run reconciliation.':'Sin diferencias. Ejecuta la conciliación.' }}</td></tr>
          @endforelse
          </tbody>
        </table></div>
      </div>
    </div>

    <!-- DOSSIER -->
    <div class="tab-pane fade" id="tab-dossier">
      <div class="card mb-3"><div class="card-header">{{ $en?'End-to-end traceability':'Trazabilidad end-to-end' }}</div><div class="card-body">
        <form method="GET" action="{{ route('ventaja.index') }}" class="row g-2 mb-3">
          <input type="hidden" name="tab" value="dossier">
          <div class="col-md-3"><select name="trace_tipo" class="form-select form-select-sm"><option value="solicitud" @selected(($traceTipo ?? '')==='solicitud')>{{ $en?'Request':'Solicitud' }}</option><option value="contrato" @selected(($traceTipo ?? '')==='contrato')>{{ $en?'Contract':'Contrato' }}</option><option value="bl" @selected(($traceTipo ?? '')==='bl')>B/L</option></select></div>
          <div class="col-md-3"><input name="trace_id" class="form-control form-control-sm" placeholder="ID / No" value="{{ $traceId ?? '' }}" required></div>
          <div class="col-md-2"><button class="btn btn-sm btn-primary">{{ $en?'Trace':'Trazar' }}</button></div>
        </form>
        @if(!empty($trace))
          <div class="row g-2">
            @foreach(['solicitudes'=>$en?'Requests':'Solicitudes','contratos'=>$en?'Contracts':'Contratos','bls'=>'B/L','contenedores'=>$en?'Containers':'Contenedores','facturas'=>$en?'Invoices':'Facturas'] as $k=>$label)
              <div class="col-md-4"><div class="border rounded p-2 h-100"><div class="fw-bold small mb-1">{{ $label }} <span class="badge bg-secondary">{{ count($trace[$k] ?? []) }}</span></div>
                @foreach(array_slice($trace[$k] ?? [],0,5) as $it)
                  <div class="small text-muted">#{{ $it->id ?? $it->{'Id Solicitud'} ?? $it->{'Id Ctto'} ?? $it->numero ?? '' }} {{ $it->{'No Solicitud'} ?? $it->{'No Ctto'} ?? $it->numero ?? $it->bl ?? '' }}</div>
                @endforeach
              </div></div>
            @endforeach
          </div>
          <div class="mt-2 small text-muted">{{ $en?'Dossier events':'Eventos expediente' }}: {{ count($trace['dossiers'] ?? []) }} · {{ $en?'Custody':'Custodia' }}: {{ count($trace['custodia'] ?? []) }}</div>
          @if(!empty($trace['custodia']))
            <div class="table-responsive mt-2"><table class="table table-sm mb-0"><thead><tr><th>{{ $en?'Entity':'Entidad' }}</th><th>{{ $en?'Action':'Acción' }}</th><th>Hash</th><th>{{ $en?'User':'Usuario' }}</th><th>{{ $en?'Date':'Fecha' }}</th></tr></thead><tbody>
              @foreach(array_slice($trace['custodia'],0,15) as $c)<tr><td>{{$c->entidad_tipo}} #{{$c->entidad_id}}</td><td>{{$c->accion}}</td><td><small>{{ substr($c->hash ?? '',0,16) }}…</small></td><td>{{$c->usuario}}</td><td><small>{{$c->created_at}}</small></td></tr>@endforeach
            </tbody></table></div>
          @endif
        @endif
      </div></div>

      <div class="card mb-3"><div class="card-header">{{ $en?'Add dossier / custody event':'Agregar evento a expediente / custodia' }}</div><div class="card-body">
        <form method="POST" action="{{ route('ventaja.dossier.store') }}">@csrf
          <div class="row g-2">
            <div class="col-md-3"><input name="entidad_tipo" class="form-control form-control-sm" placeholder="{{ $en?'Entity type':'Tipo entidad' }}" required></div>
            <div class="col-md-2"><input name="entidad_id" type="number" class="form-control form-control-sm" placeholder="ID" required></div>
            <div class="col-md-4"><input name="evento" class="form-control form-control-sm" placeholder="{{ $en?'Event':'Evento' }}" required></div>
            <div class="col-md-3"><input name="documento" class="form-control form-control-sm" placeholder="{{ $en?'Document/path':'Documento/ruta' }}"></div>
          </div>
          <button class="btn btn-sm btn-primary mt-2">{{ $en?'Add event':'Agregar evento' }}</button>
        </form>
      </div></div>
      <div class="card"><div class="card-header">{{ $en?'Operation dossier (auditable)':'Expediente de operación (auditable)' }}</div><div class="table-responsive"><table class="table table-sm mb-0"><thead><tr><th>{{ $en?'Entity':'Entidad' }}</th><th>{{ $en?'Event':'Evento' }}</th><th>{{ $en?'User':'Usuario' }}</th><th>{{ $en?'Doc':'Doc' }}</th><th>{{ $en?'Date':'Fecha' }}</th></tr></thead><tbody>
        @foreach($dossiers as $d)<tr><td>{{$d->entidad_tipo}} #{{$d->entidad_id}}</td><td>{{$d->evento}}</td><td>{{$d->usuario}}</td><td>{{$d->documento}}</td><td>{{$d->created_at}}</td></tr>@endforeach
      </tbody></table></div></div>
    </div>

  </div>
</div>
@endsection
