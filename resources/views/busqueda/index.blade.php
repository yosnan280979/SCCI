@extends('layouts.app')

@section('title', 'Búsqueda global')

@section('content')
<div class="container-fluid">
    @include('partials.messages')

    <div class="card">
        <div class="card-header"><h3>Búsqueda global</h3></div>
        <div class="card-body">
            <form method="GET" action="{{ route('buscar') }}" class="input-group mb-4" style="max-width:700px">
                <input name="q" class="form-control" placeholder="Buscar por número de solicitud, contrato, proveedor o cliente..." value="{{ $term }}" autofocus>
                <button class="btn btn-primary"><i class="fas fa-search"></i> Buscar</button>
            </form>
            @if($term !== '')
                @if(($results['semantic'] ?? collect())->count())
                <div class="card mb-3 border-info">
                    <div class="card-header fw-bold text-info"><i class="fas fa-brain me-1"></i> Resultados por significado (IA local)</div>
                    <div class="card-body p-2">
                        @foreach($results['semantic'] as $s)
                            <div class="small border-bottom py-1 d-flex justify-content-between">
                                <span>{{ $s['label'] }}</span>
                                <span class="badge bg-light text-dark">{{ $s['tipo'] }} · {{ $s['score'] }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
                @endif
                <div class="row">
                    @foreach(['solicitudes'=>'Solicitudes','contratos'=>'Contratos','proveedores'=>'Proveedores','clientes'=>'Clientes'] as $key=>$label)
                    <div class="col-md-6 mb-3">
                        <div class="card h-100"><div class="card-header fw-bold">{{ $label }} ({{ $results[$key]->count() }})</div>
                            <div class="card-body p-2">
                                @forelse($results[$key] as $r)
                                    <div class="small border-bottom py-1">{{ $r->{'No Solicitud'} ?? $r->{'No Ctto'} ?? $r->Proveedor ?? $r->Cliente ?? '' }}</div>
                                @empty
                                    <div class="text-muted small">Sin resultados</div>
                                @endforelse
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
