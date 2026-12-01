@extends('layouts.app')
@section('title', 'BI · Vistas materializadas')
@section('page_title', 'BI · Vistas materializadas')
@section('content')
<div class="container-fluid px-0">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div><h2 class="fw-800 mb-1"><i class="fas fa-database text-cyan me-2"></i>BI · Vistas materializadas</h2>
        <p class="text-muted mb-0">Resúmenes mensuales precalculados para acelerar los dashboards.</p></div>
        <form method="POST" action="{{ route('plataforma.bi.refresh') }}">@csrf<button class="btn btn-primary">Recalcular</button></form>
    </div>
    <div class="card"><div class="card-body p-0"><table class="table table-sm table-hover mb-0">
        <thead><tr><th>Año</th><th>Mes</th><th>Módulo</th><th>Cantidad</th><th>Valor</th></tr></thead><tbody>
        @forelse($rows as $r)
            <tr><td>{{ $r->anio }}</td><td>{{ str_pad($r->mes,2,'0',STR_PAD_LEFT) }}</td><td>{{ ucfirst($r->modulo) }}</td><td>{{ number_format($r->cantidad) }}</td><td>${{ number_format($r->valor,2) }}</td></tr>
        @empty <tr><td colspan="5" class="text-center text-muted">Sin datos. Pulsa Recalcular.</td></tr>@endforelse
        </tbody></table></div></div>
</div>
@endsection
