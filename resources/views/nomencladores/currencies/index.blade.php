@extends('layouts.app')

@section('title', 'Monedas')

@section('content')
<div class="container-fluid">
    @include('partials.messages')

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h3>Listado de Monedas</h3>
            <div class="d-flex gap-2">
                @if(auth()->user()->userType->{'Id Tipo Usuario'} != 3)
                    <a href="{{ route('nomencladores.currencies.create') }}" class="btn btn-primary btn-sm">➕ Nueva Moneda</a>
                @endif
                <!-- Formulario para exportaciones (GET) -->
                <form id="exportForm" method="GET" action="{{ route('nomencladores.currencies.export.excel') }}" style="display: inline">
                    @csrf
                    <input type="hidden" name="selected" id="exportSelected" value="">
                    <input type="hidden" name="search" value="{{ request('search') }}">
                    <input type="hidden" name="order_by" value="{{ request('order_by') }}">
                    <input type="hidden" name="order_direction" value="{{ request('order_direction') }}">
                    <button type="submit" class="btn btn-success btn-sm">📊 Excel</button>
                </form>
                <form id="exportPdfForm" method="GET" action="{{ route('nomencladores.currencies.export.pdf') }}" style="display: inline">
                    @csrf
                    <input type="hidden" name="selected" id="exportPdfSelected" value="">
                    <input type="hidden" name="search" value="{{ request('search') }}">
                    <input type="hidden" name="order_by" value="{{ request('order_by') }}">
                    <input type="hidden" name="order_direction" value="{{ request('order_direction') }}">
                    <button type="submit" class="btn btn-danger btn-sm">📄 PDF</button>
                </form>
                <form id="printForm" method="GET" action="{{ route('nomencladores.currencies.print') }}" style="display: inline" target="_blank">
                    @csrf
                    <input type="hidden" name="selected" id="printSelected" value="">
                    <input type="hidden" name="search" value="{{ request('search') }}">
                    <input type="hidden" name="order_by" value="{{ request('order_by') }}">
                    <input type="hidden" name="order_direction" value="{{ request('order_direction') }}">
                    <button type="submit" class="btn btn-secondary btn-sm">🖨️ Imprimir</button>
                </form>
            </div>
        </div>

        <div class="card-body">
            <!-- Filtros -->
            <form method="GET" action="{{ route('nomencladores.currencies.index') }}" class="mb-3">
                <div class="row g-2">
                    <div class="col-md-4">
                        <input type="text" name="search" value="{{ request('search') }}" class="form-control"
                               placeholder="Buscar moneda...">
                    </div>
                    <div class="col-md-3">
                        <select name="order_by" class="form-select">
                            <option value="">Ordenar por</option>
                            <option value="Id Moneda" {{ request('order_by') == 'Id Moneda' ? 'selected' : '' }}>ID Moneda</option>
                            <option value="Moneda" {{ request('order_by') == 'Moneda' ? 'selected' : '' }}>Nombre</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <select name="order_direction" class="form-select">
                            <option value="desc" {{ request('order_direction', 'desc') == 'desc' ? 'selected' : '' }}>Descendente</option>
                            <option value="asc" {{ request('order_direction') == 'asc' ? 'selected' : '' }}>Ascendente</option>
                        </select>
                    </div>
                    <div class="col-md-2 d-flex gap-2">
                        <button type="submit" class="btn btn-primary w-100">Buscar</button>
                        <a href="{{ route('nomencladores.currencies.index') }}" class="btn btn-secondary w-100">Limpiar</a>
                    </div>
                </div>
            </form>

            @if($currencies->isEmpty())
                <div class="alert alert-info">No hay monedas registradas.</div>
            @else
                <!-- Formulario para eliminación múltiple (DELETE) -->
                <form id="deleteForm" method="POST" action="{{ route('nomencladores.currencies.destroy.multiple') }}">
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
                                        <a href="{{ route('nomencladores.currencies.index', array_merge(request()->except(['order_by', 'order_direction']), ['order_by' => 'Id Moneda', 'order_direction' => request('order_by') == 'Id Moneda' && request('order_direction', 'desc') == 'desc' ? 'asc' : 'desc'])) }}">
                                            ID
                                            @if(request('order_by') == 'Id Moneda')
                                                @if(request('order_direction', 'desc') == 'desc')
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
                                        <a href="{{ route('nomencladores.currencies.index', array_merge(request()->except(['order_by', 'order_direction']), ['order_by' => 'Moneda', 'order_direction' => request('order_by') == 'Moneda' && request('order_direction', 'desc') == 'desc' ? 'asc' : 'desc'])) }}">
                                            Moneda
                                            @if(request('order_by') == 'Moneda')
                                                @if(request('order_direction', 'desc') == 'desc')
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
                                @foreach($currencies as $currency)
                                    <tr>
                                        <td>
                                            <input type="checkbox" name="ids[]" value="{{ $currency->{'Id Moneda'} }}" class="select-item">
                                        </td>
                                        <td>{{ $currency->{'Id Moneda'} }}</td>
                                        <td>{{ $currency->Moneda }}</td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <a href="{{ route('nomencladores.currencies.show', $currency->{'Id Moneda'}) }}" class="btn btn-info btn-sm">Ver</a>
                                                @if(auth()->user()->userType->{'Id Tipo Usuario'} != 3)
                                                    <a href="{{ route('nomencladores.currencies.edit', $currency->{'Id Moneda'}) }}" class="btn btn-warning btn-sm">Editar</a>
                                                    <form action="{{ route('nomencladores.currencies.destroy', $currency->{'Id Moneda'}) }}" method="POST" style="display:inline-block;">
                                                        @csrf @method('DELETE')
                                                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar esta moneda?')">Eliminar</button>
                                                    </form>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                            @if($currencies->isNotEmpty())
                            <tfoot class="table-light">
                                <tr>
                                    <td colspan="2" class="text-end"><strong>Total:</strong></td>
                                    <td><strong>{{ $currencies->count() }} registros</strong></td>
                                    <td></td>
                                </tr>
                            </tfoot>
                            @endif
                        </table>
                    </div>
                    
                    <!-- Botón para eliminar múltiple -->
                    @if(auth()->user()->userType->{'Id Tipo Usuario'} != 3)
                        <button type="submit" class="btn btn-danger btn-sm mt-2" onclick="return confirm('¿Eliminar las monedas seleccionadas?')">
                            🗑️ Eliminar Seleccionados
                        </button>
                    @endif
                </form>

                <!-- Paginación -->
                @if($currencies->hasPages())
                    @php 
                        $queryParams = request()->except('page');
                        $queryString = http_build_query($queryParams);
                    @endphp
                    <div class="d-flex justify-content-between align-items-center mt-3">
                        <div class="text-muted">
                            Mostrando {{ $currencies->firstItem() }}–{{ $currencies->lastItem() }} de {{ $currencies->total() }} registros
                        </div>
                        <nav>
                            <ul class="pagination mb-0">
                                <li class="page-item {{ $currencies->onFirstPage() ? 'disabled' : '' }}">
                                    <a class="page-link" href="{{ $currencies->url(1) }}?{{ $queryString }}">« Primera</a>
                                </li>
                                <li class="page-item {{ $currencies->onFirstPage() ? 'disabled' : '' }}">
                                    <a class="page-link" href="{{ $currencies->previousPageUrl() }}?{{ $queryString }}">‹</a>
                                </li>
                                <li class="page-item disabled">
                                    <span class="page-link">Página {{ $currencies->currentPage() }} de {{ $currencies->lastPage() }}</span>
                                </li>
                                <li class="page-item {{ $currencies->hasMorePages() ? '' : 'disabled' }}">
                                    <a class="page-link" href="{{ $currencies->nextPageUrl() }}?{{ $queryString }}">›</a>
                                </li>
                                <li class="page-item {{ $currencies->hasMorePages() ? '' : 'disabled' }}">
                                    <a class="page-link" href="{{ $currencies->url($currencies->lastPage()) }}?{{ $queryString }}">Última »</a>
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