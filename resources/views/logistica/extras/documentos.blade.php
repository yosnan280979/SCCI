@extends('layouts.app')

@section('title', 'Documentos de Aduana')
@section('content')
<div class="container-fluid">
    @include('partials.messages')
<div class="card">
        <div class="card-header d-flex justify-content-between align-items-center gap-3 flex-wrap"><h3>Documentos de Aduana</h3><div class="d-flex gap-2 flex-wrap align-items-center">
<button type="button" class="btn btn-sm btn-outline-primary select-all-btn">☑️ Seleccionar todo</button>
        <button type="button" class="btn btn-sm btn-outline-secondary clear-sel-btn">☐ Limpiar selección</button>
        <form class="d-inline" method="GET" action="{{ route('logistica.export', ['modulo' => 'documentos', 'tipo' => 'excel']) }}" target="_blank">
            <input type="hidden" class="sel-excel" name="selected">
            <input type="hidden" name="search" value="{{ request('search') }}">
            <button class="btn btn-success btn-sm">📊 Excel</button>
        </form>
        <form class="d-inline" method="GET" action="{{ route('logistica.export', ['modulo' => 'documentos', 'tipo' => 'pdf']) }}" target="_blank">
            <input type="hidden" class="sel-pdf" name="selected">
            <input type="hidden" name="search" value="{{ request('search') }}">
            <button class="btn btn-danger btn-sm">📄 PDF</button>
        </form>
        <form class="d-inline" method="GET" action="{{ route('logistica.export', ['modulo' => 'documentos', 'tipo' => 'print']) }}" target="_blank">
            <input type="hidden" class="sel-print" name="selected">
            <input type="hidden" name="search" value="{{ request('search') }}">
            <button class="btn btn-secondary btn-sm">🖨️ Imprimir</button>
        </form>
        <span class="text-muted small sel-count">0 seleccionados</span>
            </div></div>
        <div class="card-body">
            <form method="GET" class="row g-2 mb-3">
                <div class="col-md-6"><input name="search" class="form-control" placeholder="Buscar..." value="{{ request('search') }}"></div>
                <div class="col-md-2"><button class="btn btn-primary btn-sm">Buscar</button></div>
            </form>
<form method="POST" action="{{ route('logistica.extras.documentos.store') }}" enctype="multipart/form-data" class="row g-2 align-items-end mb-3">@csrf<div class="col-md-6">@include('partials.file_input', ['name' => 'archivo', 'required' => true])</div><div class="col-md-3"><button class="btn btn-primary btn-sm">Subir documento</button></div></form>
            <div class="table-responsive">
                <table class="table table-bordered table-hover table-sm align-middle mb-0">
                    <thead><tr><th><input type="checkbox" class="select-all"></th>
                        <th>nombre original</th>
                        <th>tipo mime</th>
                        <th>tamaño</th>
                        <th>user id</th>
                        <th>created at</th>                        </tr></thead>
                    <tbody>
                    @forelse($items as $item)
                        <tr><td><input type="checkbox" class="select-item" value="{{ $item->id }}"></td>
                            <td>{{ $item->{'nombre_original'} ?? '-' }}</td>
                            <td>{{ $item->{'tipo_mime'} ?? '-' }}</td>
                            <td>{{ $item->{'tamaño'} ?? '-' }}</td>
                            <td>{{ $item->{'user_id'} ?? '-' }}</td>
                            <td>{{ $item->{'created_at'} ?? '-' }}</td>                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center text-muted">Sin registros.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
            @include('partials.pagination', ['paginator' => $items, 'routeName' => 'logistica.extras.documentos'])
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
