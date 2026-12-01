@extends('layouts.app')
@php $en = session('scci_locale')==='en'; @endphp
@section('title', $en ? 'My work' : 'Mi trabajo')
@section('page_title', $en ? 'My work' : 'Mi trabajo')

@section('content')
<div class="container-fluid px-0">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-800 mb-1"><i class="fas fa-inbox text-cyan me-2"></i>{{ $en ? "My work" : "Mi trabajo" }}</h2>
            <p class="text-muted mb-0">Todo lo que requiere tu atención, en un solo lugar.</p>
        </div>
        <a href="{{ route('dashboard') }}" class="btn btn-outline-primary"><i class="fas fa-home me-1"></i>Dashboard</a>
    </div>

    <div class="row g-3 mb-4">
        @foreach([['aprobaciones',$en?'Approvals':'Aprobaciones','warning'],['tareas',$en?'Tasks/SLA':'Tareas/SLA','primary'],['alertas',$en?'Alerts':'Alertas','danger'],['borradores',$en?'AI drafts':'Borradores IA','info'],['reconciliacion',$en?'Reconciliation':'Conciliación','danger'],['vencimientos',$en?'Expirations':'Vencimientos','warning'],['bl',$en?'Incomplete B/L':'B/L incompletos','cyan'],['sugerencias',$en?'Suggestions':'Sugerencias','success']] as $k)
        <div class="col-md-3 col-sm-4 col-6"><div class="scci-kpi h-100"><div class="scci-kpi__label">{{ $k[1] }}</div><div class="scci-kpi__value text-{{ $k[2] }}">{{ $conteo[$k[0]] ?? 0 }}</div></div></div>
        @endforeach
    </div>

    <div class="row g-4">
        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-header d-flex justify-content-between"><h5 class="mb-0"><i class="fas fa-check-double text-cyan me-2"></i>Aprobaciones pendientes</h5><a href="{{ route('aprobaciones.index') }}" class="small">Ver todas</a></div>
                <div class="card-body p-0"><table class="table table-sm table-hover mb-0">
                    <tbody>
                    @forelse($aprobaciones as $a)
                        <tr><td>{{ $a->titulo }}</td><td><small>{{ $a->solicitado_por }}</small></td><td><a href="{{ route('aprobaciones.show', $a) }}" class="btn btn-sm btn-outline-primary">Revisar</a></td></tr>
                    @empty <tr><td colspan="3" class="text-center text-muted py-3">Sin aprobaciones pendientes.</td></tr>@endforelse
                    </tbody>
                </table></div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-header d-flex justify-content-between"><h5 class="mb-0"><i class="fas fa-shield-alt text-cyan me-2"></i>Alertas abiertas</h5><a href="{{ route('ai.alertas.index') }}" class="small">Ver todas</a></div>
                <div class="card-body p-0"><table class="table table-sm table-hover mb-0">
                    <tbody>
                    @forelse($alertas as $a)
                        <tr><td><span class="badge bg-{{ $a->severidad==='alta'?'danger':'warning' }}">{{ $a->severidad }}</span></td><td>{{ $a->titulo }}</td><td><small>{{ $a->modulo }}</small></td></tr>
                    @empty <tr><td colspan="3" class="text-center text-muted py-3">Sin alertas abiertas.</td></tr>@endforelse
                    </tbody>
                </table></div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-header d-flex justify-content-between"><h5 class="mb-0"><i class="fas fa-calendar-times text-cyan me-2"></i>Vencimientos próximos</h5><a href="{{ route('vencimientos.index') }}" class="small">Ver todos</a></div>
                <div class="card-body p-0"><table class="table table-sm table-hover mb-0">
                    <tbody>
                    @forelse($vencimientos as $v)
                        <tr><td>{{ $v['proveedor'] }}</td><td><small>{{ $v['vigencia'] ? \Carbon\Carbon::parse($v['vigencia'])->format('d/m/Y') : '—' }}</small></td></tr>
                    @empty <tr><td colspan="2" class="text-center text-muted py-3">Sin vencimientos en 30 días.</td></tr>@endforelse
                    </tbody>
                </table></div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-header d-flex justify-content-between"><h5 class="mb-0"><i class="fas fa-file-circle-exclamation text-cyan me-2"></i>B/L incompletos</h5><a href="{{ route('logistica.bl.index') }}" class="small">Ver todos</a></div>
                <div class="card-body p-0"><table class="table table-sm table-hover mb-0">
                    <tbody>
                    @forelse($blIncompletos as $b)
                        <tr><td>{{ $b->numero ?: '#'.$b->id }}</td><td><small>{{ ($b->pais_origen ?: 'sin país') }} · {{ ($b->producto ?: 'sin producto') }}</small></td></tr>
                    @empty <tr><td colspan="2" class="text-center text-muted py-3">Todos los B/L están completos.</td></tr>@endforelse
                    </tbody>
                </table></div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-header d-flex justify-content-between"><h5 class="mb-0"><i class="fas fa-wand-magic-sparkles text-cyan me-2"></i>Sugerencias de IA</h5><a href="{{ route('ai.sugerencias.index') }}" class="small">Ver todas</a></div>
                <div class="card-body p-0"><table class="table table-sm table-hover mb-0">
                    <tbody>
                    @forelse($sugerencias as $s)
                        <tr><td><small>{{ $s->tipo }}</small></td><td><small>{{ $s->tabla }} #{{ $s->registro_id }}</small></td><td><span class="badge bg-info">{{ $s->confianza }}%</span></td></tr>
                    @empty <tr><td colspan="3" class="text-center text-muted py-3">Sin sugerencias pendientes.</td></tr>@endforelse
                    </tbody>
                </table></div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-header d-flex justify-content-between"><h5 class="mb-0"><i class="fas fa-copy text-cyan me-2"></i>Duplicados pendientes</h5><a href="{{ route('ai.duplicados.index') }}" class="small">Ver todos</a></div>
                <div class="card-body p-0"><table class="table table-sm table-hover mb-0">
                    <tbody>
                    @forelse($duplicados as $d)
                        <tr><td><small>{{ $d->tabla }}</small></td><td>{{ $d->etiqueta }}</td></tr>
                    @empty <tr><td colspan="2" class="text-center text-muted py-3">{{ $admin ? 'Sin duplicados pendientes.' : 'Disponible para administradores.' }}</td></tr>@endforelse
                    </tbody>
                </table></div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-header d-flex justify-content-between"><h5 class="mb-0"><i class="fas fa-tasks text-cyan me-2"></i>{{ $en?'My tasks / SLA':'Mis tareas / SLA' }}</h5><a href="{{ route('waves.flujos') }}" class="small">{{ $en?'View all':'Ver todas' }}</a></div>
                <div class="card-body p-0"><table class="table table-sm table-hover mb-0"><tbody>
                    @forelse($tareas ?? [] as $t)
                        <tr><td><span class="badge {{$t->estado==='vencida'?'bg-danger':($t->estado==='en_progreso'?'bg-primary':'bg-warning text-dark')}}">{{ $t->estado }}</span></td><td>{{ $t->titulo }}</td><td><small>{{ $t->fecha_limite }}</small></td></tr>
                    @empty <tr><td colspan="3" class="text-center text-muted py-3">{{ $en?'No pending tasks.':'Sin tareas pendientes.' }}</td></tr>@endforelse
                </tbody></table></div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-header d-flex justify-content-between"><h5 class="mb-0"><i class="fas fa-robot text-cyan me-2"></i>{{ $en?'AI drafts pending approval':'Borradores IA pendientes' }}</h5><a href="{{ route('ventaja.index') }}" class="small">{{ $en?'View all':'Ver todos' }}</a></div>
                <div class="card-body p-0"><table class="table table-sm table-hover mb-0"><tbody>
                    @forelse($borradores ?? [] as $d)
                        <tr><td><span class="badge bg-info">{{ $d->tipo }}</span></td><td>{{ $d->titulo }}</td><td><small>{{ $d->creado_por }}</small></td></tr>
                    @empty <tr><td colspan="3" class="text-center text-muted py-3">{{ $en?'No pending AI drafts.':'Sin borradores IA pendientes.' }}</td></tr>@endforelse
                </tbody></table></div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-header d-flex justify-content-between"><h5 class="mb-0"><i class="fas fa-balance-scale text-cyan me-2"></i>{{ $en?'Open reconciliations':'Conciliaciones abiertas' }}</h5><a href="{{ route('ventaja.index') }}?tab=recon" class="small">{{ $en?'View all':'Ver todas' }}</a></div>
                <div class="card-body p-0"><table class="table table-sm table-hover mb-0"><tbody>
                    @forelse($reconAbiertas ?? [] as $r)
                        <tr><td><span class="badge {{$r->severidad==='alta'?'bg-danger':'bg-warning text-dark'}}">{{ $r->severidad }}</span></td><td>{{ $r->diferencia }}</td><td><small>{{ $r->entidad_tipo }} #{{ $r->entidad_id }}</small></td></tr>
                    @empty <tr><td colspan="3" class="text-center text-muted py-3">{{ $en?'No open reconciliation differences.':'Sin diferencias de conciliación abiertas.' }}</td></tr>@endforelse
                </tbody></table></div>
            </div>
        </div>
    </div>
</div>
@endsection
