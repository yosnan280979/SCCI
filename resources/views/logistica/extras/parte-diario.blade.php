@extends('layouts.app')
@section('title', 'Parte Diario')
@section('content')
<div class="container-fluid">
    @include('partials.messages')
<div class="card">
        <div class="card-header d-flex justify-content-between align-items-center gap-3 flex-wrap"><h3>Parte Diario de Contenedores</h3><div class="d-flex gap-2 flex-wrap align-items-center">
<button type="button" class="btn btn-sm btn-outline-primary select-all-btn">☑️ Seleccionar todo</button>
        <button type="button" class="btn btn-sm btn-outline-secondary clear-sel-btn">☐ Limpiar selección</button>
        <form class="d-inline" method="GET" action="{{ route('logistica.export', ['modulo' => 'parte-diario', 'tipo' => 'excel']) }}" target="_blank">
            <input type="hidden" class="sel-excel" name="selected">
            <input type="hidden" name="search" value="{{ request('search') }}">
            <button class="btn btn-success btn-sm">📊 Excel</button>
        </form>
        <form class="d-inline" method="GET" action="{{ route('logistica.export', ['modulo' => 'parte-diario', 'tipo' => 'pdf']) }}" target="_blank">
            <input type="hidden" class="sel-pdf" name="selected">
            <input type="hidden" name="search" value="{{ request('search') }}">
            <button class="btn btn-danger btn-sm">📄 PDF</button>
        </form>
        <form class="d-inline" method="GET" action="{{ route('logistica.export', ['modulo' => 'parte-diario', 'tipo' => 'print']) }}" target="_blank">
            <input type="hidden" class="sel-print" name="selected">
            <input type="hidden" name="search" value="{{ request('search') }}">
            <button class="btn btn-secondary btn-sm">🖨️ Imprimir</button>
        </form>
        <span class="text-muted small sel-count">0 seleccionados</span>
            </div></div>
        <div class="card-body">
            <div class="row mb-3">
                <div class="col-md-3"><div class="card"><div class="card-body">Total: <strong class="fs-4">{{ $stats['total'] }}</strong></div></div></div>
                <div class="col-md-3"><div class="card"><div class="card-body">Canal rojo: <strong class="fs-4 text-danger">{{ $stats['canal_rojo'] }}</strong></div></div></div>
                @foreach($stats['por_estado'] as $estado => $cant)
                <div class="col-md-2"><div class="card"><div class="card-body">{{ $estado ?: 'Sin estado' }}: <strong>{{ $cant }}</strong></div></div></div>
                @endforeach
            </div>

            <form method="POST" action="{{ route('logistica.extras.parte-pdf') }}" id="pdfForm" target="_blank">
                @csrf
                <input type="hidden" name="ids" id="pdfIds">
                <button class="btn btn-danger btn-sm mb-2">📄 Descargar PDF de seleccionados</button>
            </form>
            <form method="POST" action="{{ route('logistica.extras.parte-enviar') }}" id="mailForm" class="row g-2 mb-3 align-items-end">
                @csrf
                <input type="hidden" name="ids" id="mailIds">
                <div class="col-md-6"><label class="form-label">Correos (separados por coma o ;)</label><input name="emails" class="form-control" value="{{ auth()->user()->Correo }}" required></div>
                <div class="col-md-3"><button class="btn btn-primary">✉️ Enviar por correo</button></div>
            </form>

            <form method="GET" class="row g-2 mb-3"><div class="col-md-6"><input name="search" class="form-control" placeholder="Buscar contenedor o B/L..." value="{{ request('search') }}"></div><div class="col-md-2"><button class="btn btn-primary btn-sm">Buscar</button></div></form>
            <div class="table-responsive">
                <table class="table table-bordered table-hover table-sm align-middle mb-0">
                    <thead><tr><th><input type="checkbox" class="select-all"></th>
                        <th></th><th>Contenedor</th><th>B/L</th><th>Cliente</th><th>Proveedor</th>
                        <th>Fecha arribo</th><th>Estado</th><th>Canal</th>
                    </tr></thead>
                    <tbody>
                    @forelse($contenedores as $c)
                        <tr>
                            <td><input type="checkbox" class="select-item" value="{{ $c->id }}"></td>
                            <td>{{ $c->numero }}</td>
                            <td>{{ $c->billOfLading->numero ?? '-' }}</td>
                            <td>{{ $c->billOfLading->cliente->nombre ?? '-' }}</td>
                            <td>{{ $c->billOfLading->proveedor->nombre ?? '-' }}</td>
                            <td>{{ optional($c->fecha_arribo)->format('d/m/Y') }}</td>
                            <td>{{ $c->estado ?? '-' }}</td>
                            <td>{{ $c->canal_aduana ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="text-center text-muted">Sin contenedores con fecha de arribo.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
            @include('partials.pagination', ['paginator' => $contenedores, 'routeName' => 'logistica.extras.parte-diario'])
        </div>
    </div>
</div>
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    function selected() {
        return [...document.querySelectorAll('.select-item:checked')].map(c => c.value).join(',');
    }
    document.getElementById('pdfForm').addEventListener('submit', () => document.getElementById('pdfIds').value = selected());
    document.getElementById('mailForm').addEventListener('submit', () => document.getElementById('mailIds').value = selected());
});
</script>
@endpush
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
