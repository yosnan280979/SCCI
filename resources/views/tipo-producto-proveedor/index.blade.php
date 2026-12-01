@extends('layouts.app')
@section('title', 'Tipo Producto vs Proveedor')
@section('content')
<div class="container-fluid">
@include('partials.messages')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
        <h3>Listado de Relaciones Tipo Producto-Proveedor</h3>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('tipo-producto-proveedor.create') }}" class="btn btn-primary btn-sm">➕ Nuevo</a>

            <form id="exportExcelForm" method="GET" action="{{ route('tipo-producto-proveedor.export.excel') }}" style="display: inline">
                <input type="hidden" name="selected" id="exportExcelSelected" value="">
                <input type="hidden" name="search" value="{{ request('search') }}">
                <input type="hidden" name="Tipo_Producto" value="{{ request('Tipo_Producto') }}">
                <input type="hidden" name="Proveedor" value="{{ request('Proveedor') }}">
                <input type="hidden" name="Datos" value="{{ request('Datos') }}">
                <button type="submit" class="btn btn-success btn-sm">📊 Excel</button>
            </form>

            <form id="exportPdfForm" method="GET" action="{{ route('tipo-producto-proveedor.export.pdf') }}" style="display: inline">
                <input type="hidden" name="selected" id="exportPdfSelected" value="">
                <input type="hidden" name="search" value="{{ request('search') }}">
                <input type="hidden" name="Tipo_Producto" value="{{ request('Tipo_Producto') }}">
                <input type="hidden" name="Proveedor" value="{{ request('Proveedor') }}">
                <input type="hidden" name="Datos" value="{{ request('Datos') }}">
                <button type="submit" class="btn btn-danger btn-sm">📄 PDF</button>
            </form>

            <form id="printForm" method="GET" action="{{ route('tipo-producto-proveedor.print') }}" style="display: inline" target="_blank">
                <input type="hidden" name="selected" id="printSelected" value="">
                <input type="hidden" name="search" value="{{ request('search') }}">
                <input type="hidden" name="Tipo_Producto" value="{{ request('Tipo_Producto') }}">
                <input type="hidden" name="Proveedor" value="{{ request('Proveedor') }}">
                <input type="hidden" name="Datos" value="{{ request('Datos') }}">
                <button type="submit" class="btn btn-secondary btn-sm">🖨️ Imprimir</button>
            </form>
        </div>
    </div>

    <div class="card-body">
        <!-- Filtros -->
        <form method="GET" action="{{ route('tipo-producto-proveedor.index') }}" class="mb-3">
            <div class="row g-2">
                <div class="col-md-4">
                    <input type="text" name="search" class="form-control" placeholder="Buscar (Tipo Producto, Proveedor, Datos...)"
                          value="{{ request('search') }}">
                </div>
                <div class="col-md-3">
                    <select name="Tipo_Producto" class="form-select">
                        <option value="">Tipo Producto</option>
                        @foreach($tiposProductos as $tipo)
                            <option value="{{ $tipo->{'Id Tipo Producto'} }}"
                               {{ request('Tipo_Producto') == $tipo->{'Id Tipo Producto'} ? 'selected' : '' }}>
                               {{ $tipo->{'Tipo Producto'} }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <select name="Proveedor" class="form-select">
                        <option value="">Proveedor</option>
                        @foreach($proveedores as $proveedor)
                            <option value="{{ $proveedor->{'Id Proveedor'} }}"
                               {{ request('Proveedor') == $proveedor->{'Id Proveedor'} ? 'selected' : '' }}>
                               {{ $proveedor->Proveedor ?: ('Proveedor #'.$proveedor->{'Id Proveedor'}) }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2 d-flex gap-2">
                    <button type="submit" class="btn btn-primary w-100">Buscar</button>
                    <a href="{{ route('tipo-producto-proveedor.index') }}" class="btn btn-secondary w-100">Limpiar</a>
                </div>
            </div>
            <div class="row g-2 mt-2">
                <div class="col-md-3">
                    <select name="sort_by" class="form-select">
                        <option value="">Ordenar por</option>
                        <option value="Id Tipo Producto" {{ request('sort_by') == 'Id Tipo Producto' ? 'selected' : '' }}>ID Tipo Producto</option>
                        <option value="Id Proveedor" {{ request('sort_by') == 'Id Proveedor' ? 'selected' : '' }}>ID Proveedor</option>
                        <option value="Datos" {{ request('sort_by') == 'Datos' ? 'selected' : '' }}>Datos</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <select name="sort_dir" class="form-select">
                        <option value="desc" {{ request('sort_dir', 'desc') == 'desc' ? 'selected' : '' }}>Descendente</option>
                        <option value="asc" {{ request('sort_dir') == 'asc' ? 'selected' : '' }}>Ascendente</option>
                    </select>
                </div>
            </div>
        </form>

        @if($items->isEmpty())
            <div class="alert alert-info">No hay relaciones registradas.</div>
        @else
            {{-- ⚠️ SIN <form> envolvente: los forms individuales por fila quedan válidos --}}
            <div class="table-responsive" style="overflow-x: auto; -webkit-overflow-scrolling: touch;">
                <table class="table table-bordered table-hover table-sm align-middle" style="min-width: 1000px;">
                    <thead class="table-light">
                        <tr>
                            <th width="50">
                                <input type="checkbox" id="selectAll">
                            </th>
                            <th>
                                @php
                                    $queryParams = request()->all();
                                    $queryParams['sort_by'] = 'Id Tipo Producto';
                                    $queryParams['sort_dir'] = (request('sort_by') == 'Id Tipo Producto' && request('sort_dir', 'desc') == 'desc') ? 'asc' : 'desc';
                                @endphp
                                <a href="{{ route('tipo-producto-proveedor.index', $queryParams) }}">
                                    ID Tipo Prod.
                                    @if(request('sort_by') == 'Id Tipo Producto')
                                        @if(request('sort_dir', 'desc') == 'desc')
                                            <i class="fas fa-sort-down"></i>
                                        @else
                                            <i class="fas fa-sort-up"></i>
                                        @endif
                                    @else
                                        <i class="fas fa-sort"></i>
                                    @endif
                                </a>
                            </th>
                            <th>
                                @php
                                    $queryParams = request()->all();
                                    $queryParams['sort_by'] = 'Id Proveedor';
                                    $queryParams['sort_dir'] = (request('sort_by') == 'Id Proveedor' && request('sort_dir', 'desc') == 'desc') ? 'asc' : 'desc';
                                @endphp
                                <a href="{{ route('tipo-producto-proveedor.index', $queryParams) }}">
                                    ID Proveedor
                                    @if(request('sort_by') == 'Id Proveedor')
                                        @if(request('sort_dir', 'desc') == 'desc')
                                            <i class="fas fa-sort-down"></i>
                                        @else
                                            <i class="fas fa-sort-up"></i>
                                        @endif
                                    @else
                                        <i class="fas fa-sort"></i>
                                    @endif
                                </a>
                            </th>
                            <th width="200">Tipo Producto</th>
                            <th width="200">Proveedor</th>
                            <th width="300">
                                @php
                                    $queryParams = request()->all();
                                    $queryParams['sort_by'] = 'Datos';
                                    $queryParams['sort_dir'] = (request('sort_by') == 'Datos' && request('sort_dir', 'desc') == 'desc') ? 'asc' : 'desc';
                                @endphp
                                <a href="{{ route('tipo-producto-proveedor.index', $queryParams) }}">
                                    Datos / Contacto
                                    @if(request('sort_by') == 'Datos')
                                        @if(request('sort_dir', 'desc') == 'desc')
                                            <i class="fas fa-sort-down"></i>
                                        @else
                                            <i class="fas fa-sort-up"></i>
                                        @endif
                                    @else
                                        <i class="fas fa-sort"></i>
                                    @endif
                                </a>
                            </th>
                            <th width="200">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($items as $item)
                            @php
                                $datosMostrar    = $item->datos_con_fallback;
                                $tieneDatosReales = $item->tiene_datos_reales;
                            @endphp
                            <tr class="data-row">
                                <td>
                                    <input type="checkbox" name="ids[]" value="{{ $item->{'Id Tipo Producto'} }}-{{ $item->{'Id Proveedor'} }}" class="select-item">
                                </td>
                                <td>{{ $item->{'Id Tipo Producto'} }}</td>
                                <td>{{ $item->{'Id Proveedor'} }}</td>
                                <td>{{ $item->tipoProducto->{'Tipo Producto'} ?? 'N/A' }}</td>
                                <td>{{ $item->proveedor->Proveedor ?? 'N/A' }}</td>
                                <td title="{{ $datosMostrar }}" class="{{ $tieneDatosReales ? '' : 'text-muted fst-italic' }}">
                                    {{ \Illuminate\Support\Str::limit($datosMostrar, 60) }}
                                </td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('tipo-producto-proveedor.show', ['idTipoProducto' => $item->{'Id Tipo Producto'}, 'idProveedor' => $item->{'Id Proveedor'}]) }}" class="btn btn-info btn-sm">Ver</a>
                                        <a href="{{ route('tipo-producto-proveedor.edit', ['idTipoProducto' => $item->{'Id Tipo Producto'}, 'idProveedor' => $item->{'Id Proveedor'}]) }}" class="btn btn-warning btn-sm">Editar</a>
                                        <form action="{{ route('tipo-producto-proveedor.destroy', ['idTipoProducto' => $item->{'Id Tipo Producto'}, 'idProveedor' => $item->{'Id Proveedor'}]) }}" method="POST" style="display:inline-block;">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('¿Está seguro de eliminar esta relación?')">Eliminar</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                    @if($items->isNotEmpty())
                    <tfoot class="table-light">
                        <tr>
                            <td colspan="5" class="text-end"><strong>Total:</strong></td>
                            <td><strong>{{ $items->count() }} registros</strong></td>
                            <td></td>
                        </tr>
                    </tfoot>
                    @endif
                </table>
            </div>

            <button type="button" class="btn btn-danger btn-sm mt-2" onclick="deleteSelected()">
                🗑️ Eliminar Seleccionados
            </button>

            @if($items->hasPages())
                @php
                    $queryParams = request()->all();
                @endphp
                <div class="d-flex justify-content-between align-items-center mt-3">
                    <div class="text-muted">
                        Mostrando {{ $items->firstItem() }}–{{ $items->lastItem() }} de {{ $items->total() }} registros
                    </div>
                    <nav>
                        <ul class="pagination mb-0">
                            <li class="page-item {{ $items->onFirstPage() ? 'disabled' : '' }}">
                                @php $queryParams['page'] = 1; @endphp
                                <a class="page-link" href="{{ route('tipo-producto-proveedor.index', $queryParams) }}">« Primera</a>
                            </li>
                            <li class="page-item {{ $items->onFirstPage() ? 'disabled' : '' }}">
                                @php $queryParams['page'] = max(1, $items->currentPage() - 1); @endphp
                                <a class="page-link" href="{{ route('tipo-producto-proveedor.index', $queryParams) }}">‹</a>
                            </li>
                            <li class="page-item disabled">
                                <span class="page-link">Página {{ $items->currentPage() }} de {{ $items->lastPage() }}</span>
                            </li>
                            <li class="page-item {{ $items->hasMorePages() ? '' : 'disabled' }}">
                                @php $queryParams['page'] = min($items->lastPage(), $items->currentPage() + 1); @endphp
                                <a class="page-link" href="{{ route('tipo-producto-proveedor.index', $queryParams) }}">›</a>
                            </li>
                            <li class="page-item {{ $items->hasMorePages() ? '' : 'disabled' }}">
                                @php $queryParams['page'] = $items->lastPage(); @endphp
                                <a class="page-link" href="{{ route('tipo-producto-proveedor.index', $queryParams) }}">Última »</a>
                            </li>
                        </ul>
                    </nav>
                </div>
            @endif
        @endif
    </div>
