@extends('layouts.app')

@section('title', 'Usuarios')

@section('content')
<div class="container-fluid">
    @include('partials.messages')

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h3>Listado de Usuarios</h3>
            <div class="d-flex gap-2">
                <a href="{{ route('usuarios.create') }}" class="btn btn-primary btn-sm">➕ Nuevo Usuario</a>
                
                <!-- Formularios de exportación separados (GET) -->
                <form id="exportExcelForm" method="GET" action="{{ route('usuarios.export.excel') }}" style="display: inline">
                    <input type="hidden" name="search" value="{{ request('search') }}">
                    <input type="hidden" name="filter_tipo" value="{{ request('filter_tipo') }}">
                    <input type="hidden" name="filter_area" value="{{ request('filter_area') }}">
                    <input type="hidden" name="filter_especialista" value="{{ request('filter_especialista') }}">
                    <input type="hidden" name="sort_by" value="{{ request('sort_by') }}">
                    <input type="hidden" name="sort_dir" value="{{ request('sort_dir') }}">
                    <input type="hidden" name="selected_ids" id="exportSelectedIds" value="">
                    <button type="submit" class="btn btn-success btn-sm">📊 Excel</button>
                </form>
                
                <form id="exportPdfForm" method="GET" action="{{ route('usuarios.export.pdf') }}" style="display: inline">
                    <input type="hidden" name="search" value="{{ request('search') }}">
                    <input type="hidden" name="filter_tipo" value="{{ request('filter_tipo') }}">
                    <input type="hidden" name="filter_area" value="{{ request('filter_area') }}">
                    <input type="hidden" name="filter_especialista" value="{{ request('filter_especialista') }}">
                    <input type="hidden" name="sort_by" value="{{ request('sort_by') }}">
                    <input type="hidden" name="sort_dir" value="{{ request('sort_dir') }}">
                    <input type="hidden" name="selected_ids" id="pdfSelectedIds" value="">
                    <button type="submit" class="btn btn-danger btn-sm">📄 PDF</button>
                </form>
                
                <form id="printForm" method="GET" action="{{ route('usuarios.print') }}" style="display: inline" target="_blank">
                    <input type="hidden" name="search" value="{{ request('search') }}">
                    <input type="hidden" name="filter_tipo" value="{{ request('filter_tipo') }}">
                    <input type="hidden" name="filter_area" value="{{ request('filter_area') }}">
                    <input type="hidden" name="filter_especialista" value="{{ request('filter_especialista') }}">
                    <input type="hidden" name="sort_by" value="{{ request('sort_by') }}">
                    <input type="hidden" name="sort_dir" value="{{ request('sort_dir') }}">
                    <input type="hidden" name="selected_ids" id="printSelectedIds" value="">
                    <button type="submit" class="btn btn-secondary btn-sm">🖨️ Imprimir</button>
                </form>
            </div>
        </div>

        <div class="card-body">
            <!-- Filtros -->
            <form method="GET" action="{{ route('usuarios.index') }}" class="mb-3">
                <div class="row g-2">
                    <div class="col-md-3">
                        <input type="text" name="search" value="{{ request('search') }}" class="form-control"
                               placeholder="Buscar por usuario o nombre...">
                    </div>
                    <div class="col-md-3">
                        <select name="filter_tipo" class="form-select">
                            <option value="">Todos los tipos</option>
                            @foreach($userTypes as $type)
                                <option value="{{ $type->{'Id Tipo Usuario'} }}" {{ request('filter_tipo') == $type->{'Id Tipo Usuario'} ? 'selected' : '' }}>
                                    {{ $type->{'Tipo Usuario'} }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <select name="filter_area" class="form-select">
                            <option value="">Todas las áreas</option>
                            @foreach($areas as $area)
                                <option value="{{ $area->{'Id Area'} }}" {{ request('filter_area') == $area->{'Id Area'} ? 'selected' : '' }}>
                                    {{ $area->{'Area'} }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <select name="filter_especialista" class="form-select">
                            <option value="">Todos los especialistas</option>
                            @foreach($specialists as $specialist)
                                <option value="{{ $specialist->{'Id especialista'} }}" {{ request('filter_especialista') == $specialist->{'Id especialista'} ? 'selected' : '' }}>
                                    {{ $specialist->{'Especialista'} }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="row g-2 mt-2">
                    <div class="col-md-3">
                        <select name="sort_by" class="form-select">
                            <option value="">Ordenar por</option>
                            <option value="Usuario" {{ request('sort_by', 'Usuario') == 'Usuario' ? 'selected' : '' }}>Usuario</option>
                            <option value="Nombre completo" {{ request('sort_by') == 'Nombre completo' ? 'selected' : '' }}>Nombre</option>
                            <option value="Activo" {{ request('sort_by') == 'Activo' ? 'selected' : '' }}>Estado</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <select name="sort_dir" class="form-select">
                            <option value="asc" {{ request('sort_dir', 'asc') == 'asc' ? 'selected' : '' }}>Ascendente</option>
                            <option value="desc" {{ request('sort_dir') == 'desc' ? 'selected' : '' }}>Descendente</option>
                        </select>
                    </div>
                    <div class="col-md-2 d-flex gap-2">
                        <button type="submit" class="btn btn-primary w-100">Buscar</button>
                        <a href="{{ route('usuarios.index') }}" class="btn btn-secondary w-100">Limpiar</a>
                    </div>
                </div>
            </form>

            @if($users->isEmpty())
                <div class="alert alert-info">No hay usuarios registrados.</div>
            @else
                <!-- Formulario para eliminación múltiple (DELETE) -->
                <form id="deleteForm" method="POST" action="{{ route('usuarios.destroy.multiple') }}">
                    @csrf
                    @method('DELETE')
                    
                    <div class="table-responsive" style="overflow-x: auto;">
                        <table class="table table-bordered table-hover table-sm" style="font-size: 0.9rem;">
                            <thead class="table-light">
                                <tr>
                                    <th width="50">
                                        <input type="checkbox" id="select-all-checkbox">
                                    </th>
                                    <th>Usuario</th>
                                    <th>Nombre Completo</th>
                                    <th>Correo</th>
                                    <th>Tipo Usuario</th>
                                    <th>Área</th>
                                    <th>Especialista</th>
                                    <th>Estado</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($users as $user)
                                    <tr>
                                        <td>
                                            <input type="checkbox" name="selected_ids[]" value="{{ $user->Usuario }}" class="select-item">
                                        </td>
                                        <td>{{ $user->Usuario }}</td>
                                        <td>{{ $user->{'Nombre completo'} }}</td>
                                        <td>{{ $user->Correo ?? '-' }}</td>
                                        <td>
                                            @if($user->userType)
                                                <span class="badge bg-info">{{ $user->userType->{'Tipo Usuario'} }}</span>
                                            @else
                                                N/A
                                            @endif
                                        </td>
                                        <td>{{ $user->area ? $user->area->{'Area'} : 'N/A' }}</td>
                                        <td>{{ $user->specialist ? $user->specialist->{'Especialista'} : 'N/A' }}</td>
                                        <td>
                                            @if($user->Activo)
                                                <span class="badge bg-success">Activo</span>
                                            @else
                                                <span class="badge bg-danger">Inactivo</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <a href="{{ route('usuarios.show', $user->Usuario) }}" class="btn btn-info btn-sm">Ver</a>
                                                <a href="{{ route('usuarios.permissions.edit', $user) }}" class="btn btn-info btn-sm">Permisos</a>
                                                <a href="{{ route('usuarios.edit', $user->Usuario) }}" class="btn btn-warning btn-sm">Editar</a>
                                                <form action="{{ route('usuarios.destroy', $user->Usuario) }}" method="POST" style="display:inline-block;">
                                                    @csrf @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar este usuario?')">Eliminar</button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                            @if($users->isNotEmpty())
                            <tfoot class="table-light">
                                <tr>
                                    <td colspan="3" class="text-end"><strong>Totales:</strong></td>
                                    <td colspan="5">
                                        <strong>
                                            {{ $users->count() }} registros | 
                                            Activos: {{ $users->where('Activo', 1)->count() }} | 
                                            Inactivos: {{ $users->where('Activo', 0)->count() }}
                                        </strong>
                                    </td>
                                </tr>
                            </tfoot>
                            @endif
                        </table>
                    </div>
                    
                    <!-- Botón para eliminar múltiple -->
                    <button type="submit" class="btn btn-danger btn-sm mt-2" onclick="return confirm('¿Eliminar los usuarios seleccionados?')">
                        🗑️ Eliminar Seleccionados
                    </button>
                </form>

                <!-- Paginación corregida -->
                @if($users->hasPages())
                    @php 
                        // Preservar todos los parámetros de búsqueda en la paginación
                        $queryParams = request()->all();
                    @endphp
                    <div class="d-flex justify-content-between align-items-center mt-3">
                        <div class="text-muted">
                            Mostrando {{ $users->firstItem() }}–{{ $users->lastItem() }} de {{ $users->total() }} registros
                        </div>
                        <nav>
                            <ul class="pagination mb-0">
                                <!-- Primera página -->
                                <li class="page-item {{ $users->onFirstPage() ? 'disabled' : '' }}">
                                    @php
                                        $queryParams['page'] = 1;
                                    @endphp
                                    <a class="page-link" href="{{ route('usuarios.index', $queryParams) }}">« Primera</a>
                                </li>
                                
                                <!-- Página anterior -->
                                <li class="page-item {{ $users->onFirstPage() ? 'disabled' : '' }}">
                                    @php
                                        $queryParams['page'] = $users->currentPage() - 1;
                                    @endphp
                                    <a class="page-link" href="{{ route('usuarios.index', $queryParams) }}">‹</a>
                                </li>
                                
                                <!-- Página actual -->
                                <li class="page-item disabled">
                                    <span class="page-link">Página {{ $users->currentPage() }} de {{ $users->lastPage() }}</span>
                                </li>
                                
                                <!-- Página siguiente -->
                                <li class="page-item {{ $users->hasMorePages() ? '' : 'disabled' }}">
                                    @php
                                        $queryParams['page'] = $users->currentPage() + 1;
                                    @endphp
                                    <a class="page-link" href="{{ route('usuarios.index', $queryParams) }}">›</a>
                                </li>
                                
                                <!-- Última página -->
                                <li class="page-item {{ $users->hasMorePages() ? '' : 'disabled' }}">
                                    @php
                                        $queryParams['page'] = $users->lastPage();
                                    @endphp
                                    <a class="page-link" href="{{ route('usuarios.index', $queryParams) }}">Última »</a>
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