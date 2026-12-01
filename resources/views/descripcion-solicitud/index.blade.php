@extends('layouts.app')

@section('title', 'Descripción de Solicitudes')

@section('content')
<div class="container-fluid">
    @include('partials.messages')
    
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h3>Listado de Descripciones de Solicitud</h3>
            <div class="d-flex gap-2">
                <a href="{{ route('descripcion-solicitud.create') }}" class="btn btn-primary btn-sm">➕ Crear Descripción</a>
                
                <!-- Formularios de exportación separados (GET) -->
                <form id="exportExcelForm" method="GET" action="{{ route('descripcion-solicitud.export.excel') }}" style="display: inline">
                    <input type="hidden" name="search" value="{{ request('search') }}">
                    <input type="hidden" name="id_solicitud" value="{{ request('id_solicitud') }}">
                    <input type="hidden" name="precio_cuc_desde" value="{{ request('precio_cuc_desde') }}">
                    <input type="hidden" name="precio_cuc_hasta" value="{{ request('precio_cuc_hasta') }}">
                    <input type="hidden" name="sort_by" value="{{ request('sort_by') }}">
                    <input type="hidden" name="sort_dir" value="{{ request('sort_dir') }}">
                    <input type="hidden" name="selected_ids" id="exportSelectedIds" value="">
                    <button type="submit" class="btn btn-success btn-sm">📊 Excel</button>
                </form>
                
                <form id="exportPdfForm" method="GET" action="{{ route('descripcion-solicitud.export.pdf') }}" style="display: inline">
                    <input type="hidden" name="search" value="{{ request('search') }}">
                    <input type="hidden" name="id_solicitud" value="{{ request('id_solicitud') }}">
                    <input type="hidden" name="precio_cuc_desde" value="{{ request('precio_cuc_desde') }}">
                    <input type="hidden" name="precio_cuc_hasta" value="{{ request('precio_cuc_hasta') }}">
                    <input type="hidden" name="sort_by" value="{{ request('sort_by') }}">
                    <input type="hidden" name="sort_dir" value="{{ request('sort_dir') }}">
                    <input type="hidden" name="selected_ids" id="pdfSelectedIds" value="">
                    <button type="submit" class="btn btn-danger btn-sm">📄 PDF</button>
                </form>
                
                <form id="printForm" method="GET" action="{{ route('descripcion-solicitud.print') }}" style="display: inline" target="_blank">
                    <input type="hidden" name="search" value="{{ request('search') }}">
                    <input type="hidden" name="id_solicitud" value="{{ request('id_solicitud') }}">
                    <input type="hidden" name="precio_cuc_desde" value="{{ request('precio_cuc_desde') }}">
                    <input type="hidden" name="precio_cuc_hasta" value="{{ request('precio_cuc_hasta') }}">
                    <input type="hidden" name="sort_by" value="{{ request('sort_by') }}">
                    <input type="hidden" name="sort_dir" value="{{ request('sort_dir') }}">
                    <input type="hidden" name="selected_ids" id="printSelectedIds" value="">
                    <button type="submit" class="btn btn-secondary btn-sm">🖨️ Imprimir</button>
                </form>
            </div>
        </div>

        <div class="card-body">
            <!-- Filtros -->
            <form method="GET" action="{{ route('descripcion-solicitud.index') }}" class="mb-3" id="filterForm">
                <div class="row g-2">
                    <div class="col-md-3">
                        <input type="text" name="search" class="form-control" placeholder="Buscar (Producto, UM...)" 
                               value="{{ request('search') }}">
                    </div>
                    <div class="col-md-3">
                        <select name="id_solicitud" class="form-select" id="solicitudFilter">
                            <option value="">Seleccionar Solicitud</option>
                            @foreach($listaSolicitudes as $solicitud)
                                <option value="{{ $solicitud->{'Id Solicitud'} }}" {{ request('id_solicitud') == $solicitud->{'Id Solicitud'} ? 'selected' : '' }}>
                                    {{ $solicitud->{'No Solicitud'} }} (ID: {{ $solicitud->{'Id Solicitud'} }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <input type="number" step="0.01" name="precio_cuc_desde" class="form-control" 
                               placeholder="Precio USD mínimo" value="{{ request('precio_cuc_desde') }}" min="0">
                    </div>
                    <div class="col-md-2">
                        <input type="number" step="0.01" name="precio_cuc_hasta" class="form-control" 
                               placeholder="Precio USD máximo" value="{{ request('precio_cuc_hasta') }}" min="0">
                    </div>
                    <div class="col-md-2">
                        <select name="sort_by" class="form-select">
                            <option value="">Ordenar por</option>
                            <option value="Id" {{ request('sort_by') == 'Id' ? 'selected' : '' }}>ID</option>
                            <option value="Producto" {{ request('sort_by') == 'Producto' ? 'selected' : '' }}>Producto</option>
                            <option value="Cantidad" {{ request('sort_by') == 'Cantidad' ? 'selected' : '' }}>Cantidad</option>
                            <option value="Precio USD" {{ request('sort_by') == 'Precio USD' ? 'selected' : '' }}>Precio USD</option>
                            <option value="Id Solicitud" {{ request('sort_by') == 'Id Solicitud' ? 'selected' : '' }}>Solicitud</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <select name="sort_dir" class="form-select">
                            <option value="desc" {{ request('sort_dir', 'desc') == 'desc' ? 'selected' : '' }}>Descendente</option>
                            <option value="asc" {{ request('sort_dir') == 'asc' ? 'selected' : '' }}>Ascendente</option>
                        </select>
                    </div>
                </div>
                <div class="row g-2 mt-2">
                    <div class="col-md-10"></div>
                    <div class="col-md-2 d-flex gap-2">
                        <button type="submit" class="btn btn-primary w-100" id="searchButton">Buscar</button>
                        <a href="{{ route('descripcion-solicitud.index') }}" class="btn btn-secondary w-100">Limpiar</a>
                    </div>
                </div>
            </form>

            @if($descripciones->isEmpty())
                <div class="alert alert-info">
                    @if(request()->has('id_solicitud') || request()->has('search') || request()->has('precio_cuc_desde') || request()->has('precio_cuc_hasta'))
                        No se encontraron descripciones con los filtros aplicados.
                    @else
                        No hay descripciones registradas.
                    @endif
                </div>
            @else
                <!-- Formulario para eliminación múltiple (DELETE) -->
                <form id="deleteForm" method="POST" action="{{ route('descripcion-solicitud.destroy.multiple') }}">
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
                                    <th>Solicitud</th>
                                    <th>Producto</th>
                                    <th>UM</th>
                                    <th>Cantidad</th>
                                    <th>Precio USD</th>
                                    <th>Precio Mon Prov</th>
                                    <th>Moneda</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($descripciones as $descripcion)
                                    <tr>
                                        <td>
                                            <input type="checkbox" name="selected_ids[]" value="{{ $descripcion->no_solicitud }}" class="select-item">
                                        </td>
                                        <td>{{ $descripcion->no_solicitud }}</td>
                                        <td>
                                            @if($descripcion->solicitud)
                                                <span class="badge bg-info">
                                                    {{ $descripcion->solicitud->{'No Solicitud'} }} (ID: {{ $descripcion->{'Id Solicitud'} }})
                                                </span>
                                            @else
                                                {{ $descripcion->{'Id Solicitud'} }}
                                            @endif
                                        </td>
                                        <td>{{ $descripcion->Producto }}</td>
                                        <td>{{ $descripcion->UM }}</td>
                                        <td class="text-end">{{ number_format($descripcion->Cantidad, 2) }}</td>
                                        <td class="text-end">{{ number_format($descripcion->{'Precio USD'}, 2) }}</td>
                                        <td class="text-end">{{ $descripcion->{'Precio Mon Prov'} ? number_format($descripcion->{'Precio Mon Prov'}, 2) : '' }}</td>
                                        <td>
                                            @if($descripcion->moneda)
                                                <span class="badge bg-secondary">{{ $descripcion->moneda?->Moneda }}</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <a href="{{ route('descripcion-solicitud.show', $descripcion->Id) }}" class="btn btn-info btn-sm">Ver</a>
                                                <a href="{{ route('descripcion-solicitud.edit', $descripcion->Id) }}" class="btn btn-warning btn-sm">Editar</a>
                                                <form action="{{ route('descripcion-solicitud.destroy', $descripcion->Id) }}" method="POST" style="display:inline-block">
                                                    @csrf @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar esta descripción?')">Eliminar</button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                            @if($descripciones->isNotEmpty())
                            <tfoot class="table-light">
                                <tr>
                                    <td colspan="5" class="text-end"><strong>Totales:</strong></td>
                                    <td class="text-end"><strong>{{ number_format($descripciones->sum('Cantidad'), 2) }}</strong></td>
                                    <td class="text-end">
                                        <strong>
                                            @php
                                                $totalCuc = $descripciones->sum('Precio USD');
                                            @endphp
                                            {{ number_format($totalCuc, 2) }}
                                        </strong>
                                    </td>
                                    <td class="text-end">
                                        <strong>
                                            @php
                                                $totalMonProv = $descripciones->sum('Precio Mon Prov');
                                            @endphp
                                            {{ number_format($totalMonProv, 2) }}
                                        </strong>
                                    </td>
                                    <td colspan="2"></td>
                                </tr>
                            </tfoot>
                            @endif
                        </table>
                    </div>
                    
                    <!-- Botón para eliminar múltiple -->
                    <button type="submit" class="btn btn-danger btn-sm mt-2" onclick="return confirm('¿Eliminar las descripciones seleccionadas?')">
                        🗑️ Eliminar Seleccionados
                    </button>
                </form>

                <!-- Paginación corregida -->
                @if($descripciones->hasPages())
                    @php 
                        // Preservar todos los parámetros de búsqueda en la paginación
                        $queryParams = request()->all();
                    @endphp
                    <div class="d-flex justify-content-between align-items-center mt-3">
                        <div class="text-muted">
                            Mostrando {{ $descripciones->firstItem() }}–{{ $descripciones->lastItem() }} de {{ $descripciones->total() }} registros
                        </div>
                        <nav>
                            <ul class="pagination mb-0">
                                <!-- Primera página -->
                                <li class="page-item {{ $descripciones->onFirstPage() ? 'disabled' : '' }}">
                                    @php
                                        $queryParams['page'] = 1;
                                    @endphp
                                    <a class="page-link" href="{{ route('descripcion-solicitud.index', $queryParams) }}">« Primera</a>
                                </li>
                                
                                <!-- Página anterior -->
                                <li class="page-item {{ $descripciones->onFirstPage() ? 'disabled' : '' }}">
                                    @php
                                        $queryParams['page'] = $descripciones->currentPage() - 1;
                                    @endphp
                                    <a class="page-link" href="{{ route('descripcion-solicitud.index', $queryParams) }}">‹</a>
                                </li>
                                
                                <!-- Página actual -->
                                <li class="page-item disabled">
                                    <span class="page-link">Página {{ $descripciones->currentPage() }} de {{ $descripciones->lastPage() }}</span>
                                </li>
                                
                                <!-- Página siguiente -->
                                <li class="page-item {{ $descripciones->hasMorePages() ? '' : 'disabled' }}">
                                    @php
                                        $queryParams['page'] = $descripciones->currentPage() + 1;
                                    @endphp
                                    <a class="page-link" href="{{ route('descripcion-solicitud.index', $queryParams) }}">›</a>
                                </li>
                                
                                <!-- Última página -->
                                <li class="page-item {{ $descripciones->hasMorePages() ? '' : 'disabled' }}">
                                    @php
                                        $queryParams['page'] = $descripciones->lastPage();
                                    @endphp
                                    <a class="page-link" href="{{ route('descripcion-solicitud.index', $queryParams) }}">Última »</a>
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
    
    // Validar formulario de filtros
    const filterForm = document.getElementById('filterForm');
    const searchButton = document.getElementById('searchButton');
    
    if (filterForm && searchButton) {
        searchButton.addEventListener('click', function(e) {
            // Solo validar si hay valores en los campos
            const precioDesde = document.querySelector('input[name="precio_cuc_desde"]');
            const precioHasta = document.querySelector('input[name="precio_cuc_hasta"]');
            
            // Validar rango de precios
            if (precioDesde.value && precioHasta.value && parseFloat(precioDesde.value) > parseFloat(precioHasta.value)) {
                e.preventDefault();
                alert('El precio mínimo no puede ser mayor que el precio máximo');
                return false;
            }
        });
    }
    
    // Inicializar
    updateExportSelected();
});
</script>
@endsection