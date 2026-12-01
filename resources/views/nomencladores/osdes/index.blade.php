@extends('layouts.app')

@section('title', 'OSDEs')

@section('content')
<div class="container-fluid">
    @include('partials.messages')

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h3>Listado de OSDEs</h3>
            <div class="d-flex gap-2">
                @if(auth()->user()->userType->{'Id Tipo Usuario'} != 3)
                    <a href="{{ route('nomencladores.osde.create') }}" class="btn btn-primary btn-sm">➕ Nuevo OSDE</a>
                @endif
                <!-- Botones de exportación separados del formulario de eliminación -->
                <form id="exportExcelForm" method="GET" action="{{ route('nomencladores.osde.export.excel') }}" style="display: inline;">
                    @csrf
                    <input type="hidden" name="selected_ids" id="exportSelectedIds" value="">
                    <input type="hidden" name="search" value="{{ request('search') }}">
                    <input type="hidden" name="order_by" value="{{ request('order_by') }}">
                    <input type="hidden" name="order_direction" value="{{ request('order_direction') }}">
                    <button type="submit" class="btn btn-success btn-sm">📊 Excel</button>
                </form>
                <form id="exportPdfForm" method="GET" action="{{ route('nomencladores.osde.export.pdf') }}" style="display: inline;">
                    @csrf
                    <input type="hidden" name="selected_ids" id="exportPdfSelectedIds" value="">
                    <input type="hidden" name="search" value="{{ request('search') }}">
                    <input type="hidden" name="order_by" value="{{ request('order_by') }}">
                    <input type="hidden" name="order_direction" value="{{ request('order_direction') }}">
                    <button type="submit" class="btn btn-danger btn-sm">📄 PDF</button>
                </form>
                <form id="printForm" method="GET" action="{{ route('nomencladores.osde.print') }}" style="display: inline;" target="_blank">
                    @csrf
                    <input type="hidden" name="selected_ids" id="printSelectedIds" value="">
                    <input type="hidden" name="search" value="{{ request('search') }}">
                    <input type="hidden" name="order_by" value="{{ request('order_by') }}">
                    <input type="hidden" name="order_direction" value="{{ request('order_direction') }}">
                    <button type="submit" class="btn btn-secondary btn-sm">🖨️ Imprimir</button>
                </form>
            </div>
        </div>

        <div class="card-body">
            <!-- Filtros -->
            <form method="GET" action="{{ route('nomencladores.osde.index') }}" class="mb-3">
                <div class="row g-2">
                    <div class="col-md-4">
                        <input type="text" name="search" value="{{ request('search') }}" class="form-control"
                               placeholder="Buscar por ID o nombre...">
                    </div>
                    <div class="col-md-3">
                        <select name="order_by" class="form-select">
                            <option value="Id Osde" {{ request('order_by') == 'Id Osde' ? 'selected' : '' }}>Ordenar por ID</option>
                            <option value="OSDE" {{ request('order_by') == 'OSDE' ? 'selected' : '' }}>Ordenar por Nombre</option>
                            <option value="MICONS" {{ request('order_by') == 'MICONS' ? 'selected' : '' }}>Ordenar por MICONS</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <select name="order_direction" class="form-select">
                            <option value="asc" {{ request('order_direction') == 'asc' ? 'selected' : '' }}>Ascendente</option>
                            <option value="desc" {{ request('order_direction') == 'desc' ? 'selected' : '' }}>Descendente</option>
                        </select>
                    </div>
                    <div class="col-md-2 d-flex gap-2">
                        <button type="submit" class="btn btn-primary w-100">Buscar</button>
                        <a href="{{ route('nomencladores.osde.index') }}" class="btn btn-secondary w-100">Limpiar</a>
                    </div>
                </div>
            </form>

            <!-- Formulario para eliminación múltiple (DELETE) -->
            <form id="deleteForm" method="POST" action="{{ route('nomencladores.osde.destroy.multiple') }}">
                @csrf @method('DELETE')
                
                <div class="table-responsive">
                    <table class="table table-bordered table-hover table-sm align-middle">
                        <thead class="table-light">
                            <tr>
                                <th width="50">
                                    <input type="checkbox" id="select-all-checkbox">
                                </th>
                                <th>
                                    <a href="{{ route('nomencladores.osde.index', array_merge(request()->except(['order_by', 'order_direction']), ['order_by' => 'Id Osde', 'order_direction' => request('order_by') == 'Id Osde' && request('order_direction', 'asc') == 'asc' ? 'desc' : 'asc'])) }}">
                                        ID
                                        @if(request('order_by') == 'Id Osde')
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
                                    <a href="{{ route('nomencladores.osde.index', array_merge(request()->except(['order_by', 'order_direction']), ['order_by' => 'OSDE', 'order_direction' => request('order_by') == 'OSDE' && request('order_direction', 'asc') == 'asc' ? 'desc' : 'asc'])) }}">
                                        OSDE
                                        @if(request('order_by') == 'OSDE')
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
                                    <a href="{{ route('nomencladores.osde.index', array_merge(request()->except(['order_by', 'order_direction']), ['order_by' => 'MICONS', 'order_direction' => request('order_by') == 'MICONS' && request('order_direction', 'asc') == 'asc' ? 'desc' : 'asc'])) }}">
                                        MICONS
                                        @if(request('order_by') == 'MICONS')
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
                            @forelse ($osdes as $osde)
                                <tr>
                                    <td>
                                        <input type="checkbox" class="item-checkbox" name="selected_ids[]" value="{{ $osde->{'Id Osde'} }}">
                                    </td>
                                    <td>{{ $osde->{'Id Osde'} }}</td>
                                    <td>{{ $osde->OSDE }}</td>
                                    <td>{{ $osde->MICONS ? 'Sí' : 'No' }}</td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('nomencladores.osde.show', $osde->{'Id Osde'}) }}" class="btn btn-info btn-sm">Ver</a>
                                            @if(auth()->user()->userType->{'Id Tipo Usuario'} != 3)
                                                <a href="{{ route('nomencladores.osde.edit', $osde->{'Id Osde'}) }}" class="btn btn-warning btn-sm">Editar</a>
                                                <form action="{{ route('nomencladores.osde.destroy', $osde->{'Id Osde'}) }}" method="POST" style="display:inline-block;">
                                                    @csrf @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar este OSDE?')">Eliminar</button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="text-center">No hay OSDEs registrados</td></tr>
                            @endforelse
                        </tbody>
                        @if($osdes->isNotEmpty())
                        <tfoot class="table-light">
                            <tr>
                                <td colspan="3" class="text-end"><strong>Total:</strong></td>
                                <td colspan="2"><strong>{{ $osdes->count() }} registros</strong></td>
                            </tr>
                        </tfoot>
                        @endif
                    </table>
                </div>
                
                @if(auth()->user()->userType->{'Id Tipo Usuario'} != 3 && $osdes->count() > 0)
                    <button type="submit" class="btn btn-danger btn-sm mt-2" onclick="return confirm('¿Eliminar los OSDEs seleccionados?')">
                        🗑️ Eliminar Seleccionados
                    </button>
                @endif
            </form>

            <!-- Paginación -->
            @if($osdes->hasPages())
                @php 
                    $queryParams = request()->except('page');
                    $queryString = http_build_query($queryParams);
                @endphp
                <div class="d-flex justify-content-between align-items-center mt-3">
                    <div class="text-muted">
                        Mostrando {{ $osdes->firstItem() }}–{{ $osdes->lastItem() }} de {{ $osdes->total() }} registros
                    </div>
                    <nav>
                        <ul class="pagination mb-0">
                            <li class="page-item {{ $osdes->onFirstPage() ? 'disabled' : '' }}">
                                <a class="page-link" href="{{ $osdes->url(1) }}?{{ $queryString }}">« Primera</a>
                            </li>
                            <li class="page-item {{ $osdes->onFirstPage() ? 'disabled' : '' }}">
                                <a class="page-link" href="{{ $osdes->previousPageUrl() }}?{{ $queryString }}">‹</a>
                            </li>
                            <li class="page-item disabled">
                                <span class="page-link">Página {{ $osdes->currentPage() }} de {{ $osdes->lastPage() }}</span>
                            </li>
                            <li class="page-item {{ $osdes->hasMorePages() ? '' : 'disabled' }}">
                                <a class="page-link" href="{{ $osdes->nextPageUrl() }}?{{ $queryString }}">›</a>
                            </li>
                            <li class="page-item {{ $osdes->hasMorePages() ? '' : 'disabled' }}">
                                <a class="page-link" href="{{ $osdes->url($osdes->lastPage()) }}?{{ $queryString }}">Última »</a>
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
            updateExportSelectedIds();
        });
    }
    
    // Actualizar exportSelectedIds cuando cambian las selecciones
    document.querySelectorAll('.item-checkbox').forEach(cb => {
        cb.addEventListener('change', updateExportSelectedIds);
    });
    
    function updateExportSelectedIds() {
        const selected = [];
        document.querySelectorAll('.item-checkbox:checked').forEach(cb => {
            selected.push(cb.value);
        });
        
        const selectedString = selected.join(',');
        
        // Actualizar todos los formularios de exportación
        document.getElementById('exportSelectedIds').value = selectedString;
        document.getElementById('exportPdfSelectedIds').value = selectedString;
        document.getElementById('printSelectedIds').value = selectedString;
    }
    
    // Inicializar
    updateExportSelectedIds();
});
</script>
@endsection