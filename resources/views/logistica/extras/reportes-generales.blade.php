@extends('layouts.app')
@section('title', 'Reportes generales')
@section('content')
<div class="container-fluid">
    @include('partials.messages')
<div class="card mb-3">
        <div class="card-header d-flex justify-content-between align-items-center gap-3 flex-wrap">
            <h3>Reportes generales de contenedores</h3>
            <div class="d-flex gap-2 flex-wrap align-items-center">
<button type="button" class="btn btn-sm btn-outline-primary select-all-btn">☑️ Seleccionar todo</button>
        <button type="button" class="btn btn-sm btn-outline-secondary clear-sel-btn">☐ Limpiar selección</button>
        <form class="d-inline" method="GET" action="{{ route('logistica.export', ['modulo' => 'reportes-generales', 'tipo' => 'excel']) }}" target="_blank">
            <input type="hidden" class="sel-excel" name="selected">
            <input type="hidden" name="search" value="{{ request('search') }}">
            <button class="btn btn-success btn-sm">📊 Excel</button>
        </form>
        <form class="d-inline" method="GET" action="{{ route('logistica.export', ['modulo' => 'reportes-generales', 'tipo' => 'pdf']) }}" target="_blank">
            <input type="hidden" class="sel-pdf" name="selected">
            <input type="hidden" name="search" value="{{ request('search') }}">
            <button class="btn btn-danger btn-sm">📄 PDF</button>
        </form>
        <form class="d-inline" method="GET" action="{{ route('logistica.export', ['modulo' => 'reportes-generales', 'tipo' => 'print']) }}" target="_blank">
            <input type="hidden" class="sel-print" name="selected">
            <input type="hidden" name="search" value="{{ request('search') }}">
            <button class="btn btn-secondary btn-sm">🖨️ Imprimir</button>
        </form>
        <span class="text-muted small sel-count">0 seleccionados</span>
            </div>
            <div>
                <a href="{{ route('logistica.extras.reportes-gene.excel', request()->all()) }}" class="btn btn-success btn-sm">📊 Excel</a>
                <a href="{{ route('logistica.extras.reportes-gene.pdf', request()->all()) }}" class="btn btn-danger btn-sm">📄 PDF</a>
            </div>
        </div>
        <div class="card-body">
            <div class="row g-3 mb-3">
                @foreach($stats as $k => $v)
                <div class="col-md-3"><div class="card"><div class="card-body">{{ ucfirst(str_replace('_',' ',$k)) }}: <strong class="fs-5">{{ is_numeric($v) ? number_format($v, 2) : $v }}</strong></div></div></div>
                @endforeach
            </div>
            <form method="GET" class="row g-2 mb-3">
                <div class="col-md-2"><select name="mes" class="form-select"><option value="">Mes</option>@for($i=1;$i<=12;$i++)<option value="{{ $i }}" {{ request('mes')==$i?'selected':'' }}>{{ $i }}</option>@endfor</select></div>
                <div class="col-md-2"><input name="anio" type="number" class="form-control" placeholder="Año" value="{{ request('anio') }}"></div>
                <div class="col-md-2"><select name="estado" class="form-select"><option value="">Estado</option>@foreach($estados as $e)<option value="{{ $e }}" {{ request('estado')==$e?'selected':'' }}>{{ $e }}</option>@endforeach</select></div>
                <div class="col-md-3"><select name="especialista" class="form-select"><option value="">Especialista</option>@foreach($especialistas as $e)<option value="{{ $e }}" {{ request('especialista')==$e?'selected':'' }}>{{ $e }}</option>@endforeach</select></div>
                <div class="col-md-2"><select name="programa" class="form-select"><option value="">Programa</option>@foreach($programas as $p)<option value="{{ $p }}" {{ request('programa')==$p?'selected':'' }}>{{ $p }}</option>@endforeach</select></div>
                <div class="col-md-1"><button class="btn btn-primary btn-sm w-100">Filtrar</button></div>
            </form>
            <div class="table-responsive">
                <table class="table table-bordered table-hover table-sm align-middle mb-0">
                    <thead><tr><th><input type="checkbox" class="select-all"></th><th>Contenedor</th><th>B/L</th><th>Cliente</th><th>Proveedor</th><th>Estado</th><th>Canal</th><th>Arribo</th><th>Especialista</th></tr></thead>
                    <tbody>
                    @forelse($contenedores as $c)
                        <tr><td><input type="checkbox" class="select-item" value="{{ $c->id }}"></td><td>{{ $c->numero }}</td><td>{{ $c->billOfLading->numero ?? '-' }}</td>
                        <td>{{ $c->billOfLading->cliente->nombre ?? '-' }}</td><td>{{ $c->billOfLading->proveedor->nombre ?? '-' }}</td>
                        <td>{{ $c->estado }}</td><td>{{ $c->canal_aduana }}</td>
                        <td>{{ optional($c->fecha_arribo)->format('d/m/Y') }}</td><td>{{ $c->billOfLading->especialista ?? '-' }}</td></tr>
                    @empty
                        <tr><td colspan="8" class="text-center text-muted">Sin resultados.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
            @include('partials.pagination', ['paginator' => $contenedores, 'routeName' => 'logistica.extras.reportes-gene'])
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
