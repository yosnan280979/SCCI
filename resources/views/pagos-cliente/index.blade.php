@extends('layouts.app')

@section('title', 'Pagos por el Cliente')

@section('content')
<div class="container-fluid">
    @include('partials.messages')

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h3>Listado de Pagos por el Cliente</h3>
            <div class="d-flex gap-2">
                <a href="{{ route('pagos.create') }}" class="btn btn-primary btn-sm">➕ Nuevo</a>
                <!-- Formulario para exportaciones (GET) -->
                <form id="exportForm" method="GET" action="{{ route('pagos.export.excel') }}" style="display: inline">
                    @csrf
                    <input type="hidden" name="selected" id="exportSelected" value="">
                    <input type="hidden" name="contrato" value="{{ request('contrato') }}">
                    <input type="hidden" name="elemento_pago" value="{{ request('elemento_pago') }}">
                    <input type="hidden" name="valor_mn" value="{{ request('valor_mn') }}">
                    <input type="hidden" name="valor_cuc" value="{{ request('valor_cuc') }}">
                    <input type="hidden" name="observaciones" value="{{ request('observaciones') }}">
                    <input type="hidden" name="search" value="{{ request('search') }}">
                    <button type="submit" class="btn btn-success btn-sm">📊 Excel</button>
                </form>
                <form id="exportPdfForm" method="GET" action="{{ route('pagos.export.pdf') }}" style="display: inline">
                    @csrf
                    <input type="hidden" name="selected" id="exportPdfSelected" value="">
                    <input type="hidden" name="contrato" value="{{ request('contrato') }}">
                    <input type="hidden" name="elemento_pago" value="{{ request('elemento_pago') }}">
                    <input type="hidden" name="valor_mn" value="{{ request('valor_mn') }}">
                    <input type="hidden" name="valor_cuc" value="{{ request('valor_cuc') }}">
                    <input type="hidden" name="observaciones" value="{{ request('observaciones') }}">
                    <input type="hidden" name="search" value="{{ request('search') }}">
                    <button type="submit" class="btn btn-danger btn-sm">📄 PDF</button>
                </form>
                <form id="printForm" method="GET" action="{{ route('pagos.print') }}" style="display: inline" target="_blank">
                    @csrf
                    <input type="hidden" name="selected" id="printSelected" value="">
                    <input type="hidden" name="contrato" value="{{ request('contrato') }}">
                    <input type="hidden" name="elemento_pago" value="{{ request('elemento_pago') }}">
                    <input type="hidden" name="valor_mn" value="{{ request('valor_mn') }}">
                    <input type="hidden" name="valor_cuc" value="{{ request('valor_cuc') }}">
                    <input type="hidden" name="observaciones" value="{{ request('observaciones') }}">
                    <input type="hidden" name="search" value="{{ request('search') }}">
                    <button type="submit" class="btn btn-secondary btn-sm">🖨️ Imprimir</button>
                </form>
            </div>
        </div>

        <div class="card-body">
            <!-- Filtros -->
            <form method="GET" action="{{ route('pagos.index') }}" class="mb-3">
                <div class="row g-2">
                    <div class="col-md-4">
                        <input type="text" name="search" class="form-control" placeholder="Buscar (Contrato, Observaciones...)" 
                               value="{{ request('search') }}">
                    </div>
                    <div class="col-md-2">
                        <input type="text" name="contrato" value="{{ request('contrato') }}" class="form-control" placeholder="Contrato Suministro">
                    </div>
                    <div class="col-md-2">
                        <input type="text" name="elemento_pago" value="{{ request('elemento_pago') }}" class="form-control" placeholder="No. Elemento Pago">
                    </div>
                    <div class="col-md-2 d-flex gap-2">
                        <button type="submit" class="btn btn-primary w-100">Buscar</button>
                        <a href="{{ route('pagos.index') }}" class="btn btn-secondary w-100">Limpiar</a>
                    </div>
                </div>
                <div class="row g-2 mt-2">
                    <div class="col-md-3">
                        <input type="number" step="0.01" name="valor_mn_desde" value="{{ request('valor_mn_desde') }}" class="form-control" placeholder="Valor MN desde">
                    </div>
                    <div class="col-md-3">
                        <input type="number" step="0.01" name="valor_mn_hasta" value="{{ request('valor_mn_hasta') }}" class="form-control" placeholder="Valor MN hasta">
                    </div>
                    <div class="col-md-3">
                        <input type="number" step="0.01" name="valor_cuc_desde" value="{{ request('valor_cuc_desde') }}" class="form-control" placeholder="Valor USD desde">
                    </div>
                    <div class="col-md-3">
                        <input type="number" step="0.01" name="valor_cuc_hasta" value="{{ request('valor_cuc_hasta') }}" class="form-control" placeholder="Valor USD hasta">
                    </div>
                </div>
            </form>

            @if($items->isEmpty())
                <div class="alert alert-info">No hay pagos registrados.</div>
            @else
                <!-- Formulario para eliminación múltiple (DELETE) -->
                <form id="deleteForm" method="POST" action="{{ route('pagos.destroy.multiple') }}">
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
                                        <a href="{{ route('pagos.index', array_merge(request()->except(['sort_by', 'sort_dir']), ['sort_by' => 'Id', 'sort_dir' => request('sort_by') == 'Id' && request('sort_dir', 'desc') == 'desc' ? 'asc' : 'desc'])) }}">
                                            ID
                                            @if(request('sort_by') == 'Id')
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
                                    <th>Contrato Suministro</th>
                                    <th>No. Elemento Pago</th>
                                    <th class="text-end">
                                        <a href="{{ route('pagos.index', array_merge(request()->except(['sort_by', 'sort_dir']), ['sort_by' => 'Valor_MN', 'sort_dir' => request('sort_by') == 'Valor_MN' && request('sort_dir', 'desc') == 'desc' ? 'asc' : 'desc'])) }}">
                                            Valor MN
                                            @if(request('sort_by') == 'Valor_MN')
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
                                    <th class="text-end">
                                        <a href="{{ route('pagos.index', array_merge(request()->except(['sort_by', 'sort_dir']), ['sort_by' => 'Valor_USD', 'sort_dir' => request('sort_by') == 'Valor_USD' && request('sort_dir', 'desc') == 'desc' ? 'asc' : 'desc'])) }}">
                                            Valor USD
                                            @if(request('sort_by') == 'Valor_USD')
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
                                    <th>Observaciones</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($items as $item)
                                    <tr>
                                        <td>
                                            <input type="checkbox" name="ids[]" value="{{ $item->Id ?? $item->id }}" class="select-item">
                                        </td>
                                        <td>{{ $item->Id ?? $item->id }}</td>
                                        <td>{{ $item->contratoSuministro->Descripcion ?? 'N/A' }}</td>
                                        <td>{{ $item->No_Elemento_Pago }}</td>
                                        <td class="text-end">${{ number_format($item->Valor_MN, 2) }}</td>
                                        <td class="text-end">${{ number_format($item->Valor_USD, 2) }}</td>
                                        <td>{{ Str::limit($item->Observaciones, 50) }}</td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <a href="{{ route('pagos.show', $item->Id ?? $item->id) }}" class="btn btn-info btn-sm">Ver</a>
                                                <a href="{{ route('pagos.edit', $item->Id ?? $item->id) }}" class="btn btn-warning btn-sm">Editar</a>
                                                <form action="{{ route('pagos.destroy', $item->Id ?? $item->id) }}" method="POST" style="display:inline-block;">
                                                    @csrf @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('¿Está seguro de eliminar este pago?')">Eliminar</button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                            @if($items->isNotEmpty())
                            <tfoot class="table-light">
                                <tr>
                                    <td colspan="4" class="text-end"><strong>Totales:</strong></td>
                                    <td class="text-end">
                                        <strong>
                                            ${{ number_format($items->sum('Valor_MN'), 2) }}
                                        </strong>
                                    </td>
                                    <td class="text-end">
                                        <strong>
                                            ${{ number_format($items->sum('Valor_USD'), 2) }}
                                        </strong>
                                    </td>
                                    <td><strong>{{ $items->count() }} registros</strong></td>
                                    <td></td>
                                </tr>
                            </tfoot>
                            @endif
                        </table>
                    </div>
                    
                    <!-- Botón para eliminar múltiple -->
                    <button type="submit" class="btn btn-danger btn-sm mt-2" onclick="return confirm('¿Eliminar los pagos seleccionados?')">
                        🗑️ Eliminar Seleccionados
                    </button>
                </form>

                <!-- Paginación -->
                @if($items->hasPages())
                    @php 
                        $queryParams = request()->except('page');
                        $queryString = http_build_query($queryParams);
                    @endphp
                    <div class="d-flex justify-content-between align-items-center mt-3">
                        <div class="text-muted">
                            Mostrando {{ $items->firstItem() }}–{{ $items->lastItem() }} de {{ $items->total() }} registros
                        </div>
                        <nav>
                            <ul class="pagination mb-0">
                                <li class="page-item {{ $items->onFirstPage() ? 'disabled' : '' }}">
                                    <a class="page-link" href="{{ $items->url(1) }}?{{ $queryString }}">« Primera</a>
                                </li>
                                <li class="page-item {{ $items->onFirstPage() ? 'disabled' : '' }}">
                                    <a class="page-link" href="{{ $items->previousPageUrl() }}?{{ $queryString }}">‹</a>
                                </li>
                                <li class="page-item disabled">
                                    <span class="page-link">Página {{ $items->currentPage() }} de {{ $items->lastPage() }}</span>
                                </li>
                                <li class="page-item {{ $items->hasMorePages() ? '' : 'disabled' }}">
                                    <a class="page-link" href="{{ $items->nextPageUrl() }}?{{ $queryString }}">›</a>
                                </li>
                                <li class="page-item {{ $items->hasMorePages() ? '' : 'disabled' }}">
                                    <a class="page-link" href="{{ $items->url($items->lastPage()) }}?{{ $queryString }}">Última »</a>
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