@extends('layouts.app')
@section('title', $titulo)
@section('page_title', $titulo)
@section('content')
<div class="container-fluid px-0">
    <h2 class="fw-800 mb-1"><i class="fas fa-layer-group text-cyan me-2"></i>{{ $titulo }}</h2>
    <p class="text-muted mb-4">{{ $descripcion }}</p>

    @foreach($formularios as $f)
    <div class="card mb-3"><div class="card-header fw-700">{{ $f['titulo'] }}</div><div class="card-body">
        <form method="POST" action="{{ $f['action'] }}">@csrf
            <div class="row g-2">
                @foreach($f['campos'] as $c)
                <div class="col-md-{{ $c['col'] ?? 3 }}">
                    <label class="form-label">{{ $c['label'] }}</label>
                    @if(($c['tipo'] ?? 'text') === 'select')
                        <select name="{{ $c['name'] }}" class="form-select">
                            @foreach($c['opciones'] as $k => $v)<option value="{{ $k }}">{{ $v }}</option>@endforeach
                        </select>
                    @elseif(($c['tipo'] ?? 'text') === 'textarea')
                        <textarea name="{{ $c['name'] }}" class="form-control" rows="2"></textarea>
                    @else
                        <input type="{{ $c['tipo'] ?? 'text' }}" name="{{ $c['name'] }}" class="form-control" value="{{ $c['value'] ?? '' }}" @if(!empty($c['required'])) required @endif>
                    @endif
                </div>
                @endforeach
            </div>
            <button class="btn btn-primary btn-sm mt-3">{{ $f['boton'] ?? ($en ? 'Save' : 'Guardar') }}</button>
        </form>
    </div></div>
    @endforeach

    @foreach($secciones as $s)
    <div class="card mb-4">
        <div class="card-header fw-700 d-flex justify-content-between align-items-center">
            <span>{{ $s['titulo'] }}</span>
            <small class="text-muted">{{ count($s['filas']) }} {{ $en ? 'records' : 'registros' }}</small>
        </div>
        <div class="card-body p-0"><div class="table-responsive">
            <table class="table table-sm table-hover mb-0">
                <thead><tr>@foreach($s['columnas'] as $col)<th>{{ $col }}</th>@endforeach</tr></thead>
                <tbody>
                    @forelse($s['filas'] as $fila)
                        <tr>@foreach($fila as $celda)<td>{{ $celda }}</td>@endforeach</tr>
                    @empty
                        <tr><td colspan="{{ count($s['columnas']) }}" class="text-center py-4 text-muted">{{ $en ? 'No data' : 'Sin datos' }}</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div></div>
    </div>
    @endforeach
</div>
@endsection
