@extends('layouts.app')

@section('title', 'Salidas al Mercado')

@section('content')
<div class="container-fluid">
    @include('partials.messages')

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
            <h3>Listado de Salidas al Mercado</h3>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('operaciones.create') }}" class="btn btn-primary btn-sm">➕ Nuevo</a>
                <form id="exportForm" method="GET" action="{{ route('operaciones.export.excel') }}" style="display:inline">
                    @csrf
                    <input type="hidden" name="selected" id="exportSelected" value="">
                    <button type="submit" class="btn btn-success btn-sm">📊 Excel</button>
                </form>
                <form id="exportPdfForm" method="GET" action="{{ route('operaciones.export.pdf') }}" style="display:inline">
                    @csrf
                    <input type="hidden" name="selected" id="exportPdfSelected" value="">
                    <button type="submit" class="btn btn-danger btn-sm">📄 PDF</button>
                </form>
                <form id="printForm" method="GET" action="{{ route('operaciones.print') }}" style="display:inline" target="_blank">
                    @csrf
                    <input type="hidden" name="selected" id="printSelected" value="">
                    <button type="submit" class="btn btn-secondary btn-sm">🖨️ Imprimir</button>
                </form>
            </div>
        </div>

        <div class="card-body">
            <!-- Filtros -->
            <form method="GET" action="{{ route('operaciones.index') }}" class="mb-3">
                <div class="row g-2">
                    <div class="col-md-3">
                        <input type="text" name="search" class="form-control" placeholder="Buscar..." value="{{ request('search') }}">
                    </div>
                    <div class="col-md-3">
                        <input type="text" name="usuario" class="form-control" placeholder="Usuario" value="{{ request('usuario') }}">
                    </div>
                    <div class="col-md-3">
                        <select name="tipo_producto" class="form-select">
                            <option value="">Todos los tipos</option>
                            @foreach($tiposProducto as $tp)
                                <option value="{{ $tp->{'Id Tipo Producto'} }}" {{ request('tipo_producto') == $tp->{'Id Tipo Producto'} ? 'selected' : '' }}>
                                    {{ $tp->{'Tipo Producto'} }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <select name="proveedor" class="form-select">
                            <option value="">Todos los proveedores</option>
                            @foreach($proveedores as $prov)
                                <option value="{{ $prov->{'Id Proveedor'} }}" {{ request('proveedor') == $prov->{'Id Proveedor'} ? 'selected' : '' }}>
                                    {{ $prov->Proveedor }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="row g-2 mt-2">
                    <div class="col-md-3">
                        <select name="sort_by" class="form-select">
                            <option value="Id" {{ request('sort_by') == 'Id' ? 'selected' : '' }}>ID</option>
                            <option value="Usuario" {{ request('sort_by') == 'Usuario' ? 'selected' : '' }}>Usuario</option>
                            <option value="No Solicitud" {{ request('sort_by') == 'No Solicitud' ? 'selected' : '' }}>No. Solicitud</option>
                            <option value="Momento" {{ request('sort_by') == 'Momento' ? 'selected' : '' }}>Momento</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <select name="sort_dir" class="form-select">
                            <option value="desc" {{ request('sort_dir', 'desc') == 'desc' ? 'selected' : '' }}>Descendente</option>
                            <option value="asc" {{ request('sort_dir') == 'asc' ? 'selected' : '' }}>Ascendente</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary w-100">Buscar</button>
                    </div>
                    <div class="col-md-2">
                        <a href="{{ route('operaciones.index') }}" class="btn btn-secondary w-100">Limpiar</a>
                    </div>
                </div>
            </form>

            @if($items->isEmpty())
                <div class="alert alert-info">No hay salidas registradas.</div>
            @else
                {{-- ⚠️ SIN <form> envolvente: los forms individuales por fila quedan válidos --}}
                <div class="table-responsive">
                    <table class="table table-bordered table-hover table-sm align-middle">
                        <thead class="table-light">
                            <tr>
                                <th width="50"><input type="checkbox" id="selectAll"></th>
                                <th>ID</th>
                                <th>Usuario</th>
                                <th>No. Solicitud</th>
                                <th>Año</th>
                                <th>Tipo Producto</th>
                                <th>Proveedor</th>
                                <th>Momento</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($items as $item)
                                <tr class="data-row">
                                    <td><input type="checkbox" name="ids[]" value="{{ $item->Id }}" class="select-item"></td>
                                    <td>{{ $item->Id }}</td>
                                    <td>{{ $item->user->{'Nombre completo'} ?? $item->Usuario }}</td>
                                    <td>{{ $item->{'No Solicitud'} }}</td>
                                    <td>{{ $item->añosol }}</td>
                                    <td>{{ $item->tipoProducto->{'Tipo Producto'} ?? '' }}</td>
                                    <td>{{ $item->proveedor->Proveedor ?? '' }}</td>
                                    <td>{{ $item->Momento ? \Carbon\Carbon::parse($item->Momento)->format('d/m/Y H:i') : '' }}</td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('operaciones.show', $item->Id) }}" class="btn btn-info btn-sm">Ver</a>
                                            <a href="{{ route('operaciones.edit', $item->Id) }}" class="btn btn-warning btn-sm">Editar</a>
                                            <form action="{{ route('operaciones.destroy', $item->Id) }}" method="POST" style="display:inline;">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar esta salida?')">Eliminar</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                        @if($items->isNotEmpty())
                        <tfoot>
                            <tr>
                                <td colspan="8" class="text-end"><strong>Total:</strong></td>
                                <td><strong>{{ $items->total() }} registros</strong></td>
                            </tr>
                        </tfoot>
                        @endif
                    </table>
                </div>

                <button type="button" class="btn btn-danger btn-sm mt-2" onclick="deleteSelected()">
                    🗑️ Eliminar Seleccionados
                </button>

                <div class="d-flex justify-content-between align-items-center mt-3">
                    <div class="text-muted">
                        Mostrando {{ $items->firstItem() }}–{{ $items->lastItem() }} de {{ $items->total() }}
                    </div>
                    @include('partials.pagination', ['paginator' => $items, 'routeName' => 'operaciones.index'])
                </div>
            @endif
        </div>
    </div>
