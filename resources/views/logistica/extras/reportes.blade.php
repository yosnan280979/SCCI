@extends('layouts.app')
@section('title', 'Reportes CSV')
@section('content')
<div class="container-fluid">
    @include('partials.messages')
<div class="card mb-3">
        <div class="card-header d-flex justify-content-between align-items-center gap-3 flex-wrap">
            <h3>Reportes CSV de contenedores</h3>
            <div class="d-flex gap-2 flex-wrap align-items-center">
<button type="button" class="btn btn-sm btn-outline-primary select-all-btn">☑️ Seleccionar todo</button>
        <button type="button" class="btn btn-sm btn-outline-secondary clear-sel-btn">☐ Limpiar selección</button>
        <form class="d-inline" method="GET" action="{{ route('logistica.export', ['modulo' => 'reportes', 'tipo' => 'excel']) }}" target="_blank">
            <input type="hidden" class="sel-excel" name="selected">
            <input type="hidden" name="search" value="{{ request('search') }}">
            <button class="btn btn-success btn-sm">📊 Excel</button>
        </form>
        <form class="d-inline" method="GET" action="{{ route('logistica.export', ['modulo' => 'reportes', 'tipo' => 'pdf']) }}" target="_blank">
            <input type="hidden" class="sel-pdf" name="selected">
            <input type="hidden" name="search" value="{{ request('search') }}">
            <button class="btn btn-danger btn-sm">📄 PDF</button>
        </form>
        <form class="d-inline" method="GET" action="{{ route('logistica.export', ['modulo' => 'reportes', 'tipo' => 'print']) }}" target="_blank">
            <input type="hidden" class="sel-print" name="selected">
            <input type="hidden" name="search" value="{{ request('search') }}">
            <button class="btn btn-secondary btn-sm">🖨️ Imprimir</button>
        </form>
        <span class="text-muted small sel-count">0 seleccionados</span>
            </div>
            <a href="{{ route('logistica.extras.alertas') }}" class="btn btn-warning btn-sm text-nowrap">Alertas ({{ $alertasPendientes }})</a>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('logistica.extras.reportes.upload') }}" enctype="multipart/form-data" class="row g-2 align-items-end">
                @csrf
                <div class="col-md-6"><label class="form-label">Archivos CSV (máx. 10 MB c/u)</label>@include('partials.file_input', ['name' => 'files[]', 'accept' => '.csv,.txt', 'multiple' => true, 'required' => true])</div>
                <div class="col-md-3"><button class="btn btn-primary">Procesar reportes</button></div>
            </form>
            <small class="text-muted">Nombres esperados: “Contenedores en la Terminal”, “Contenedores no Devueltos”, “Extracción día calendario”, “Recepcion por Puerta”.</small>
        </div>
    </div>

    <div class="card">
        <div class="card-header"><h3>Histórico</h3></div>
        <div class="card-body">
            <form method="GET" class="row g-2 mb-3">
                <div class="col-md-3"><input name="search" class="form-control" placeholder="Buscar archivo..." value="{{ request('search') }}"></div>
                <div class="col-md-3"><input type="date" name="fecha_desde" class="form-control" value="{{ request('fecha_desde') }}"></div>
                <div class="col-md-3"><input type="date" name="fecha_hasta" class="form-control" value="{{ request('fecha_hasta') }}"></div>
                <div class="col-md-4">
                    <select name="empresa" class="form-select"><option value="">Todas las empresas</option>
                        @foreach($empresas as $e)<option value="{{ $e }}" {{ request('empresa')==$e?'selected':'' }}>{{ $e }}</option>@endforeach
                    </select>
                </div>
                <div class="col-md-2"><button class="btn btn-primary btn-sm">Filtrar</button></div>
            </form>
            <div class="table-responsive">
                <table class="table table-bordered table-hover table-sm align-middle mb-0">
                    <thead><tr><th><input type="checkbox" class="select-all"></th><th>Fecha</th><th>Archivos</th><th>Terminal</th><th>No devueltos</th><th>Extraídos</th><th>Recepciones</th><th>Críticos</th><th></th></tr></thead>
                    <tbody>
                    @forelse($reportes as $r)
                        <tr><td><input type="checkbox" class="select-item" value="{{ $r->id }}"></td>
                            <td>{{ $r->fecha_reporte }}</td>
                            <td><small>{{ \Illuminate\Support\Str::limit($r->nombre_archivo, 50) }}</small></td>
                            <td>{{ $r->total_terminal }}</td><td>{{ $r->total_no_devueltos }}</td>
                            <td>{{ $r->total_extraidos }}</td><td>{{ $r->total_recepciones }}</td>
                            <td><span class="badge bg-danger">{{ $r->total_criticos }}</span></td>
                            <td class="text-nowrap">
                                <a href="{{ route('logistica.extras.reportes.show', $r->id) }}" class="btn btn-info btn-sm">Ver</a>
                                <a href="{{ route('logistica.extras.reportes.excel', $r->id) }}" class="btn btn-success btn-sm">CSV</a>
                                <a href="{{ route('logistica.extras.reportes.pdf', $r->id) }}" class="btn btn-danger btn-sm">PDF</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="text-center text-muted">Sin reportes.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
            @include('partials.pagination', ['paginator' => $reportes, 'routeName' => 'logistica.extras.reportes'])
        </div>
    </div>
</div>
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const boxes = [...document.querySelectorAll('.select-item')];
    const all = document.querySelector('.select-all');
    const count = document.querySelector('.sel-count');
    function sync() {
        const ids = boxes.filter(b => b.checked).map(b => b.value).join(',');
        document.querySelectorAll('.sel-excel,.sel-pdf,.sel-print').forEach(i => i.value = ids);
        if (count) count.textContent = boxes.filter(b => b.checked).length + ' seleccionados';
        if (all) all.checked = boxes.length > 0 && boxes.every(b => b.checked);
    }
    if (all) all.addEventListener('change', e => { boxes.forEach(b => b.checked = e.target.checked); sync(); });
    document.querySelectorAll('.select-all-btn').forEach(b => b.addEventListener('click', () => { boxes.forEach(x => x.checked = true); sync(); }));
    document.querySelectorAll('.clear-sel-btn').forEach(b => b.addEventListener('click', () => { boxes.forEach(x => x.checked = false); sync(); }));
    boxes.forEach(b => b.addEventListener('change', sync));
    sync();
});
</script>
@endpush
@endsection
