@extends('layouts.app')

@section('title', 'Puertos de Carga')
@section('content')
<div class="container-fluid">
    @include('partials.messages')
<div class="card">
        <div class="card-header d-flex justify-content-between align-items-center gap-3 flex-wrap">
            <h3>Puertos de Carga</h3>
            <div class="d-flex gap-2 flex-wrap align-items-center">
                <a href="{{ route('logistica.puertos.create') }}" class="btn btn-primary btn-sm text-nowrap">➕ Nuevo</a>
<button type="button" class="btn btn-sm btn-outline-primary select-all-btn">☑️ Seleccionar todo</button>
        <button type="button" class="btn btn-sm btn-outline-secondary clear-sel-btn">☐ Limpiar selección</button>
        <form class="d-inline" method="GET" action="{{ route('logistica.export', ['modulo' => 'puertos', 'tipo' => 'excel']) }}" target="_blank">
            <input type="hidden" class="sel-excel" name="selected">
            <input type="hidden" name="search" value="{{ request('search') }}">
            <button class="btn btn-success btn-sm">📊 Excel</button>
        </form>
        <form class="d-inline" method="GET" action="{{ route('logistica.export', ['modulo' => 'puertos', 'tipo' => 'pdf']) }}" target="_blank">
            <input type="hidden" class="sel-pdf" name="selected">
            <input type="hidden" name="search" value="{{ request('search') }}">
            <button class="btn btn-danger btn-sm">📄 PDF</button>
        </form>
        <form class="d-inline" method="GET" action="{{ route('logistica.export', ['modulo' => 'puertos', 'tipo' => 'print']) }}" target="_blank">
            <input type="hidden" class="sel-print" name="selected">
            <input type="hidden" name="search" value="{{ request('search') }}">
            <button class="btn btn-secondary btn-sm">🖨️ Imprimir</button>
        </form>
        <span class="text-muted small sel-count">0 seleccionados</span>
            </div>

        </div>
        <div class="card-body">
            <form method="GET" class="row g-2 mb-3">
                <div class="col-md-6"><input name="search" class="form-control" placeholder="Buscar..." value="{{ request('search') }}"></div>
                <div class="col-md-2"><button class="btn btn-primary btn-sm">Buscar</button></div>
                <div class="col-md-2"><a href="{{ route('logistica.puertos.index') }}" class="btn btn-secondary btn-sm">Limpiar</a></div>
            </form>
            <div class="table-responsive">
                <table class="table table-bordered table-hover table-sm align-middle mb-0">
                    <thead><tr><th><input type="checkbox" class="select-all"></th>
                        <th>Id</th>
                        <th>Created by</th>
                        <th>Updated by</th>
                        <th>Nombre</th>
                        <th>Created at</th>
                        <th>Updated at</th>
                        <th>Acciones</th>
                    </tr></thead>
                    <tbody>
                    @forelse($items as $item)
                        <tr><td><input type="checkbox" class="select-item" value="{{ $item->id }}"></td>
                            <td>{{ $item->{'id'} ?? '-' }}</td>
                            <td>{{ $item->{'created_by'} ?? '-' }}</td>
                            <td>{{ $item->{'updated_by'} ?? '-' }}</td>
                            <td>{{ $item->{'nombre'} ?? '-' }}</td>
                            <td>{{ $item->{'created_at'} ?? '-' }}</td>
                            <td>{{ $item->{'updated_at'} ?? '-' }}</td>
                            <td class="text-nowrap">
                                <a href="{{ route('logistica.puertos.show', $item->id) }}" class="btn btn-info btn-sm">Ver</a>
                                <a href="{{ route('logistica.puertos.edit', $item->id) }}" class="btn btn-warning btn-sm">Editar</a>
                                <form method="POST" action="{{ route('logistica.puertos.destroy', $item->id) }}" class="d-inline" onsubmit="return confirm('¿Eliminar?')">
                                    @csrf @method('DELETE')<button class="btn btn-danger btn-sm">Eliminar</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="{{ count($items->first() ? array_keys($items->first()->getAttributes()) : []) + 1 }}" class="text-center text-muted">Sin registros.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
            @include('partials.pagination', ['paginator' => $items, 'routeName' => 'logistica.puertos.index'])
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
