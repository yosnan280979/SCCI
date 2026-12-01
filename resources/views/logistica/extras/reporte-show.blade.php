@extends('layouts.app')
@section('title', 'Detalle de reporte CSV')
@section('content')
<div class="container-fluid">
    @include('partials.messages')

    <div class="card mb-3">
        <div class="card-header d-flex justify-content-between align-items-center gap-3 flex-wrap">
            <h3>Reporte del {{ $reporte->fecha_reporte }}</h3>
            <div>
                <a href="{{ route('logistica.extras.reportes.excel', $reporte->id) }}" class="btn btn-success btn-sm">CSV</a>
                <a href="{{ route('logistica.extras.reportes.pdf', $reporte->id) }}" class="btn btn-danger btn-sm">PDF</a>
                <a href="{{ route('logistica.extras.reportes') }}" class="btn btn-secondary btn-sm">Volver</a>
            </div>
        </div>
        <div class="card-body">
            <form method="GET" class="row g-2 mb-3">
                <div class="col-md-6">
                    <select name="empresa" class="form-select"><option value="">Todas las empresas</option>
                        @foreach($empresas as $e)<option value="{{ $e }}" {{ $empresa==$e?'selected':'' }}>{{ $e }}</option>@endforeach
                    </select>
                </div>
                <div class="col-md-2"><button class="btn btn-primary btn-sm">Filtrar</button></div>
            </form>
            @if($resumen)
            <div class="alert alert-info">Empresa: <strong>{{ $resumen['empresa'] }}</strong> · Terminal: {{ $resumen['total_terminal'] }} · No devueltos: {{ $resumen['total_no_devueltos'] }}</div>
            @endif
            <div class="row mb-3">
                <div class="col-md-3"><div class="card"><div class="card-body">Terminal: <strong>{{ count($filtrado['terminal'] ?? []) }}</strong></div></div></div>
                <div class="col-md-3"><div class="card"><div class="card-body">No devueltos: <strong>{{ count($filtrado['no_devueltos'] ?? []) }}</strong></div></div></div>
                <div class="col-md-3"><div class="card"><div class="card-body">Extraídos: <strong>{{ count($filtrado['extraidos'] ?? []) }}</strong></div></div></div>
                <div class="col-md-3"><div class="card"><div class="card-body">Recepciones: <strong>{{ count($filtrado['recepciones'] ?? []) }}</strong></div></div></div>
            </div>
            <div class="table-responsive">
                <table class="table table-bordered table-hover table-sm align-middle mb-0">
                    <thead><tr><th>Categoría</th><th>Contenedor</th><th>Importador</th><th>Días</th><th>Organismo</th><th>Ubicación</th><th>Naviera</th></tr></thead>
                    <tbody>
                    @foreach(($filtrado['terminal'] ?? []) as $c)
                        <tr><td>Terminal</td><td>{{ $c['numero'] ?? '' }}</td><td>{{ $c['importador'] ?? '' }}</td><td>{{ $c['dias'] ?? 0 }}</td><td>{{ $c['organismo'] ?? '' }}</td><td>{{ $c['ubicacion'] ?? '' }}</td><td>{{ $c['naviera'] ?? '' }}</td></tr>
                    @endforeach
                    @foreach(($filtrado['no_devueltos'] ?? []) as $c)
                        <tr><td>No devuelto</td><td>{{ $c['numero'] ?? '' }}</td><td>{{ $c['importador'] ?? '' }}</td><td>{{ $c['total_dias'] ?? 0 }}</td><td>{{ $c['organismo'] ?? '' }}</td><td>{{ $c['provincia'] ?? '' }}</td><td>{{ $c['naviera'] ?? '' }}</td></tr>
                    @endforeach
                    @foreach(($filtrado['extraidos'] ?? []) as $c)
                        <tr><td>Extraído</td><td>{{ $c['numero'] ?? '' }}</td><td>{{ $c['importador'] ?? '' }}</td><td>{{ $c['dias'] ?? 0 }}</td><td>{{ $c['organismo'] ?? '' }}</td><td>-</td><td>-</td></tr>
                    @endforeach
                    @foreach(($filtrado['recepciones'] ?? []) as $c)
                        <tr><td>Recepción</td><td>{{ $c['numero'] ?? '' }}</td><td>{{ $c['importador'] ?? '' }}</td><td>0</td><td>{{ $c['organismo'] ?? '' }}</td><td>-</td><td>-</td></tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
