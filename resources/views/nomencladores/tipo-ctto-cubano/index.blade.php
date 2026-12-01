@extends('layouts.app')

@section('title', 'Tipos de Contrato Cubano')

@section('content')
<div class="container-fluid">
    @include('partials.messages')

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h3>Listado de Tipos de Contrato Cubano</h3>
            <div class="d-flex gap-2">
                @if(auth()->user()->userType->{'Id Tipo Usuario'} != 3)
                    <a href="{{ route('nomencladores.tipo-ctto-cubano.create') }}" class="btn btn-primary btn-sm">➕ Nuevo Tipo</a>
                @endif
                <!-- Formularios de exportación SEPARADOS con GET -->
                <form id="exportExcelForm" method="GET" action="{{ route('nomencladores.tipo-ctto-cubano.export.excel') }}" style="display: inline">
                    @csrf
                    <input type="hidden" name="selected" id="exportSelected" value="">
                    <input type="hidden" name="search" value="{{ request('search') }}">
                    <input type="hidden" name="order_by" value="{{ request('order_by') }}">
                    <input type="hidden" name="order_direction" value="{{ request('order_direction') }}">
                    <button type="submit" class="btn btn-success btn-sm">📊 Excel</button>
                </form>
                <form id="exportPdfForm" method="GET" action="{{ route('nomencladores.tipo-ctto-cubano.export.pdf') }}" style="display: inline">
                    @csrf
                    <input type="hidden" name="selected" id="exportPdfSelected" value="">
                    <input type="hidden" name="search" value="{{ request('search') }}">
                    <input type="hidden" name="order_by" value="{{ request('order_by') }}">
                    <input type="hidden" name="order_direction" value="{{ request('order_direction') }}">
                    <button type="submit" class="btn btn-danger btn-sm">📄 PDF</button>
                </form>
                <form id="printForm" method="GET" action="{{ route('nomencladores.tipo-ctto-cubano.print') }}" style="display: inline" target="_blank">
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
            <form method="GET" action="{{ route('nomencladores.tipo-ctto-cubano.index') }}" class="mb-3">
                <div class="row g-2">
                    <div class="col-md-4">
                        <input type="text" name="search" value="{{ request('search') }}" class="form-control"
                               placeholder="Buscar tipo de contrato...">
                    </div>
                    <div class="col-md-3">
                        <select name="order_by" class="form-select">
                            <option value="">Ordenar por</option>
                            <option value="Id Tipo Ctto" {{ request('order_by') == 'Id Tipo Ctto' ? 'selected' : '' }}>ID</option>
                            <option value="Tipo Ctto" {{ request('order_by') == 'Tipo Ctto' ? 'selected' : '' }}>Nombre</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <select name="order_direction" class="form-select">
                            <option value="desc" {{ request('order_direction', 'desc') == 'desc' ? 'selected' : '' }}>Descendente</option>
                            <option value="asc" {{ request('order_direction') == 'asc' ? 'selected' : '' }}>Ascendente</option>
                        </select>
                    </div>
                    <div class="col-md-2 d-flex gap-2">
                        <button type="submit" class="btn btn-primary w-100">Buscar</button>
                        <a href="{{ route('nomencladores.tipo-ctto-cubano.index') }}" class="btn btn-secondary w-100">Limpiar</a>
                    </div>
                </div>
            </form>

            <!-- Tabla -->
            <form id="deleteForm" method="POST" action="{{ route('nomencladores.tipo-ctto-cubano.destroy.multiple') }}">
                @csrf @method('DELETE')
                <div class="table-responsive">
                    <table class="table table-bordered table-hover table-sm align-middle">
                        <thead class="table-light">
                            <tr>
                                <th width="50">
                                    <input type="checkbox" id="selectAll">
                                </th>
                                <th>
                                    <a href="{{ route('nomencladores.tipo-ctto-cubano.index', array_merge(request()->except(['order_by', 'order_direction']), ['order_by' => 'Id Tipo Ctto', 'order_direction' => request('order_by') == 'Id Tipo Ctto' && request('order_direction', 'desc') == 'desc' ? 'asc' : 'desc'])) }}">
                                        ID
                                        @if(request('order_by') == 'Id Tipo Ctto')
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
                                    <a href="{{ route('nomencladores.tipo-ctto-cubano.index', array_merge(request()->except(['order_by', 'order_direction']), ['order_by' => 'Tipo Ctto', 'order_direction' => request('order_by') == 'Tipo Ctto' && request('order_direction', 'desc') == 'desc' ? 'asc' : 'desc'])) }}">
                                        Tipo de Contrato
                                        @if(request('order_by') == 'Tipo Ctto')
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
                            @forelse ($tipos as $tipo)
                                <tr>
                                    <td>
                                        <input type="checkbox" name="ids[]" value="{{ $tipo->{'Id Tipo Ctto'} }}" class="select-item">
                                    </td>
                                    <td>{{ $tipo->{'Id Tipo Ctto'} }}</td>
                                    <td>{{ $tipo->{'Tipo Ctto'} }}</td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('nomencladores.tipo-ctto-cubano.show', $tipo->{'Id Tipo Ctto'}) }}" class="btn btn-info btn-sm">Ver</a>
                                            @if(auth()->user()->userType->{'Id Tipo Usuario'} != 3)
                                                <a href="{{ route('nomencladores.tipo-ctto-cubano.edit', $tipo->{'Id Tipo Ctto'}) }}" class="btn btn-warning btn-sm">Editar</a>
                                                <form action="{{ route('nomencladores.tipo-ctto-cubano.destroy', $tipo->{'Id Tipo Ctto'}) }}" method="POST" style="display:inline-block;">
                                                    @csrf @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar este tipo?')">Eliminar</button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="text-center">No hay tipos de contrato cubano registrados</td></tr>
                            @endforelse
                        </tbody>
                        @if($tipos->isNotEmpty())
                        <tfoot class="table-light">
                            <tr>
                                <td colspan="3" class="text-end"><strong>Total:</strong></td>
                                <td><strong>{{ $tipos->count() }} registros</strong></td>
                            </tr>
                        </tfoot>
                        @endif
                    </table>
                </div>
                
                <!-- Botón para eliminar múltiple (dentro del formulario DELETE) -->
                @if(auth()->user()->userType->{'Id Tipo Usuario'} != 3)
                <button type="submit" class="btn btn-danger btn-sm mt-2" onclick="return confirm('¿Eliminar los tipos seleccionados?')">
                    🗑️ Eliminar Seleccionados
                </button>
                @endif
            </form>

            <!-- Paginación con primera/última y preservando filtros -->
            @if($tipos->hasPages())
                @php 
                    $queryParams = request()->except('page');
                    $queryString = http_build_query($queryParams);
                @endphp
                <div class="d-flex justify-content-between align-items-center mt-3">
                    <div class="text-muted">
                        Mostrando {{ $tipos->firstItem() ?? 0 }}–{{ $tipos->lastItem() ?? 0 }} de {{ $tipos->total() }} registros
                    </div>
                    <nav>
                        <ul class="pagination mb-0">
                            <li class="page-item {{ $tipos->onFirstPage() ? 'disabled' : '' }}">
                                <a class="page-link" href="{{ $tipos->url(1) }}?{{ $queryString }}">« Primera</a>
                            </li>
                            <li class="page-item {{ $tipos->onFirstPage() ? 'disabled' : '' }}">
                                <a class="page-link" href="{{ $tipos->previousPageUrl() }}?{{ $queryString }}">‹</a>
                            </li>
                            <li class="page-item disabled">
                                <span class="page-link">Página {{ $tipos->currentPage() }} de {{ $tipos->lastPage() }}</span>
                            </li>
                            <li class="page-item {{ $tipos->hasMorePages() ? '' : 'disabled' }}">
                                <a class="page-link" href="{{ $tipos->nextPageUrl() }}?{{ $queryString }}">›</a>
                            </li>
                            <li class="page-item {{ $tipos->hasMorePages() ? '' : 'disabled' }}">
                                <a class="page-link" href="{{ $tipos->url($tipos->lastPage()) }}?{{ $queryString }}">Última »</a>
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