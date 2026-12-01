@extends('layouts.app')

@section('title', 'Tipos de Respuesta')

@section('content')
<div class="container-fluid">
    @include('partials.messages')

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h3>Listado de Tipos de Respuesta</h3>
            <div class="d-flex gap-2">
                @if(auth()->user()->userType->{'Id Tipo Usuario'} != 3)
                    <a href="{{ route('nomencladores.tipo-respuesta.create') }}" class="btn btn-primary btn-sm">➕ Nuevo Tipo de Respuesta</a>
                @endif
                <!-- Formularios de exportación separados -->
                <form method="GET" action="{{ route('nomencladores.tipo-respuesta.export.excel') }}" id="exportExcelForm" style="display: inline;">
                    @csrf
                    <input type="hidden" name="selected_ids" id="exportExcelSelected">
                    <input type="hidden" name="search" value="{{ request('search') }}">
                    <input type="hidden" name="order_by" value="{{ request('order_by', 'Id Tipo respuesta') }}">
                    <input type="hidden" name="order_direction" value="{{ request('order_direction', 'asc') }}">
                    <button type="submit" class="btn btn-success btn-sm">📊 Excel</button>
                </form>
                <form method="GET" action="{{ route('nomencladores.tipo-respuesta.export.pdf') }}" id="exportPdfForm" style="display: inline;">
                    @csrf
                    <input type="hidden" name="selected_ids" id="exportPdfSelected">
                    <input type="hidden" name="search" value="{{ request('search') }}">
                    <input type="hidden" name="order_by" value="{{ request('order_by', 'Id Tipo respuesta') }}">
                    <input type="hidden" name="order_direction" value="{{ request('order_direction', 'asc') }}">
                    <button type="submit" class="btn btn-danger btn-sm">📄 PDF</button>
                </form>
                <form method="GET" action="{{ route('nomencladores.tipo-respuesta.print') }}" id="printForm" target="_blank" style="display: inline;">
                    @csrf
                    <input type="hidden" name="selected_ids" id="printSelected">
                    <input type="hidden" name="search" value="{{ request('search') }}">
                    <input type="hidden" name="order_by" value="{{ request('order_by', 'Id Tipo respuesta') }}">
                    <input type="hidden" name="order_direction" value="{{ request('order_direction', 'asc') }}">
                    <button type="submit" class="btn btn-secondary btn-sm">🖨️ Imprimir</button>
                </form>
            </div>
        </div>

        <div class="card-body">
            <!-- Filtros -->
            <form method="GET" action="{{ route('nomencladores.tipo-respuesta.index') }}" class="mb-3">
                <div class="row g-2">
                    <div class="col-md-4">
                        <input type="text" name="search" value="{{ request('search') }}" class="form-control"
                               placeholder="Buscar tipo de respuesta...">
                    </div>
                    <div class="col-md-3">
                        <select name="order_by" class="form-select">
                            <option value="Id Tipo respuesta" {{ request('order_by', 'Id Tipo respuesta') == 'Id Tipo respuesta' ? 'selected' : '' }}>Ordenar por ID</option>
                            <option value="Tipo Respuesta" {{ request('order_by', 'Id Tipo respuesta') == 'Tipo Respuesta' ? 'selected' : '' }}>Ordenar por Nombre</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <select name="order_direction" class="form-select">
                            <option value="asc" {{ request('order_direction', 'asc') == 'asc' ? 'selected' : '' }}>Ascendente</option>
                            <option value="desc" {{ request('order_direction', 'asc') == 'desc' ? 'selected' : '' }}>Descendente</option>
                        </select>
                    </div>
                    <div class="col-md-2 d-flex gap-2">
                        <button type="submit" class="btn btn-primary w-100">Buscar</button>
                        <a href="{{ route('nomencladores.tipo-respuesta.index') }}" class="btn btn-secondary w-100">Limpiar</a>
                    </div>
                </div>
            </form>

            <!-- Formulario para eliminación múltiple -->
            <form id="deleteMultipleForm" method="POST" action="{{ route('nomencladores.tipo-respuesta.destroy.multiple') }}">
                @csrf @method('DELETE')
                <input type="hidden" name="selected_ids" id="deleteSelected">
                
                <div class="table-responsive">
                    <table class="table table-bordered table-hover table-sm align-middle">
                        <thead class="table-light">
                            <tr>
                                <th width="50">
                                    <input type="checkbox" id="select-all-checkbox">
                                </th>
                                <th>
                                    <a href="{{ route('nomencladores.tipo-respuesta.index', array_merge(request()->except(['order_by', 'order_direction']), ['order_by' => 'Id Tipo respuesta', 'order_direction' => request('order_by') == 'Id Tipo respuesta' && request('order_direction', 'asc') == 'asc' ? 'desc' : 'asc'])) }}">
                                        ID
                                        @if(request('order_by') == 'Id Tipo respuesta')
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
                                    <a href="{{ route('nomencladores.tipo-respuesta.index', array_merge(request()->except(['order_by', 'order_direction']), ['order_by' => 'Tipo Respuesta', 'order_direction' => request('order_by') == 'Tipo Respuesta' && request('order_direction', 'asc') == 'asc' ? 'desc' : 'asc'])) }}">
                                        Tipo de Respuesta
                                        @if(request('order_by') == 'Tipo Respuesta')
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
                            @forelse ($tipoRespuestas as $tipoRespuesta)
                                <tr>
                                    <td>
                                        <input type="checkbox" class="item-checkbox" name="selected_ids[]" value="{{ $tipoRespuesta->{'Id Tipo respuesta'} }}">
                                    </td>
                                    <td>{{ $tipoRespuesta->{'Id Tipo respuesta'} }}</td>
                                    <td>{{ $tipoRespuesta->{'Tipo Respuesta'} }}</td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('nomencladores.tipo-respuesta.show', $tipoRespuesta->{'Id Tipo respuesta'}) }}" class="btn btn-info btn-sm">Ver</a>
                                            @if(auth()->user()->userType->{'Id Tipo Usuario'} != 3)
                                                <a href="{{ route('nomencladores.tipo-respuesta.edit', $tipoRespuesta->{'Id Tipo respuesta'}) }}" class="btn btn-warning btn-sm">Editar</a>
                                                <form action="{{ route('nomencladores.tipo-respuesta.destroy', $tipoRespuesta->{'Id Tipo respuesta'}) }}" method="POST" style="display:inline-block;">
                                                    @csrf @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar este tipo de respuesta?')">Eliminar</button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="text-center">No hay tipos de respuesta registrados</td></tr>
                            @endforelse
                        </tbody>
                        @if($tipoRespuestas->isNotEmpty())
                        <tfoot class="table-light">
                            <tr>
                                <td colspan="3" class="text-end"><strong>Total:</strong></td>
                                <td><strong>{{ $tipoRespuestas->count() }} registros</strong></td>
                            </tr>
                        </tfoot>
                        @endif
                    </table>
                </div>
                
                <!-- Botones de acción masiva -->
                <button type="submit" class="btn btn-danger btn-sm mt-2" onclick="return confirm('¿Eliminar los tipos de respuesta seleccionados?')">
                    🗑️ Eliminar Seleccionados
                </button>
            </form>

            <!-- Paginación -->
            @if($tipoRespuestas->hasPages())
                @php 
                    $queryParams = request()->except('page');
                    $queryString = http_build_query($queryParams);
                @endphp
                <div class="d-flex justify-content-between align-items-center mt-3">
                    <div class="text-muted">
                        Mostrando {{ $tipoRespuestas->firstItem() }}–{{ $tipoRespuestas->lastItem() }} de {{ $tipoRespuestas->total() }} registros
                    </div>
                    <nav>
                        <ul class="pagination mb-0">
                            <li class="page-item {{ $tipoRespuestas->onFirstPage() ? 'disabled' : '' }}">
                                <a class="page-link" href="{{ $tipoRespuestas->url(1) }}?{{ $queryString }}">« Primera</a>
                            </li>
                            <li class="page-item {{ $tipoRespuestas->onFirstPage() ? 'disabled' : '' }}">
                                <a class="page-link" href="{{ $tipoRespuestas->previousPageUrl() }}?{{ $queryString }}">‹</a>
                            </li>
                            <li class="page-item disabled">
                                <span class="page-link">Página {{ $tipoRespuestas->currentPage() }} de {{ $tipoRespuestas->lastPage() }}</span>
                            </li>
                            <li class="page-item {{ $tipoRespuestas->hasMorePages() ? '' : 'disabled' }}">
                                <a class="page-link" href="{{ $tipoRespuestas->nextPageUrl() }}?{{ $queryString }}">›</a>
                            </li>
                            <li class="page-item {{ $tipoRespuestas->hasMorePages() ? '' : 'disabled' }}">
                                <a class="page-link" href="{{ $tipoRespuestas->url($tipoRespuestas->lastPage()) }}?{{ $queryString }}">Última »</a>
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
            updateSelectedIds();
        });
    }
    
    // Actualizar cuando cambian las selecciones
    document.querySelectorAll('.item-checkbox').forEach(cb => {
        cb.addEventListener('change', updateSelectedIds);
    });
    
    // Función para actualizar los IDs seleccionados
    function updateSelectedIds() {
        const selected = [];
        document.querySelectorAll('.item-checkbox:checked').forEach(cb => {
            selected.push(cb.value);
        });
        
        const selectedString = selected.join(',');
        
        // Actualizar todos los formularios
        document.getElementById('exportExcelSelected').value = selectedString;
        document.getElementById('exportPdfSelected').value = selectedString;
        document.getElementById('printSelected').value = selectedString;
        document.getElementById('deleteSelected').value = selectedString;
    }
    
    // Inicializar
    updateSelectedIds();
});
</script>
@endsection