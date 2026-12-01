@extends('layouts.app')

@section('title', 'Tipos de Operación')

@section('content')
<div class="container-fluid">
    @include('partials.messages')
    
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h3>Listado de Tipos de Operación</h3>
            <div class="d-flex gap-2">
                @if(auth()->user()->userType->{'Id Tipo Usuario'} != 3)
                    <a href="{{ route('nomencladores.operation-types.create') }}" class="btn btn-primary btn-sm">➕ Nuevo</a>
                @endif
                
                <!-- Formularios para exportaciones (GET) -->
                <form id="exportForm" method="GET" action="{{ route('nomencladores.operation-types.export.excel') }}" style="display: inline">
                    @csrf
                    <input type="hidden" name="selected" id="exportSelected" value="">
                    <input type="hidden" name="search" value="{{ request('search') }}">
                    <input type="hidden" name="order_by" value="{{ request('order_by') }}">
                    <input type="hidden" name="order_direction" value="{{ request('order_direction') }}">
                    <button type="submit" class="btn btn-success btn-sm">📊 Excel</button>
                </form>
                <form id="exportPdfForm" method="GET" action="{{ route('nomencladores.operation-types.export.pdf') }}" style="display: inline">
                    @csrf
                    <input type="hidden" name="selected" id="exportPdfSelected" value="">
                    <input type="hidden" name="search" value="{{ request('search') }}">
                    <input type="hidden" name="order_by" value="{{ request('order_by') }}">
                    <input type="hidden" name="order_direction" value="{{ request('order_direction') }}">
                    <button type="submit" class="btn btn-danger btn-sm">📄 PDF</button>
                </form>
                <form id="printForm" method="GET" action="{{ route('nomencladores.operation-types.print') }}" style="display: inline" target="_blank">
                    @csrf
                    <input type="hidden" name="selected" id="printSelected" value="">
                    <input type="hidden" name="search" value="{{ request('search') }}">
                    <input type="hidden" name="order_by" value="{{ request('order_by') }}">
                    <input type="hidden" name="order_direction" value="{{ request('order_direction') }}">
                    <button type="submit" class="btn btn-secondary btn-sm">🖨️ Imprimir</button>
                </form>
            </div>
        </div>

        <div class="card-body">
            <!-- Filtros -->
            <form method="GET" action="{{ route('nomencladores.operation-types.index') }}" class="mb-3">
                <div class="row g-2">
                    <div class="col-md-4">
                        <input type="text" name="search" class="form-control" placeholder="Buscar por ID o Tipo de Operación..."
                               value="{{ request('search') }}">
                    </div>
                    <div class="col-md-3">
                        <select name="order_by" class="form-select">
                            <option value="">Ordenar por</option>
                            <option value="Id Tipo Operacion" {{ request('order_by') == 'Id Tipo Operacion' ? 'selected' : '' }}>ID</option>
                            <option value="Tipo Operacion" {{ request('order_by') == 'Tipo Operacion' ? 'selected' : '' }}>Tipo de Operación</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <select name="order_direction" class="form-select">
                            <option value="desc" {{ request('order_direction', 'desc') == 'desc' ? 'selected' : '' }}>Descendente</option>
                            <option value="asc" {{ request('order_direction') == 'asc' ? 'selected' : '' }}>Ascendente</option>
                        </select>
                    </div>
                    <div class="col-md-3 d-flex gap-2">
                        <button type="submit" class="btn btn-primary w-100">Buscar</button>
                        <a href="{{ route('nomencladores.operation-types.index') }}" class="btn btn-secondary w-100">Limpiar</a>
                    </div>
                </div>
            </form>

            @if($operationTypes->isEmpty())
                <div class="alert alert-info">No hay tipos de operación registrados.</div>
            @else
                <!-- Eliminación múltiple -->
                <form id="deleteForm" method="POST" action="{{ route('nomencladores.operation-types.destroy.multiple') }}">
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
                                        <a href="{{ route('nomencladores.operation-types.index', array_merge(request()->except(['order_by', 'order_direction']), ['order_by' => 'Id Tipo Operacion', 'order_direction' => request('order_by') == 'Id Tipo Operacion' && request('order_direction', 'desc') == 'desc' ? 'asc' : 'desc'])) }}">
                                            ID Tipo de Operación
                                            @if(request('order_by') == 'Id Tipo Operacion')
                                                @if(request('order_direction', 'desc') == 'desc')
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
                                        <a href="{{ route('nomencladores.operation-types.index', array_merge(request()->except(['order_by', 'order_direction']), ['order_by' => 'Tipo Operacion', 'order_direction' => request('order_by') == 'Tipo Operacion' && request('order_direction', 'desc') == 'desc' ? 'asc' : 'desc'])) }}">
                                            Tipo de Operación
                                            @if(request('order_by') == 'Tipo Operacion')
                                                @if(request('order_direction', 'desc') == 'desc')
                                                    <i class="fas fa-sort-down"></i>
                                                @else
                                                    <i class="fas fa-sort-up"></i>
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
                                @foreach($operationTypes as $operationType)
                                    <tr>
                                        <td>
                                            <input type="checkbox" name="ids[]" value="{{ $operationType->{'Id Tipo Operacion'} }}" class="select-item">
                                        </td>
                                        <td>{{ $operationType->{'Id Tipo Operacion'} }}</td>
                                        <td>{{ $operationType->{'Tipo Operacion'} }}</td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <a href="{{ route('nomencladores.operation-types.show', $operationType->{'Id Tipo Operacion'}) }}" class="btn btn-info btn-sm">Ver</a>
                                                @if(auth()->user()->userType->{'Id Tipo Usuario'} != 3)
                                                    <a href="{{ route('nomencladores.operation-types.edit', $operationType->{'Id Tipo Operacion'}) }}" class="btn btn-warning btn-sm">Editar</a>
                                                    <form action="{{ route('nomencladores.operation-types.destroy', $operationType->{'Id Tipo Operacion'}) }}" method="POST" style="display:inline-block">
                                                        @csrf @method('DELETE')
                                                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar este tipo de operación?')">Eliminar</button>
                                                    </form>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                            @if($operationTypes->isNotEmpty())
                            <tfoot class="table-light">
                                <tr>
                                    <td colspan="2" class="text-end"><strong>Totales:</strong></td>
                                    <td><strong>{{ $operationTypes->count() }} registros</strong></td>
                                    <td></td>
                                </tr>
                            </tfoot>
                            @endif
                        </table>
                    </div>

                    @if(auth()->user()->userType->{'Id Tipo Usuario'} != 3)
                        <button type="submit" class="btn btn-danger btn-sm mt-2" onclick="return confirm('¿Eliminar los tipos de operación seleccionados?')">
                            🗑️ Eliminar Seleccionados
                        </button>
                    @endif
                </form>

                <!-- Paginación -->
                @if($operationTypes->hasPages())
                    @php 
                        $queryParams = request()->except('page');
                        $queryString = http_build_query($queryParams);
                    @endphp
                    <div class="d-flex justify-content-between align-items-center mt-3">
                        <div class="text-muted">
                            Mostrando {{ $operationTypes->firstItem() }}–{{ $operationTypes->lastItem() }} de {{ $operationTypes->total() }} registros
                        </div>
                        <nav>
                            <ul class="pagination mb-0">
                                <li class="page-item {{ $operationTypes->onFirstPage() ? 'disabled' : '' }}">
                                    <a class="page-link" href="{{ $operationTypes->url(1) }}?{{ $queryString }}">« Primera</a>
                                </li>
                                <li class="page-item {{ $operationTypes->onFirstPage() ? 'disabled' : '' }}">
                                    <a class="page-link" href="{{ $operationTypes->previousPageUrl() }}?{{ $queryString }}">‹</a>
                                </li>
                                <li class="page-item disabled">
                                    <span class="page-link">Página {{ $operationTypes->currentPage() }} de {{ $operationTypes->lastPage() }}</span>
                                </li>
                                <li class="page-item {{ $operationTypes->hasMorePages() ? '' : 'disabled' }}">
                                    <a class="page-link" href="{{ $operationTypes->nextPageUrl() }}?{{ $queryString }}">›</a>
                                </li>
                                <li class="page-item {{ $operationTypes->hasMorePages() ? '' : 'disabled' }}">
                                    <a class="page-link" href="{{ $operationTypes->url($operationTypes->lastPage()) }}?{{ $queryString }}">Última »</a>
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
        document.getElementById('exportSelected').value = selectedString;
        document.getElementById('exportPdfSelected').value = selectedString;
        document.getElementById('printSelected').value = selectedString;
    }
    
    // Inicializar
    updateExportSelected();
});
</script>
@endsection