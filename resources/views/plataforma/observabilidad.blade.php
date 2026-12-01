@extends('layouts.app')
@section('title', 'Observabilidad')
@section('page_title', 'Observabilidad')
@section('content')
<div class="container-fluid px-0">
    <h2 class="fw-800 mb-1"><i class="fas fa-gauge-high text-cyan me-2"></i>Observabilidad y confiabilidad</h2>
    <p class="text-muted mb-4">Métricas de respuesta, uptime, errores, restauraciones y retenciones.</p>
    <div class="row g-4">
        <div class="col-lg-6"><div class="card h-100"><div class="card-header fw-700">Indicadores recientes</div><div class="card-body p-0">
            <table class="table table-sm mb-0"><thead><tr><th>Tipo</th><th>Valor</th><th>Fecha</th></tr></thead><tbody>
            @forelse($metricas as $m)<tr><td>{{ $m->tipo }}</td><td class="fw-600">{{ $m->valor }}</td><td><small>{{ $m->created_at }}</small></td></tr>@empty
            <tr><td colspan="3" class="text-muted">Sin datos. Ejecuta <code>scci:observabilidad</code>.</td></tr>@endforelse
            </tbody></table>
        </div></div></div>
        <div class="col-lg-6"><div class="card h-100"><div class="card-header fw-700">Solicitudes lentas / errores</div><div class="card-body p-0">
            <table class="table table-sm mb-0"><thead><tr><th>Ruta</th><th>Estado</th><th>Ms</th></tr></thead><tbody>
            @forelse($recientes as $r)<tr><td><small>{{ $r->ruta }}</small></td><td>{{ $r->status }}</td><td>{{ $r->ms }}</td></tr>@empty
            <tr><td colspan="3" class="text-muted">Sin métricas registradas.</td></tr>@endforelse
            </tbody></table>
        </div></div></div>
        <div class="col-md-6"><div class="card"><div class="card-header fw-700">Simulacros de restauración</div><div class="card-body p-0">
            <table class="table table-sm mb-0"><tbody>
            @forelse($drills as $d)<tr><td>{{ $d->fecha }}</td><td><span class="badge bg-{{ $d->estado==='ok'?'success':'danger' }}">{{ $d->estado }}</span></td><td><small>{{ $d->detalles }}</small></td></tr>@empty
            <tr><td class="text-muted">Sin simulacros.</td></tr>@endforelse
            </tbody></table>
        </div></div></div>
        <div class="col-md-6"><div class="card"><div class="card-header fw-700">Retenciones aplicadas</div><div class="card-body p-0">
            <table class="table table-sm mb-0"><tbody>
            @forelse($retenciones as $r)<tr><td>{{ $r->titulo }}</td><td><small>{{ $r->eliminado_en }}</small></td></tr>@empty
            <tr><td class="text-muted">Sin eliminaciones por retención.</td></tr>@endforelse
            </tbody></table>
        </div></div></div>
    </div>
</div>
@endsection
