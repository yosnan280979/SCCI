@extends('layouts.app')
@section('title', 'Aprobaciones')
@section('page_title', 'Aprobaciones')

@section('content')
<div class="container-fluid px-0">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-800 mb-1"><i class="fas fa-check-double text-cyan me-2"></i>Flujos de aprobación</h2>
            <p class="text-muted mb-0">Solicitudes enviadas para revisión y decisión del administrador.</p>
        </div>
        <a href="{{ route('aprobaciones.create') }}" class="btn btn-primary"><i class="fas fa-plus me-1"></i>Nueva solicitud</a>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-3"><div class="scci-kpi"><div class="scci-kpi__label">Pendientes</div><div class="scci-kpi__value text-warning">{{ $conteo['pendientes'] }}</div></div></div>
        <div class="col-md-3"><div class="scci-kpi"><div class="scci-kpi__label">Aprobadas</div><div class="scci-kpi__value text-success">{{ $conteo['aprobadas'] }}</div></div></div>
    </div>

    <div class="card">
        <div class="card-body">
            <form method="GET" class="row g-2 mb-3">
                <div class="col-md-3">
                    <select name="estado" class="form-select">
                        <option value="pendiente" {{ request('estado','pendiente')==='pendiente'?'selected':'' }}>Pendientes</option>
                        <option value="aprobado" {{ request('estado')==='aprobado'?'selected':'' }}>Aprobadas</option>
                        <option value="rechazado" {{ request('estado')==='rechazado'?'selected':'' }}>Rechazadas</option>
                        <option value="">Todas</option>
                    </select>
                </div>
                <div class="col-md-3"><input name="modulo" class="form-control" placeholder="Módulo" value="{{ request('modulo') }}"></div>
                <div class="col-md-2"><button class="btn btn-outline-primary">Filtrar</button></div>
            </form>

            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead><tr><th>Título</th><th>Módulo</th><th>Solicitada por</th><th>Aprobador</th><th>Estado</th><th>Fecha</th><th></th></tr></thead>
                    <tbody>
                    @forelse($items as $a)
                        <tr>
                            <td class="fw-600">{{ $a->titulo }}</td>
                            <td><small>{{ $a->modulo }}{{ $a->referencia_id ? ' #'.$a->referencia_id : '' }}</small></td>
                            <td><small>{{ $a->solicitado_por }}</small></td>
                            <td><small>{{ $a->aprobador ?? '—' }}</small></td>
                            <td><span class="badge bg-{{ $a->estado==='aprobado'?'success':($a->estado==='rechazado'?'danger':'warning') }}">{{ $a->estado }}</span></td>
                            <td><small>{{ $a->created_at->format('d/m/Y H:i') }}</small></td>
                            <td><a href="{{ route('aprobaciones.show', $a) }}" class="btn btn-sm btn-outline-primary">Ver</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center py-4 text-muted">Sin solicitudes con estos filtros.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
            {{ $items->links() }}
        </div>
    </div>
</div>
@endsection
