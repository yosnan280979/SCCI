@extends('layouts.app')

@section('title', 'DITEC')

@section('content')
<div class="container-fluid">
    @include('partials.messages')

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h3>Listado de DITEC</h3>
            <div class="d-flex gap-2">
                <a href="{{ route('ditec.create') }}" class="btn btn-primary btn-sm">➕ Nuevo DITEC</a>
                
                <!-- Formularios de exportación separados (GET) -->
                <form id="exportExcelForm" method="GET" action="{{ route('ditec.export.excel') }}" style="display: inline">
                    <input type="hidden" name="No DITEC" value="{{ request('No DITEC') }}">
                    <input type="hidden" name="Producto" value="{{ request('Producto') }}">
                    <input type="hidden" name="Fabricante" value="{{ request('Fabricante') }}">
                    <input type="hidden" name="Id País" value="{{ request('Id País') }}">
                    <input type="hidden" name="Renueva" value="{{ request('Renueva') }}">
                    <input type="hidden" name="Vencido" value="{{ request('Vencido') }}">
                    <input type="hidden" name="En renovacion" value="{{ request('En renovacion') }}">
                    <input type="hidden" name="fecha_desde" value="{{ request('fecha_desde') }}">
                    <input type="hidden" name="fecha_hasta" value="{{ request('fecha_hasta') }}">
                    <input type="hidden" name="sort_by" value="{{ request('sort_by') }}">
                    <input type="hidden" name="sort_dir" value="{{ request('sort_dir') }}">
                    <input type="hidden" name="selected_ids" id="exportSelectedIds" value="">
                    <button type="submit" class="btn btn-success btn-sm">📊 Excel</button>
                </form>
                
                <form id="exportPdfForm" method="GET" action="{{ route('ditec.export.pdf') }}" style="display: inline">
                    <input type="hidden" name="No DITEC" value="{{ request('No DITEC') }}">
                    <input type="hidden" name="Producto" value="{{ request('Producto') }}">
                    <input type="hidden" name="Fabricante" value="{{ request('Fabricante') }}">
                    <input type="hidden" name="Id País" value="{{ request('Id País') }}">
                    <input type="hidden" name="Renueva" value="{{ request('Renueva') }}">
                    <input type="hidden" name="Vencido" value="{{ request('Vencido') }}">
                    <input type="hidden" name="En renovacion" value="{{ request('En renovacion') }}">
                    <input type="hidden" name="fecha_desde" value="{{ request('fecha_desde') }}">
                    <input type="hidden" name="fecha_hasta" value="{{ request('fecha_hasta') }}">
                    <input type="hidden" name="sort_by" value="{{ request('sort_by') }}">
                    <input type="hidden" name="sort_dir" value="{{ request('sort_dir') }}">
                    <input type="hidden" name="selected_ids" id="pdfSelectedIds" value="">
                    <button type="submit" class="btn btn-danger btn-sm">📄 PDF</button>
                </form>
                
                <form id="printForm" method="GET" action="{{ route('ditec.print') }}" style="display: inline" target="_blank">
                    <input type="hidden" name="No DITEC" value="{{ request('No DITEC') }}">
                    <input type="hidden" name="Producto" value="{{ request('Producto') }}">
                    <input type="hidden" name="Fabricante" value="{{ request('Fabricante') }}">
                    <input type="hidden" name="Id País" value="{{ request('Id País') }}">
                    <input type="hidden" name="Renueva" value="{{ request('Renueva') }}">
                    <input type="hidden" name="Vencido" value="{{ request('Vencido') }}">
                    <input type="hidden" name="En renovacion" value="{{ request('En renovacion') }}">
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
            <form method="GET" action="{{ route('ditec.index') }}" class="mb-3">
                <div class="row g-2">
                    <div class="col-md-2">
                        <input type="text" name="No DITEC" value="{{ request('No DITEC') }}" class="form-control" placeholder="No DITEC">
                    </div>
                    <div class="col-md-2">
                        <input type="text" name="Producto" value="{{ request('Producto') }}" class="form-control" placeholder="Producto">
                    </div>
                    <div class="col-md-2">
                        <input type="text" name="Fabricante" value="{{ request('Fabricante') }}" class="form-control" placeholder="Fabricante">
                    </div>
                    <div class="col-md-2">
                        <select name="Id País" class="form-select">
                            <option value="">País</option>
                            @foreach($paises as $pais)
                                <option value="{{ $pais->{'Id País'} }}" {{ request('Id País') == $pais->{'Id País'} ? 'selected' : '' }}>
                                    {{ $pais->País }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <select name="Renueva" class="form-select">
                            <option value="">Renueva?</option>
                            <option value="1" {{ request('Renueva') == '1' ? 'selected' : '' }}>Sí</option>
                            <option value="0" {{ request('Renueva') == '0' ? 'selected' : '' }}>No</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <select name="Vencido" class="form-select">
                            <option value="">Vencido?</option>
                            <option value="1" {{ request('Vencido') == '1' ? 'selected' : '' }}>Sí</option>
                            <option value="0" {{ request('Vencido') == '0' ? 'selected' : '' }}>No</option>
                        </select>
                    </div>
                </div>
                <div class="row g-2 mt-2">
                    <div class="col-md-2">
                        <select name="En renovacion" class="form-select">
                            <option value="">En Renovación?</option>
                            <option value="1" {{ request('En renovacion') == '1' ? 'selected' : '' }}>Sí</option>
                            <option value="0" {{ request('En renovacion') == '0' ? 'selected' : '' }}>No</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <input type="date" name="fecha_desde" value="{{ request('fecha_desde') }}" class="form-control" placeholder="Fecha Desde">
                    </div>
                    <div class="col-md-2">
                        <input type="date" name="fecha_hasta" value="{{ request('fecha_hasta') }}" class="form-control" placeholder="Fecha Hasta">
                    </div>
                    <div class="col-md-2">
                        <select name="sort_by" class="form-select">
                            <option value="">Ordenar por</option>
                            <option value="Id Ditec" {{ request('sort_by') == 'Id Ditec' ? 'selected' : '' }}>ID</option>
                            <option value="No DITEC" {{ request('sort_by') == 'No DITEC' ? 'selected' : '' }}>No DITEC</option>
                            <option value="Producto" {{ request('sort_by') == 'Producto' ? 'selected' : '' }}>Producto</option>
                            <option value="Fabricante" {{ request('sort_by') == 'Fabricante' ? 'selected' : '' }}>Fabricante</option>
                            <option value="Fecha Otorgamiento" {{ request('sort_by') == 'Fecha Otorgamiento' ? 'selected' : '' }}>Fecha Otorgamiento</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <select name="sort_dir" class="form-select">
                            <option value="desc" {{ request('sort_dir', 'desc') == 'desc' ? 'selected' : '' }}>Descendente</option>
                            <option value="asc" {{ request('sort_dir') == 'asc' ? 'selected' : '' }}>Ascendente</option>
                        </select>
                    </div>
                    <div class="col-md-2 d-flex gap-2">
                        <button type="submit" class="btn btn-primary w-100">Buscar</button>
                        <a href="{{ route('ditec.index') }}" class="btn btn-secondary w-100">Limpiar</a>
                    </div>
                </div>
            </form>

            @if($ditecs->isEmpty())
                <div class="alert alert-info">No hay registros DITEC</div>
            @else
                <!-- Formulario para eliminación múltiple (DELETE) -->
                <form id="deleteForm" method="POST" action="{{ route('ditec.destroy.multiple') }}">
                    @csrf
                    @method('DELETE')
                    
                    <div class="table-responsive" style="overflow-x: auto;">
                        <table class="table table-bordered table-hover table-sm" style="font-size: 0.9rem;">
                            <thead class="table-light">
                                <tr>
                                    <th width="50">
                                        <input type="checkbox" id="select-all-checkbox">
                                    </th>
                                    <th>ID</th>
                                    <th>No DITEC</th>
                                    <th>Producto</th>
                                    <th>Fabricante</th>
                                    <th>País</th>
                                    <th>Renueva</th>
                                    <th>Fecha Otorgamiento</th>
                                    <th>Vencido</th>
                                    <th>En Renovación</th>
                                    <th>Suministrador</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($ditecs as $ditec)
                                    <tr>
                                        <td>
                                            <input type="checkbox" name="selected_ids[]" value="{{ $ditec->{'Id Ditec'} }}" class="select-item">
                                        </td>
                                        <td>{{ $ditec->{'Id Ditec'} }}</td>
                                        <td>{{ $ditec->{'No DITEC'} }}</td>
                                        <td>{{ $ditec->{'Producto'} }}</td>
                                        <td>{{ $ditec->{'Fabricante'} }}</td>
                                        <td>{{ $ditec->pais?->País ?? $ditec->{'Id País'} }}</td>
                                        <td>
                                            <span class="badge bg-{{ $ditec->Renueva ? 'warning' : 'secondary' }}">
                                                {{ $ditec->Renueva ? 'Sí' : 'No' }}
                                            </span>
                                        </td>
                                        <td>{{ $ditec->{'Fecha Otorgamiento'} ? \Carbon\Carbon::parse($ditec->{'Fecha Otorgamiento'})->format('d/m/Y') : '' }}</td>
                                        <td>
                                            <span class="badge bg-{{ $ditec->Vencido ? 'danger' : 'success' }}">
                                                {{ $ditec->Vencido ? 'Sí' : 'No' }}
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge bg-{{ $ditec->{'En renovacion'} ? 'info' : 'secondary' }}">
                                                {{ $ditec->{'En renovacion'} ? 'Sí' : 'No' }}
                                            </span>
                                        </td>
                                        <td>{{ $ditec->{'Suministrador'} }}</td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <a href="{{ route('ditec.show', $ditec->{'Id Ditec'}) }}" class="btn btn-info btn-sm">Ver</a>
                                                <a href="{{ route('ditec.edit', $ditec->{'Id Ditec'}) }}" class="btn btn-warning btn-sm">Editar</a>
                                                <form action="{{ route('ditec.destroy', $ditec->{'Id Ditec'}) }}" method="POST" style="display:inline-block;">
                                                    @csrf @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar este registro DITEC?')">Eliminar</button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                            @if($ditecs->isNotEmpty())
                            <tfoot class="table-light">
                                <tr>
                                    <td colspan="5" class="text-end"><strong>Totales:</strong></td>
                                    <td colspan="7">
                                        <strong>
                                            {{ $ditecs->count() }} registros
                                            @php
                                                $renuevan = $ditecs->where('Renueva', 1)->count();
                                                $noRenuevan = $ditecs->where('Renueva', 0)->count();
                                                $vencidos = $ditecs->where('Vencido', 1)->count();
                                                $enRenovacion = $ditecs->where('En renovacion', 1)->count();
                                            @endphp
                                            | Renuevan: {{ $renuevan }}
                                            | No renuevan: {{ $noRenuevan }}
                                            | Vencidos: {{ $vencidos }}
                                            | En renovación: {{ $enRenovacion }}
                                        </strong>
                                    </td>
                                </tr>
                            </tfoot>
                            @endif
                        </table>
                    </div>
                    
                    <!-- Botón para eliminar múltiple -->
                    <button type="submit" class="btn btn-danger btn-sm mt-2" onclick="return confirm('¿Eliminar los registros DITEC seleccionados?')">
                        🗑️ Eliminar Seleccionados
                    </button>
                </form>

                <!-- Paginación corregida -->
                @if($ditecs->hasPages())
                    @php 
                        // Preservar todos los parámetros de búsqueda en la paginación
                        $queryParams = request()->all();
                    @endphp
                    <div class="d-flex justify-content-between align-items-center mt-3">
                        <div class="text-muted">
                            Mostrando {{ $ditecs->firstItem() }}–{{ $ditecs->lastItem() }} de {{ $ditecs->total() }} registros
                        </div>
                        <nav>
                            <ul class="pagination mb-0">
                                <!-- Primera página -->
                                <li class="page-item {{ $ditecs->onFirstPage() ? 'disabled' : '' }}">
                                    @php
                                        $queryParams['page'] = 1;
                                    @endphp
                                    <a class="page-link" href="{{ route('ditec.index', $queryParams) }}">« Primera</a>
                                </li>
                                
                                <!-- Página anterior -->
                                <li class="page-item {{ $ditecs->onFirstPage() ? 'disabled' : '' }}">
                                    @php
                                        $queryParams['page'] = $ditecs->currentPage() - 1;
                                    @endphp
                                    <a class="page-link" href="{{ route('ditec.index', $queryParams) }}">‹</a>
                                </li>
                                
                                <!-- Página actual -->
                                <li class="page-item disabled">
                                    <span class="page-link">Página {{ $ditecs->currentPage() }} de {{ $ditecs->lastPage() }}</span>
                                </li>
                                
                                <!-- Página siguiente -->
                                <li class="page-item {{ $ditecs->hasMorePages() ? '' : 'disabled' }}">
                                    @php
                                        $queryParams['page'] = $ditecs->currentPage() + 1;
                                    @endphp
                                    <a class="page-link" href="{{ route('ditec.index', $queryParams) }}">›</a>
                                </li>
                                
                                <!-- Última página -->
                                <li class="page-item {{ $ditecs->hasMorePages() ? '' : 'disabled' }}">
                                    @php
                                        $queryParams['page'] = $ditecs->lastPage();
                                    @endphp
                                    <a class="page-link" href="{{ route('ditec.index', $queryParams) }}">Última »</a>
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