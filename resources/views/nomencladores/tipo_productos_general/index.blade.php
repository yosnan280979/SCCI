@extends('layouts.app')

@section('title', 'Tipos de Producto General')

@section('content')
<div class="container-fluid">
    @include('partials.messages')

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h3>Listado de Tipos de Producto General</h3>
            <div class="d-flex gap-2">
                @if(auth()->user()->userType->{'Id Tipo Usuario'} != 3)
                    <a href="{{ route('nomencladores.tipo-producto-general.create') }}" class="btn btn-primary btn-sm">➕ Nuevo Tipo</a>
                @endif
                <!-- Formulario para exportaciones (GET) -->
                <form id="exportForm" method="GET" action="{{ route('nomencladores.tipo-producto-general.export.excel') }}" style="display: inline">
                    @csrf
                    <input type="hidden" name="selected" id="exportSelected" value="">
                    <input type="hidden" name="search" value="{{ request('search') }}">
                    <input type="hidden" name="order_by" value="{{ request('order_by', 'IdTipoprodg') }}">
                    <input type="hidden" name="order_direction" value="{{ request('order_direction', 'desc') }}">
                    <button type="submit" class="btn btn-success btn-sm">📊 Excel</button>
                </form>
                <form id="exportPdfForm" method="GET" action="{{ route('nomencladores.tipo-producto-general.export.pdf') }}" style="display: inline">
                    @csrf
                    <input type="hidden" name="selected" id="exportPdfSelected" value="">
                    <input type="hidden" name="search" value="{{ request('search') }}">
                    <input type="hidden" name="order_by" value="{{ request('order_by', 'IdTipoprodg') }}">
                    <input type="hidden" name="order_direction" value="{{ request('order_direction', 'desc') }}">
                    <button type="submit" class="btn btn-danger btn-sm">📄 PDF</button>
                </form>
                <form id="printForm" method="GET" action="{{ route('nomencladores.tipo-producto-general.print') }}" style="display: inline" target="_blank">
                    @csrf
                    <input type="hidden" name="selected" id="printSelected" value="">
                    <input type="hidden" name="search" value="{{ request('search') }}">
                    <input type="hidden" name="order_by" value="{{ request('order_by', 'IdTipoprodg') }}">
                    <input type="hidden" name="order_direction" value="{{ request('order_direction', 'desc') }}">
                    <button type="submit" class="btn btn-secondary btn-sm">🖨️ Imprimir</button>
                </form>
            </div>
        </div>

        <div class="card-body">
            <!-- Filtros -->
            <form method="GET" action="{{ route('nomencladores.tipo-producto-general.index') }}" class="mb-3">
                <div class="row g-2">
                    <div class="col-md-4">
                        <input type="text" name="search" value="{{ request('search') }}" class="form-control"
                               placeholder="Buscar tipo o grupo...">
                    </div>
                    <div class="col-md-3">
                        <select name="order_by" class="form-select">
                            <option value="">Ordenar por</option>
                            <option value="IdTipoprodg" {{ request('order_by', 'IdTipoprodg') == 'IdTipoprodg' ? 'selected' : '' }}>ID</option>
                            <option value="Tipo Prod general" {{ request('order_by') == 'Tipo Prod general' ? 'selected' : '' }}>Tipo Producto</option>
                            <option value="Grupo" {{ request('order_by') == 'Grupo' ? 'selected' : '' }}>Grupo</option>
                            <option value="Arancel USD" {{ request('order_by') == 'Arancel USD' ? 'selected' : '' }}>Arancel USD</option>
                            <option value="Arancel CUP" {{ request('order_by') == 'Arancel CUP' ? 'selected' : '' }}>Arancel CUP</option>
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
                        <a href="{{ route('nomencladores.tipo-producto-general.index') }}" class="btn btn-secondary w-100">Limpiar</a>
                    </div>
                </div>
            </form>

            @if($tipoProductosGenerales->isEmpty())
                <div class="alert alert-info">No hay tipos de producto general registrados.</div>
            @else
                <!-- Formulario para eliminación múltiple (DELETE) -->
                <form id="deleteForm" method="POST" action="{{ route('nomencladores.tipo-producto-general.destroy.multiple') }}">
                    @csrf
                    @method('DELETE')
                    
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover table-sm align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th width="50">
                                        @if(auth()->user()->userType->{'Id Tipo Usuario'} == 1)
                                            <input type="checkbox" id="selectAll">
                                        @endif
                                    </th>
                                    <th>
                                        @php
                                            $currentOrderBy = request('order_by', 'IdTipoprodg');
                                            $currentOrderDirection = request('order_direction', 'desc');
                                            $newOrderDirection = ($currentOrderBy == 'IdTipoprodg' && $currentOrderDirection == 'desc') ? 'asc' : 'desc';
                                        @endphp
                                        <a href="{{ route('nomencladores.tipo-producto-general.index', array_merge(request()->except(['order_by', 'order_direction']), ['order_by' => 'IdTipoprodg', 'order_direction' => $newOrderDirection])) }}">
                                            ID
                                            @if($currentOrderBy == 'IdTipoprodg')
                                                @if($currentOrderDirection == 'desc')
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
                                        @php
                                            $newOrderDirection = ($currentOrderBy == 'Tipo Prod general' && $currentOrderDirection == 'desc') ? 'asc' : 'desc';
                                        @endphp
                                        <a href="{{ route('nomencladores.tipo-producto-general.index', array_merge(request()->except(['order_by', 'order_direction']), ['order_by' => 'Tipo Prod general', 'order_direction' => $newOrderDirection])) }}">
                                            Tipo Producto General
                                            @if($currentOrderBy == 'Tipo Prod general')
                                                @if($currentOrderDirection == 'desc')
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
                                        @php
                                            $newOrderDirection = ($currentOrderBy == 'Grupo' && $currentOrderDirection == 'desc') ? 'asc' : 'desc';
                                        @endphp
                                        <a href="{{ route('nomencladores.tipo-producto-general.index', array_merge(request()->except(['order_by', 'order_direction']), ['order_by' => 'Grupo', 'order_direction' => $newOrderDirection])) }}">
                                            Grupo
                                            @if($currentOrderBy == 'Grupo')
                                                @if($currentOrderDirection == 'desc')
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
                                        @php
                                            $newOrderDirection = ($currentOrderBy == 'Arancel USD' && $currentOrderDirection == 'desc') ? 'asc' : 'desc';
                                        @endphp
                                        <a href="{{ route('nomencladores.tipo-producto-general.index', array_merge(request()->except(['order_by', 'order_direction']), ['order_by' => 'Arancel USD', 'order_direction' => $newOrderDirection])) }}">
                                            Arancel USD
                                            @if($currentOrderBy == 'Arancel USD')
                                                @if($currentOrderDirection == 'desc')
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
                                        @php
                                            $newOrderDirection = ($currentOrderBy == 'Arancel CUP' && $currentOrderDirection == 'desc') ? 'asc' : 'desc';
                                        @endphp
                                        <a href="{{ route('nomencladores.tipo-producto-general.index', array_merge(request()->except(['order_by', 'order_direction']), ['order_by' => 'Arancel CUP', 'order_direction' => $newOrderDirection])) }}">
                                            Arancel CUP
                                            @if($currentOrderBy == 'Arancel CUP')
                                                @if($currentOrderDirection == 'desc')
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
                                @foreach($tipoProductosGenerales as $tipoProducto)
                                    <tr>
                                        <td>
                                            @if(auth()->user()->userType->{'Id Tipo Usuario'} == 1)
                                                <input type="checkbox" name="ids[]" value="{{ $tipoProducto->IdTipoprodg }}" class="select-item">
                                            @endif
                                        </td>
                                        <td>{{ $tipoProducto->IdTipoprodg }}</td>
                                        <td>{{ $tipoProducto->{'Tipo Prod general'} }}</td>
                                        <td>{{ $tipoProducto->Grupo }}</td>
                                        <td>{{ number_format($tipoProducto->{'Arancel USD'} ?? 0, 2) }}</td>
                                        <td>{{ number_format($tipoProducto->{'Arancel CUP'} ?? 0, 2) }}</td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <a href="{{ route('nomencladores.tipo-producto-general.show', $tipoProducto->IdTipoprodg) }}" class="btn btn-info btn-sm">Ver</a>
                                                @if(auth()->user()->userType->{'Id Tipo Usuario'} != 3)
                                                    <a href="{{ route('nomencladores.tipo-producto-general.edit', $tipoProducto->IdTipoprodg) }}" class="btn btn-warning btn-sm">Editar</a>
                                                    @if(auth()->user()->userType->{'Id Tipo Usuario'} == 1)
                                                        <form action="{{ route('nomencladores.tipo-producto-general.destroy', $tipoProducto->IdTipoprodg) }}" method="POST" style="display:inline-block;">
                                                            @csrf @method('DELETE')
                                                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar este tipo de producto?')">Eliminar</button>
                                                        </form>
                                                    @endif
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                            @if($tipoProductosGenerales->isNotEmpty())
                            <tfoot class="table-light">
                                <tr>
                                    <td colspan="3" class="text-end"><strong>Totales:</strong></td>
                                    <td><strong>{{ $tipoProductosGenerales->count() }} registros</strong></td>
                                    <td>
                                        <strong>
                                            @php
                                                $totalCuc = $tipoProductosGenerales->sum('Arancel USD');
                                            @endphp
                                            {{ number_format($totalCuc, 2) }}
                                        </strong>
                                    </td>
                                    <td>
                                        <strong>
                                            @php
                                                $totalCup = $tipoProductosGenerales->sum('Arancel CUP');
                                            @endphp
                                            {{ number_format($totalCup, 2) }}
                                        </strong>
                                    </td>
                                    <td></td>
                                </tr>
                            </tfoot>
                            @endif
                        </table>
                    </div>
                    
                    <!-- Botón para eliminar múltiple -->
                    @if(auth()->user()->userType->{'Id Tipo Usuario'} == 1)
                        <button type="submit" class="btn btn-danger btn-sm mt-2" onclick="return confirm('¿Eliminar los tipos de producto seleccionados?')">
                            🗑️ Eliminar Seleccionados
                        </button>
                    @endif
                </form>

                <!-- Paginación -->
                @if($tipoProductosGenerales->hasPages())
                    @php 
                        $queryParams = request()->except('page');
                        $queryString = http_build_query($queryParams);
                    @endphp
                    <div class="d-flex justify-content-between align-items-center mt-3">
                        <div class="text-muted">
                            Mostrando {{ $tipoProductosGenerales->firstItem() }}–{{ $tipoProductosGenerales->lastItem() }} de {{ $tipoProductosGenerales->total() }} registros
                        </div>
                        <nav>
                            <ul class="pagination mb-0">
                                <li class="page-item {{ $tipoProductosGenerales->onFirstPage() ? 'disabled' : '' }}">
                                    <a class="page-link" href="{{ $tipoProductosGenerales->url(1) }}?{{ $queryString }}">« Primera</a>
                                </li>
                                <li class="page-item {{ $tipoProductosGenerales->onFirstPage() ? 'disabled' : '' }}">
                                    <a class="page-link" href="{{ $tipoProductosGenerales->previousPageUrl() }}?{{ $queryString }}">‹</a>
                                </li>
                                <li class="page-item disabled">
                                    <span class="page-link">Página {{ $tipoProductosGenerales->currentPage() }} de {{ $tipoProductosGenerales->lastPage() }}</span>
                                </li>
                                <li class="page-item {{ $tipoProductosGenerales->hasMorePages() ? '' : 'disabled' }}">
                                    <a class="page-link" href="{{ $tipoProductosGenerales->nextPageUrl() }}?{{ $queryString }}">›</a>
                                </li>
                                <li class="page-item {{ $tipoProductosGenerales->hasMorePages() ? '' : 'disabled' }}">
                                    <a class="page-link" href="{{ $tipoProductosGenerales->url($tipoProductosGenerales->lastPage()) }}?{{ $queryString }}">Última »</a>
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