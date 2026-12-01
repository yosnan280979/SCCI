@extends('layouts.app')

@section('title', 'Clientes')

@section('content')
<div class="container-fluid">
    @include('partials.messages')

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h3>Listado de Clientes</h3>
            <div class="d-flex gap-2">
                @if(auth()->user()->userType->{'Id Tipo Usuario'} != 3)
                    <a href="{{ route('nomencladores.clientes.create') }}" class="btn btn-primary btn-sm">➕ Nuevo Cliente</a>
                @endif
                <!-- Formularios de exportación separados (GET) -->
                <form id="exportExcelForm" method="GET" action="{{ route('nomencladores.clientes.export.excel') }}" style="display: inline">
                    <input type="hidden" name="search" value="{{ request('search') }}">
                    <input type="hidden" name="bases_presentadas" value="{{ request('bases_presentadas') }}">
                    <input type="hidden" name="osde_id" value="{{ request('osde_id') }}">
                    <input type="hidden" name="fecha_desde" value="{{ request('fecha_desde') }}">
                    <input type="hidden" name="fecha_hasta" value="{{ request('fecha_hasta') }}">
                    <input type="hidden" name="sort_by" value="{{ request('sort_by') }}">
                    <input type="hidden" name="sort_dir" value="{{ request('sort_dir') }}">
                    <input type="hidden" name="selected_ids" id="exportSelectedIds" value="">
                    <button type="submit" class="btn btn-success btn-sm">📊 Excel</button>
                </form>
                <form id="exportPdfForm" method="GET" action="{{ route('nomencladores.clientes.export.pdf') }}" style="display: inline">
                    <input type="hidden" name="search" value="{{ request('search') }}">
                    <input type="hidden" name="bases_presentadas" value="{{ request('bases_presentadas') }}">
                    <input type="hidden" name="osde_id" value="{{ request('osde_id') }}">
                    <input type="hidden" name="fecha_desde" value="{{ request('fecha_desde') }}">
                    <input type="hidden" name="fecha_hasta" value="{{ request('fecha_hasta') }}">
                    <input type="hidden" name="sort_by" value="{{ request('sort_by') }}">
                    <input type="hidden" name="sort_dir" value="{{ request('sort_dir') }}">
                    <input type="hidden" name="selected_ids" id="pdfSelectedIds" value="">
                    <button type="submit" class="btn btn-danger btn-sm">📄 PDF</button>
                </form>
                <form id="printForm" method="GET" action="{{ route('nomencladores.clientes.print') }}" style="display: inline" target="_blank">
                    <input type="hidden" name="search" value="{{ request('search') }}">
                    <input type="hidden" name="bases_presentadas" value="{{ request('bases_presentadas') }}">
                    <input type="hidden" name="osde_id" value="{{ request('osde_id') }}">
                    <input type="hidden" name="fecha_desde" value="{{ request('fecha_desde') }}">
                    <input type="hidden" name="fecha_hasta" value="{{ request('fecha_hasta') }}">
                    <input type="hidden" name="sort_by" value="{{ request('sort_by') }}">
                    <input type="hidden" name="sort_dir" value="{{ request('sort_dir') }}">
                    <input type="hidden" name="selected_ids" id="printSelectedIds" value="">
                    <button type="submit" class="btn btn-secondary btn-sm">🖨️ Imprimir</button>
                </form>
            </div>
        </div>

        <div class="card-body">
            <!-- Filtros -->
            <form method="GET" action="{{ route('nomencladores.clientes.index') }}" class="mb-3">
                <div class="row g-2">
                    <div class="col-md-4">
                        <input type="text" name="search" value="{{ request('search') }}" class="form-control"
                               placeholder="Buscar por nombre del cliente...">
                    </div>
                    <div class="col-md-3">
                        <select name="bases_presentadas" class="form-select">
                            <option value="">Bases Presentadas</option>
                            <option value="1" {{ request('bases_presentadas') == '1' ? 'selected' : '' }}>Sí</option>
                            <option value="0" {{ request('bases_presentadas') == '0' ? 'selected' : '' }}>No</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <select name="osde_id" class="form-select">
                            <option value="">OSDE</option>
                            @foreach($osdes as $osde)
                                <option value="{{ $osde->{'Id Osde'} }}" {{ request('osde_id') == $osde->{'Id Osde'} ? 'selected' : '' }}>
                                    {{ $osde->OSDE }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary w-100">Buscar</button>
                    </div>
                    <div class="col-md-2">
                        <a href="{{ route('nomencladores.clientes.index') }}" class="btn btn-secondary w-100">Limpiar</a>
                    </div>
                </div>
                <div class="row g-2 mt-2">
                    <div class="col-md-3">
                        <input type="date" name="fecha_desde" value="{{ request('fecha_desde') }}" class="form-control"
                               placeholder="Fecha desde">
                    </div>
                    <div class="col-md-3">
                        <input type="date" name="fecha_hasta" value="{{ request('fecha_hasta') }}" class="form-control"
                               placeholder="Fecha hasta">
                    </div>
                    <div class="col-md-3">
                        <select name="sort_by" class="form-select">
                            <option value="">Ordenar por</option>
                            <option value="Id Cliente" {{ request('sort_by') == 'Id Cliente' ? 'selected' : '' }}>ID</option>
                            <option value="Cliente" {{ request('sort_by') == 'Cliente' ? 'selected' : '' }}>Nombre</option>
                            <option value="Bases Presentadas" {{ request('sort_by') == 'Bases Presentadas' ? 'selected' : '' }}>Bases Presentadas</option>
                            <option value="Fecha Bases" {{ request('sort_by') == 'Fecha Bases' ? 'selected' : '' }}>Fecha Bases</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <select name="sort_dir" class="form-select">
                            <option value="asc" {{ request('sort_dir', 'asc') == 'asc' ? 'selected' : '' }}>Ascendente</option>
                            <option value="desc" {{ request('sort_dir') == 'desc' ? 'selected' : '' }}>Descendente</option>
                        </select>
                    </div>
                </div>
            </form>

            @if($clientes->isEmpty())
                <div class="alert alert-info">No hay clientes registrados</div>
            @else
                <!-- Formulario para eliminación múltiple (DELETE) -->
                <form id="deleteForm" method="POST" action="{{ route('nomencladores.clientes.destroy.multiple') }}">
                    @csrf
                    @method('DELETE')
                    
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover table-sm" style="font-size: 0.9rem;">
                            <thead class="table-light">
                                <tr>
                                    <th width="50">
                                        <input type="checkbox" id="select-all-checkbox">
                                    </th>
                                    <th>ID</th>
                                    <th>Cliente</th>
                                    <th>OSDE</th>
                                    <th>Bases Presentadas</th>
                                    <th>Fecha Bases</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($clientes as $cliente)
                                    <tr>
                                        <td>
                                            <input type="checkbox" name="selected_ids[]" value="{{ $cliente->{'Id Cliente'} }}" class="select-item">
                                        </td>
                                        <td>{{ $cliente->{'Id Cliente'} }}</td>
                                        <td>{{ $cliente->Cliente }}</td>
                                        <td>{{ $cliente->osde->OSDE ?? 'N/A' }}</td>
                                        <td>
                                            <span class="badge bg-{{ $cliente->{'Bases Presentadas'} ? 'success' : 'secondary' }}">
                                                {{ $cliente->{'Bases Presentadas'} ? 'Sí' : 'No' }}
                                            </span>
                                        </td>
                                        <td>{{ $cliente->{'Fecha Bases'} ? \Carbon\Carbon::parse($cliente->{'Fecha Bases'})->format('d/m/Y') : 'N/A' }}</td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <a href="{{ route('nomencladores.clientes.show', $cliente->{'Id Cliente'}) }}" class="btn btn-info btn-sm">Ver</a>
                                                @if(auth()->user()->userType->{'Id Tipo Usuario'} != 3)
                                                    <a href="{{ route('nomencladores.clientes.edit', $cliente->{'Id Cliente'}) }}" class="btn btn-warning btn-sm">Editar</a>
                                                    <form action="{{ route('nomencladores.clientes.destroy', $cliente->{'Id Cliente'}) }}" method="POST" style="display:inline-block;">
                                                        @csrf @method('DELETE')
                                                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar este cliente?')">Eliminar</button>
                                                    </form>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                            @if($clientes->isNotEmpty())
                            <tfoot class="table-light">
                                <tr>
                                    <td colspan="3" class="text-end"><strong>Total:</strong></td>
                                    <td colspan="4">
                                        <strong>
                                            @php
                                                $conBases = $clientes->where('Bases Presentadas', 1)->count();
                                                $sinBases = $clientes->where('Bases Presentadas', 0)->count();
                                            @endphp
                                            {{ $clientes->total() }} registros |
                                            Con bases: {{ $conBases }} |
                                            Sin bases: {{ $sinBases }}
                                        </strong>
                                    </td>
                                </tr>
                            </tfoot>
                            @endif
                        </table>
                    </div>
                    
                    <!-- Botón para eliminar múltiple -->
                    @if(auth()->user()->userType->{'Id Tipo Usuario'} != 3)
                        <button type="submit" class="btn btn-danger btn-sm mt-2" onclick="return confirm('¿Eliminar los clientes seleccionados?')">
                            🗑️ Eliminar Seleccionados
                        </button>
                    @endif
                </form>

                <!-- Paginación corregida -->
                @if($clientes->hasPages())
                    @php 
                        // Preservar todos los parámetros de búsqueda en la paginación
                        $queryParams = request()->all();
                    @endphp
                    <div class="d-flex justify-content-between align-items-center mt-3">
                        <div class="text-muted">
                            Mostrando {{ $clientes->firstItem() }}–{{ $clientes->lastItem() }} de {{ $clientes->total() }} registros
                        </div>
                        <nav>
                            <ul class="pagination mb-0">
                                <!-- Primera página -->
                                <li class="page-item {{ $clientes->onFirstPage() ? 'disabled' : '' }}">
                                    @php
                                        $queryParams['page'] = 1;
                                    @endphp
                                    <a class="page-link" href="{{ route('nomencladores.clientes.index', $queryParams) }}">« Primera</a>
                                </li>
                                
                                <!-- Página anterior -->
                                <li class="page-item {{ $clientes->onFirstPage() ? 'disabled' : '' }}">
                                    @php
                                        $queryParams['page'] = $clientes->currentPage() - 1;
                                    @endphp
                                    <a class="page-link" href="{{ route('nomencladores.clientes.index', $queryParams) }}">‹</a>
                                </li>
                                
                                <!-- Página actual -->
                                <li class="page-item disabled">
                                    <span class="page-link">Página {{ $clientes->currentPage() }} de {{ $clientes->lastPage() }}</span>
                                </li>
                                
                                <!-- Página siguiente -->
                                <li class="page-item {{ $clientes->hasMorePages() ? '' : 'disabled' }}">
                                    @php
                                        $queryParams['page'] = $clientes->currentPage() + 1;
                                    @endphp
                                    <a class="page-link" href="{{ route('nomencladores.clientes.index', $queryParams) }}">›</a>
                                </li>
                                
                                <!-- Última página -->
                                <li class="page-item {{ $clientes->hasMorePages() ? '' : 'disabled' }}">
                                    @php
                                        $queryParams['page'] = $clientes->lastPage();
                                    @endphp
                                    <a class="page-link" href="{{ route('nomencladores.clientes.index', $queryParams) }}">Última »</a>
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