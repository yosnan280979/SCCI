@extends('layouts.app')

@section('title', 'Momentos SOE')

@section('content')
<div class="container-fluid">
    @include('partials.messages')

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h3>Listado de Momentos SOE</h3>
            <div class="d-flex gap-2">
                <a href="{{ route('nomencladores.momento-soe.create') }}" class="btn btn-primary btn-sm">➕ Nuevo Momento SOE</a>
                <!-- Formularios de exportación (GET) -->
                <form id="exportExcelForm" method="GET" action="{{ route('nomencladores.momento-soe.export.excel') }}" style="display: inline">
                    @csrf
                    <input type="hidden" name="selected_ids" id="exportExcelSelected" value="">
                    <input type="hidden" name="search" value="{{ request('search') }}">
                    <input type="hidden" name="sort_by" value="{{ request('sort_by') }}">
                    <input type="hidden" name="sort_dir" value="{{ request('sort_dir') }}">
                    <button type="submit" class="btn btn-success btn-sm">📊 Excel</button>
                </form>
                <form id="exportPdfForm" method="GET" action="{{ route('nomencladores.momento-soe.export.pdf') }}" style="display: inline">
                    @csrf
                    <input type="hidden" name="selected_ids" id="exportPdfSelected" value="">
                    <input type="hidden" name="search" value="{{ request('search') }}">
                    <input type="hidden" name="sort_by" value="{{ request('sort_by') }}">
                    <input type="hidden" name="sort_dir" value="{{ request('sort_dir') }}">
                    <button type="submit" class="btn btn-danger btn-sm">📄 PDF</button>
                </form>
                <form id="printForm" method="GET" action="{{ route('nomencladores.momento-soe.print') }}" style="display: inline" target="_blank">
                    @csrf
                    <input type="hidden" name="selected_ids" id="printSelected" value="">
                    <input type="hidden" name="search" value="{{ request('search') }}">
                    <input type="hidden" name="sort_by" value="{{ request('sort_by') }}">
                    <input type="hidden" name="sort_dir" value="{{ request('sort_dir') }}">
                    <button type="submit" class="btn btn-secondary btn-sm">🖨️ Imprimir</button>
                </form>
            </div>
        </div>

        <div class="card-body">
            <!-- Filtros -->
            <form method="GET" action="{{ route('nomencladores.momento-soe.index') }}" class="mb-3">
                <div class="row g-2">
                    <div class="col-md-4">
                        <input type="text" name="search" class="form-control" placeholder="Buscar por nombre..." 
                               value="{{ request('search') }}">
                    </div>
                    <div class="col-md-3">
                        <select name="sort_by" class="form-select">
                            <option value="">Ordenar por</option>
                            <option value="Id MomentoSOE" {{ request('sort_by') == 'Id MomentoSOE' ? 'selected' : '' }}>
                                ID
                            </option>
                            <option value="Momento SOE" {{ request('sort_by') == 'Momento SOE' ? 'selected' : '' }}>
                                Nombre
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
                        <a href="{{ route('nomencladores.momento-soe.index') }}" class="btn btn-secondary w-100">Limpiar</a>
                    </div>
                </div>
            </form>

            @if($momentosSOE->isEmpty())
                <div class="alert alert-info">No hay Momentos SOE registrados.</div>
            @else
                <!-- Formulario para eliminación múltiple (DELETE) -->
                <form id="deleteForm" method="POST" action="{{ route('nomencladores.momento-soe.destroy.multiple') }}">
                    @csrf @method('DELETE')
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover table-sm align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th width="50">
                                        <input type="checkbox" id="selectAll">
                                    </th>
                                    <th>
                                        <a href="{{ route('nomencladores.momento-soe.index', array_merge(request()->except(['sort_by', 'sort_dir']), ['sort_by' => 'Id MomentoSOE', 'sort_dir' => request('sort_by') == 'Id MomentoSOE' && request('sort_dir', 'desc') == 'desc' ? 'asc' : 'desc'])) }}">
                                            ID
                                            @if(request('sort_by') == 'Id MomentoSOE')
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
                                        <a href="{{ route('nomencladores.momento-soe.index', array_merge(request()->except(['sort_by', 'sort_dir']), ['sort_by' => 'Momento SOE', 'sort_dir' => request('sort_by') == 'Momento SOE' && request('sort_dir', 'desc') == 'desc' ? 'asc' : 'desc'])) }}">
                                            Momento SOE
                                            @if(request('sort_by') == 'Momento SOE')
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
                                @foreach($momentosSOE as $momentoSOE)
                                    <tr>
                                        <td>
                                            <input type="checkbox" class="select-item" name="selected_ids[]" value="{{ $momentoSOE->{'Id MomentoSOE'} }}">
                                        </td>
                                        <td>{{ $momentoSOE->{'Id MomentoSOE'} }}</td>
                                        <td>{{ $momentoSOE->{'Momento SOE'} }}</td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <a href="{{ route('nomencladores.momento-soe.show', $momentoSOE->{'Id MomentoSOE'}) }}" class="btn btn-info btn-sm">Ver</a>
                                                <a href="{{ route('nomencladores.momento-soe.edit', $momentoSOE->{'Id MomentoSOE'}) }}" class="btn btn-warning btn-sm">Editar</a>
                                                <form action="{{ route('nomencladores.momento-soe.destroy', $momentoSOE->{'Id MomentoSOE'}) }}" method="POST" style="display:inline-block;">
                                                    @csrf @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar este Momento SOE?')">Eliminar</button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                            @if($momentosSOE->isNotEmpty())
                            <tfoot class="table-light">
                                <tr>
                                    <td colspan="2" class="text-end"><strong>Total:</strong></td>
                                    <td colspan="2"><strong>{{ $momentosSOE->count() }} registros</strong></td>
                                </tr>
                            </tfoot>
                            @endif
                        </table>
                    </div>
                    
                    <!-- Botón para eliminar múltiple -->
                    <button type="submit" class="btn btn-danger btn-sm mt-2" onclick="return confirm('¿Eliminar los Momentos SOE seleccionados?')">
                        🗑️ Eliminar Seleccionados
                    </button>
                </form>

                <!-- Paginación -->
                @if($momentosSOE->hasPages())
                    @php 
                        $queryParams = request()->except('page');
                        $queryString = http_build_query($queryParams);
                    @endphp
                    <div class="d-flex justify-content-between align-items-center mt-3">
                        <div class="text-muted">
                            Mostrando {{ $momentosSOE->firstItem() }}–{{ $momentosSOE->lastItem() }} de {{ $momentosSOE->total() }} registros
                        </div>
                        <nav>
                            <ul class="pagination mb-0">
                                <li class="page-item {{ $momentosSOE->onFirstPage() ? 'disabled' : '' }}">
                                    <a class="page-link" href="{{ $momentosSOE->url(1) }}?{{ $queryString }}">« Primera</a>
                                </li>
                                <li class="page-item {{ $momentosSOE->onFirstPage() ? 'disabled' : '' }}">
                                    <a class="page-link" href="{{ $momentosSOE->previousPageUrl() }}?{{ $queryString }}">‹</a>
                                </li>
                                <li class="page-item disabled">
                                    <span class="page-link">Página {{ $momentosSOE->currentPage() }} de {{ $momentosSOE->lastPage() }}</span>
                                </li>
                                <li class="page-item {{ $momentosSOE->hasMorePages() ? '' : 'disabled' }}">
                                    <a class="page-link" href="{{ $momentosSOE->nextPageUrl() }}?{{ $queryString }}">›</a>
                                </li>
                                <li class="page-item {{ $momentosSOE->hasMorePages() ? '' : 'disabled' }}">
                                    <a class="page-link" href="{{ $momentosSOE->url($momentosSOE->lastPage()) }}?{{ $queryString }}">Última »</a>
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
            updateSelectedIds();
        });
    }
    
    // Actualizar cuando cambian las selecciones
    document.querySelectorAll('.select-item').forEach(cb => {
        cb.addEventListener('change', updateSelectedIds);
    });
    
    function updateSelectedIds() {
        const selected = [];
        document.querySelectorAll('.select-item:checked').forEach(cb => {
            selected.push(cb.value);
        });
        
        const selectedString = selected.join(',');
        
        // Actualizar todos los formularios de exportación
        document.getElementById('exportExcelSelected').value = selectedString;
        document.getElementById('exportPdfSelected').value = selectedString;
        document.getElementById('printSelected').value = selectedString;
    }
    
    // Inicializar
    updateSelectedIds();
});
</script>
@endsection