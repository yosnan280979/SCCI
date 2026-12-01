@extends('layouts.app')

@section('title', 'Relaciones Proveedor – Empresa Importadora')

@section('content')
<div class="container-fluid">
    @include('partials.messages')

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h3>Listado de Relaciones Proveedor – Empresa Importadora</h3>
            <div class="d-flex gap-2">
                <a href="{{ route('proveedor-emp-imp.create') }}" class="btn btn-primary btn-sm">➕ Nueva Relación</a>
                
                <!-- Formularios de exportación separados (GET) -->
                <form id="exportExcelForm" method="GET" action="{{ route('proveedor-emp-imp.export.excel') }}" style="display: inline">
                    <input type="hidden" name="search" value="{{ request('search') }}">
                    <input type="hidden" name="id_proveedor" value="{{ request('id_proveedor') }}">
                    <input type="hidden" name="id_empresa" value="{{ request('id_empresa') }}">
                    <input type="hidden" name="sort_by" value="{{ request('sort_by') }}">
                    <input type="hidden" name="sort_dir" value="{{ request('sort_dir') }}">
                    <input type="hidden" name="selected_ids" id="exportSelectedIds" value="">
                    <button type="submit" class="btn btn-success btn-sm">📊 Excel</button>
                </form>
                
                <form id="exportPdfForm" method="GET" action="{{ route('proveedor-emp-imp.export.pdf') }}" style="display: inline">
                    <input type="hidden" name="search" value="{{ request('search') }}">
                    <input type="hidden" name="id_proveedor" value="{{ request('id_proveedor') }}">
                    <input type="hidden" name="id_empresa" value="{{ request('id_empresa') }}">
                    <input type="hidden" name="sort_by" value="{{ request('sort_by') }}">
                    <input type="hidden" name="sort_dir" value="{{ request('sort_dir') }}">
                    <input type="hidden" name="selected_ids" id="pdfSelectedIds" value="">
                    <button type="submit" class="btn btn-danger btn-sm">📄 PDF</button>
                </form>
                
                <form id="printForm" method="GET" action="{{ route('proveedor-emp-imp.print') }}" style="display: inline" target="_blank">
                    <input type="hidden" name="search" value="{{ request('search') }}">
                    <input type="hidden" name="id_proveedor" value="{{ request('id_proveedor') }}">
                    <input type="hidden" name="id_empresa" value="{{ request('id_empresa') }}">
                    <input type="hidden" name="sort_by" value="{{ request('sort_by') }}">
                    <input type="hidden" name="sort_dir" value="{{ request('sort_dir') }}">
                    <input type="hidden" name="selected_ids" id="printSelectedIds" value="">
                    <button type="submit" class="btn btn-secondary btn-sm">🖨️ Imprimir</button>
                </form>
            </div>
        </div>

        <div class="card-body">
            <!-- Filtros -->
            <form method="GET" action="{{ route('proveedor-emp-imp.index') }}" class="mb-3">
                <div class="row g-2">
                    <div class="col-md-4">
                        <input type="text" name="search" class="form-control" placeholder="Buscar proveedor o empresa..." value="{{ request('search') }}">
                    </div>
                    <div class="col-md-3">
                        <select name="id_proveedor" class="form-select">
                            <option value="">Todos los proveedores</option>
                            @foreach($proveedores as $proveedor)
                                <option value="{{ $proveedor->{'Id Proveedor'} }}" {{ request('id_proveedor') == $proveedor->{'Id Proveedor'} ? 'selected' : '' }}>
                                    {{ $proveedor->Proveedor }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <select name="id_empresa" class="form-select">
                            <option value="">Todas las empresas</option>
                            @foreach($empresasImportadoras as $empresa)
                                <option value="{{ $empresa->{'Id Emp Imp'} }}" {{ request('id_empresa') == $empresa->{'Id Emp Imp'} ? 'selected' : '' }}>
                                    {{ $empresa->{'Empresa Importadora'} }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2 d-flex gap-2">
                        <button type="submit" class="btn btn-primary w-100">Buscar</button>
                        <a href="{{ route('proveedor-emp-imp.index') }}" class="btn btn-secondary w-100">Limpiar</a>
                    </div>
                </div>
                <div class="row g-2 mt-2">
                    <div class="col-md-3">
                        <select name="sort_by" class="form-select">
                            <option value="">Ordenar por</option>
                            <option value="Id" {{ request('sort_by') == 'Id' ? 'selected' : '' }}>ID</option>
                            <option value="Proveedor" {{ request('sort_by') == 'Proveedor' ? 'selected' : '' }}>Proveedor</option>
                            <option value="Empresa Importadora" {{ request('sort_by') == 'Empresa Importadora' ? 'selected' : '' }}>Empresa Importadora</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <select name="sort_dir" class="form-select">
                            <option value="desc" {{ request('sort_dir', 'desc') == 'desc' ? 'selected' : '' }}>Descendente</option>
                            <option value="asc" {{ request('sort_dir') == 'asc' ? 'selected' : '' }}>Ascendente</option>
                        </select>
                    </div>
                </div>
            </form>

            @if($proveedorEmpImps->isEmpty())
                <div class="alert alert-info">No hay relaciones registradas.</div>
            @else
                <!-- Formulario para eliminación múltiple (DELETE) -->
                <form id="deleteForm" method="POST" action="{{ route('proveedor-emp-imp.destroy.multiple') }}">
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
                                    <th>Proveedor</th>
                                    <th>Empresa Importadora</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($proveedorEmpImps as $relacion)
                                    <tr>
                                        <td>
                                            <input type="checkbox" name="selected_ids[]" value="{{ $relacion->Id }}" class="select-item">
                                        </td>
                                        <td>{{ $relacion->Id }}</td>
                                        <td>
                                            {{ $relacion->proveedor?->Proveedor ?? '---' }}
                                            @if($relacion->proveedor)
                                                <br><small class="text-muted">ID: {{ $relacion->Id_Proveedor }}</small>
                                            @endif
                                        </td>
                                        <td>
                                            {{ $relacion->empresaImportadora?->{'Empresa Importadora'} ?? '---' }}
                                            @if($relacion->empresaImportadora)
                                                <br><small class="text-muted">ID: {{ $relacion->Id_EmpresaImportadora }}</small>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <a href="{{ route('proveedor-emp-imp.show', $relacion->Id) }}" class="btn btn-info btn-sm">Ver</a>
                                                <a href="{{ route('proveedor-emp-imp.edit', $relacion->Id) }}" class="btn btn-warning btn-sm">Editar</a>
                                                <form action="{{ route('proveedor-emp-imp.destroy', $relacion->Id) }}" method="POST" style="display:inline-block;">
                                                    @csrf @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar esta relación?')">Eliminar</button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                            @if($proveedorEmpImps->isNotEmpty())
                            <tfoot class="table-light">
                                <tr>
                                    <td colspan="3" class="text-end"><strong>Total:</strong></td>
                                    <td colspan="2"><strong>{{ $proveedorEmpImps->count() }} registros</strong></td>
                                </tr>
                            </tfoot>
                            @endif
                        </table>
                    </div>
                    
                    <!-- Botón para eliminar múltiple -->
                    <button type="submit" class="btn btn-danger btn-sm mt-2" onclick="return confirm('¿Eliminar las relaciones seleccionadas?')">
                        🗑️ Eliminar Seleccionados
                    </button>
                </form>

                <!-- Paginación corregida -->
                @if($proveedorEmpImps->hasPages())
                    @php 
                        $queryParams = request()->all();
                    @endphp
                    <div class="d-flex justify-content-between align-items-center mt-3">
                        <div class="text-muted">
                            Mostrando {{ $proveedorEmpImps->firstItem() }}–{{ $proveedorEmpImps->lastItem() }} de {{ $proveedorEmpImps->total() }} registros
                        </div>
                        <nav>
                            <ul class="pagination mb-0">
                                <li class="page-item {{ $proveedorEmpImps->onFirstPage() ? 'disabled' : '' }}">
                                    @php $queryParams['page'] = 1; @endphp
                                    <a class="page-link" href="{{ route('proveedor-emp-imp.index', $queryParams) }}">« Primera</a>
                                </li>
                                <li class="page-item {{ $proveedorEmpImps->onFirstPage() ? 'disabled' : '' }}">
                                    @php $queryParams['page'] = $proveedorEmpImps->currentPage() - 1; @endphp
                                    <a class="page-link" href="{{ route('proveedor-emp-imp.index', $queryParams) }}">‹</a>
                                </li>
                                <li class="page-item disabled">
                                    <span class="page-link">Página {{ $proveedorEmpImps->currentPage() }} de {{ $proveedorEmpImps->lastPage() }}</span>
                                </li>
                                <li class="page-item {{ $proveedorEmpImps->hasMorePages() ? '' : 'disabled' }}">
                                    @php $queryParams['page'] = $proveedorEmpImps->currentPage() + 1; @endphp
                                    <a class="page-link" href="{{ route('proveedor-emp-imp.index', $queryParams) }}">›</a>
                                </li>
                                <li class="page-item {{ $proveedorEmpImps->hasMorePages() ? '' : 'disabled' }}">
                                    @php $queryParams['page'] = $proveedorEmpImps->lastPage(); @endphp
                                    <a class="page-link" href="{{ route('proveedor-emp-imp.index', $queryParams) }}">Última »</a>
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