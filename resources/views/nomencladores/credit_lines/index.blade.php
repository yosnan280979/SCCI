@extends('layouts.app')

@section('title', 'Líneas de Crédito')

@section('content')
<div class="container-fluid">
    @include('partials.messages')
    
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h3>Listado de Líneas de Crédito</h3>
            <div class="d-flex gap-2">
                <a href="{{ route('nomencladores.credit-lines.create') }}" class="btn btn-primary btn-sm">➕ Crear Línea de Crédito</a>
                <!-- Formularios de exportación CORREGIDOS: method="GET" -->
                <form id="exportForm" method="GET" action="{{ route('nomencladores.credit-lines.export.excel') }}" style="display: inline">
                    @csrf
                    <input type="hidden" name="selected" id="exportSelected" value="">
                    <input type="hidden" name="search" value="{{ request('search') }}">
                    <input type="hidden" name="sort_by" value="{{ request('sort_by') }}">
                    <input type="hidden" name="sort_dir" value="{{ request('sort_dir') }}">
                    <button type="submit" class="btn btn-success btn-sm">📊 Excel</button>
                </form>
                <form id="exportPdfForm" method="GET" action="{{ route('nomencladores.credit-lines.export.pdf') }}" style="display: inline">
                    @csrf
                    <input type="hidden" name="selected" id="exportPdfSelected" value="">
                    <input type="hidden" name="search" value="{{ request('search') }}">
                    <input type="hidden" name="sort_by" value="{{ request('sort_by') }}">
                    <input type="hidden" name="sort_dir" value="{{ request('sort_dir') }}">
                    <button type="submit" class="btn btn-danger btn-sm">📄 PDF</button>
                </form>
                <form id="printForm" method="GET" action="{{ route('nomencladores.credit-lines.print') }}" style="display: inline" target="_blank">
                    @csrf
                    <input type="hidden" name="selected" id="printSelected" value="">
                    <input type="hidden" name="search" value="{{ request('search') }}">
                    <input type="hidden" name="sort_by" value="{{ request('sort_by') }}">
                    <input type="hidden" name="sort_dir" value="{{ request('sort_dir') }}">
                    <button type="submit" class="btn btn-secondary btn-sm">🖨️ Imprimir</button>
                </form>
            </div>
        </div>

        <div class="card-body">
            <!-- Filtros -->
            <form method="GET" action="{{ route('nomencladores.credit-lines.index') }}" class="mb-3">
                <div class="row g-2">
                    <div class="col-md-4">
                        <input type="text" name="search" class="form-control" placeholder="Buscar por nombre..." 
                               value="{{ request('search') }}">
                    </div>
                    <div class="col-md-3">
                        <select name="sort_by" class="form-select">
                            <option value="">Ordenar por</option>
                            <option value="Id Lineacredito" {{ request('sort_by') == 'Id Lineacredito' ? 'selected' : '' }}>
                                ID
                            </option>
                            <option value="Linea de Crédito" {{ request('sort_by') == 'Linea de Crédito' ? 'selected' : '' }}>
                                Línea de Crédito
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
                        <a href="{{ route('nomencladores.credit-lines.index') }}" class="btn btn-secondary w-100">Limpiar</a>
                    </div>
                </div>
            </form>

            @if($creditLines->isEmpty())
                <div class="alert alert-info">No hay líneas de crédito registradas.</div>
            @else
                <!-- Formulario principal para eliminación múltiple (DELETE) -->
                <form id="deleteForm" method="POST" action="{{ route('nomencladores.credit-lines.destroy.multiple') }}">
                    @csrf
                    @method('DELETE')
                    
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover table-sm align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th width="50">
                                        <input type="checkbox" id="selectAll">
                                    </th>
                                    <th>
                                        <a href="{{ route('nomencladores.credit-lines.index', array_merge(request()->except(['sort_by', 'sort_dir']), ['sort_by' => 'Id Lineacredito', 'sort_dir' => request('sort_by') == 'Id Lineacredito' && request('sort_dir', 'desc') == 'desc' ? 'asc' : 'desc'])) }}">
                                            ID
                                            @if(request('sort_by') == 'Id Lineacredito')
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
                                        <a href="{{ route('nomencladores.credit-lines.index', array_merge(request()->except(['sort_by', 'sort_dir']), ['sort_by' => 'Linea de Crédito', 'sort_dir' => request('sort_by') == 'Linea de Crédito' && request('sort_dir', 'desc') == 'desc' ? 'asc' : 'desc'])) }}">
                                            Línea de Crédito
                                            @if(request('sort_by') == 'Linea de Crédito')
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
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($creditLines as $linea)
                                    <tr>
                                        <td>
                                            <input type="checkbox" name="ids[]" value="{{ $linea->{'Id Lineacredito'} }}" class="select-item">
                                        </td>
                                        <td>{{ $linea->{'Id Lineacredito'} }}</td>
                                        <td>{{ $linea->{'Linea de Crédito'} }}</td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <a href="{{ route('nomencladores.credit-lines.show', $linea->{'Id Lineacredito'}) }}" class="btn btn-info btn-sm">Ver</a>
                                                <a href="{{ route('nomencladores.credit-lines.edit', $linea->{'Id Lineacredito'}) }}" class="btn btn-warning btn-sm">Editar</a>
                                                <form action="{{ route('nomencladores.credit-lines.destroy', $linea->{'Id Lineacredito'}) }}" method="POST" style="display:inline-block">
                                                    @csrf @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar esta línea de crédito?')">Eliminar</button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                            @if($creditLines->isNotEmpty())
                            <tfoot class="table-light">
                                <tr>
                                    <td colspan="2" class="text-end"><strong>Totales:</strong></td>
                                    <td colspan="2"><strong>{{ $creditLines->count() }} registros</strong></td>
                                </tr>
                            </tfoot>
                            @endif
                        </table>
                    </div>
                    
                    <!-- Botón para eliminar múltiple -->
                    <button type="submit" class="btn btn-danger btn-sm mt-2" onclick="return confirm('¿Eliminar las líneas de crédito seleccionadas?')">
                        🗑️ Eliminar Seleccionados
                    </button>
                </form>

                <!-- Paginación -->
                @if($creditLines->hasPages())
                    @php 
                        $queryParams = request()->except('page');
                        $queryString = http_build_query($queryParams);
                    @endphp
                    <div class="d-flex justify-content-between align-items-center mt-3">
                        <div class="text-muted">
                            Mostrando {{ $creditLines->firstItem() }}–{{ $creditLines->lastItem() }} de {{ $creditLines->total() }} registros
                        </div>
                        <nav>
                            <ul class="pagination mb-0">
                                <li class="page-item {{ $creditLines->onFirstPage() ? 'disabled' : '' }}">
                                    <a class="page-link" href="{{ $creditLines->url(1) }}?{{ $queryString }}">« Primera</a>
                                </li>
                                <li class="page-item {{ $creditLines->onFirstPage() ? 'disabled' : '' }}">
                                    <a class="page-link" href="{{ $creditLines->previousPageUrl() }}?{{ $queryString }}">‹</a>
                                </li>
                                <li class="page-item disabled">
                                    <span class="page-link">Página {{ $creditLines->currentPage() }} de {{ $creditLines->lastPage() }}</span>
                                </li>
                                <li class="page-item {{ $creditLines->hasMorePages() ? '' : 'disabled' }}">
                                    <a class="page-link" href="{{ $creditLines->nextPageUrl() }}?{{ $queryString }}">›</a>
                                </li>
                                <li class="page-item {{ $creditLines->hasMorePages() ? '' : 'disabled' }}">
                                    <a class="page-link" href="{{ $creditLines->url($creditLines->lastPage()) }}?{{ $queryString }}">Última »</a>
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