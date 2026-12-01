@extends('layouts.app')

@section('title', 'Bancos')

@section('content')
<div class="container-fluid">
    @include('partials.messages')

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h3>Listado de Bancos</h3>
            <div class="d-flex gap-2">
                @if(auth()->user()->userType->{'Id Tipo Usuario'} != 3)
                    <a href="{{ route('nomencladores.bancos.create') }}" class="btn btn-primary btn-sm">➕ Nuevo Banco</a>
                @endif
                <!-- Formularios de exportación separados (GET) - ELIMINADO @csrf -->
                <form id="exportForm" method="GET" action="{{ route('nomencladores.bancos.export.excel') }}" style="display: inline">
                    <input type="hidden" name="selected" id="exportSelected" value="">
                    <input type="hidden" name="search" value="{{ request('search') }}">
                    <input type="hidden" name="id_pais" value="{{ request('id_pais') }}">
                    <input type="hidden" name="order_by" value="{{ request('order_by', 'Id Banco') }}">
                    <input type="hidden" name="order_direction" value="{{ request('order_direction', 'asc') }}">
                    <button type="submit" class="btn btn-success btn-sm">📊 Excel</button>
                </form>
                <form id="exportPdfForm" method="GET" action="{{ route('nomencladores.bancos.export.pdf') }}" style="display: inline">
                    <input type="hidden" name="selected" id="exportPdfSelected" value="">
                    <input type="hidden" name="search" value="{{ request('search') }}">
                    <input type="hidden" name="id_pais" value="{{ request('id_pais') }}">
                    <input type="hidden" name="order_by" value="{{ request('order_by', 'Id Banco') }}">
                    <input type="hidden" name="order_direction" value="{{ request('order_direction', 'asc') }}">
                    <button type="submit" class="btn btn-danger btn-sm">📄 PDF</button>
                </form>
                <form id="printForm" method="GET" action="{{ route('nomencladores.bancos.print') }}" style="display: inline" target="_blank">
                    <input type="hidden" name="selected" id="printSelected" value="">
                    <input type="hidden" name="search" value="{{ request('search') }}">
                    <input type="hidden" name="id_pais" value="{{ request('id_pais') }}">
                    <input type="hidden" name="order_by" value="{{ request('order_by', 'Id Banco') }}">
                    <input type="hidden" name="order_direction" value="{{ request('order_direction', 'asc') }}">
                    <button type="submit" class="btn btn-secondary btn-sm">🖨️ Imprimir</button>
                </form>
            </div>
        </div>

        <div class="card-body">
            <!-- Filtros -->
            <form method="GET" action="{{ route('nomencladores.bancos.index') }}" class="mb-3">
                <div class="row g-2">
                    <div class="col-md-4">
                        <input type="text" name="search" value="{{ request('search') }}" class="form-control"
                               placeholder="Buscar banco...">
                    </div>
                    <div class="col-md-4">
                        <select name="id_pais" class="form-select">
                            <option value="">País</option>
                            @foreach($paises as $pais)
                                <option value="{{ $pais->{'Id País'} }}" {{ request('id_pais') == $pais->{'Id País'} ? 'selected' : '' }}>
                                    {{ $pais->{'País'} }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2 d-flex gap-2">
                        <button type="submit" class="btn btn-primary w-100">Buscar</button>
                        <a href="{{ route('nomencladores.bancos.index') }}" class="btn btn-secondary w-100">Limpiar</a>
                    </div>
                </div>
            </form>

            @if($bancos->isEmpty())
                <div class="alert alert-info">No hay bancos registrados.</div>
            @else
                <!-- Formulario para eliminación múltiple (DELETE) -->
                <form id="deleteForm" method="POST" action="{{ route('nomencladores.bancos.destroy.multiple') }}">
                    @csrf
                    @method('DELETE')
                    
                    <!-- Tabla con scroll horizontal para múltiples columnas -->
                    <div class="table-responsive" style="overflow-x: auto; -webkit-overflow-scrolling: touch;">
                        <table class="table table-bordered table-hover table-sm align-middle" style="min-width: 800px;">
                            <thead class="table-light">
                                <tr>
                                    <th width="50">
                                        <input type="checkbox" id="selectAll">
                                    </th>
                                    <th width="80">
                                        <!-- Enlace de ordenación corregido -->
                                        @php
                                            $queryParams = request()->all();
                                            // Usar los mismos nombres de parámetros que el controlador
                                            $queryParams['order_by'] = 'Id Banco';
                                            $queryParams['order_direction'] = (request('order_by') == 'Id Banco' && request('order_direction', 'asc') == 'asc') ? 'desc' : 'asc';
                                        @endphp
                                        <a href="{{ route('nomencladores.bancos.index', $queryParams) }}">
                                            ID
                                            @if(request('order_by') == 'Id Banco')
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
                                    <th width="300">
                                        <!-- Enlace de ordenación corregido -->
                                        @php
                                            $queryParams = request()->all();
                                            $queryParams['order_by'] = 'Banco';
                                            $queryParams['order_direction'] = (request('order_by') == 'Banco' && request('order_direction', 'asc') == 'asc') ? 'desc' : 'asc';
                                        @endphp
                                        <a href="{{ route('nomencladores.bancos.index', $queryParams) }}">
                                            Banco
                                            @if(request('order_by') == 'Banco')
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
                                    <th width="200">País</th>
                                    <th width="150">Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($bancos as $banco)
                                    <tr>
                                        <td>
                                            <input type="checkbox" name="ids[]" value="{{ $banco->{'Id Banco'} }}" class="select-item">
                                        </td>
                                        <td>{{ $banco->{'Id Banco'} }}</td>
                                        <td>{{ $banco->Banco }}</td>
                                        <td>{{ $banco->pais->{'País'} ?? 'N/A' }}</td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <a href="{{ route('nomencladores.bancos.show', $banco->{'Id Banco'}) }}" class="btn btn-info btn-sm">Ver</a>
                                                @if(auth()->user()->userType->{'Id Tipo Usuario'} != 3)
                                                    <a href="{{ route('nomencladores.bancos.edit', $banco->{'Id Banco'}) }}" class="btn btn-warning btn-sm">Editar</a>
                                                    <form action="{{ route('nomencladores.bancos.destroy', $banco->{'Id Banco'}) }}" method="POST" style="display:inline-block;">
                                                        @csrf @method('DELETE')
                                                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar este banco?')">Eliminar</button>
                                                    </form>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                            @if($bancos->isNotEmpty())
                            <tfoot class="table-light">
                                <tr>
                                    <td colspan="3" class="text-end"><strong>Total:</strong></td>
                                    <td colspan="2"><strong>{{ $bancos->count() }} registros</strong></td>
                                </tr>
                            </tfoot>
                            @endif
                        </table>
                    </div>
                    
                    <!-- Botón para eliminar múltiple -->
                    @if(auth()->user()->userType->{'Id Tipo Usuario'} != 3)
                        <button type="submit" class="btn btn-danger btn-sm mt-2" onclick="return confirm('¿Eliminar los bancos seleccionados?')">
                            🗑️ Eliminar Seleccionados
                        </button>
                    @endif
                </form>

                <!-- Paginación corregida -->
                @if($bancos->hasPages())
                    @php 
                        // Preservar todos los parámetros de búsqueda en la paginación
                        $queryParams = request()->all();
                    @endphp
                    <div class="d-flex justify-content-between align-items-center mt-3">
                        <div class="text-muted">
                            Mostrando {{ $bancos->firstItem() }}–{{ $bancos->lastItem() }} de {{ $bancos->total() }} registros
                        </div>
                        <nav>
                            <ul class="pagination mb-0">
                                <!-- Primera página -->
                                <li class="page-item {{ $bancos->onFirstPage() ? 'disabled' : '' }}">
                                    @php
                                        $queryParams['page'] = 1;
                                    @endphp
                                    <a class="page-link" href="{{ route('nomencladores.bancos.index', $queryParams) }}">« Primera</a>
                                </li>
                                
                                <!-- Página anterior -->
                                <li class="page-item {{ $bancos->onFirstPage() ? 'disabled' : '' }}">
                                    @php
                                        $queryParams['page'] = $bancos->currentPage() - 1;
                                    @endphp
                                    <a class="page-link" href="{{ route('nomencladores.bancos.index', $queryParams) }}">‹</a>
                                </li>
                                
                                <!-- Página actual -->
                                <li class="page-item disabled">
                                    <span class="page-link">Página {{ $bancos->currentPage() }} de {{ $bancos->lastPage() }}</span>
                                </li>
                                
                                <!-- Página siguiente -->
                                <li class="page-item {{ $bancos->hasMorePages() ? '' : 'disabled' }}">
                                    @php
                                        $queryParams['page'] = $bancos->currentPage() + 1;
                                    @endphp
                                    <a class="page-link" href="{{ route('nomencladores.bancos.index', $queryParams) }}">›</a>
                                </li>
                                
                                <!-- Última página -->
                                <li class="page-item {{ $bancos->hasMorePages() ? '' : 'disabled' }}">
                                    @php
                                        $queryParams['page'] = $bancos->lastPage();
                                    @endphp
                                    <a class="page-link" href="{{ route('nomencladores.bancos.index', $queryParams) }}">Última »</a>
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
/* Estilos para la tabla con scroll horizontal */
.table-responsive {
    border: 1px solid #dee2e6;
    border-radius: 4px;
    margin-bottom: 1rem;
}

/* Asegurar que las celdas mantengan su tamaño */
.table th, .table td {
    white-space: nowrap;
    vertical-align: middle;
    padding: 0.5rem;
}

/* Tamaño de letra consistente con otras vistas */
.table-sm {
    font-size: 0.875rem;
}

/* Títulos de columnas más compactos pero legibles */
.table th {
    font-weight: 600;
    background-color: #f8f9fa;
    border-bottom: 2px solid #dee2e6;
}

/* Hover para filas */
.table-hover tbody tr:hover {
    background-color: rgba(0, 0, 0, 0.075);
}

/* Badges con mejor espaciado */
.badge {
    padding: 0.35em 0.65em;
    font-size: 0.75em;
    font-weight: 600;
}

/* Mejorar visualización de botones */
.btn-group .btn-sm {
    padding: 0.25rem 0.5rem;
}

/* Scroll suave en móviles */
@media (max-width: 768px) {
    .table-responsive {
        -webkit-overflow-scrolling: touch;
    }
    
    .card-body {
        padding: 0.75rem;
    }
}
</style>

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