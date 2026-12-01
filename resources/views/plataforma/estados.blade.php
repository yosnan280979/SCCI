@extends('layouts.app')
@section('title', 'Bitácora de estados')
@section('page_title', 'Bitácora de estados')
@section('content')
<div class="container-fluid px-0">
    <h2 class="fw-800 mb-1"><i class="fas fa-route text-cyan me-2"></i>Bitácora de estados</h2>
    <p class="text-muted mb-4">Transiciones controladas por expediente (solicitud, contrato o B/L).</p>
    <form method="POST" action="{{ route('plataforma.estados.store') }}" class="card mb-4"><div class="card-body row g-2 align-items-end">
        @csrf
        <div class="col-md-2"><label class="small">Módulo</label><select name="modulo" class="form-select"><option value="contratos" {{ $modulo==='contratos'?'selected':'' }}>Contratos</option><option value="solicitudes" {{ $modulo==='solicitudes'?'selected':'' }}>Solicitudes</option><option value="logistica" {{ $modulo==='logistica'?'selected':'' }}>B/L</option></select></div>
        <div class="col-md-2"><label class="small">Referencia ID</label><input name="referencia_id" type="number" class="form-control" required></div>
        <div class="col-md-3">
            <label class="small">Nuevo estado @if($actual) (actual: {{ $actual }}) @endif</label>
            <select name="estado" class="form-select" required>
                @foreach($siguientes as $e)<option value="{{ $e }}">{{ $e }}</option>@endforeach
                @if(!$siguientes)<option value="">Sin transiciones (estado final)</option>@endif
            </select>
        </div>
        <div class="col-md-4"><label class="small">Notas</label><input name="notas" class="form-control"></div>
        <div class="col-md-1"><button class="btn btn-primary w-100">Añadir</button></div>
    </div></form>
    <div class="card"><div class="card-body p-0"><table class="table table-sm mb-0">
        <thead><tr><th>Módulo</th><th>Ref</th><th>Estado</th><th>Notas</th><th>Usuario</th><th>Fecha</th></tr></thead><tbody>
        @forelse($items as $e)
            <tr><td>{{ $e->modulo }}</td><td>#{{ $e->referencia_id }}</td><td><span class="badge bg-info">{{ $e->estado }}</span></td>
            <td><small>{{ $e->notas }}</small></td><td><small>{{ $e->usuario }}</small></td><td><small>{{ $e->created_at }}</small></td></tr>
        @empty <tr><td colspan="6" class="text-center text-muted">Sin transiciones.</td></tr>@endforelse
        </tbody></table></div></div>
</div>
@endsection
