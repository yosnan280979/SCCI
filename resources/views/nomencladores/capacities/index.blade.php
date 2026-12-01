@extends('layouts.app')

@section('title', 'Capacidades')

@section('content')
<div class="container-fluid">
    @include('partials.messages')

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h3>Listado de Capacidades</h3>
            <div class="d-flex gap-2">
                @if(auth()->user()->userType->{'Id Tipo Usuario'} != 3)
                    <a href="{{ route('nomencladores.capacities.create') }}" class="btn btn-primary btn-sm">➕ Nueva Capacidad</a>
                @endif
                <!-- Formularios separados para cada exportación -->
                <form method="GET" action="{{ route('nomencladores.capacities.export.excel') }}" id="excelForm" style="display: inline">
                    @csrf
                    <input type="hidden" name="search" value="{{ request('search', '') }}">
                    <input type="hidden" name="order_by" value="{{ request('order_by', 'Id Capacidad') }}">
                    <input type="hidden" name="order_direction" value="{{ request('order_direction', 'asc') }}">
                    <input type="hidden" name="ids" id="excelIds" value="">
                    <button type="submit" class="btn btn-success btn-sm">📊 Excel</button>
                </form>
                <form method="GET" action="{{ route('nomencladores.capacities.export.pdf') }}" id="pdfForm" style="display: inline">
                    @csrf
                    <input type="hidden" name="search" value="{{ request('search', '') }}">
                    <input type="hidden" name="order_by" value="{{ request('order_by', 'Id Capacidad') }}">
                    <input type="hidden" name="order_direction" value="{{ request('order_direction', 'asc') }}">
                    <input type="hidden" name="ids" id="pdfIds" value="">
                    <button type="submit" class="btn btn-danger btn-sm">📄 PDF</button>
                </form>
                <form method="GET" action="{{ route('nomencladores.capacities.print') }}" id="printForm" style="display: inline" target="_blank">
                    @csrf
                    <input type="hidden" name="search" value="{{ request('search', '') }}">
                    <input type="hidden" name="order_by" value="{{ request('order_by', 'Id Capacidad') }}">
                    <input type="hidden" name="order_direction" value="{{ request('order_direction', 'asc') }}">
                    <input type="hidden" name="ids" id="printIds" value="">
                    <button type="submit" class="btn btn-secondary btn-sm">🖨️ Imprimir</button>
                </form>
            </div>
        </div>

        <div class="card-body">
            <!-- Filtros -->
            <form method="GET" action="{{ route('nomencladores.capacities.index') }}" class="mb-3">
                <div class="row g-2">
                    <div class="col-md-4">
                        <input type="text" name="search" value="{{ request('search', '') }}" class="form-control"
                               placeholder="Buscar capacidad o descripción...">
                    </div>
                    <div class="col-md-3">
                        <select name="order_by" class="form-select">
                            <option value="">Ordenar por</option>
                            <option value="Id Capacidad" {{ request('order_by') == 'Id Capacidad' ? 'selected' : '' }}>ID</option>
                            <option value="Capacidad" {{ request('order_by') == 'Capacidad' ? 'selected' : '' }}>Capacidad</option>
                            <option value="Descripcion" {{ request('order_by') == 'Descripcion' ? 'selected' : '' }}>Descripción</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <select name="order_direction" class="form-select">
                            <option value="asc" {{ request('order_direction', 'asc') == 'asc' ? 'selected' : '' }}>Ascendente</option>
                            <option value="desc" {{ request('order_direction') == 'desc' ? 'selected' : '' }}>Descendente</option>
                        </select>
                    </div>
                    <div class="col-md-2 d-flex gap-2">
                        <button type="submit" class="btn btn-primary w-100">Buscar</button>
                        <a href="{{ route('nomencladores.capacities.index') }}" class="btn btn-secondary w-100">Limpiar</a>
                    </div>
                </div>
            </form>

            <!-- Formulario solo para eliminación múltiple -->
            <form id="delete-form" method="POST" action="{{ route('nomencladores.capacities.destroy.multiple') }}">
                @csrf @method('DELETE')
                <div class="table-responsive">
                    <table class="table table-bordered table-hover table-sm align-middle">
                        <thead class="table-light">
                            <tr>
                                <th width="50">
                                    <input type="checkbox" id="select-all-checkbox">
                                </th>
                                <th>
                                    <a href="{{ route('nomencladores.capacities.index', array_merge(request()->except(['order_by', 'order_direction']), ['order_by' => 'Id Capacidad', 'order_direction' => request('order_by') == 'Id Capacidad' && request('order_direction', 'asc') == 'asc' ? 'desc' : 'asc'])) }}">
                                        ID
                                        @if(request('order_by') == 'Id Capacidad')
                                            @if(request('order_direction', 'asc') == 'asc')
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
                                    <a href="{{ route('nomencladores.capacities.index', array_merge(request()->except(['order_by', 'order_direction']), ['order_by' => 'Capacidad', 'order_direction' => request('order_by') == 'Capacidad' && request('order_direction', 'asc') == 'asc' ? 'desc' : 'asc'])) }}">
                                        Capacidad
                                        @if(request('order_by') == 'Capacidad')
                                            @if(request('order_direction', 'asc') == 'asc')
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
                                    <a href="{{ route('nomencladores.capacities.index', array_merge(request()->except(['order_by', 'order_direction']), ['order_by' => 'Descripcion', 'order_direction' => request('order_by') == 'Descripcion' && request('order_direction', 'asc') == 'asc' ? 'desc' : 'asc'])) }}">
                                        Descripción
                                        @if(request('order_by') == 'Descripcion')
                                            @if(request('order_direction', 'asc') == 'asc')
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
                            @forelse ($capacidades as $capacidad)
                                <tr>
                                    <td>
                                        <input type="checkbox" class="item-checkbox" name="selected_ids[]" value="{{ $capacidad->{'Id Capacidad'} }}">
                                    </td>
                                    <td>{{ $capacidad->{'Id Capacidad'} }}</td>
                                    <td>{{ $capacidad->Capacidad }}</td>
                                    <td>{{ $capacidad->Descripcion }}</td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('nomencladores.capacities.show', $capacidad->{'Id Capacidad'}) }}" class="btn btn-info btn-sm">Ver</a>
                                            @if(auth()->user()->userType->{'Id Tipo Usuario'} != 3)
                                                <a href="{{ route('nomencladores.capacities.edit', $capacidad->{'Id Capacidad'}) }}" class="btn btn-warning btn-sm">Editar</a>
                                                <form action="{{ route('nomencladores.capacities.destroy', $capacidad->{'Id Capacidad'}) }}" method="POST" style="display:inline-block;">
                                                    @csrf @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar esta capacidad?')">Eliminar</button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="text-center">No hay capacidades registradas</td></tr>
                            @endforelse
                        </tbody>
                        @if($capacidades->isNotEmpty())
                        <tfoot class="table-light">
                            <tr>
                                <td colspan="4" class="text-end"><strong>Total:</strong></td>
                                <td><strong>{{ $capacidades->count() }} registros</strong></td>
                            </tr>
                        </tfoot>
                        @endif
                    </table>
                </div>
                
                <!-- Botón para eliminar múltiple -->
                @if(auth()->user()->userType->{'Id Tipo Usuario'} != 3)
                    <button type="submit" class="btn btn-danger btn-sm mt-2" onclick="return confirm('¿Eliminar las capacidades seleccionadas?')">
                        🗑️ Eliminar Seleccionados
                    </button>
                @endif
            </form>

            <!-- Paginación -->
            @if($capacidades->hasPages())
                @php 
                    $queryParams = request()->except('page');
                    $queryString = http_build_query($queryParams);
                @endphp
                <div class="d-flex justify-content-between align-items-center mt-3">
                    <div class="text-muted">
                        Mostrando {{ $capacidades->firstItem() }}–{{ $capacidades->lastItem() }} de {{ $capacidades->total() }} registros
                    </div>
                    <nav>
                        <ul class="pagination mb-0">
                            <li class="page-item {{ $capacidades->onFirstPage() ? 'disabled' : '' }}">
                                <a class="page-link" href="{{ $capacidades->url(1) }}?{{ $queryString }}">« Primera</a>
                            </li>
                            <li class="page-item {{ $capacidades->onFirstPage() ? 'disabled' : '' }}">
                                <a class="page-link" href="{{ $capacidades->previousPageUrl() }}?{{ $queryString }}">‹</a>
                            </li>
                            <li class="page-item disabled">
                                <span class="page-link">Página {{ $capacidades->currentPage() }} de {{ $capacidades->lastPage() }}</span>
                            </li>
                            <li class="page-item {{ $capacidades->hasMorePages() ? '' : 'disabled' }}">
                                <a class="page-link" href="{{ $capacidades->nextPageUrl() }}?{{ $queryString }}">›</a>
                            </li>
                            <li class="page-item {{ $capacidades->hasMorePages() ? '' : 'disabled' }}">
                                <a class="page-link" href="{{ $capacidades->url($capacidades->lastPage()) }}?{{ $queryString }}">Última »</a>
                            </li>
                        </ul>
                    </nav>
                </div>
            @endif
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Seleccionar/deseleccionar todos
    const selectAll = document.getElementById('select-all-checkbox');
    if (selectAll) {
        selectAll.addEventListener('click', function(e) {
            document.querySelectorAll('.item-checkbox').forEach(cb => cb.checked = e.target.checked);
            updateExportIds();
        });
    }
    
    // Actualizar exportSelected cuando cambian las selecciones
    document.querySelectorAll('.item-checkbox').forEach(cb => {
        cb.addEventListener('change', updateExportIds);
    });
    
    function updateExportIds() {
        const selected = [];
        document.querySelectorAll('.item-checkbox:checked').forEach(cb => {
            selected.push(cb.value);
        });
        
        const selectedString = selected.join(',');
        
        // Actualizar todos los formularios de exportación
        document.getElementById('excelIds').value = selectedString;
        document.getElementById('pdfIds').value = selectedString;
        document.getElementById('printIds').value = selectedString;
    }
    
    // Inicializar
    updateExportIds();
});
</script>
@endsection