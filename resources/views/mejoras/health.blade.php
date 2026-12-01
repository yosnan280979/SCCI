@extends('layouts.app')
@section('title', 'Salud del sistema')
@section('page_title', 'Salud del sistema')

@section('content')
<div class="container-fluid px-0">
    <h2 class="fw-800 mb-1"><i class="fas fa-heart-pulse text-cyan me-2"></i>Salud del sistema</h2>
    <p class="text-muted mb-4">Estado de los módulos, servicios de IA y calidad de los datos.</p>

    <div class="row g-3 mb-4">
        @foreach($c as $k => $v)
            @if($k === 'error') @continue @endif
            <div class="col-md-3 col-sm-6">
                <div class="scci-kpi">
                    <div class="scci-kpi__label">{{ ucwords(str_replace('_', ' ', $k)) }}</div>
                    <div class="scci-kpi__value {{ in_array($k, ['alertas_abiertas','sugerencias_pendientes','duplicados_pendientes','bl_incompletos','fechas_incoherentes','jobs_fallidos']) && $v > 0 ? 'text-warning' : '' }}">{{ is_numeric($v) ? number_format($v) : $v }}</div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="card mb-4">
        <div class="card-header bg-transparent fw-700">Servicios locales de IA</div>
        <div class="card-body row g-3">
            <div class="col-md-6"><strong>Chat (qwen3-8b):</strong>
                <span class="badge {{ $ia['chat'] === 'Activo' ? 'bg-success' : 'bg-danger' }}">{{ $ia['chat'] }}</span></div>
            <div class="col-md-6"><strong>Embeddings (nomic):</strong>
                <span class="badge {{ $ia['embeddings'] === 'Activo' ? 'bg-success' : 'bg-danger' }}">{{ $ia['embeddings'] }}</span></div>
        </div>
    </div>

    @if(!empty($c['error']))
        <div class="alert alert-warning">No se pudieron leer algunos indicadores: {{ $c['error'] }}</div>
    @endif
</div>
@endsection
