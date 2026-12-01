@extends('layouts.app')

@section('title', 'Destinos')

@section('content')
<div class="container-fluid">
    @include('partials.messages')

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h3>Listado de Destinos</h3>
            <div class="d-flex gap-2">
                @if(auth()->user()->userType->{'Id Tipo Usuario'} != 3)
                    <a href="{{ route('nomencladores.destinations.create') }}" class="btn btn-primary btn-sm">➕ Nuevo Destino</a>
                @endif
                <!-- Formularios de exportación separados (GET) -->
                <form id="exportExcelForm" method="GET" action="{{ route('nomencladores.destinations.export.excel') }}" style="display: inline">
                    <input type="hidden" name="search" value="{{ request('search') }}">
                    <input type="hidden" name="sort_by" value="{{ request('sort_by') }}">
                    <input type="hidden" name="sort_dir" value="{{ request('sort_dir') }}">
                    <input type="hidden" name="selected_ids" id="exportSelectedIds" value="">
                    <button type="submit" class="btn btn-success btn-sm">📊 Excel</button>
                </form>
                <form id="exportPdfForm" method="GET" action="{{ route('nomencladores.destinations.export.pdf') }}" style="display: inline">
                    <input type="hidden" name="search" value="{{ request('search') }}">
                    <input type="hidden" name="sort_by" value="{{ request('sort_by') }}">
                    <input type="hidden" name="sort_dir" value="{{ request('sort_dir') }}">
                    <input type="hidden" name="selected_ids" id="pdfSelectedIds" value="">
                    <button type="submit" class="btn btn-danger btn-sm">📄 PDF</button>
                </form>
                <form id="printForm" method="GET" action="{{ route('nomencladores.destinations.print') }}" style="display: inline" target="_blank">
                    <input type="hidden" name="search" value="{{ request('search') }}">
                    <input type="hidden" name="sort_by" value="{{ request('sort_by') }}">
                    <input type="hidden" name="sort_dir" value="{{ request('sort_dir') }}">
                    <input type="hidden" name="selected_ids" id="printSelectedIds" value="">
                    <button type="submit" class="btn btn-secondary btn-sm">🖨️ Imprimir</button>
                </form>
            </div>
        </div>

        <div class="card-body">
            <!-- Filtros -->
            <form method="GET" action="{{ route('nomencladores.destinations.index') }}" class="mb-3">
                <div class="row g-2">
                    <div class="col-md-6">
                        <input type="text" name="search" value="{{ request('search') }}" class="form-control"
                               placeholder="Buscar destino...">
                    </div>
                    <div class="col-md-3">
                        <select name="sort_by" class="form-control">
                            <option value="Id Destino" {{ request('sort_by', 'Id Destino') == 'Id Destino' ? 'selected' : '' }}>Ordenar por ID</option>
                            <option value="destino" {{ request('sort_by') == 'destino' ? 'selected' : '' }}>Ordenar por Nombre</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <select name="sort_dir" class="form-control">
                            <option value="desc" {{ request('sort_dir', 'desc') == 'desc' ? 'selected' : '' }}>Descendente</option>
                            <option value="asc" {{ request('sort_dir') == 'asc' ? 'selected' : '' }}>Ascendente</option>
                        </select>
                    </div>
                </div>
                <div class="row g-2 mt-2">
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary w-100">Buscar</button>
                    </div>
                    <div class="col-md-2">
                        <a href="{{ route('nomencladores.destinations.index') }}" class="btn btn-secondary w-100">Limpiar</a>
                    </div>
                </div>
            </form>

            @if($destinations->isEmpty())
                <div class="alert alert-info">No hay destinos registrados</div>
            @else
                <!-- Formulario para eliminación múltiple (DELETE) -->
                <form id="deleteForm" method="POST" action="{{ route('nomencladores.destinations.destroy.multiple') }}">
                    @csrf
                    @method('DELETE')
                    
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover table-sm" style="font-size: 0.9rem;">
                            <thead class="table-light">
                                <tr>
                                    <th width="50">
                                        <input type="checkbox" id="select-all-checkbox">
                                    </th>
                                    <th>ID</th>
                                    <th>Destino</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($destinations as $destination)
                                    <tr>
                                        <td>
                                            <input type="checkbox" name="selected_ids[]" value="{{ $destination->{'Id Destino'} }}" class="select-item">
                                        </td>
                                        <td>{{ $destination->{'Id Destino'} }}</td>
                                        <td>{{ $destination->destino }}</td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <a href="{{ route('nomencladores.destinations.show', $destination->{'Id Destino'}) }}" class="btn btn-info btn-sm">Ver</a>
                                                @if(auth()->user()->userType->{'Id Tipo Usuario'} != 3)
                                                    <a href="{{ route('nomencladores.destinations.edit', $destination->{'Id Destino'}) }}" class="btn btn-warning btn-sm">Editar</a>
                                                    <form action="{{ route('nomencladores.destinations.destroy', $destination->{'Id Destino'}) }}" method="POST" style="display:inline-block;">
                                                        @csrf @method('DELETE')
                                                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar este destino?')">Eliminar</button>
                                                    </form>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                            @if($destinations->isNotEmpty())
                            <tfoot class="table-light">
                                <tr>
                                    <td colspan="3" class="text-end"><strong>Total:</strong></td>
                                    <td><strong>{{ $destinations->count() }} registros</strong></td>
                                </tr>
                            </tfoot>
                            @endif
                        </table>
                    </div>
                    
                    <!-- Botón para eliminar múltiple -->
                    @if(auth()->user()->userType->{'Id Tipo Usuario'} != 3)
                        <button type="submit" class="btn btn-danger btn-sm mt-2" onclick="return confirm('¿Eliminar los destinos seleccionados?')">
                            🗑️ Eliminar Seleccionados
                        </button>
                    @endif
                </form>

                <!-- Paginación corregida -->
                @if($destinations->hasPages())
                    @php 
                        // Preservar todos los parámetros de búsqueda en la paginación
                        $queryParams = request()->all();
                    @endphp
                    <div class="d-flex justify-content-between align-items-center mt-3">
                        <div class="text-muted">
                            Mostrando {{ $destinations->firstItem() }}–{{ $destinations->lastItem() }} de {{ $destinations->total() }} registros
                        </div>
                        <nav>
                            <ul class="pagination mb-0">
                                <!-- Primera página -->
                                <li class="page-item {{ $destinations->onFirstPage() ? 'disabled' : '' }}">
                                    @php
                                        $queryParams['page'] = 1;
                                    @endphp
                                    <a class="page-link" href="{{ route('nomencladores.destinations.index', $queryParams) }}">« Primera</a>
                                </li>
                                
                                <!-- Página anterior -->
                                <li class="page-item {{ $destinations->onFirstPage() ? 'disabled' : '' }}">
                                    @php
                                        $queryParams['page'] = $destinations->currentPage() - 1;
                                    @endphp
                                    <a class="page-link" href="{{ route('nomencladores.destinations.index', $queryParams) }}">‹</a>
                                </li>
                                
                                <!-- Página actual -->
                                <li class="page-item disabled">
                                    <span class="page-link">Página {{ $destinations->currentPage() }} de {{ $destinations->lastPage() }}</span>
                                </li>
                                
                                <!-- Página siguiente -->
                                <li class="page-item {{ $destinations->hasMorePages() ? '' : 'disabled' }}">
                                    @php
                                        $queryParams['page'] = $destinations->currentPage() + 1;
                                    @endphp
                                    <a class="page-link" href="{{ route('nomencladores.destinations.index', $queryParams) }}">›</a>
                                </li>
                                
                                <!-- Última página -->
                                <li class="page-item {{ $destinations->hasMorePages() ? '' : 'disabled' }}">
                                    @php
                                        $queryParams['page'] = $destinations->lastPage();
                                    @endphp
                                    <a class="page-link" href="{{ route('nomencladores.destinations.index', $queryParams) }}">Última »</a>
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
    const selectAll = document.getElementById('select-all-checkbox');
    if (selectAll) {
        selectAll.addEventListener('click', function(e) {
            document.querySelectorAll('.select-item').forEach(cb => cb.checked = e.target.checked);
            updateExportSelected();
        });
    }
    
    // Actualizar selecciones cuando cambian los checkboxes individuales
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
        document.getElementById('exportSelectedIds').value = selectedString;
        document.getElementById('pdfSelectedIds').value = selectedString;
        document.getElementById('printSelectedIds').value = selectedString;
    }
    
    // Inicializar
    updateExportSelected();
});
</script>
@endsection