</div>
</div>

<style>
.table-responsive { border: 1px solid #dee2e6; border-radius: 4px; margin-bottom: 1rem; }
.table th, .table td { white-space: nowrap; vertical-align: middle; padding: 0.5rem; }
[title] { cursor: help; position: relative; }
.btn-group .btn-sm { padding: 0.25rem 0.5rem; }
@media (max-width: 768px) { .table-responsive { -webkit-overflow-scrolling: touch; } .card-body { padding: 0.75rem; } }
.table-sm { font-size: 0.875rem; }
.table th { font-weight: 600; background-color: #f8f9fa; border-bottom: 2px solid #dee2e6; }
.table-hover tbody tr:hover { background-color: rgba(0, 0, 0, 0.075); }
.badge { padding: 0.35em 0.65em; font-size: 0.75em; font-weight: 600; }
.table th a { color: inherit; text-decoration: none; display: flex; align-items: center; justify-content: space-between; }
.table th a:hover { color: #0d6efd; }

/* ✅ Fila resaltada al seleccionar el checkbox */
tr.row-selected > td {
    background-color: #cfe2ff !important;
    box-shadow: inset 0 0 0 9999px rgba(13, 110, 253, .08);
}
tr.row-selected { transition: background-color .15s ease-in-out; }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const selectAll = document.getElementById('selectAll');
    const items     = document.querySelectorAll('.select-item');

    function pintarFila(cb) {
        const tr = cb.closest('tr');
        if (!tr) return;
        tr.classList.toggle('row-selected', cb.checked);
    }

    function updateExportSelected() {
        const selected = [];
        document.querySelectorAll('.select-item:checked').forEach(cb => selected.push(cb.value));
        const selectedString = selected.join(',');
        const excel = document.getElementById('exportExcelSelected');
        const pdf   = document.getElementById('exportPdfSelected');
        const print = document.getElementById('printSelected');
        if (excel) excel.value = selectedString;
        if (pdf)   pdf.value   = selectedString;
        if (print) print.value = selectedString;
    }

    if (selectAll) {
        selectAll.addEventListener('click', function(e) {
            items.forEach(cb => {
                cb.checked = e.target.checked;
                pintarFila(cb);
            });
            updateExportSelected();
        });
    }

    items.forEach(cb => {
        cb.addEventListener('change', function() {
            pintarFila(this);
            updateExportSelected();
            if (selectAll) {
                selectAll.checked = document.querySelectorAll('.select-item:checked').length === items.length;
            }
        });
        pintarFila(cb); // estado inicial por si quedó marcado
    });

    updateExportSelected();

    if (typeof bootstrap !== 'undefined') {
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[title]'));
        tooltipTriggerList.map(function (el) { return new bootstrap.Tooltip(el); });
    }
});

/* ✅ Eliminar seleccionados construyendo un form al vuelo (sin formularios anidados) */
function deleteSelected() {
    const ids = Array.from(document.querySelectorAll('.select-item:checked')).map(cb => cb.value);
    if (ids.length === 0) {
        alert('Seleccione al menos una relación para eliminar.');
        return;
    }
    if (!confirm('¿Eliminar las ' + ids.length + ' relaciones seleccionadas?')) return;

    const form = document.createElement('form');
    form.method = 'POST';
    form.action = '{{ route('tipo-producto-proveedor.destroy.multiple') }}';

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
@endsection