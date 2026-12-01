@extends('layouts.app')

@section('title', 'Tipos de Proveedor')

@section('content')
<div class="container-fluid">
    @include('partials.messages')

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h3>Listado de Tipos de Proveedor</h3>
            <div class="d-flex gap-2">
                @if(auth()->user()->userType->{'Id Tipo Usuario'} != 3)
                    <a href="{{ route('nomencladores.tipo-proveedor.create') }}" class="btn btn-primary btn-sm">➕ Nuevo Tipo</a>
                @endif
                <!-- Formularios separados para exportación (GET) -->
                <form id="exportExcelForm" method="GET" action="{{ route('nomencladores.tipo-proveedor.export.excel') }}" style="display:inline;">
                    @csrf
                    <input type="hidden" name="selected" id="exportExcelSelected" value="">
                    <input type="hidden" name="search" value="{{ request('search', '') }}">
                    <input type="hidden" name="sort" value="{{ request('sort', 'Id Tipo Prov') }}">
                    <input type="hidden" name="order" value="{{ request('order', 'asc') }}">
                    <button type="submit" class="btn btn-success btn-sm">📊 Excel</button>
                </form>
                <form id="exportPdfForm" method="GET" action="{{ route('nomencladores.tipo-proveedor.export.pdf') }}" style="display:inline;">
                    @csrf
                    <input type="hidden" name="selected" id="exportPdfSelected" value="">
                    <input type="hidden" name="search" value="{{ request('search', '') }}">
                    <input type="hidden" name="sort" value="{{ request('sort', 'Id Tipo Prov') }}">
                    <input type="hidden" name="order" value="{{ request('order', 'asc') }}">
                    <button type="submit" class="btn btn-danger btn-sm">📄 PDF</button>
                </form>
                <form id="printForm" method="GET" action="{{ route('nomencladores.tipo-proveedor.print') }}" style="display:inline;" target="_blank">
                    @csrf
                    <input type="hidden" name="selected" id="printSelected" value="">
                    <input type="hidden" name="search" value="{{ request('search', '') }}">
                    <input type="hidden" name="sort" value="{{ request('sort', 'Id Tipo Prov') }}">
                    <input type="hidden" name="order" value="{{ request('order', 'asc') }}">
                    <button type="submit" class="btn btn-secondary btn-sm">🖨️ Imprimir</button>
                </form>
            </div>
        </div>

        <div class="card-body">
            <!-- Buscador con filtros -->
            <form method="GET" action="{{ route('nomencladores.tipo-proveedor.index') }}" class="mb-3">
                <div class="row g-2">
                    <div class="col-md-4">
                        <input type="text" name="search" value="{{ request('search', '') }}" class="form-control"
                               placeholder="Buscar por tipo de proveedor...">
                    </div>
                    <div class="col-md-3">
                        <select name="sort" class="form-control">
                            <option value="Id Tipo Prov" {{ request('sort', 'Id Tipo Prov') == 'Id Tipo Prov' ? 'selected' : '' }}>ID</option>
                            <option value="Tipo Proveedor" {{ request('sort') == 'Tipo Proveedor' ? 'selected' : '' }}>Tipo Proveedor</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <select name="order" class="form-control">
                            <option value="asc" {{ request('order', 'asc') == 'asc' ? 'selected' : '' }}>Ascendente (A-Z)</option>
                            <option value="desc" {{ request('order') == 'desc' ? 'selected' : '' }}>Descendente (Z-A)</option>
                        </select>
                    </div>
                    <div class="col-md-2 d-flex gap-2">
                        <button type="submit" class="btn btn-primary w-100">Buscar</button>
                        <a href="{{ route('nomencladores.tipo-proveedor.index') }}" class="btn btn-secondary w-100">Limpiar</a>
                    </div>
                </div>
            </form>

            @if($tipoProveedores->isEmpty())
                <div class="alert alert-info">No hay tipos de proveedor registrados.</div>
            @else
                <!-- Formulario para eliminación múltiple (DELETE) -->
                <form id="deleteForm" method="POST" action="{{ route('nomencladores.tipo-proveedor.destroy.multiple') }}">
                    @csrf
                    @method('DELETE')
                    
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover table-sm align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th width="50">
                                        <input type="checkbox" id="selectAll">
                                    </th>
                                    <th>
                                        <a href="{{ route('nomencladores.tipo-proveedor.index', array_merge(request()->except(['sort', 'order']), ['sort' => 'Id Tipo Prov', 'order' => request('sort') == 'Id Tipo Prov' && request('order', 'asc') == 'asc' ? 'desc' : 'asc'])) }}">
                                            ID
                                            @if(request('sort') == 'Id Tipo Prov')
                                                @if(request('order', 'asc') == 'asc')
                                                    <i class="fas fa-sort-up"></i>
                                                @else
                                                    <i class="fas fa-sort-down"></i>
                                                @endif
                                            @else
                                                <i class="fas fa-sort"></i>
                                            @endif
                                        </a>
                                    </th>
                                    <th>
                                        <a href="{{ route('nomencladores.tipo-proveedor.index', array_merge(request()->except(['sort', 'order']), ['sort' => 'Tipo Proveedor', 'order' => request('sort') == 'Tipo Proveedor' && request('order', 'asc') == 'asc' ? 'desc' : 'asc'])) }}">
                                            Tipo Proveedor
                                            @if(request('sort') == 'Tipo Proveedor')
                                                @if(request('order', 'asc') == 'asc')
                                                    <i class="fas fa-sort-up"></i>
                                                @else
                                                    <i class="fas fa-sort-down"></i>
                                                @endif
                                            @else
                                                <i class="fas fa-sort"></i>
                                            @endif
                                        </a>
                                    </th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($tipoProveedores as $tipoProveedor)
                                    <tr>
                                        <td>
                                            <input type="checkbox" name="ids[]" value="{{ $tipoProveedor->{'Id Tipo Prov'} }}" class="select-item">
                                        </td>
                                        <td>{{ $tipoProveedor->{'Id Tipo Prov'} }}</td>
                                        <td>{{ $tipoProveedor->{'Tipo Proveedor'} }}</td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <a href="{{ route('nomencladores.tipo-proveedor.show', $tipoProveedor->{'Id Tipo Prov'}) }}" class="btn btn-info btn-sm">Ver</a>
                                                @if(auth()->user()->userType->{'Id Tipo Usuario'} != 3)
                                                    <a href="{{ route('nomencladores.tipo-proveedor.edit', $tipoProveedor->{'Id Tipo Prov'}) }}" class="btn btn-warning btn-sm">Editar</a>
                                                    <form action="{{ route('nomencladores.tipo-proveedor.destroy', $tipoProveedor->{'Id Tipo Prov'}) }}" method="POST" style="display:inline-block;">
                                                        @csrf @method('DELETE')
                                                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar este tipo de proveedor?')">Eliminar</button>
                                                    </form>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                            @if($tipoProveedores->isNotEmpty())
                            <tfoot class="table-light">
                                <tr>
                                    <td colspan="3" class="text-end"><strong>Total:</strong></td>
                                    <td><strong>{{ $tipoProveedores->count() }} registros</strong></td>
                                </tr>
                            </tfoot>
                            @endif
                        </table>
                    </div>
                    
                    <!-- Botón para eliminar múltiple -->
                    @if(auth()->user()->userType->{'Id Tipo Usuario'} != 3)
                        <button type="submit" class="btn btn-danger btn-sm mt-2" onclick="return confirm('¿Eliminar los tipos de proveedor seleccionados?')">
                            🗑️ Eliminar Seleccionados
                        </button>
                    @endif
                </form>

                <!-- Paginación -->
                @if($tipoProveedores->hasPages())
                    @php 
                        $queryParams = request()->except('page');
                        $queryString = http_build_query($queryParams);
                    @endphp
                    <div class="d-flex justify-content-between align-items-center mt-3">
                        <div class="text-muted">
                            Mostrando {{ $tipoProveedores->firstItem() }}–{{ $tipoProveedores->lastItem() }} de {{ $tipoProveedores->total() }} registros
                        </div>
                        <nav>
                            <ul class="pagination mb-0">
                                <li class="page-item {{ $tipoProveedores->onFirstPage() ? 'disabled' : '' }}">
                                    <a class="page-link" href="{{ $tipoProveedores->url(1) }}?{{ $queryString }}">« Primera</a>
                                </li>
                                <li class="page-item {{ $tipoProveedores->onFirstPage() ? 'disabled' : '' }}">
                                    <a class="page-link" href="{{ $tipoProveedores->previousPageUrl() }}?{{ $queryString }}">‹</a>
                                </li>
                                <li class="page-item disabled">
                                    <span class="page-link">Página {{ $tipoProveedores->currentPage() }} de {{ $tipoProveedores->lastPage() }}</span>
                                </li>
                                <li class="page-item {{ $tipoProveedores->hasMorePages() ? '' : 'disabled' }}">
                                    <a class="page-link" href="{{ $tipoProveedores->nextPageUrl() }}?{{ $queryString }}">›</a>
                                </li>
                                <li class="page-item {{ $tipoProveedores->hasMorePages() ? '' : 'disabled' }}">
                                    <a class="page-link" href="{{ $tipoProveedores->url($tipoProveedores->lastPage()) }}?{{ $queryString }}">Última »</a>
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
    // Seleccionar/deseleccionar todos
    const selectAll = document.getElementById('selectAll');
    if (selectAll) {
        selectAll.addEventListener('click', function(e) {
            document.querySelectorAll('.select-item').forEach(cb => cb.checked = e.target.checked);
            updateExportSelected();
        });
    }
    
    // Actualizar exportSelected cuando cambian las selecciones
    document.querySelectorAll('.select-item').forEach(cb => {
        cb.addEventListener('change', updateExportSelected);
    });
    
    function updateExportSelected() {
        const selected = [];
        document.querySelectorAll('.select-item:checked').forEach(cb => {
            selected.push(cb.value);
        });
        
        const selectedString = selected.join(',');
        
        // Actualizar todos los formularios de exportación
        document.getElementById('exportExcelSelected').value = selectedString;
        document.getElementById('exportPdfSelected').value = selectedString;
        document.getElementById('printSelected').value = selectedString;
    }
    
    // Inicializar
    updateExportSelected();
});
</script>
@endsection