</div>

@push('styles')
<style>
.table-responsive { border: 1px solid #dee2e6; border-radius: 4px; margin-bottom: 1rem; }
.table th, .table td { vertical-align: middle; padding: 0.5rem; }
.table-hover tbody tr:hover { background-color: rgba(0, 0, 0, 0.075); }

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
        const str = selected.join(',');
        const excel = document.getElementById('exportSelected');
        const pdf   = document.getElementById('exportPdfSelected');
        const print = document.getElementById('printSelected');
        if (excel) excel.value = str;
        if (pdf)   pdf.value   = str;
        if (print) print.value = str;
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
});

/* ✅ Eliminar seleccionados con un único POST (sin formularios anidados) */
function deleteSelected() {
    const ids = Array.from(document.querySelectorAll('.select-item:checked')).map(cb => cb.value);
    if (ids.length === 0) {
        alert('Seleccione al menos una salida para eliminar.');
        return;
    }
    if (!confirm('¿Eliminar las ' + ids.length + ' salidas seleccionadas?')) return;

    const form = document.createElement('form');
    form.method = 'POST';
    form.action = '{{ route('operaciones.destroy.multiple') }}';

    const token = document.createElement('input');
    token.type = 'hidden'; token.name = '_token'; token.value = '{{ csrf_token() }}';
    form.appendChild(token);

    const method = document.createElement('input');
    method.type = 'hidden'; method.name = '_method'; method.value = 'DELETE';
    form.appendChild(method);

    ids.forEach(id => {
        const i = document.createElement('input');
        i.type = 'hidden'; i.name = 'ids[]'; i.value = id;
        form.appendChild(i);
    });

    document.body.appendChild(form);
    form.submit();
}
</script>
@endpush

@endsection