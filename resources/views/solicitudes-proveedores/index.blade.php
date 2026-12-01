@extends('layouts.app')

@section('title', 'Solicitudes Proveedores')

@section('content')
<div class="container-fluid">
    @include('partials.messages')
    
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h3>Listado de Solicitudes Proveedores</h3>
            <div class="d-flex gap-2">
                <a href="{{ route('solicitudes-proveedores.create') }}" class="btn btn-primary btn-sm">➕ Crear Solicitud Proveedor</a>
                
                <!-- Formularios de exportación separados (GET) -->
                <form id="exportExcelForm" method="GET" action="{{ route('solicitudes-proveedores.export.excel') }}" style="display: inline">
                    <input type="hidden" name="search" value="{{ request('search') }}">
                    <input type="hidden" name="id_solicitud" value="{{ request('id_solicitud') }}">
                    <input type="hidden" name="id_proveedor" value="{{ request('id_proveedor') }}">
                    <input type="hidden" name="respuesta" value="{{ request('respuesta') }}">
                    <input type="hidden" name="seleccionado" value="{{ request('seleccionado') }}">
                    <input type="hidden" name="fecha_desde" value="{{ request('fecha_desde') }}">
                    <input type="hidden" name="fecha_hasta" value="{{ request('fecha_hasta') }}">
                    <input type="hidden" name="sort_by" value="{{ request('sort_by') }}">
                    <input type="hidden" name="sort_dir" value="{{ request('sort_dir') }}">
                    <input type="hidden" name="selected_ids" id="exportSelectedIds" value="">
                    <button type="submit" class="btn btn-success btn-sm">📊 Excel</button>
                </form>
                
                <form id="exportPdfForm" method="GET" action="{{ route('solicitudes-proveedores.export.pdf') }}" style="display: inline">
                    <input type="hidden" name="search" value="{{ request('search') }}">
                    <input type="hidden" name="id_solicitud" value="{{ request('id_solicitud') }}">
                    <input type="hidden" name="id_proveedor" value="{{ request('id_proveedor') }}">
                    <input type="hidden" name="respuesta" value="{{ request('respuesta') }}">
                    <input type="hidden" name="seleccionado" value="{{ request('seleccionado') }}">
                    <input type="hidden" name="fecha_desde" value="{{ request('fecha_desde') }}">
                    <input type="hidden" name="fecha_hasta" value="{{ request('fecha_hasta') }}">
                    <input type="hidden" name="sort_by" value="{{ request('sort_by') }}">
                    <input type="hidden" name="sort_dir" value="{{ request('sort_dir') }}">
                    <input type="hidden" name="selected_ids" id="pdfSelectedIds" value="">
                    <button type="submit" class="btn btn-danger btn-sm">📄 PDF</button>
                </form>
                
                <form id="printForm" method="GET" action="{{ route('solicitudes-proveedores.print') }}" style="display: inline" target="_blank">
                    <input type="hidden" name="search" value="{{ request('search') }}">
                    <input type="hidden" name="id_solicitud" value="{{ request('id_solicitud') }}">
                    <input type="hidden" name="id_proveedor" value="{{ request('id_proveedor') }}">
                    <input type="hidden" name="respuesta" value="{{ request('respuesta') }}">
                    <input type="hidden" name="seleccionado" value="{{ request('seleccionado') }}">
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
            <form method="GET" action="{{ route('solicitudes-proveedores.index') }}" class="mb-3">
                <div class="row g-2">
                    <div class="col-md-2">
                        <input type="text" name="search" class="form-control" placeholder="Buscar..." 
                               value="{{ request('search') }}">
                    </div>
                    <div class="col-md-2">
                        <select name="id_solicitud" class="form-select">
                            <option value="">Solicitud</option>
                            @foreach($solicitudes as $solicitud)
                                <option value="{{ $solicitud->{'Id Solicitud'} }}" 
                                    {{ request('id_solicitud') == $solicitud->{'Id Solicitud'} ? 'selected' : '' }}>
                                    {{ $solicitud->{'No Solicitud'} }} (ID: {{ $solicitud->{'Id Solicitud'} }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <select name="id_proveedor" class="form-select">
                            <option value="">Proveedor</option>
                            @foreach($providers as $provider)
                                <option value="{{ $provider->{'Id Proveedor'} }}" 
                                    {{ request('id_proveedor') == $provider->{'Id Proveedor'} ? 'selected' : '' }}>
                                    {{ $provider->Proveedor ?? 'Sin nombre' }} (ID: {{ $provider->{'Id Proveedor'} }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <select name="respuesta" class="form-select">
                            <option value="">Respuesta</option>
                            <option value="1" {{ request('respuesta') == '1' ? 'selected' : '' }}>Sí</option>
                            <option value="0" {{ request('respuesta') == '0' ? 'selected' : '' }}>No</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <select name="seleccionado" class="form-select">
                            <option value="">Seleccionado</option>
                            <option value="1" {{ request('seleccionado') == '1' ? 'selected' : '' }}>Sí</option>
                            <option value="0" {{ request('seleccionado') == '0' ? 'selected' : '' }}>No</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <input type="date" name="fecha_desde" class="form-control" 
                               placeholder="Fecha desde" value="{{ request('fecha_desde') }}">
                    </div>
                </div>
                <div class="row g-2 mt-2">
                    <div class="col-md-2">
                        <input type="date" name="fecha_hasta" class="form-control" 
                               placeholder="Fecha hasta" value="{{ request('fecha_hasta') }}">
                    </div>
                    <div class="col-md-2">
                        <input type="text" name="id_ctto" class="form-control" 
                               placeholder="ID Contrato" value="{{ request('id_ctto') }}">
                    </div>
                    <div class="col-md-2">
                        <input type="text" name="id_tipo_producto" class="form-control" 
                               placeholder="ID Tipo Producto" value="{{ request('id_tipo_producto') }}">
                    </div>
                    <div class="col-md-2">
                        <input type="text" name="id_tipo_respuesta" class="form-control" 
                               placeholder="ID Tipo Respuesta" value="{{ request('id_tipo_respuesta') }}">
                    </div>
                    <div class="col-md-2">
                        <select name="sort_by" class="form-select">
                            <option value="">Ordenar por</option>
                            <option value="Id" {{ request('sort_by') == 'Id' ? 'selected' : '' }}>ID</option>
                            <option value="Id Solicitud" {{ request('sort_by') == 'Id Solicitud' ? 'selected' : '' }}>Id Solicitud</option>
                            <option value="Id Proveedor" {{ request('sort_by') == 'Id Proveedor' ? 'selected' : '' }}>Id Proveedor</option>
                            <option value="Respuesta" {{ request('sort_by') == 'Respuesta' ? 'selected' : '' }}>Respuesta</option>
                            <option value="Fecha Oferta" {{ request('sort_by') == 'Fecha Oferta' ? 'selected' : '' }}>Fecha Oferta</option>
                            <option value="Selecionado" {{ request('sort_by') == 'Selecionado' ? 'selected' : '' }}>Seleccionado</option>
                            <option value="Id Ctto" {{ request('sort_by') == 'Id Ctto' ? 'selected' : '' }}>ID Contrato</option>
                            <option value="Id Tipo Producto" {{ request('sort_by') == 'Id Tipo Producto' ? 'selected' : '' }}>ID Tipo Producto</option>
                            <option value="Id Tipo Respuesta" {{ request('sort_by') == 'Id Tipo Respuesta' ? 'selected' : '' }}>ID Tipo Respuesta</option>
                            <option value="Fecha Dictec" {{ request('sort_by') == 'Fecha Dictec' ? 'selected' : '' }}>Fecha DITEC</option>
                        </select>
                    </div>
                    <div class="col-md-2">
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
                        <a href="{{ route('solicitudes-proveedores.index') }}" class="btn btn-secondary w-100">Limpiar</a>
                    </div>
                </div>
            </form>

            @if($solicitudes_proveedores->isEmpty())
                <div class="alert alert-info">No hay solicitudes de proveedores registradas.</div>
            @else
                <!-- Formulario para eliminación múltiple (DELETE) -->
                <form id="deleteForm" method="POST" action="{{ route('solicitudes-proveedores.destroy.multiple') }}">
                    @csrf
                    @method('DELETE')
                    
                    <div class="table-responsive" style="overflow-x: auto; overflow-y: visible;">
                        <table class="table table-bordered table-hover table-sm">
                            <thead class="table-light">
                                <tr>
                                    <th width="50">
                                        <input type="checkbox" id="select-all-checkbox">
                                    </th>
                                    <th>ID</th>
                                    <th>Solicitud</th>
                                    <th>Proveedor</th>
                                    <th>Respuesta</th>
                                    <th>Fecha Oferta</th>
                                    <th>Seleccionado</th>
                                    <th>ID Contrato</th>
                                    <th>Observaciones</th>
                                    <th>ID Tipo Producto</th>
                                    <th>ID Tipo Respuesta</th>
                                    <th>Fecha DITEC</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($solicitudes_proveedores as $solicitud)
                                    <tr>
                                        <td>
                                            <input type="checkbox" name="selected_ids[]" value="{{ $solicitud->Id }}" class="select-item">
                                        </td>
                                        <td>{{ $solicitud->Id }}</td>
                                        <td>
                                            {{ $solicitud->{'Id Solicitud'} }}
                                            @php
                                                $solicitudRel = \App\Models\Solicitud::find($solicitud->{'Id Solicitud'});
                                            @endphp
                                            @if($solicitudRel)
                                                <br><small class="text-muted">No. Solicitud: {{ $solicitudRel->{'No Solicitud'} }}</small>
                                            @endif
                                        </td>
                                        <td>
                                            {{ $solicitud->{'Id Proveedor'} }}
                                            @php
                                                $provider = \App\Models\Provider::find($solicitud->{'Id Proveedor'});
                                            @endphp
                                            @if($provider)
                                                <br><small class="text-muted">{{ $provider->Proveedor ?? 'Sin nombre' }}</small>
                                            @endif
                                        </td>
                                        <td>
                                            <span class="badge bg-{{ $solicitud->Respuesta ? 'success' : 'secondary' }}">
                                                {{ $solicitud->Respuesta ? 'Sí' : 'No' }}
                                            </span>
                                        </td>
                                        <td>{{ $solicitud->{'Fecha Oferta'} ? \Carbon\Carbon::parse($solicitud->{'Fecha Oferta'})->format('d/m/Y') : '' }}</td>
                                        <td>
                                            <span class="badge bg-{{ $solicitud->Selecionado ? 'info' : 'secondary' }}">
                                                {{ $solicitud->Selecionado ? 'Sí' : 'No' }}
                                            </span>
                                        </td>
                                        <td>{{ $solicitud->no_ctto }}</td>
                                        <td>{{ Str::limit($solicitud->Observaciones, 30) }}</td>
                                        <td>{{ $solicitud->tipo_producto_nombre }}</td>
                                        <td>{{ $solicitud->tipo_respuesta_nombre }}</td>
                                        <td>{{ $solicitud->{'Fecha Dictec'} ? \Carbon\Carbon::parse($solicitud->{'Fecha Dictec'})->format('d/m/Y') : '' }}</td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <a href="{{ route('solicitudes-proveedores.show', $solicitud->Id) }}" class="btn btn-info btn-sm">Ver</a>
                                                <a href="{{ route('solicitudes-proveedores.edit', $solicitud->Id) }}" class="btn btn-warning btn-sm">Editar</a>
                                                <form action="{{ route('solicitudes-proveedores.destroy', $solicitud->Id) }}" method="POST" style="display:inline-block">
                                                    @csrf @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar esta solicitud de proveedor?')">Eliminar</button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                            @if($solicitudes_proveedores->isNotEmpty())
                            <tfoot class="table-light">
                                <tr>
                                    <td colspan="4" class="text-end"><strong>Totales:</strong></td>
                                    <td colspan="9">
                                        <strong>
                                            {{ $solicitudes_proveedores->count() }} registros |
                                            Con respuesta: {{ $solicitudes_proveedores->where('Respuesta', 1)->count() }} |
                                            Sin respuesta: {{ $solicitudes_proveedores->where('Respuesta', 0)->count() }} |
                                            Seleccionados: {{ $solicitudes_proveedores->where('Selecionado', 1)->count() }} |
                                            No seleccionados: {{ $solicitudes_proveedores->where('Selecionado', 0)->count() }}
                                        </strong>
                                    </td>
                                </tr>
                            </tfoot>
                            @endif
                        </table>
                    </div>
                    
                    <!-- Botón para eliminar múltiple -->
                    <button type="submit" class="btn btn-danger btn-sm mt-2" onclick="return confirm('¿Eliminar las solicitudes de proveedores seleccionadas?')">
                        🗑️ Eliminar Seleccionados
                    </button>
                </form>

                <!-- Paginación corregida -->
                @if($solicitudes_proveedores->hasPages())
                    @php 
                        // Preservar todos los parámetros de búsqueda en la paginación
                        $queryParams = request()->all();
                    @endphp
                    <div class="d-flex justify-content-between align-items-center mt-3">
                        <div class="text-muted">
                            Mostrando {{ $solicitudes_proveedores->firstItem() }}–{{ $solicitudes_proveedores->lastItem() }} de {{ $solicitudes_proveedores->total() }} registros
                        </div>
                        <nav>
                            <ul class="pagination mb-0">
                                <!-- Primera página -->
                                <li class="page-item {{ $solicitudes_proveedores->onFirstPage() ? 'disabled' : '' }}">
                                    @php
                                        $queryParams['page'] = 1;
                                    @endphp
                                    <a class="page-link" href="{{ route('solicitudes-proveedores.index', $queryParams) }}">« Primera</a>
                                </li>
                                
                                <!-- Página anterior -->
                                <li class="page-item {{ $solicitudes_proveedores->onFirstPage() ? 'disabled' : '' }}">
                                    @php
                                        $queryParams['page'] = $solicitudes_proveedores->currentPage() - 1;
                                    @endphp
                                    <a class="page-link" href="{{ route('solicitudes-proveedores.index', $queryParams) }}">‹</a>
                                </li>
                                
                                <!-- Página actual -->
                                <li class="page-item disabled">
                                    <span class="page-link">Página {{ $solicitudes_proveedores->currentPage() }} de {{ $solicitudes_proveedores->lastPage() }}</span>
                                </li>
                                
                                <!-- Página siguiente -->
                                <li class="page-item {{ $solicitudes_proveedores->hasMorePages() ? '' : 'disabled' }}">
                                    @php
                                        $queryParams['page'] = $solicitudes_proveedores->currentPage() + 1;
                                    @endphp
                                    <a class="page-link" href="{{ route('solicitudes-proveedores.index', $queryParams) }}">›</a>
                                </li>
                                
                                <!-- Última página -->
                                <li class="page-item {{ $solicitudes_proveedores->hasMorePages() ? '' : 'disabled' }}">
                                    @php
                                        $queryParams['page'] = $solicitudes_proveedores->lastPage();
                                    @endphp
                                    <a class="page-link" href="{{ route('solicitudes-proveedores.index', $queryParams) }}">Última »</a>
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