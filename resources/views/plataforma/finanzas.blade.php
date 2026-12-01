@extends('layouts.app')
@section('title', 'Reportes financieros')
@section('page_title', 'Reportes financieros')
@section('content')
<div class="container-fluid px-0">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div><h2 class="fw-800 mb-1"><i class="fas fa-scale-balanced text-cyan me-2"></i>Reportes financieros</h2>
        <p class="text-muted mb-0">Aging de cobros, flujo mensual y exportación contable.</p></div>
        <a href="{{ route('plataforma.finanzas.export') }}" class="btn btn-outline-primary">Exportar contable</a>
    </div>
    <div class="row g-4">
        <div class="col-md-5"><div class="card"><div class="card-header fw-700">Aging de cobros (USD)</div><div class="card-body">
            <table class="table table-sm mb-0"><tbody>
            @foreach($aging as $rango => $valor)<tr><td>{{ $rango }} días</td><td class="fw-600">${{ number_format($valor,2) }}</td></tr>@endforeach
            @if(!$aging)<tr><td class="text-muted">Sin pagos registrados.</td></tr>@endif
            </tbody></table>
        </div></div></div>
        <div class="col-md-7"><div class="card"><div class="card-header fw-700">Flujo mensual</div><div class="card-body p-0">
            <table class="table table-sm mb-0"><thead><tr><th>Mes</th><th>USD</th></tr></thead><tbody>
            @foreach($flujo as $mes => $valor)<tr><td>{{ $mes }}</td><td>${{ number_format($valor,2) }}</td></tr>@endforeach
            @if(!$flujo)<tr><td colspan="2" class="text-muted">Sin pagos registrados.</td></tr>@endif
            </tbody></table>
        </div></div></div>
    </div>
</div>
@endsection
