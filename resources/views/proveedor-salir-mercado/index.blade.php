@extends('layouts.app')

@section('title', 'Proveedores para Salir al Mercado')

@section('content')

<div class="container-fluid">

@include('partials.messages')

<div class="card">

<div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">

<h3>Proveedores para Salir al Mercado</h3>

<div class="d-flex flex-wrap gap-2">

<a href="{{ route('proveedor-salir-mercado.create') }}" class="btn btn-primary btn-sm">➕ Nuevo</a>

<form id="exportExcelForm" method="GET" action="{{ route('proveedor-salir-mercado.export.excel') }}" style="display:inline">
    <input type="hidden" name="selected_ids" id="exportExcelSelected" value="">
    <input type="hidden" name="search" value="{{ request('search') }}">
    <input type="hidden" name="Usuario" value="{{ request('Usuario') }}">
    <input type="hidden" name="tipo_producto" value="{{ request('tipo_producto') }}">
    <input type="hidden" name="proveedor" value="{{ request('proveedor') }}">
    <input type="hidden" name="sort_by" value="{{ request('sort_by') }}">
    <input type="hidden" name="sort_dir" value="{{ request('sort_dir') }}">
    <button type="submit" class="btn btn-success btn-sm">📊 Excel</button>
</form>

<form id="exportPdfForm" method="GET" action="{{ route('proveedor-salir-mercado.export.pdf') }}" style="display:inline">
    <input type="hidden" name="selected_ids" id="exportPdfSelected" value="">
    <input type="hidden" name="search" value="{{ request('search') }}">
    <input type="hidden" name="Usuario" value="{{ request('Usuario') }}">
    <input type="hidden" name="tipo_producto" value="{{ request('tipo_producto') }}">
    <input type="hidden" name="proveedor" value="{{ request('proveedor') }}">
    <input type="hidden" name="sort_by" value="{{ request('sort_by') }}">
    <input type="hidden" name="sort_dir" value="{{ request('sort_dir') }}">
    <button type="submit" class="btn btn-danger btn-sm">📄 PDF</button>
</form>

<form id="printForm" method="GET" action="{{ route('proveedor-salir-mercado.print') }}" style="display:inline" target="_blank">
    <input type="hidden" name="selected_ids" id="printSelected" value="">
    <input type="hidden" name="search" value="{{ request('search') }}">
    <input type="hidden" name="Usuario" value="{{ request('Usuario') }}">
    <input type="hidden" name="tipo_producto" value="{{ request('tipo_producto') }}">
    <input type="hidden" name="proveedor" value="{{ request('proveedor') }}">
    <input type="hidden" name="sort_by" value="{{ request('sort_by') }}">
    <input type="hidden" name="sort_dir" value="{{ request('sort_dir') }}">
    <button type="submit" class="btn btn-secondary btn-sm">🖨️ Imprimir</button>
</form>

</div>

</div>

<div class="card-body">

<form method="GET" action="{{ route('proveedor-salir-mercado.index') }}" class="mb-3" id="searchForm">

