@extends('layouts.app')

@section('title', 'Solicitud-Contrato')

@section('content')
<div class="container-fluid">
    @include('partials.messages')

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h3>Listado de Relaciones Solicitud-Contrato</h3>
            <div class="d-flex gap-2">
                <a href="{{ route('sol-ctto.create') }}" class="btn btn-primary btn-sm">➕ Nuevo</a>
                
                <!-- Formularios de exportación separados (GET) -->
                <form id="exportExcelForm" method="GET" action="{{ route('sol-ctto.export.excel') }}" style="display: inline">
                    <input type="hidden" name="search" value="{{ request('search') }}">
                    <input type="hidden" name="Id_Solicitud" value="{{ request('Id_Solicitud') }}">
                    <input type="hidden" name="Id_Ctto" value="{{ request('Id_Ctto') }}">
                    <input type="hidden" name="Id_SOE" value="{{ request('Id_SOE') }}">
                    <input type="hidden" name="Id_Clasificacion" value="{{ request('Id_Clasificacion') }}">
                    <input type="hidden" name="Id_Actualizado" value="{{ request('Id_Actualizado') }}">
                    <input type="hidden" name="sort_by" value="{{ request('sort_by') }}">
                    <input type="hidden" name="sort_dir" value="{{ request('sort_dir') }}">
                    <input type="hidden" name="selected_ids" id="exportSelectedIds" value="">
                    <button type="submit" class="btn btn-success btn-sm">📊 Excel</button>
                </form>
                
                <form id="exportPdfForm" method="GET" action="{{ route('sol-ctto.export.pdf') }}" style="display: inline">
                    <input type="hidden" name="search" value="{{ request('search') }}">
                    <input type="hidden" name="Id_Solicitud" value="{{ request('Id_Solicitud') }}">
                    <input type="hidden" name="Id_Ctto" value="{{ request('Id_Ctto') }}">
                    <input type="hidden" name="Id_SOE" value="{{ request('Id_SOE') }}">
                    <input type="hidden" name="Id_Clasificacion" value="{{ request('Id_Clasificacion') }}">
                    <input type="hidden" name="Id_Actualizado" value="{{ request('Id_Actualizado') }}">
                    <input type="hidden" name="sort_by" value="{{ request('sort_by') }}">
                    <input type="hidden" name="sort_dir" value="{{ request('sort_dir') }}">
                    <input type="hidden" name="selected_ids" id="pdfSelectedIds" value="">
                    <button type="submit" class="btn btn-danger btn-sm">📄 PDF</button>
                </form>
                
                <form id="printForm" method="GET" action="{{ route('sol-ctto.print') }}" style="display: inline" target="_blank">
                    <input type="hidden" name="search" value="{{ request('search') }}">
                    <input type="hidden" name="Id_Solicitud" value="{{ request('Id_Solicitud') }}">
                    <input type="hidden" name="Id_Ctto" value="{{ request('Id_Ctto') }}">
                    <input type="hidden" name="Id_SOE" value="{{ request('Id_SOE') }}">
                    <input type="hidden" name="Id_Clasificacion" value="{{ request('Id_Clasificacion') }}">
                    <input type="hidden" name="Id_Actualizado" value="{{ request('Id_Actualizado') }}">
                    <input type="hidden" name="sort_by" value="{{ request('sort_by') }}">
                    <input type="hidden" name="sort_dir" value="{{ request('sort_dir') }}">
                    <input type="hidden" name="selected_ids" id="printSelectedIds" value="">
                    <button type="submit" class="btn btn-secondary btn-sm">🖨️ Imprimir</button>
                </form>
            </div>
        </div>

        <div class="card-body">
            <!-- Filtros -->
            <form method="GET" action="{{ route('sol-ctto.index') }}" class="mb-3">
                <div class="row g-2">
                    <div class="col-md-3">
                        <input type="text" name="search" class="form-control" placeholder="Buscar (Observaciones...)" 
                               value="{{ request('search') }}">
                    </div>
                    <div class="col-md-3">
                        <select name="Id_Solicitud" class="form-select">
                            <option value="">Solicitud</option>
                            @foreach($solicitudes as $solicitud)
                                <option value="{{ $solicitud->{'Id Solicitud'} }}" 
                                    {{ request('Id_Solicitud') == $solicitud->{'Id Solicitud'} ? 'selected' : '' }}>
                                    {{ $solicitud->{'No Solicitud'} }} (ID: {{ $solicitud->{'Id Solicitud'} }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <select name="Id_Ctto" class="form-select">
                            <option value="">Contrato</option>
                            @foreach($contratos as $contrato)
                                <option value="{{ $contrato->{'Id Ctto'} }}" 
                                    {{ request('Id_Ctto') == $contrato->{'Id Ctto'} ? 'selected' : '' }}>
                                    {{ $contrato->{'No Ctto'} }} (ID: {{ $contrato->{'Id Ctto'} }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <input type="text" name="Id_SOE" value="{{ request('Id_SOE') }}" class="form-control" placeholder="ID SOE">
                    </div>
                </div>
                <div class="row g-2 mt-2">
                    <div class="col-md-3">
                        <input type="text" name="Id_Clasificacion" value="{{ request('Id_Clasificacion') }}" class="form-control" placeholder="ID Clasificación">
                    </div>
                    <div class="col-md-3">
                        <input type="text" name="Id_Actualizado" value="{{ request('Id_Actualizado') }}" class="form-control" placeholder="ID Actualizado">
                    </div>
                    <div class="col-md-3">
                        <select name="sort_by" class="form-select">
                            <option value="">Ordenar por</option>
                            <option value="Id" {{ request('sort_by') == 'Id' ? 'selected' : '' }}>ID</option>
                            <option value="Id Solicitud" {{ request('sort_by') == 'Id Solicitud' ? 'selected' : '' }}>Solicitud</option>
                            <option value="Id Ctto" {{ request('sort_by') == 'Id Ctto' ? 'selected' : '' }}>Contrato</option>
                            <option value="Id SOE" {{ request('sort_by') == 'Id SOE' ? 'selected' : '' }}>SOE</option>
                            <option value="Id Clasificacion" {{ request('sort_by') == 'Id Clasificacion' ? 'selected' : '' }}>Clasificación</option>
                            <option value="Valor Real Sol" {{ request('sort_by') == 'Valor Real Sol' ? 'selected' : '' }}>Valor Real</option>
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
                        <a href="{{ route('sol-ctto.index') }}" class="btn btn-secondary w-100">Limpiar</a>
                    </div>
                </div>
            </form>

            @if($items->isEmpty())
                <div class="alert alert-info">No hay relaciones registradas.</div>
            @else
                <!-- Formulario para eliminación múltiple (DELETE) -->
                <form id="deleteForm" method="POST" action="{{ route('sol-ctto.destroy.multiple') }}">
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
                                    <th>Contrato</th>
                                    <th>SOE</th>
                                    <th>Observaciones</th>
                                    <th>ID Clasificación</th>
                                    <th>ID Actualizado</th>
                                    <th>Valor Real</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($items as $item)
                                    <tr>
                                        <td>
                                            <input type="checkbox" name="selected_ids[]" value="{{ $item->Id }}" class="select-item">
                                        </td>
                                        <td>{{ $item->Id }}</td>
                                        <td>
                                            @if($item->solicitud)
                                                {{ $item->solicitud->{'No Solicitud'} }}
                                                <br><small class="text-muted">ID: {{ $item->idSolicitud }}</small>
                                            @else
                                                <span class="text-muted">N/A</span>
                                                @if($item->idSolicitud)
                                                    <br><small class="text-muted">ID: {{ $item->idSolicitud }}</small>
                                                @endif
                                            @endif
                                        </td>
                                        <td>
                                            @if($item->contrato)
                                                {{ $item->contrato->{'No Ctto'} }}
                                                <br><small class="text-muted">ID: {{ $item->idCtto }}</small>
                                            @else
                                                <span class="text-muted">N/A</span>
                                                @if($item->idCtto)
                                                    <br><small class="text-muted">ID: {{ $item->idCtto }}</small>
                                                @endif
                                            @endif
                                        </td>
                                        <td>
                                            @if($item->datosSOE)
                                                {{ $item->datosSOE->{'Id SOE'} }}
                                                @if($item->datosSOE->{'No Suplemento'})
                                                    <br><small class="text-muted">Sup: {{ $item->datosSOE->{'No Suplemento'} }}</small>
                                                @endif
                                            @else
                                                {{ $item->idSOE ?: 'N/A' }}
                                            @endif
                                        </td>
                                        <td>{{ Str::limit($item->Observaciones, 50) }}</td>
                                        <td>{{ $item->idClasificacion ?: '-' }}</td>
                                        <td>{{ $item->idActualizado ?: '-' }}</td>
                                        <td>
                                            @if($item->valorRealSol)
                                                ${{ number_format($item->valorRealSol, 2) }}
                                            @else
                                                -
                                            @endif
                                        </td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <a href="{{ route('sol-ctto.show', $item->Id) }}" class="btn btn-info btn-sm">Ver</a>
                                                <a href="{{ route('sol-ctto.edit', $item->Id) }}" class="btn btn-warning btn-sm">Editar</a>
                                                <form action="{{ route('sol-ctto.destroy', $item->Id) }}" method="POST" style="display:inline-block;">
                                                    @csrf @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar este registro?')">Eliminar</button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                            @if($items->isNotEmpty())
                            <tfoot class="table-light">
                                <tr>
                                    <td colspan="6" class="text-end"><strong>Totales:</strong></td>
                                    <td colspan="2">
                                        <strong>{{ $items->count() }} registros</strong>
                                    </td>
                                    <td>
                                        <strong>
                                            @php
                                                $totalValor = $items->sum('valorRealSol');
                                            @endphp
                                            @if($totalValor)
                                                ${{ number_format($totalValor, 2) }}
                                            @else
                                                -
                                            @endif
                                        </strong>
                                    </td>
                                    <td></td>
                                </tr>
                            </tfoot>
                            @endif
                        </table>
                    </div>
                    
                    <!-- Botón para eliminar múltiple -->
                    <button type="submit" class="btn btn-danger btn-sm mt-2" onclick="return confirm('¿Eliminar los registros seleccionados?')">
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
                                    <a class="page-link" href="{{ route('sol-ctto.index', $queryParams) }}">« Primera</a>
                                </li>
                                
                                <!-- Página anterior -->
                                <li class="page-item {{ $items->onFirstPage() ? 'disabled' : '' }}">
                                    @php
                                        $queryParams['page'] = $items->currentPage() - 1;
                                    @endphp
                                    <a class="page-link" href="{{ route('sol-ctto.index', $queryParams) }}">‹</a>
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
                                    <a class="page-link" href="{{ route('sol-ctto.index', $queryParams) }}">›</a>
                                </li>
                                
                                <!-- Última página -->
                                <li class="page-item {{ $items->hasMorePages() ? '' : 'disabled' }}">
                                    @php
                                        $queryParams['page'] = $items->lastPage();
                                    @endphp
                                    <a class="page-link" href="{{ route('sol-ctto.index', $queryParams) }}">Última »</a>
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