@extends('layouts.app')

@section('title', 'Tipos de Producto')

@section('content')
<div class="container-fluid">
    @include('partials.messages')

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h3>Listado de Tipos de Producto</h3>
            <div class="d-flex gap-2">
                <a href="{{ route('nomencladores.tipo-producto.create') }}" class="btn btn-primary btn-sm">➕ Nuevo</a>
                
                <!-- Formularios de exportación separados (GET) -->
                <form id="exportExcelForm" method="GET" action="{{ route('nomencladores.tipo-producto.export.excel') }}" style="display: inline">
                    <input type="hidden" name="search" value="{{ request('search') }}">
                    <input type="hidden" name="id_tipo_prodg" value="{{ request('id_tipo_prodg') }}">
                    <input type="hidden" name="sort_by" value="{{ request('sort_by') }}">
                    <input type="hidden" name="sort_dir" value="{{ request('sort_dir') }}">
                    <input type="hidden" name="selected_ids" id="exportSelectedIds" value="">
                    <button type="submit" class="btn btn-success btn-sm">📊 Excel</button>
                </form>
                
                <form id="exportPdfForm" method="GET" action="{{ route('nomencladores.tipo-producto.export.pdf') }}" style="display: inline">
                    <input type="hidden" name="search" value="{{ request('search') }}">
                    <input type="hidden" name="id_tipo_prodg" value="{{ request('id_tipo_prodg') }}">
                    <input type="hidden" name="sort_by" value="{{ request('sort_by') }}">
                    <input type="hidden" name="sort_dir" value="{{ request('sort_dir') }}">
                    <input type="hidden" name="selected_ids" id="pdfSelectedIds" value="">
                    <button type="submit" class="btn btn-danger btn-sm">📄 PDF</button>
                </form>
                
                <form id="printForm" method="GET" action="{{ route('nomencladores.tipo-producto.print') }}" style="display: inline" target="_blank">
                    <input type="hidden" name="search" value="{{ request('search') }}">
                    <input type="hidden" name="id_tipo_prodg" value="{{ request('id_tipo_prodg') }}">
                    <input type="hidden" name="sort_by" value="{{ request('sort_by') }}">
                    <input type="hidden" name="sort_dir" value="{{ request('sort_dir') }}">
                    <input type="hidden" name="selected_ids" id="printSelectedIds" value="">
                    <button type="submit" class="btn btn-secondary btn-sm">🖨️ Imprimir</button>
                </form>
            </div>
        </div>

        <div class="card-body">
            <!-- Filtros -->
            <form method="GET" action="{{ route('nomencladores.tipo-producto.index') }}" class="mb-3">
                <div class="row g-2">
                    <div class="col-md-4">
                        <input type="text" name="search" value="{{ request('search') }}" class="form-control" 
                               placeholder="Buscar por tipo de producto o siglas...">
                    </div>
                    <div class="col-md-4">
                        <select name="id_tipo_prodg" class="form-select">
                            <option value="">Tipo de Producto General</option>
                            @foreach($tiposProductoGeneral as $tipoGeneral)
                                <option value="{{ $tipoGeneral->{'IdTipoprodg'} }}" 
                                    {{ request('id_tipo_prodg') == $tipoGeneral->{'IdTipoprodg'} ? 'selected' : '' }}>
                                    {{ $tipoGeneral->{'Tipo Prod general'} }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <select name="sort_by" class="form-select">
                            <option value="">Ordenar por</option>
                            <option value="Id Tipo Producto" {{ request('sort_by') == 'Id Tipo Producto' ? 'selected' : '' }}>ID</option>
                            <option value="Tipo Producto" {{ request('sort_by') == 'Tipo Producto' ? 'selected' : '' }}>Tipo Producto</option>
                            <option value="Siglas" {{ request('sort_by') == 'Siglas' ? 'selected' : '' }}>Siglas</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <select name="sort_dir" class="form-select">
                            <option value="asc" {{ request('sort_dir', 'asc') == 'asc' ? 'selected' : '' }}>Ascendente</option>
                            <option value="desc" {{ request('sort_dir') == 'desc' ? 'selected' : '' }}>Descendente</option>
                        </select>
                    </div>
                    <div class="col-md-2 d-flex gap-2">
                        <button type="submit" class="btn btn-primary w-100">Buscar</button>
                        <a href="{{ route('nomencladores.tipo-producto.index') }}" class="btn btn-secondary w-100">Limpiar</a>
                    </div>
                </div>
            </form>

            @if($tiposProducto->isEmpty())
                <div class="alert alert-info">No hay tipos de producto registrados.</div>
            @else
                <!-- Formulario para eliminación múltiple (DELETE) -->
                <form id="deleteForm" method="POST" action="{{ route('nomencladores.tipo-producto.destroy.multiple') }}">
                    @csrf
                    @method('DELETE')
                    
                    <div class="table-responsive" style="overflow-x: auto;">
                        <table class="table table-bordered table-hover table-sm" style="font-size: 0.9rem;">
                            <thead class="table-light">
                                <tr>
                                    <th width="50">
                                        <input type="checkbox" id="select-all-checkbox">
                                    </th>
                                    <th>ID</th>
                                    <th>Tipo Producto</th>
                                    <th>Siglas</th>
                                    <th>Tipo Producto General</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($tiposProducto as $tipo)
                                    <tr>
                                        <td>
                                            <input type="checkbox" name="selected_ids[]" value="{{ $tipo->{'Id Tipo Producto'} }}" class="select-item">
                                        </td>
                                        <td>{{ $tipo->{'Id Tipo Producto'} }}</td>
                                        <td>{{ $tipo->{'Tipo Producto'} }}</td>
                                        <td>{{ $tipo->Siglas }}</td>
                                        <td>
                                            @if($tipo->tipoProductoGeneral)
                                                {{ $tipo->tipoProductoGeneral->{'Tipo Prod general'} }}
                                            @else
                                                <span class="text-muted">No asignado</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <a href="{{ route('nomencladores.tipo-producto.show', $tipo->{'Id Tipo Producto'}) }}" class="btn btn-info btn-sm">Ver</a>
                                                <a href="{{ route('nomencladores.tipo-producto.edit', $tipo->{'Id Tipo Producto'}) }}" class="btn btn-warning btn-sm">Editar</a>
                                                <form action="{{ route('nomencladores.tipo-producto.destroy', $tipo->{'Id Tipo Producto'}) }}" method="POST" style="display:inline-block">
                                                    @csrf @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar este tipo de producto?')">Eliminar</button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                            @if($tiposProducto->isNotEmpty())
                            <tfoot class="table-light">
                                <tr>
                                    <td colspan="3" class="text-end"><strong>Total:</strong></td>
                                    <td colspan="3">
                                        <strong>{{ $tiposProducto->count() }} tipos de producto</strong>
                                    </td>
                                </tr>
                            </tfoot>
                            @endif
                        </table>
                    </div>
                    
                    <!-- Botón para eliminar múltiple -->
                    <button type="submit" class="btn btn-danger btn-sm mt-2" onclick="return confirm('¿Eliminar los tipos de producto seleccionados?')">
                        🗑️ Eliminar Seleccionados
                    </button>
                </form>

                <!-- Paginación corregida -->
                @if($tiposProducto->hasPages())
                    @php 
                        $queryParams = request()->all();
                    @endphp
                    <div class="d-flex justify-content-between align-items-center mt-3">
                        <div class="text-muted">
                            Mostrando {{ $tiposProducto->firstItem() }}–{{ $tiposProducto->lastItem() }} de {{ $tiposProducto->total() }} registros
                        </div>
                        <nav>
                            <ul class="pagination mb-0">
                                <li class="page-item {{ $tiposProducto->onFirstPage() ? 'disabled' : '' }}">
                                    @php $queryParams['page'] = 1; @endphp
                                    <a class="page-link" href="{{ route('nomencladores.tipo-producto.index', $queryParams) }}">« Primera</a>
                                </li>
                                <li class="page-item {{ $tiposProducto->onFirstPage() ? 'disabled' : '' }}">
                                    @php $queryParams['page'] = $tiposProducto->currentPage() - 1; @endphp
                                    <a class="page-link" href="{{ route('nomencladores.tipo-producto.index', $queryParams) }}">‹</a>
                                </li>
                                <li class="page-item disabled">
                                    <span class="page-link">Página {{ $tiposProducto->currentPage() }} de {{ $tiposProducto->lastPage() }}</span>
                                </li>
                                <li class="page-item {{ $tiposProducto->hasMorePages() ? '' : 'disabled' }}">
                                    @php $queryParams['page'] = $tiposProducto->currentPage() + 1; @endphp
                                    <a class="page-link" href="{{ route('nomencladores.tipo-producto.index', $queryParams) }}">›</a>
                                </li>
                                <li class="page-item {{ $tiposProducto->hasMorePages() ? '' : 'disabled' }}">
                                    @php $queryParams['page'] = $tiposProducto->lastPage(); @endphp
                                    <a class="page-link" href="{{ route('nomencladores.tipo-producto.index', $queryParams) }}">Última »</a>
                                </li>
                            </ul>
                        </nav>
                    </div>
                @endif
            @endif
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const selectAll = document.getElementById('select-all-checkbox');
    if (selectAll) {
        selectAll.addEventListener('click', function(e) {
            document.querySelectorAll('.select-item').forEach(cb => cb.checked = e.target.checked);
            updateExportSelected();
        });
    }
    
    document.querySelectorAll('.select-item').forEach(cb => {
        cb.addEventListener('change', updateExportSelected);
    });
    
    function updateExportSelected() {
        const selected = [];
        document.querySelectorAll('.select-item:checked').forEach(cb => {
            selected.push(cb.value);
        });
        
        const selectedString = selected.join(',');
        
        document.getElementById('exportSelectedIds').value = selectedString;
        document.getElementById('pdfSelectedIds').value = selectedString;
        document.getElementById('printSelectedIds').value = selectedString;
    }
    
    updateExportSelected();
});
</script>
@endsection