<div class="row g-2">

    <div class="col-md-3">
        <input type="text" name="search" class="form-control" placeholder="Buscar (Usuario, Proveedor, Solicitud...)" value="{{ request('search') }}">
    </div>

    <div class="col-md-3">
        <select name="Usuario" class="form-select">
            <option value="">Usuario</option>
            @foreach($users ?? [] as $u)
                <option value="{{ $u->Usuario }}" {{ request('Usuario') == $u->Usuario ? 'selected' : '' }}>
                    {{ $u->Usuario }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="col-md-3">
        <select name="tipo_producto" class="form-select">
            <option value="">Tipo Producto</option>
            @foreach($tiposProducto ?? [] as $tp)
                <option value="{{ $tp->{'Id Tipo Producto'} }}" {{ request('tipo_producto') == $tp->{'Id Tipo Producto'} ? 'selected' : '' }}>
                    {{ $tp->{'Tipo Producto'} }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="col-md-3">
        <select name="proveedor" class="form-select">
            <option value="">Proveedor</option>
            @foreach($proveedores ?? [] as $prov)
                <option value="{{ $prov->{'Id Proveedor'} }}" {{ request('proveedor') == $prov->{'Id Proveedor'} ? 'selected' : '' }}>
                    {{ $prov->Proveedor }}
                </option>
            @endforeach
        </select>
    </div>

</div>

<div class="row g-2 mt-2">
    <div class="col-md-4">
        <select name="sort_by" class="form-select">
            <option value="">Ordenar por</option>
            <option value="Id" {{ request('sort_by') == 'Id' ? 'selected' : '' }}>ID</option>
            <option value="Usuario" {{ request('sort_by') == 'Usuario' ? 'selected' : '' }}>Usuario</option>
            <option value="No_Solicitud" {{ request('sort_by') == 'No_Solicitud' ? 'selected' : '' }}>Solicitud</option>
            <option value="Momento" {{ request('sort_by') == 'Momento' ? 'selected' : '' }}>Momento</option>
        </select>
    </div>

    <div class="col-md-2">
        <select name="sort_dir" class="form-select">
            <option value="desc" {{ request('sort_dir', 'desc') == 'desc' ? 'selected' : '' }}>Descendente</option>
            <option value="asc" {{ request('sort_dir') == 'asc' ? 'selected' : '' }}>Ascendente</option>
        </select>
    </div>

    <div class="col-md-6 d-flex gap-2">
        <button type="submit" class="btn btn-primary w-100">Buscar</button>
        <a href="{{ route('proveedor-salir-mercado.index') }}" class="btn btn-secondary w-100">Limpiar</a>
    </div>
</div>

</form>

@if($items->isEmpty())
    <div class="alert alert-info">No hay registros disponibles.</div>
@else

{{-- ⚠️ SIN <form> envolvente: los forms individuales por fila quedan válidos --}}
<div class="table-responsive" style="overflow-x: auto; -webkit-overflow-scrolling: touch;">
<table class="table table-bordered table-hover table-sm align-middle" style="min-width: 1400px;">
<thead class="table-light">
<tr>
    <th width="50"><input type="checkbox" id="selectAll"></th>
    <th width="80">ID</th>
    <th>Usuario</th>
    <th>No. Solicitud</th>
    <th>Año</th>
    <th>Tipo Producto</th>
    <th>Proveedor</th>
    <th>Correo Cuba</th>
    <th>Dirección Cuba</th>
    <th>Dirección Cmatriz</th>
    <th>Correo Cmatriz</th>
    <th>Teléfono Cuba</th>
    <th>Teléfono Cmatriz</th>
    <th>Momento</th>
    <th width="180">Acciones</th>
</tr>
</thead>

<tbody>
@foreach($items as $item)
<tr class="data-row">
    <td><input type="checkbox" name="selected_ids[]" value="{{ $item->Id }}" class="select-item"></td>
    <td>{{ $item->Id }}</td>
    <td>{{ $item->Usuario }}</td>
    <td>{{ $item->{'No Solicitud'} }}</td>
    <td>{{ $item->añosol }}</td>
    <td>{{ $item->tipoProducto ? ($item->tipoProducto->{'Tipo Producto'} ?? $item->{'Tipo Producto'}) : ($item->{'Tipo Producto'} ?? 'N/A') }}</td>
    <td>{{ $item->datosProveedor->Proveedor ?? $item->Proveedor ?? 'N/A' }}</td>
    <td>{{ $item->datosProveedor ? ($item->datosProveedor->{'Correo Cuba'} ?? '') : '' }}</td>
    <td>{{ $item->datosProveedor ? ($item->datosProveedor->{'Dirección Cuba'} ?? $item->datosProveedor->{'Direccion Cuba'} ?? '') : '' }}</td>
    <td>{{ $item->datosProveedor ? ($item->datosProveedor->{'Dirección Cmatriz'} ?? $item->datosProveedor->{'Direccion Cmatriz'} ?? '') : '' }}</td>
    <td>{{ $item->datosProveedor ? ($item->datosProveedor->{'Correo Cmatriz'} ?? '') : '' }}</td>
    <td>{{ $item->datosProveedor ? ($item->datosProveedor->{'Telef Cuba'} ?? '') : '' }}</td>
    <td>{{ $item->datosProveedor ? ($item->datosProveedor->{'Telef Cmatriz'} ?? '') : '' }}</td>
    <td>{{ $item->Momento ? \Carbon\Carbon::parse($item->Momento)->format('d/m/Y H:i') : '-' }}</td>
    <td>
        <div class="btn-group" role="group">
            <a href="{{ route('proveedor-salir-mercado.show', $item->Id) }}" class="btn btn-info btn-sm">Ver</a>
            <a href="{{ route('proveedor-salir-mercado.edit', $item->Id) }}" class="btn btn-warning btn-sm">Editar</a>
            <form action="{{ route('proveedor-salir-mercado.destroy', $item->Id) }}" method="POST" style="display:inline-block;">
                @csrf @method('DELETE')
                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('¿Está seguro de eliminar este registro?')">Eliminar</button>
            </form>
        </div>
    </td>
</tr>
@endforeach
</tbody>

@if($items->isNotEmpty())
<tfoot class="table-light">
<tr>
    <td colspan="7" class="text-end"><strong>Total:</strong></td>
    <td><strong>{{ $items->count() }} registros</strong></td>
    <td colspan="6"></td>
</tr>
</tfoot>
@endif

</table>
</div>

<button type="button" class="btn btn-danger btn-sm mt-2" onclick="deleteSelected()">🗑️ Eliminar Seleccionados</button>

@if($items->hasPages())
@php $queryParams = request()->all(); @endphp
<div class="d-flex justify-content-between align-items-center mt-3">
    <div class="text-muted">
        Mostrando {{ $items->firstItem() }}–{{ $items->lastItem() }} de {{ $items->total() }} registros
    </div>
    <nav>
        <ul class="pagination mb-0">
            <li class="page-item {{ $items->onFirstPage() ? 'disabled' : '' }}">
                @php $queryParams['page'] = 1; @endphp
                <a class="page-link" href="{{ route('proveedor-salir-mercado.index', $queryParams) }}">« Primera</a>
            </li>
            <li class="page-item {{ $items->onFirstPage() ? 'disabled' : '' }}">
                @php $queryParams['page'] = max(1, $items->currentPage() - 1); @endphp
                <a class="page-link" href="{{ route('proveedor-salir-mercado.index', $queryParams) }}">‹</a>
            </li>
            <li class="page-item disabled">
                <span class="page-link">Página {{ $items->currentPage() }} de {{ $items->lastPage() }}</span>
            </li>
            <li class="page-item {{ $items->hasMorePages() ? '' : 'disabled' }}">
                @php $queryParams['page'] = min($items->lastPage(), $items->currentPage() + 1); @endphp
                <a class="page-link" href="{{ route('proveedor-salir-mercado.index', $queryParams) }}">›</a>
            </li>
            <li class="page-item {{ $items->hasMorePages() ? '' : 'disabled' }}">
                @php $queryParams['page'] = $items->lastPage(); @endphp
                <a class="page-link" href="{{ route('proveedor-salir-mercado.index', $queryParams) }}">Última »</a>
            </li>
        </ul>
    </nav>
</div>
@endif

@endif

</div>

</div>

</div>

@push('styles')
<style>
.table-responsive { border: 1px solid #dee2e6; border-radius: 4px; margin-bottom: 1rem; }
.table th, .table td { white-space: nowrap; vertical-align: middle; padding: 0.5rem; }
.table th { font-weight: 600; background-color: #f8f9fa; border-bottom: 2px solid #dee2e6; }
.table-hover tbody tr:hover { background-color: rgba(0, 0, 0, 0.075); }
.btn-group .btn-sm { padding: 0.25rem 0.5rem; }
@media (max-width: 768px) { .table-responsive { -webkit-overflow-scrolling: touch; } .card-body { padding: 0.75rem; } }
.small { font-size: 0.85rem; }

/* ✅ Fila resaltada al seleccionar el checkbox */
tr.row-selected > td {
    background-color: #cfe2ff !important;
    box-shadow: inset 0 0 0 9999px rgba(13, 110, 253, .08);
}
tr.row-selected { transition: background-color .15s ease-in-out; }
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const selectAll = document.getElementById('selectAll');
    const items     = document.querySelectorAll('.select-item');

    function pintarFila(cb) {
        const tr = cb.closest('tr');
        if (!tr) return;
        tr.classList.toggle('row-selected', cb.checked);
    }

    function updateExportSelected() {
        const selected = Array.from(document.querySelectorAll('.select-item:checked')).map(cb => cb.value);
        const selectedString = selected.join(',');
        const excel = document.getElementById('exportExcelSelected');
        const pdf   = document.getElementById('exportPdfSelected');
        const print = document.getElementById('printSelected');

        if (excel) excel.value = selectedString;
        if (pdf)   pdf.value   = selectedString;
        if (print) print.value = selectedString;
    }

    if (selectAll) {
        selectAll.addEventListener('change', function (e) {
            items.forEach(cb => {
                cb.checked = e.target.checked;
                pintarFila(cb);
            });
            updateExportSelected();
        });
    }

    items.forEach(cb => {
        cb.addEventListener('change', function () {
            pintarFila(this);
            updateExportSelected();
            if (selectAll) {
                selectAll.checked = document.querySelectorAll('.select-item:checked').length === items.length;
            }
        });
        pintarFila(cb);
    });

    updateExportSelected();

    if (typeof bootstrap !== 'undefined') {
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[title]'));
        tooltipTriggerList.map(function (el) { return new bootstrap.Tooltip(el); });
    }
});

/* ✅ Eliminar seleccionados con un único POST (sin formularios anidados) */
function deleteSelected() {
    const ids = Array.from(document.querySelectorAll('.select-item:checked')).map(cb => cb.value);
    if (ids.length === 0) {
        alert('Seleccione al menos un registro para eliminar.');
        return;
    }
    if (!confirm('¿Eliminar los ' + ids.length + ' registros seleccionados?')) return;

    const form = document.createElement('form');
    form.method = 'POST';
    form.action = '{{ route('proveedor-salir-mercado.destroy.multiple') }}';

    const token = document.createElement('input');
    token.type = 'hidden'; token.name = '_token'; token.value = '{{ csrf_token() }}';
    form.appendChild(token);

    const method = document.createElement('input');
    method.type = 'hidden'; method.name = '_method'; method.value = 'DELETE';
    form.appendChild(method);

    ids.forEach(id => {
        const i = document.createElement('input');
        i.type = 'hidden'; i.name = 'selected_ids[]'; i.value = id;
        form.appendChild(i);
    });

    document.body.appendChild(form);
    form.submit();
}
</script>
@endpush

@endsection