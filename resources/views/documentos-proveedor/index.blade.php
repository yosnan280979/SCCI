@extends('layouts.app')

@section('title', 'Documentos por Proveedor')

@section('content')
<div class="container-fluid">
    @include('partials.messages')

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center gap-3 flex-wrap">
            <h3>Documentos por Proveedor</h3>
            <div class="d-flex gap-2">
                <a href="{{ route('documentos-proveedor.create') }}" class="btn btn-primary btn-sm text-nowrap">➕ Nuevo</a>
                <!-- Formulario para exportaciones (GET) - ELIMINADO @csrf -->
                <form id="exportForm" method="GET" action="{{ route('documentos-proveedor.export.excel') }}" style="display: inline">
                    <input type="hidden" name="selected" id="exportSelected" value="">
                    <input type="hidden" name="search" value="{{ request('search') }}">
                    <input type="hidden" name="proveedor" value="{{ request('proveedor') }}">
                    <input type="hidden" name="documento" value="{{ request('documento') }}">
                    <input type="hidden" name="caduca" value="{{ request('caduca') }}">
                    <input type="hidden" name="fecha_desde" value="{{ request('fecha_desde') }}">
                    <input type="hidden" name="fecha_hasta" value="{{ request('fecha_hasta') }}">
                    <input type="hidden" name="sort_by" value="{{ request('sort_by') }}">
                    <input type="hidden" name="sort_dir" value="{{ request('sort_dir') }}">
                    <button type="submit" class="btn btn-success btn-sm text-nowrap">📊 Excel</button>
                </form>
                <form id="exportPdfForm" method="GET" action="{{ route('documentos-proveedor.export.pdf') }}" style="display: inline">
                    <input type="hidden" name="selected" id="exportPdfSelected" value="">
                    <input type="hidden" name="search" value="{{ request('search') }}">
                    <input type="hidden" name="proveedor" value="{{ request('proveedor') }}">
                    <input type="hidden" name="documento" value="{{ request('documento') }}">
                    <input type="hidden" name="caduca" value="{{ request('caduca') }}">
                    <input type="hidden" name="fecha_desde" value="{{ request('fecha_desde') }}">
                    <input type="hidden" name="fecha_hasta" value="{{ request('fecha_hasta') }}">
                    <input type="hidden" name="sort_by" value="{{ request('sort_by') }}">
                    <input type="hidden" name="sort_dir" value="{{ request('sort_dir') }}">
                    <button type="submit" class="btn btn-danger btn-sm text-nowrap">📄 PDF</button>
                </form>
                <form id="printForm" method="GET" action="{{ route('documentos-proveedor.print') }}" style="display: inline" target="_blank">
                    <input type="hidden" name="selected" id="printSelected" value="">
                    <input type="hidden" name="search" value="{{ request('search') }}">
                    <input type="hidden" name="proveedor" value="{{ request('proveedor') }}">
                    <input type="hidden" name="documento" value="{{ request('documento') }}">
                    <input type="hidden" name="caduca" value="{{ request('caduca') }}">
                    <input type="hidden" name="fecha_desde" value="{{ request('fecha_desde') }}">
                    <input type="hidden" name="fecha_hasta" value="{{ request('fecha_hasta') }}">
                    <input type="hidden" name="sort_by" value="{{ request('sort_by') }}">
                    <input type="hidden" name="sort_dir" value="{{ request('sort_dir') }}">
                    <button type="submit" class="btn btn-secondary btn-sm text-nowrap">🖨️ Imprimir</button>
                </form>
            </div>
        </div>

        <div class="card-body">
            <!-- Filtros -->
            <form method="GET" action="{{ route('documentos-proveedor.index') }}" class="mb-3">
                <div class="row g-2">
                    <div class="col-md-3">
                        <input type="text" name="search" value="{{ request('search') }}" class="form-control"
                               placeholder="Buscar por proveedor o documento...">
                    </div>
                    <div class="col-md-3">
                        <select name="proveedor" class="form-select">
                            <option value="">Proveedor</option>
                            @foreach($proveedores as $prov)
                                <option value="{{ $prov->{'Id Proveedor'} }}" {{ request('proveedor') == $prov->{'Id Proveedor'} ? 'selected' : '' }}>
                                    {{ $prov->{'Proveedor'} }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <select name="documento" class="form-select">
                            <option value="">Documento</option>
                            @foreach($documentos as $doc)
                                <option value="{{ $doc->{'Id Documento'} }}" {{ request('documento') == $doc->{'Id Documento'} ? 'selected' : '' }}>
                                    {{ $doc->{'Documento'} }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <select name="caduca" class="form-select">
                            <option value="">Caduca</option>
                            <option value="1" {{ request('caduca') == '1' ? 'selected' : '' }}>Sí</option>
                            <option value="0" {{ request('caduca') == '0' ? 'selected' : '' }}>No</option>
                        </select>
                    </div>
                </div>
                <div class="row g-2 mt-2">
                    <div class="col-md-3">
                        <input type="date" name="fecha_desde" class="form-control" 
                               placeholder="Fecha desde" value="{{ request('fecha_desde') }}">
                    </div>
                    <div class="col-md-3">
                        <input type="date" name="fecha_hasta" class="form-control" 
                               placeholder="Fecha hasta" value="{{ request('fecha_hasta') }}">
                    </div>
                    <div class="col-md-3">
                        <select name="sort_by" class="form-select">
                            <option value="">Ordenar por</option>
                            <option value="Proveedor" {{ request('sort_by') == 'Proveedor' ? 'selected' : '' }}>
                                Proveedor
                            </option>
                            <option value="Documento" {{ request('sort_by') == 'Documento' ? 'selected' : '' }}>
                                Documento
                            </option>
                            <option value="Fecha_Caducidad" {{ request('sort_by') == 'Fecha_Caducidad' ? 'selected' : '' }}>
                                Fecha Caducidad
                            </option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <select name="sort_dir" class="form-select">
                            <option value="desc" {{ request('sort_dir', 'desc') == 'desc' ? 'selected' : '' }}>
                                Descendente
                            </option>
                            <option value="asc" {{ request('sort_dir') == 'asc' ? 'selected' : '' }}>
                                Ascendente
                            </option>
                        </select>
                    </div>
                    <div class="col-md-2 d-flex gap-2">
                        <button type="submit" class="btn btn-primary w-100">Buscar</button>
                        <a href="{{ route('documentos-proveedor.index') }}" class="btn btn-secondary w-100">Limpiar</a>
                    </div>
                </div>
            </form>

            @if($items->isEmpty())
                <div class="alert alert-info">No hay documentos registrados.</div>
            @else
                <!-- Formulario para eliminación múltiple (DELETE) -->
                <form id="deleteForm" method="POST" action="{{ route('documentos-proveedor.destroy.multiple') }}">
                    @csrf
                    @method('DELETE')
                    
                    <!-- Tabla con scroll horizontal -->
                    <div class="table-responsive" style="overflow-x: auto; -webkit-overflow-scrolling: touch;">
                        <table class="table table-bordered table-hover table-sm align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>
                                        <input type="checkbox" id="selectAll">
                                    </th>
                                    <th>
                                        <!-- Enlace de ordenación corregido -->
                                        @php
                                            $queryParams = request()->all();
                                            $queryParams['sort_by'] = 'Id';
                                            $queryParams['sort_dir'] = (request('sort_by') == 'Id' && request('sort_dir', 'desc') == 'desc') ? 'asc' : 'desc';
                                        @endphp
                                        <a href="{{ route('documentos-proveedor.index', $queryParams) }}">
                                            ID
                                            @if(request('sort_by') == 'Id')
                                                @if(request('sort_dir', 'desc') == 'desc')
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
                                        <!-- Enlace de ordenación corregido -->
                                        @php
                                            $queryParams = request()->all();
                                            $queryParams['sort_by'] = 'Proveedor';
                                            $queryParams['sort_dir'] = (request('sort_by') == 'Proveedor' && request('sort_dir', 'desc') == 'desc') ? 'asc' : 'desc';
                                        @endphp
                                        <a href="{{ route('documentos-proveedor.index', $queryParams) }}">
                                            Proveedor
                                            @if(request('sort_by') == 'Proveedor')
                                                @if(request('sort_dir', 'desc') == 'desc')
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
                                        <!-- Enlace de ordenación corregido -->
                                        @php
                                            $queryParams = request()->all();
                                            $queryParams['sort_by'] = 'Documento';
                                            $queryParams['sort_dir'] = (request('sort_by') == 'Documento' && request('sort_dir', 'desc') == 'desc') ? 'asc' : 'desc';
                                        @endphp
                                        <a href="{{ route('documentos-proveedor.index', $queryParams) }}">
                                            Documento
                                            @if(request('sort_by') == 'Documento')
                                                @if(request('sort_dir', 'desc') == 'desc')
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
                                        <!-- Enlace de ordenación corregido -->
                                        @php
                                            $queryParams = request()->all();
                                            $queryParams['sort_by'] = 'Caduca';
                                            $queryParams['sort_dir'] = (request('sort_by') == 'Caduca' && request('sort_dir', 'desc') == 'desc') ? 'asc' : 'desc';
                                        @endphp
                                        <a href="{{ route('documentos-proveedor.index', $queryParams) }}">
                                            Caduca
                                            @if(request('sort_by') == 'Caduca')
                                                @if(request('sort_dir', 'desc') == 'desc')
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
                                        <!-- Enlace de ordenación corregido -->
                                        @php
                                            $queryParams = request()->all();
                                            $queryParams['sort_by'] = 'Fecha_Caducidad';
                                            $queryParams['sort_dir'] = (request('sort_by') == 'Fecha_Caducidad' && request('sort_dir', 'desc') == 'desc') ? 'asc' : 'desc';
                                        @endphp
                                        <a href="{{ route('documentos-proveedor.index', $queryParams) }}">
                                            Fecha Caducidad
                                            @if(request('sort_by') == 'Fecha_Caducidad')
                                                @if(request('sort_dir', 'desc') == 'desc')
                                                    <i class="fas fa-sort-down"></i>
                                                @else
                                                    <i class="fas fa-sort-up"></i>
                                                @endif
                                            @else
                                                <i class="fas fa-sort"></i>
                                            @endif
                                        </a>
                                    </th>
                                    <th>Observaciones</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($items as $item)
                                    <tr>
                                        <td>
                                            <input type="checkbox" name="ids[]" 
                                                value="{{ $item->{'Id Proveedor'} }}-{{ $item->{'Id Documento'} }}" class="select-item">
                                        </td>
                                        <td>{{ $item->{'Id'} ?? $item->id }}</td>
                                        <td title="{{ $item->proveedor?->{'Proveedor'} ?? '' }}">{{ Str::limit($item->proveedor?->{'Proveedor'} ?? '---', 30) }}</td>
                                        <td title="{{ $item->documento?->{'Documento'} ?? '' }}">{{ Str::limit($item->documento?->{'Documento'} ?? '---', 32) }}</td>
                                        <td class="text-center">
                                            @if($item->Caduca)
                                                <span class="badge bg-warning">Sí</span>
                                            @else
                                                <span class="badge bg-secondary">No</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($item->Fecha_Caducidad)
                                                {{ \Carbon\Carbon::parse($item->Fecha_Caducidad)->format('d/m/Y') }}
                                                @php
                                                    $fechaCaducidad = \Carbon\Carbon::parse($item->Fecha_Caducidad);
                                                    $diasRestantes = $fechaCaducidad->diffInDays(now(), false);
                                                @endphp
                                                @if($diasRestantes > 0)
                                                    <br><small class="text-danger">Vencido hace {{ abs($diasRestantes) }} días</small>
                                                @elseif($diasRestantes >= -30 && $diasRestantes < 0)
                                                    <br><small class="text-warning">Vence en {{ abs($diasRestantes) }} días</small>
                                                @else
                                                    <br><small class="text-success">Válido</small>
                                                @endif
                                            @else
                                                -
                                            @endif
                                        </td>
                                        <td title="{{ $item->{'Observaciones'} ?? '' }}">
                                            {{ Str::limit($item->{'Observaciones'} ?? '', 30) }}
                                        </td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <a href="{{ route('documentos-proveedor.show', [$item->{'Id Proveedor'}, $item->{'Id Documento'}]) }}" class="btn btn-info btn-sm">Ver</a>
                                                <a href="{{ route('documentos-proveedor.edit', [$item->{'Id Proveedor'}, $item->{'Id Documento'}]) }}" class="btn btn-warning btn-sm">Editar</a>
                                                <form action="{{ route('documentos-proveedor.destroy', [$item->{'Id Proveedor'}, $item->{'Id Documento'}]) }}" method="POST" style="display:inline-block;">
                                                    @csrf @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('¿Está seguro de eliminar este documento?')">Eliminar</button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                            @if($items->isNotEmpty())
                            <tfoot class="table-light">
                                <tr>
                                    <td colspan="3" class="text-end"><strong>Totales:</strong></td>
                                    <td>
                                        <strong>
                                            @php
                                                $totalDocumentos = $items->count();
                                            @endphp
                                            {{ $totalDocumentos }} documentos
                                        </strong>
                                    </td>
                                    <td>
                                        <strong>
                                            @php
                                                $conCaduca = $items->where('Caduca', 1)->count();
                                                $sinCaduca = $items->where('Caduca', 0)->count();
                                            @endphp
                                            Con caducidad: {{ $conCaduca }}<br>
                                            Sin caducidad: {{ $sinCaduca }}
                                        </strong>
                                    </td>
                                    <td>
                                        <strong>
                                            @php
                                                $vencidos = $items->filter(function($item) {
                                                    if (!$item->Fecha_Caducidad) return false;
                                                    $fechaCaducidad = \Carbon\Carbon::parse($item->Fecha_Caducidad);
                                                    return $fechaCaducidad->isPast();
                                                })->count();
                                                $porVencer = $items->filter(function($item) {
                                                    if (!$item->Fecha_Caducidad) return false;
                                                    $fechaCaducidad = \Carbon\Carbon::parse($item->Fecha_Caducidad);
                                                    return $fechaCaducidad->isFuture() && $fechaCaducidad->diffInDays(now()) <= 30;
                                                })->count();
                                            @endphp
                                            Vencidos: {{ $vencidos }}<br>
                                            Por vencer: {{ $porVencer }}
                                        </strong>
                                    </td>
                                    <td colspan="2"></td>
                                </tr>
                            </tfoot>
                            @endif
                        </table>
                    </div>
                    
                    <!-- Botón para eliminar múltiple -->
                    <button type="submit" class="btn btn-danger btn-sm mt-2" onclick="return confirm('¿Eliminar los documentos seleccionados?')">
                        🗑️ Eliminar Seleccionados
                    </button>
                </form>

                <!-- Paginación corregida -->
                @if($items->hasPages())
                    @php 
                        // Preservar todos los parámetros de búsqueda en la paginación
                        $queryParams = request()->all();
                    @endphp
                    <div class="d-flex justify-content-between align-items-center mt-3">
                        <div class="text-muted">
                            Mostrando {{ $items->firstItem() }}–{{ $items->lastItem() }} de {{ $items->total() }} registros
                        </div>
                        <nav>
                            <ul class="pagination mb-0">
                                <!-- Primera página -->
                                <li class="page-item {{ $items->onFirstPage() ? 'disabled' : '' }}">
                                    @php
                                        $queryParams['page'] = 1;
                                    @endphp
                                    <a class="page-link" href="{{ route('documentos-proveedor.index', $queryParams) }}">« Primera</a>
                                </li>
                                
                                <!-- Página anterior -->
                                <li class="page-item {{ $items->onFirstPage() ? 'disabled' : '' }}">
                                    @php
                                        $queryParams['page'] = $items->currentPage() - 1;
                                    @endphp
                                    <a class="page-link" href="{{ route('documentos-proveedor.index', $queryParams) }}">‹</a>
                                </li>
                                
                                <!-- Página actual -->
                                <li class="page-item disabled">
                                    <span class="page-link">Página {{ $items->currentPage() }} de {{ $items->lastPage() }}</span>
                                </li>
                                
                                <!-- Página siguiente -->
                                <li class="page-item {{ $items->hasMorePages() ? '' : 'disabled' }}">
                                    @php
                                        $queryParams['page'] = $items->currentPage() + 1;
                                    @endphp
                                    <a class="page-link" href="{{ route('documentos-proveedor.index', $queryParams) }}">›</a>
                                </li>
                                
                                <!-- Última página -->
                                <li class="page-item {{ $items->hasMorePages() ? '' : 'disabled' }}">
                                    @php
                                        $queryParams['page'] = $items->lastPage();
                                    @endphp
                                    <a class="page-link" href="{{ route('documentos-proveedor.index', $queryParams) }}">Última »</a>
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

/* Tooltips para texto largo */
[title] {
    cursor: help;
    position: relative;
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
    
    // Auto-ajuste de campos de fecha
    const fechaDesde = document.querySelector('input[name="fecha_desde"]');
    const fechaHasta = document.querySelector('input[name="fecha_hasta"]');
    
    if (fechaDesde && fechaHasta) {
        fechaDesde.addEventListener('change', function() {
            if (this.value && fechaHasta.value && this.value > fechaHasta.value) {
                fechaHasta.value = this.value;
            }
        });
        
        fechaHasta.addEventListener('change', function() {
            if (this.value && fechaDesde.value && this.value < fechaDesde.value) {
                fechaDesde.value = this.value;
            }
        });
    }
    
    // Tooltips de Bootstrap para las observaciones truncadas
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[title]'))
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl)
    });
});
</script>
@endsection