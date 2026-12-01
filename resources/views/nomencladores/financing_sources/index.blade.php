@extends('layouts.app')

@section('title', 'Fuentes de Financiamiento')

@section('content')
<div class="container-fluid">
    @include('partials.messages')
    
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h3>Listado de Fuentes de Financiamiento</h3>
            <div class="d-flex gap-2">
                @if(auth()->user()->userType->{'Id Tipo Usuario'} != 3)
                    <a href="{{ route('nomencladores.financing-sources.create') }}" class="btn btn-primary btn-sm">➕ Nuevo</a>
                @endif
                
                <!-- Formularios de exportación separados (GET) -->
                <form id="exportExcelForm" method="GET" action="{{ route('nomencladores.financing-sources.export.excel') }}" style="display: inline">
                    <input type="hidden" name="search" value="{{ request('search') }}">
                    <input type="hidden" name="ct" value="{{ request('ct') }}">
                    <input type="hidden" name="sort_by" value="{{ request('sort_by') }}">
                    <input type="hidden" name="sort_dir" value="{{ request('sort_dir') }}">
                    <input type="hidden" name="selected_ids" id="exportSelectedIds" value="">
                    <button type="submit" class="btn btn-success btn-sm">📊 Excel</button>
                </form>
                
                <form id="exportPdfForm" method="GET" action="{{ route('nomencladores.financing-sources.export.pdf') }}" style="display: inline">
                    <input type="hidden" name="search" value="{{ request('search') }}">
                    <input type="hidden" name="ct" value="{{ request('ct') }}">
                    <input type="hidden" name="sort_by" value="{{ request('sort_by') }}">
                    <input type="hidden" name="sort_dir" value="{{ request('sort_dir') }}">
                    <input type="hidden" name="selected_ids" id="pdfSelectedIds" value="">
                    <button type="submit" class="btn btn-danger btn-sm">📄 PDF</button>
                </form>
                
                <form id="printForm" method="GET" action="{{ route('nomencladores.financing-sources.print') }}" style="display: inline" target="_blank">
                    <input type="hidden" name="search" value="{{ request('search') }}">
                    <input type="hidden" name="ct" value="{{ request('ct') }}">
                    <input type="hidden" name="sort_by" value="{{ request('sort_by') }}">
                    <input type="hidden" name="sort_dir" value="{{ request('sort_dir') }}">
                    <input type="hidden" name="selected_ids" id="printSelectedIds" value="">
                    <button type="submit" class="btn btn-secondary btn-sm">🖨️ Imprimir</button>
                </form>
            </div>
        </div>

        <div class="card-body">
            <!-- Filtros -->
            <form method="GET" action="{{ route('nomencladores.financing-sources.index') }}" class="mb-3">
                <div class="row g-2">
                    <div class="col-md-3">
                        <input type="text" name="search" class="form-control" placeholder="Buscar por ID o Fuente de Financiamiento..."
                               value="{{ request('search') }}">
                    </div>
                    <div class="col-md-2">
                        <select name="ct" class="form-select">
                            <option value="">CT</option>
                            <option value="1" {{ request('ct') == '1' ? 'selected' : '' }}>Sí</option>
                            <option value="0" {{ request('ct') == '0' ? 'selected' : '' }}>No</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <select name="sort_by" class="form-select">
                            <option value="">Ordenar por</option>
                            <option value="Id Fuentefinan" {{ request('sort_by') == 'Id Fuentefinan' ? 'selected' : '' }}>ID</option>
                            <option value="Fuente Financiamiento" {{ request('sort_by') == 'Fuente Financiamiento' ? 'selected' : '' }}>Nombre</option>
                            <option value="CT" {{ request('sort_by') == 'CT' ? 'selected' : '' }}>CT</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <select name="sort_dir" class="form-select">
                            <option value="desc" {{ request('sort_dir', 'desc') == 'desc' ? 'selected' : '' }}>Descendente</option>
                            <option value="asc" {{ request('sort_dir') == 'asc' ? 'selected' : '' }}>Ascendente</option>
                        </select>
                    </div>
                    <div class="col-md-3 d-flex gap-2">
                        <button type="submit" class="btn btn-primary w-100">Buscar</button>
                        <a href="{{ route('nomencladores.financing-sources.index') }}" class="btn btn-secondary w-100">Limpiar</a>
                    </div>
                </div>
            </form>

            @if($financingSources->isEmpty())
                <div class="alert alert-info">No hay fuentes de financiamiento registradas.</div>
            @else
                <!-- Formulario para eliminación múltiple (DELETE) -->
                <form id="deleteForm" method="POST" action="{{ route('nomencladores.financing-sources.destroy.multiple') }}">
                    @csrf
                    @method('DELETE')

                    <div class="table-responsive" style="overflow-x: auto;">
                        <table class="table table-bordered table-hover table-sm" style="font-size: 0.9rem;">
                            <thead class="table-light">
                                <tr>
                                    <th width="50">
                                        <input type="checkbox" id="select-all-checkbox">
                                    </th>
                                    <th>ID Fuente de Financiamiento</th>
                                    <th>Fuente de Financiamiento</th>
                                    <th>CT</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($financingSources as $source)
                                    <tr>
                                        <td>
                                            <input type="checkbox" name="selected_ids[]" value="{{ $source->{'Id Fuentefinan'} }}" class="select-item">
                                        </td>
                                        <td>{{ $source->{'Id Fuentefinan'} }}</td>
                                        <td>{{ $source->{'Fuente Financiamiento'} }}</td>
                                        <td>
                                            <span class="badge bg-{{ $source->CT ? 'success' : 'secondary' }}">
                                                {{ $source->CT ? 'Sí' : 'No' }}
                                            </span>
                                        </td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <a href="{{ route('nomencladores.financing-sources.show', $source->{'Id Fuentefinan'}) }}" class="btn btn-info btn-sm">Ver</a>
                                                @if(auth()->user()->userType->{'Id Tipo Usuario'} != 3)
                                                    <a href="{{ route('nomencladores.financing-sources.edit', $source->{'Id Fuentefinan'}) }}" class="btn btn-warning btn-sm">Editar</a>
                                                    <form action="{{ route('nomencladores.financing-sources.destroy', $source->{'Id Fuentefinan'}) }}" method="POST" style="display:inline-block">
                                                        @csrf @method('DELETE')
                                                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar esta fuente de financiamiento?')">Eliminar</button>
                                                    </form>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                            @if($financingSources->isNotEmpty())
                            <tfoot class="table-light">
                                <tr>
                                    <td colspan="2" class="text-end"><strong>Totales:</strong></td>
                                    <td colspan="3">
                                        <strong>
                                            {{ $financingSources->count() }} registros
                                            @php
                                                $conCT = $financingSources->where('CT', 1)->count();
                                                $sinCT = $financingSources->where('CT', 0)->count();
                                            @endphp
                                            | CT Sí: {{ $conCT }}
                                            | CT No: {{ $sinCT }}
                                        </strong>
                                    </td>
                                </tr>
                            </tfoot>
                            @endif
                        </table>
                    </div>

                    @if(auth()->user()->userType->{'Id Tipo Usuario'} != 3)
                        <button type="submit" class="btn btn-danger btn-sm mt-2" onclick="return confirm('¿Eliminar las fuentes de financiamiento seleccionadas?')">
                            🗑️ Eliminar Seleccionados
                        </button>
                    @endif
                </form>

                <!-- Paginación corregida -->
                @if($financingSources->hasPages())
                    @php 
                        // Preservar todos los parámetros de búsqueda en la paginación
                        $queryParams = request()->all();
                    @endphp
                    <div class="d-flex justify-content-between align-items-center mt-3">
                        <div class="text-muted">
                            Mostrando {{ $financingSources->firstItem() }}–{{ $financingSources->lastItem() }} de {{ $financingSources->total() }} registros
                        </div>
                        <nav>
                            <ul class="pagination mb-0">
                                <!-- Primera página -->
                                <li class="page-item {{ $financingSources->onFirstPage() ? 'disabled' : '' }}">
                                    @php
                                        $queryParams['page'] = 1;
                                    @endphp
                                    <a class="page-link" href="{{ route('nomencladores.financing-sources.index', $queryParams) }}">« Primera</a>
                                </li>
                                
                                <!-- Página anterior -->
                                <li class="page-item {{ $financingSources->onFirstPage() ? 'disabled' : '' }}">
                                    @php
                                        $queryParams['page'] = $financingSources->currentPage() - 1;
                                    @endphp
                                    <a class="page-link" href="{{ route('nomencladores.financing-sources.index', $queryParams) }}">‹</a>
                                </li>
                                
                                <!-- Página actual -->
                                <li class="page-item disabled">
                                    <span class="page-link">Página {{ $financingSources->currentPage() }} de {{ $financingSources->lastPage() }}</span>
                                </li>
                                
                                <!-- Página siguiente -->
                                <li class="page-item {{ $financingSources->hasMorePages() ? '' : 'disabled' }}">
                                    @php
                                        $queryParams['page'] = $financingSources->currentPage() + 1;
                                    @endphp
                                    <a class="page-link" href="{{ route('nomencladores.financing-sources.index', $queryParams) }}">›</a>
                                </li>
                                
                                <!-- Última página -->
                                <li class="page-item {{ $financingSources->hasMorePages() ? '' : 'disabled' }}">
                                    @php
                                        $queryParams['page'] = $financingSources->lastPage();
                                    @endphp
                                    <a class="page-link" href="{{ route('nomencladores.financing-sources.index', $queryParams) }}">Última »</a>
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