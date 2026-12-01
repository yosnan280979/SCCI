@extends('layouts.app')

@section('title', 'Tipos de Usuario')

@section('content')
<div class="container-fluid">
    @include('partials.messages')

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h3>Listado de Tipos de Usuario</h3>
            <div class="d-flex gap-2">
                @if(auth()->user()->userType->{'Id Tipo Usuario'} != 3)
                    <a href="{{ route('nomencladores.user-types.create') }}" class="btn btn-primary btn-sm">➕ Nuevo Tipo de Usuario</a>
                @endif
                <!-- Formulario para exportaciones (GET) -->
                <form id="exportForm" method="GET" action="{{ route('nomencladores.user-types.export.excel') }}" style="display: inline">
                    @csrf
                    <input type="hidden" name="selected" id="exportSelected" value="">
                    <input type="hidden" name="search" value="{{ request('search') }}">
                    <input type="hidden" name="order_by" value="{{ $orderBy ?? 'Id Tipo Usuario' }}">
                    <input type="hidden" name="order_direction" value="{{ $orderDirection ?? 'asc' }}">
                    <button type="submit" class="btn btn-success btn-sm">📊 Excel</button>
                </form>
                <form id="exportPdfForm" method="GET" action="{{ route('nomencladores.user-types.export.pdf') }}" style="display: inline">
                    @csrf
                    <input type="hidden" name="selected" id="exportPdfSelected" value="">
                    <input type="hidden" name="search" value="{{ request('search') }}">
                    <input type="hidden" name="order_by" value="{{ $orderBy ?? 'Id Tipo Usuario' }}">
                    <input type="hidden" name="order_direction" value="{{ $orderDirection ?? 'asc' }}">
                    <button type="submit" class="btn btn-danger btn-sm">📄 PDF</button>
                </form>
                <form id="printForm" method="GET" action="{{ route('nomencladores.user-types.print') }}" style="display: inline" target="_blank">
                    @csrf
                    <input type="hidden" name="selected" id="printSelected" value="">
                    <input type="hidden" name="search" value="{{ request('search') }}">
                    <input type="hidden" name="order_by" value="{{ $orderBy ?? 'Id Tipo Usuario' }}">
                    <input type="hidden" name="order_direction" value="{{ $orderDirection ?? 'asc' }}">
                    <button type="submit" class="btn btn-secondary btn-sm">🖨️ Imprimir</button>
                </form>
            </div>
        </div>

        <div class="card-body">
            <!-- Filtros -->
            <form method="GET" action="{{ route('nomencladores.user-types.index') }}" class="mb-3">
                <div class="row g-2">
                    <div class="col-md-6">
                        <input type="text" name="search" value="{{ request('search') }}" class="form-control"
                               placeholder="Buscar tipo de usuario...">
                    </div>
                    <div class="col-md-3">
                        <select name="order_by" class="form-select">
                            <option value="Id Tipo Usuario" {{ ($orderBy ?? 'Id Tipo Usuario') == 'Id Tipo Usuario' ? 'selected' : '' }}>Ordenar por ID</option>
                            <option value="Tipo Usuario" {{ ($orderBy ?? 'Id Tipo Usuario') == 'Tipo Usuario' ? 'selected' : '' }}>Ordenar por Nombre</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <select name="order_direction" class="form-select">
                            <option value="asc" {{ ($orderDirection ?? 'asc') == 'asc' ? 'selected' : '' }}>Ascendente</option>
                            <option value="desc" {{ ($orderDirection ?? 'asc') == 'desc' ? 'selected' : '' }}>Descendente</option>
                        </select>
                    </div>
                    <div class="col-md-2 d-flex gap-2">
                        <button type="submit" class="btn btn-primary w-100">Buscar</button>
                        <a href="{{ route('nomencladores.user-types.index') }}" class="btn btn-secondary w-100">Limpiar</a>
                    </div>
                </div>
            </form>

            @if($userTypes->isEmpty())
                <div class="alert alert-info">No hay tipos de usuario registrados.</div>
            @else
                <!-- Formulario para eliminación múltiple (DELETE) -->
                <form id="deleteForm" method="POST" action="{{ route('nomencladores.user-types.destroy.multiple') }}">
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
                                        <a href="{{ route('nomencladores.user-types.index', array_merge(request()->except(['order_by', 'order_direction']), ['order_by' => 'Id Tipo Usuario', 'order_direction' => (($orderBy ?? 'Id Tipo Usuario') == 'Id Tipo Usuario' && ($orderDirection ?? 'asc') == 'asc') ? 'desc' : 'asc'])) }}">
                                            ID
                                            @if(($orderBy ?? 'Id Tipo Usuario') == 'Id Tipo Usuario')
                                                @if(($orderDirection ?? 'asc') == 'asc')
                                                    <i class="fas fa-sort-up"></i>
                                                @else
                                                    <i class="fas fa-sort-down"></i>
                                                @endif
                                            @else
                                                <i class="fas fa-sort"></i>
                                            @endif
                                        </a>
                                    </th>
                                    <th>
                                        <a href="{{ route('nomencladores.user-types.index', array_merge(request()->except(['order_by', 'order_direction']), ['order_by' => 'Tipo Usuario', 'order_direction' => (($orderBy ?? 'Id Tipo Usuario') == 'Tipo Usuario' && ($orderDirection ?? 'asc') == 'asc') ? 'desc' : 'asc'])) }}">
                                            Tipo de Usuario
                                            @if(($orderBy ?? 'Id Tipo Usuario') == 'Tipo Usuario')
                                                @if(($orderDirection ?? 'asc') == 'asc')
                                                    <i class="fas fa-sort-up"></i>
                                                @else
                                                    <i class="fas fa-sort-down"></i>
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
                                @foreach($userTypes as $userType)
                                    <tr>
                                        <td>
                                            <input type="checkbox" name="ids[]" value="{{ $userType->{'Id Tipo Usuario'} }}" class="select-item">
                                        </td>
                                        <td>{{ $userType->{'Id Tipo Usuario'} }}</td>
                                        <td>{{ $userType->{'Tipo Usuario'} }}</td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <a href="{{ route('nomencladores.user-types.show', $userType->{'Id Tipo Usuario'}) }}" class="btn btn-info btn-sm">Ver</a>
                                                @if(auth()->user()->userType->{'Id Tipo Usuario'} != 3)
                                                    <a href="{{ route('nomencladores.user-types.edit', $userType->{'Id Tipo Usuario'}) }}" class="btn btn-warning btn-sm">Editar</a>
                                                    <form action="{{ route('nomencladores.user-types.destroy', $userType->{'Id Tipo Usuario'}) }}" method="POST" style="display:inline-block;">
                                                        @csrf @method('DELETE')
                                                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar este tipo de usuario?')">Eliminar</button>
                                                    </form>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                            @if($userTypes->isNotEmpty())
                            <tfoot class="table-light">
                                <tr>
                                    <td colspan="3" class="text-end"><strong>Total:</strong></td>
                                    <td><strong>{{ $userTypes->count() }} registros</strong></td>
                                </tr>
                            </tfoot>
                            @endif
                        </table>
                    </div>
                    
                    <!-- Botón para eliminar múltiple -->
                    @if(auth()->user()->userType->{'Id Tipo Usuario'} != 3)
                        <button type="submit" class="btn btn-danger btn-sm mt-2" onclick="return confirm('¿Eliminar los tipos de usuario seleccionados?')">
                            🗑️ Eliminar Seleccionados
                        </button>
                    @endif
                </form>

                <!-- Paginación -->
                @if($userTypes->hasPages())
                    @php 
                        $queryParams = request()->except('page');
                        $queryString = http_build_query($queryParams);
                    @endphp
                    <div class="d-flex justify-content-between align-items-center mt-3">
                        <div class="text-muted">
                            Mostrando {{ $userTypes->firstItem() }}–{{ $userTypes->lastItem() }} de {{ $userTypes->total() }} registros
                        </div>
                        <nav>
                            <ul class="pagination mb-0">
                                <li class="page-item {{ $userTypes->onFirstPage() ? 'disabled' : '' }}">
                                    <a class="page-link" href="{{ $userTypes->url(1) }}?{{ $queryString }}">« Primera</a>
                                </li>
                                <li class="page-item {{ $userTypes->onFirstPage() ? 'disabled' : '' }}">
                                    <a class="page-link" href="{{ $userTypes->previousPageUrl() }}?{{ $queryString }}">‹</a>
                                </li>
                                <li class="page-item disabled">
                                    <span class="page-link">Página {{ $userTypes->currentPage() }} de {{ $userTypes->lastPage() }}</span>
                                </li>
                                <li class="page-item {{ $userTypes->hasMorePages() ? '' : 'disabled' }}">
                                    <a class="page-link" href="{{ $userTypes->nextPageUrl() }}?{{ $queryString }}">›</a>
                                </li>
                                <li class="page-item {{ $userTypes->hasMorePages() ? '' : 'disabled' }}">
                                    <a class="page-link" href="{{ $userTypes->url($userTypes->lastPage()) }}?{{ $queryString }}">Última »</a>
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