@extends('layouts.app')
@section('title', 'Normalización de catálogos')
@section('page_title', 'Normalización de catálogos')

@section('content')
<div class="container-fluid px-0">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-800 mb-1"><i class="fas fa-broom text-cyan me-2"></i>Normalización de catálogos</h2>
            <p class="text-muted mb-0">Unifica nombres repetidos. Se conserva el registro de menor ID y se reasignan sus referencias.</p>
        </div>
        <a href="{{ route('ai.duplicados.index') }}" class="btn btn-outline-primary"><i class="fas fa-copy me-1"></i>Duplicados IA</a>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-3"><div class="scci-kpi"><div class="scci-kpi__label">Grupos de países</div><div class="scci-kpi__value text-warning">{{ count($grupos) }}</div></div></div>
        @foreach($otros as $nombre => $n)
            <div class="col-md-3"><div class="scci-kpi"><div class="scci-kpi__label">{{ $nombre }}</div><div class="scci-kpi__value text-muted">{{ $n }}</div></div></div>
        @endforeach
    </div>

    <div class="alert alert-info small">
        Los grupos de clientes, proveedores y tipos de producto se gestionan en <strong>Duplicados IA</strong>, donde la fusión describe el impacto antes de aplicarse.
    </div>

    <form method="POST" action="{{ route('normalizacion.apply') }}">
        @csrf
        <div class="card">
            <div class="card-header"><h5 class="mb-0"><i class="fas fa-globe-americas text-cyan me-2"></i>Países duplicados</h5></div>
            <div class="card-body">
                @forelse($grupos as $g)
                    <div class="border rounded p-3 mb-3">
                        <div class="fw-700 mb-2">{{ $g['keep']['nombre'] }} <span class="badge bg-success ms-1">Se conserva · ID {{ $g['keep']['id'] }}</span></div>
                        <div class="row g-2">
                            @foreach($g['duplicados'] as $d)
                                <div class="col-md-6">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="ids[]" value="{{ $d['id'] }}" id="dup{{ $d['id'] }}">
                                        <label class="form-check-label small" for="dup{{ $d['id'] }}">
                                            {{ $d['nombre'] }} <span class="text-muted">(ID {{ $d['id'] }})</span>
                                        </label>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @empty
                    <p class="text-muted mb-0">No hay países duplicados.</p>
                @endforelse
            </div>
            <div class="card-footer bg-transparent">
                <button class="btn btn-primary"><i class="fas fa-check me-1"></i>Fusionar seleccionados</button>
            </div>
        </div>
    </form>
</div>
@endsection
