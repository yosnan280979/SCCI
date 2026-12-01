@extends('layouts.app')

@section('title', 'Proveedor vs DITEC')

@section('content')
<div class="container-fluid">
    @include('partials.messages')

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h3>Listado de Relaciones Proveedor-DITEC</h3>
            <div class="d-flex gap-2">
                <a href="{{ route('proveedor-ditec.create') }}" class="btn btn-primary btn-sm">➕ Nuevo</a>
                
                <!-- Formularios de exportación separados (GET) -->
                <form id="exportExcelForm" method="GET" action="{{ route('proveedor-ditec.export.excel') }}" style="display: inline">
                    <input type="hidden" name="search" value="{{ request('search') }}">
                    <input type="hidden" name="Id_DITEC" value="{{ request('Id_DITEC') }}">
                    <input type="hidden" name="Id_Proveedor" value="{{ request('Id_Proveedor') }}">
                    <input type="hidden" name="Pais" value="{{ request('Pais') }}">
                    <input type="hidden" name="activo" value="{{ request('activo') }}">
                    <input type="hidden" name="tipo_proveedor" value="{{ request('tipo_proveedor') }}">
                    <input type="hidden" name="sort_by" value="{{ request('sort_by') }}">
                    <input type="hidden" name="sort_dir" value="{{ request('sort_dir') }}">
                    <input type="hidden" name="selected_ids" id="exportSelectedIds" value="">
                    <button type="submit" class="btn btn-success btn-sm">📊 Excel</button>
                </form>
                
                <form id="exportPdfForm" method="GET" action="{{ route('proveedor-ditec.export.pdf') }}" style="display: inline">
                    <input type="hidden" name="search" value="{{ request('search') }}">
                    <input type="hidden" name="Id_DITEC" value="{{ request('Id_DITEC') }}">
                    <input type="hidden" name="Id_Proveedor" value="{{ request('Id_Proveedor') }}">
                    <input type="hidden" name="Pais" value="{{ request('Pais') }}">
                    <input type="hidden" name="activo" value="{{ request('activo') }}">
                    <input type="hidden" name="tipo_proveedor" value="{{ request('tipo_proveedor') }}">
                    <input type="hidden" name="sort_by" value="{{ request('sort_by') }}">
                    <input type="hidden" name="sort_dir" value="{{ request('sort_dir') }}">
                    <input type="hidden" name="selected_ids" id="pdfSelectedIds" value="">
                    <button type="submit" class="btn btn-danger btn-sm">📄 PDF</button>
                </form>
                
                <form id="printForm" method="GET" action="{{ route('proveedor-ditec.print') }}" style="display: inline" target="_blank">
                    <input type="hidden" name="search" value="{{ request('search') }}">
                    <input type="hidden" name="Id_DITEC" value="{{ request('Id_DITEC') }}">
                    <input type="hidden" name="Id_Proveedor" value="{{ request('Id_Proveedor') }}">
                    <input type="hidden" name="Pais" value="{{ request('Pais') }}">
                    <input type="hidden" name="activo" value="{{ request('activo') }}">
                    <input type="hidden" name="tipo_proveedor" value="{{ request('tipo_proveedor') }}">
                    <input type="hidden" name="sort_by" value="{{ request('sort_by') }}">
                    <input type="hidden" name="sort_dir" value="{{ request('sort_dir') }}">
                    <input type="hidden" name="selected_ids" id="printSelectedIds" value="">
                    <button type="submit" class="btn btn-secondary btn-sm">🖨️ Imprimir</button>
                </form>
            </div>
        </div>

        <div class="card-body">
            <!-- Filtros -->
            <form method="GET" action="{{ route('proveedor-ditec.index') }}" class="mb-3">
                <div class="row g-2">
                    <div class="col-md-3">
                        <input type="text" name="search" class="form-control" placeholder="Buscar (No. DITEC, Producto, Proveedor...)" 
                               value="{{ request('search') }}">
                    </div>
                    <div class="col-md-3">
                        <select name="Id_DITEC" class="form-select">
                            <option value="">DITEC</option>
                            @foreach($ditecs as $ditec)
                                @php
                                    $idDitec = $ditec->{'Id Ditec'} ?? '';
                                    $noDitec = $ditec->{'No DITEC'} ?? '';
                                    $producto = $ditec->Producto ?? '';
                                @endphp
                                <option value="{{ $idDitec }}" {{ request('Id_DITEC') == $idDitec ? 'selected' : '' }}>
                                    {{ $noDitec }} @if($producto)- {{ $producto }}@endif
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <select name="Id_Proveedor" class="form-select">
                            <option value="">Proveedor</option>
                            @foreach($proveedores as $prov)
                                @php
                                    $idProveedor = $prov->{'Id Proveedor'} ?? '';
                                @endphp
                                <option value="{{ $idProveedor }}" {{ request('Id_Proveedor') == $idProveedor ? 'selected' : '' }}>
                                    {{ $prov->Proveedor ?? '' }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <select name="Pais" class="form-select">
                            <option value="">País</option>
                            @foreach($paises as $pais)
                                <option value="{{ $pais }}" {{ request('Pais') == $pais ? 'selected' : '' }}>
                                    {{ $pais }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="row g-2 mt-2">
                    <div class="col-md-3">
                        <select name="activo" class="form-select">
                            <option value="">Estado Proveedor</option>
                            <option value="1" {{ request('activo') == '1' ? 'selected' : '' }}>Activo</option>
                            <option value="0" {{ request('activo') == '0' ? 'selected' : '' }}>Inactivo</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <input type="text" name="tipo_proveedor" value="{{ request('tipo_proveedor') }}" class="form-control" placeholder="Tipo Proveedor">
                    </div>
                    <div class="col-md-3">
                        <select name="sort_by" class="form-select">
                            <option value="">Ordenar por</option>
                            <option value="Id" {{ request('sort_by') == 'Id' ? 'selected' : '' }}>ID</option>
                            <option value="No DITEC" {{ request('sort_by') == 'No DITEC' ? 'selected' : '' }}>No. DITEC</option>
                            <option value="Producto" {{ request('sort_by') == 'Producto' ? 'selected' : '' }}>Producto DITEC</option>
                            <option value="Fabricante" {{ request('sort_by') == 'Fabricante' ? 'selected' : '' }}>Fabricante</option>
                            <option value="Proveedor" {{ request('sort_by') == 'Proveedor' ? 'selected' : '' }}>Proveedor</option>
                            <option value="País" {{ request('sort_by') == 'País' ? 'selected' : '' }}>País</option>
                            <option value="Activo" {{ request('sort_by') == 'Activo' ? 'selected' : '' }}>Activo</option>
                            <option value="Tipo Proveedor" {{ request('sort_by') == 'Tipo Proveedor' ? 'selected' : '' }}>Tipo Proveedor</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <select name="sort_dir" class="form-select">
                            <option value="desc" {{ request('sort_dir', 'desc') == 'desc' ? 'selected' : '' }}>Descendente</option>
                            <option value="asc" {{ request('sort_dir') == 'asc' ? 'selected' : '' }}>Ascendente</option>
                        </select>
                    </div>
                    <div class="col-md-2 d-flex gap-2">
                        <button type="submit" class="btn btn-primary w-100">Buscar</button>
                        <a href="{{ route('proveedor-ditec.index') }}" class="btn btn-secondary w-100">Limpiar</a>
                    </div>
                </div>
            </form>

            @if($items->isEmpty())
                <div class="alert alert-info">No hay registros</div>
            @else
                <!-- Formulario para eliminación múltiple (DELETE) -->
                <form id="deleteForm" method="POST" action="{{ route('proveedor-ditec.destroy.multiple') }}">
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
                                    <th>No. DITEC</th>
                                    <th>Producto DITEC</th>
                                    <th>Fabricante</th>
                                    <th>Proveedor</th>
                                    <th>País Proveedor</th>
                                    <th>Código Proveedor</th>
                                    <th>Activo</th>
                                    <th>Tipo Proveedor</th>
                                    <th>Contacto</th>
                                    <th>Teléfono</th>
                                    <th>Email</th>
                                    <th>Dirección</th>
                                    <th>Fecha Creación</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($items as $item)
                                    <tr>
                                        <td>
                                            <input type="checkbox" name="selected_ids[]" value="{{ $item->Id ?? $item->id }}" class="select-item">
                                        </td>
                                        <td>{{ $item->Id ?? $item->id }}</td>
                                        <td>{{ $item->ditec->{'No DITEC'} ?? 'N/A' }}</td>
                                        <td>{{ $item->ditec->Producto ?? 'N/A' }}</td>
                                        <td>{{ $item->ditec->Fabricante ?? 'N/A' }}</td>
                                        <td>{{ $item->proveedor->Proveedor ?? 'N/A' }}</td>
                                        <td>{{ $item->proveedor->{'País'} ?? 'N/A' }}</td>
                                        <td>{{ $item->proveedor->{'Codigo Proveedor'} ?? 'N/A' }}</td>
                                        <td>
                                            <span class="badge bg-{{ $item->proveedor->Activo ? 'success' : 'danger' }}">
                                                {{ $item->proveedor->Activo ? 'Sí' : 'No' }}
                                            </span>
                                        </td>
                                        <td>{{ $item->proveedor->{'Tipo de Proveedor'} ?? 'N/A' }}</td>
                                        <td>{{ $item->proveedor->Contacto ?? 'N/A' }}</td>
                                        <td>{{ $item->proveedor->{'Teléfono Proveedor'} ?? 'N/A' }}</td>
                                        <td>{{ $item->proveedor->{'e-mail'} ?? 'N/A' }}</td>
                                        <td>{{ Str::limit($item->proveedor->{'Direccion Proveedor'} ?? 'N/A', 30) }}</td>
                                        <td>{{ $item->proveedor->{'created_at'} ? \Carbon\Carbon::parse($item->proveedor->{'created_at'})->format('d/m/Y') : '' }}</td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <a href="{{ route('proveedor-ditec.show', $item->Id ?? $item->id) }}" class="btn btn-info btn-sm">Ver</a>
                                                <a href="{{ route('proveedor-ditec.edit', $item->Id ?? $item->id) }}" class="btn btn-warning btn-sm">Editar</a>
                                                <form action="{{ route('proveedor-ditec.destroy', $item->Id ?? $item->id) }}" method="POST" style="display:inline-block;">
                                                    @csrf @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar este registro?')">Eliminar</button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                            @if($items->isNotEmpty())
                            <tfoot class="table-light">
                                <tr>
                                    <td colspan="5" class="text-end"><strong>Total:</strong></td>
                                    <td colspan="11">
                                        <strong>
                                            {{ $items->count() }} registros | 
                                            Proveedores activos: {{ $items->where('proveedor.Activo', 1)->count() }} | 
                                            Proveedores inactivos: {{ $items->where('proveedor.Activo', 0)->count() }}
                                        </strong>
                                    </td>
                                </tr>
                            </tfoot>
                            @endif
                        </table>
                    </div>
                    
                    <!-- Botón para eliminar múltiple -->
                    <button type="submit" class="btn btn-danger btn-sm mt-2" onclick="return confirm('¿Eliminar los registros seleccionados?')">
                        🗑️ Eliminar Seleccionados
                    </button>
                </form>

                <!-- Paginación corregida -->
                @if($items->hasPages())
                    @php 
                        $queryParams = request()->all();
                    @endphp
                    <div class="d-flex justify-content-between align-items-center mt-3">
                        <div class="text-muted">
                            Mostrando {{ $items->firstItem() }}–{{ $items->lastItem() }} de {{ $items->total() }} registros
                        </div>
                        <nav>
                            <ul class="pagination mb-0">
                                <li class="page-item {{ $items->onFirstPage() ? 'disabled' : '' }}">
                                    @php $queryParams['page'] = 1; @endphp
                                    <a class="page-link" href="{{ route('proveedor-ditec.index', $queryParams) }}">« Primera</a>
                                </li>
                                <li class="page-item {{ $items->onFirstPage() ? 'disabled' : '' }}">
                                    @php $queryParams['page'] = $items->currentPage() - 1; @endphp
                                    <a class="page-link" href="{{ route('proveedor-ditec.index', $queryParams) }}">‹</a>
                                </li>
                                <li class="page-item disabled">
                                    <span class="page-link">Página {{ $items->currentPage() }} de {{ $items->lastPage() }}</span>
                                </li>
                                <li class="page-item {{ $items->hasMorePages() ? '' : 'disabled' }}">
                                    @php $queryParams['page'] = $items->currentPage() + 1; @endphp
                                    <a class="page-link" href="{{ route('proveedor-ditec.index', $queryParams) }}">›</a>
                                </li>
                                <li class="page-item {{ $items->hasMorePages() ? '' : 'disabled' }}">
                                    @php $queryParams['page'] = $items->lastPage(); @endphp
                                    <a class="page-link" href="{{ route('proveedor-ditec.index', $queryParams) }}">Última »</a>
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
    const selectAll = document.getElementById('select-all-checkbox');
    if (selectAll) {
        selectAll.addEventListener('click', function(e) {
            document.querySelectorAll('.select-item').forEach(cb => cb.checked = e.target.checked);
            updateExportSelected();
        });
    }
    
    document.querySelectorAll('.select-item').forEach(cb => {
        cb.addEventListener('change', updateExportSelected);
    });
    
    function updateExportSelected() {
        const selected = [];
        document.querySelectorAll('.select-item:checked').forEach(cb => {
            selected.push(cb.value);
        });
        
        const selectedString = selected.join(',');
        
        document.getElementById('exportSelectedIds').value = selectedString;
        document.getElementById('pdfSelectedIds').value = selectedString;
        document.getElementById('printSelectedIds').value = selectedString;
    }
    
    updateExportSelected();
});
</script>
@endsection