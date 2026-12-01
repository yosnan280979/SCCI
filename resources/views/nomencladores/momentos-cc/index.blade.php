@extends('layouts.app')

@section('title', 'Momentos CC')

@section('content')
<div class="container-fluid">
    @include('partials.messages')

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h3>Listado de Momentos CC</h3>
            <div class="d-flex gap-2">
                <a href="{{ route('nomencladores.momento-cc.create') }}" class="btn btn-primary btn-sm">➕ Nuevo Momento CC</a>
                
                <!-- Formularios de exportación separados (GET) -->
                <form id="exportExcelForm" method="GET" action="{{ route('nomencladores.momento-cc.export.excel') }}" style="display: inline">
                    @csrf
                    <input type="hidden" name="selected_ids" id="exportSelectedIds" value="">
                    <input type="hidden" name="search" value="{{ request('search') }}">
                    <input type="hidden" name="sort_by" value="{{ request('sort_by') }}">
                    <input type="hidden" name="sort_dir" value="{{ request('sort_dir') }}">
                    <button type="submit" class="btn btn-success btn-sm">📊 Excel</button>
                </form>
                
                <form id="exportPdfForm" method="GET" action="{{ route('nomencladores.momento-cc.export.pdf') }}" style="display: inline">
                    @csrf
                    <input type="hidden" name="selected_ids" id="exportPdfSelectedIds" value="">
                    <input type="hidden" name="search" value="{{ request('search') }}">
                    <input type="hidden" name="sort_by" value="{{ request('sort_by') }}">
                    <input type="hidden" name="sort_dir" value="{{ request('sort_dir') }}">
                    <button type="submit" class="btn btn-danger btn-sm">📄 PDF</button>
                </form>
                
                <form id="printForm" method="GET" action="{{ route('nomencladores.momento-cc.print') }}" target="_blank" style="display: inline">
                    @csrf
                    <input type="hidden" name="selected_ids" id="printSelectedIds" value="">
                    <input type="hidden" name="search" value="{{ request('search') }}">
                    <input type="hidden" name="sort_by" value="{{ request('sort_by') }}">
                    <input type="hidden" name="sort_dir" value="{{ request('sort_dir') }}">
                    <button type="submit" class="btn btn-secondary btn-sm">🖨️ Imprimir</button>
                </form>
            </div>
        </div>

        <div class="card-body">
            <!-- Filtros -->
            <form method="GET" action="{{ route('nomencladores.momento-cc.index') }}" class="mb-3">
                <div class="row g-2">
                    <div class="col-md-4">
                        <input type="text" name="search" class="form-control" placeholder="Buscar por nombre..." 
                               value="{{ request('search') }}">
                    </div>
                    <div class="col-md-3">
                        <select name="sort_by" class="form-select">
                            <option value="">Ordenar por</option>
                            <option value="Id MomentoCC" {{ request('sort_by') == 'Id MomentoCC' ? 'selected' : '' }}>
                                ID
                            </option>
                            <option value="Momento CC" {{ request('sort_by') == 'Momento CC' ? 'selected' : '' }}>
                                Momento CC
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
                        <a href="{{ route('nomencladores.momento-cc.index') }}" class="btn btn-secondary w-100">Limpiar</a>
                    </div>
                </div>
            </form>

            @if($momentosCC->isEmpty())
                <div class="alert alert-info">No hay Momentos CC registrados.</div>
            @else
                <!-- Formulario principal para eliminación múltiple (DELETE) -->
                <form id="mass-action-form" method="POST" action="{{ route('nomencladores.momento-cc.destroy.multiple') }}">
                    @csrf @method('DELETE')
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover table-sm align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th width="50">
                                        <input type="checkbox" id="select-all-checkbox">
                                    </th>
                                    <th>
                                        <a href="{{ route('nomencladores.momento-cc.index', array_merge(request()->except(['sort_by', 'sort_dir']), ['sort_by' => 'Id MomentoCC', 'sort_dir' => request('sort_by') == 'Id MomentoCC' && request('sort_dir', 'desc') == 'desc' ? 'asc' : 'desc'])) }}">
                                            ID
                                            @if(request('sort_by') == 'Id MomentoCC')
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
                                        <a href="{{ route('nomencladores.momento-cc.index', array_merge(request()->except(['sort_by', 'sort_dir']), ['sort_by' => 'Momento CC', 'sort_dir' => request('sort_by') == 'Momento CC' && request('sort_dir', 'desc') == 'desc' ? 'asc' : 'desc'])) }}">
                                            Momento CC
                                            @if(request('sort_by') == 'Momento CC')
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
                                @foreach($momentosCC as $momentoCC)
                                    <tr>
                                        <td>
                                            <input type="checkbox" class="item-checkbox" name="selected_ids[]" value="{{ $momentoCC->{'Id MomentoCC'} }}">
                                        </td>
                                        <td>{{ $momentoCC->{'Id MomentoCC'} }}</td>
                                        <td>{{ $momentoCC->{'Momento CC'} }}</td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <a href="{{ route('nomencladores.momento-cc.show', $momentoCC->{'Id MomentoCC'}) }}" class="btn btn-info btn-sm">Ver</a>
                                                <a href="{{ route('nomencladores.momento-cc.edit', $momentoCC->{'Id MomentoCC'}) }}" class="btn btn-warning btn-sm">Editar</a>
                                                <form action="{{ route('nomencladores.momento-cc.destroy', $momentoCC->{'Id MomentoCC'}) }}" method="POST" style="display:inline-block;">
                                                    @csrf @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar este Momento CC?')">Eliminar</button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                            @if($momentosCC->isNotEmpty())
                            <tfoot class="table-light">
                                <tr>
                                    <td colspan="2" class="text-end"><strong>Total:</strong></td>
                                    <td colspan="2"><strong>{{ $momentosCC->count() }} registros</strong></td>
                                </tr>
                            </tfoot>
                            @endif
                        </table>
                    </div>
                    
                    <!-- Botón para eliminar múltiple -->
                    <button type="submit" class="btn btn-danger btn-sm mt-2" onclick="return confirm('¿Eliminar los Momentos CC seleccionados?')">
                        🗑️ Eliminar Seleccionados
                    </button>
                </form>

                <!-- Paginación con primera/última y preservando filtros -->
                @if($momentosCC->hasPages())
                    @php 
                        $queryParams = request()->except('page');
                        $queryString = http_build_query($queryParams);
                    @endphp
                    <div class="d-flex justify-content-between align-items-center mt-3">
                        <div class="text-muted">
                            Mostrando {{ $momentosCC->firstItem() ?? 0 }}–{{ $momentosCC->lastItem() ?? 0 }} de {{ $momentosCC->total() }} registros
                        </div>
                        <nav>
                            <ul class="pagination mb-0">
                                <li class="page-item {{ $momentosCC->onFirstPage() ? 'disabled' : '' }}">
                                    <a class="page-link" href="{{ $momentosCC->url(1) }}?{{ $queryString }}">« Primera</a>
                                </li>
                                <li class="page-item {{ $momentosCC->onFirstPage() ? 'disabled' : '' }}">
                                    <a class="page-link" href="{{ $momentosCC->previousPageUrl() }}?{{ $queryString }}">‹</a>
                                </li>
                                <li class="page-item disabled">
                                    <span class="page-link">Página {{ $momentosCC->currentPage() }} de {{ $momentosCC->lastPage() }}</span>
                                </li>
                                <li class="page-item {{ $momentosCC->hasMorePages() ? '' : 'disabled' }}">
                                    <a class="page-link" href="{{ $momentosCC->nextPageUrl() }}?{{ $queryString }}">›</a>
                                </li>
                                <li class="page-item {{ $momentosCC->hasMorePages() ? '' : 'disabled' }}">
                                    <a class="page-link" href="{{ $momentosCC->url($momentosCC->lastPage()) }}?{{ $queryString }}">Última »</a>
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
            document.querySelectorAll('.item-checkbox').forEach(cb => cb.checked = e.target.checked);
            updateExportSelected();
        });
    }
    
    // Actualizar exportSelected cuando cambian las selecciones
    document.querySelectorAll('.item-checkbox').forEach(cb => {
        cb.addEventListener('change', updateExportSelected);
    });
    
    function updateExportSelected() {
        const selected = [];
        document.querySelectorAll('.item-checkbox:checked').forEach(cb => {
            selected.push(cb.value);
        });
        
        const selectedString = selected.join(',');
        
        // Actualizar todos los formularios de exportación
        document.getElementById('exportSelectedIds').value = selectedString;
        document.getElementById('exportPdfSelectedIds').value = selectedString;
        document.getElementById('printSelectedIds').value = selectedString;
    }
    
    // Inicializar
    updateExportSelected();
});
</script>
@endsection