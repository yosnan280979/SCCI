@extends('layouts.app')

@section('title', 'Empresas Importadoras')

@section('content')
<div class="container-fluid">
    @include('partials.messages')

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h3>Listado de Empresas Importadoras</h3>
            <div class="d-flex gap-2">
                @if(auth()->user()->userType->{'Id Tipo Usuario'} != 3)
                    <a href="{{ route('nomencladores.importing-companies.create') }}" class="btn btn-primary btn-sm">➕ Nueva Empresa Importadora</a>
                @endif
                
                <!-- Formularios de exportación separados (GET) -->
                <form id="exportExcelForm" method="GET" action="{{ route('nomencladores.importing-companies.export.excel') }}" style="display: inline">
                    <input type="hidden" name="search" value="{{ request('search') }}">
                    <input type="hidden" name="id_ministerio" value="{{ request('id_ministerio') }}">
                    <input type="hidden" name="sort_by" value="{{ request('sort_by') }}">
                    <input type="hidden" name="sort_dir" value="{{ request('sort_dir') }}">
                    <input type="hidden" name="selected_ids" id="exportSelectedIds" value="">
                    <button type="submit" class="btn btn-success btn-sm">📊 Excel</button>
                </form>
                
                <form id="exportPdfForm" method="GET" action="{{ route('nomencladores.importing-companies.export.pdf') }}" style="display: inline">
                    <input type="hidden" name="search" value="{{ request('search') }}">
                    <input type="hidden" name="id_ministerio" value="{{ request('id_ministerio') }}">
                    <input type="hidden" name="sort_by" value="{{ request('sort_by') }}">
                    <input type="hidden" name="sort_dir" value="{{ request('sort_dir') }}">
                    <input type="hidden" name="selected_ids" id="pdfSelectedIds" value="">
                    <button type="submit" class="btn btn-danger btn-sm">📄 PDF</button>
                </form>
                
                <form id="printForm" method="GET" action="{{ route('nomencladores.importing-companies.print') }}" style="display: inline" target="_blank">
                    <input type="hidden" name="search" value="{{ request('search') }}">
                    <input type="hidden" name="id_ministerio" value="{{ request('id_ministerio') }}">
                    <input type="hidden" name="sort_by" value="{{ request('sort_by') }}">
                    <input type="hidden" name="sort_dir" value="{{ request('sort_dir') }}">
                    <input type="hidden" name="selected_ids" id="printSelectedIds" value="">
                    <button type="submit" class="btn btn-secondary btn-sm">🖨️ Imprimir</button>
                </form>
            </div>
        </div>

        <div class="card-body">
            <!-- Filtros -->
            <form method="GET" action="{{ route('nomencladores.importing-companies.index') }}" class="mb-3">
                <div class="row g-2">
                    <div class="col-md-4">
                        <input type="text" name="search" value="{{ request('search') }}" class="form-control"
                               placeholder="Buscar empresa o siglas...">
                    </div>
                    <div class="col-md-3">
                        <select name="id_ministerio" class="form-select">
                            <option value="">Ministerio</option>
                            @foreach($ministerios as $ministerio)
                                <option value="{{ $ministerio->{'Id Ministerio'} }}" {{ request('id_ministerio') == $ministerio->{'Id Ministerio'} ? 'selected' : '' }}>
                                    {{ $ministerio->Ministerio }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <select name="sort_by" class="form-select">
                            <option value="">Ordenar por</option>
                            <option value="Id Emp Imp" {{ request('sort_by', 'Id Emp Imp') == 'Id Emp Imp' ? 'selected' : '' }}>ID</option>
                            <option value="Empresa Importadora" {{ request('sort_by') == 'Empresa Importadora' ? 'selected' : '' }}>Nombre</option>
                            <option value="Siglas" {{ request('sort_by') == 'Siglas' ? 'selected' : '' }}>Siglas</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <select name="sort_dir" class="form-select">
                            <option value="desc" {{ request('sort_dir', 'desc') == 'desc' ? 'selected' : '' }}>Descendente</option>
                            <option value="asc" {{ request('sort_dir') == 'asc' ? 'selected' : '' }}>Ascendente</option>
                        </select>
                    </div>
                    <div class="col-md-1 d-flex gap-2">
                        <button type="submit" class="btn btn-primary w-100">Buscar</button>
                    </div>
                    <div class="col-md-1">
                        <a href="{{ route('nomencladores.importing-companies.index') }}" class="btn btn-secondary w-100">Limpiar</a>
                    </div>
                </div>
            </form>

            @if($empresas->isEmpty())
                <div class="alert alert-info">No hay empresas importadoras registradas.</div>
            @else
                <!-- Formulario para eliminación múltiple (DELETE) -->
                <form id="deleteForm" method="POST" action="{{ route('nomencladores.importing-companies.destroy.multiple') }}">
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
                                    <th>Empresa</th>
                                    <th>Siglas</th>
                                    <th>Ministerio</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($empresas as $empresa)
                                    <tr>
                                        <td>
                                            <input type="checkbox" name="selected_ids[]" value="{{ $empresa->{'Id Emp Imp'} }}" class="select-item">
                                        </td>
                                        <td>{{ $empresa->{'Id Emp Imp'} }}</td>
                                        <td>{{ $empresa->{'Empresa Importadora'} }}</td>
                                        <td>{{ $empresa->Siglas }}</td>
                                        <td>{{ $empresa->ministerio->Ministerio ?? 'N/A' }}</td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <a href="{{ route('nomencladores.importing-companies.show', $empresa->{'Id Emp Imp'}) }}" class="btn btn-info btn-sm">Ver</a>
                                                @if(auth()->user()->userType->{'Id Tipo Usuario'} != 3)
                                                    <a href="{{ route('nomencladores.importing-companies.edit', $empresa->{'Id Emp Imp'}) }}" class="btn btn-warning btn-sm">Editar</a>
                                                    <form action="{{ route('nomencladores.importing-companies.destroy', $empresa->{'Id Emp Imp'}) }}" method="POST" style="display:inline-block;">
                                                        @csrf @method('DELETE')
                                                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar esta empresa importadora?')">Eliminar</button>
                                                    </form>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                            @if($empresas->isNotEmpty())
                            <tfoot class="table-light">
                                <tr>
                                    <td colspan="3" class="text-end"><strong>Total:</strong></td>
                                    <td colspan="3"><strong>{{ $empresas->count() }} registros</strong></td>
                                </tr>
                            </tfoot>
                            @endif
                        </table>
                    </div>
                    
                    <!-- Botón para eliminar múltiple -->
                    @if(auth()->user()->userType->{'Id Tipo Usuario'} != 3)
                        <button type="submit" class="btn btn-danger btn-sm mt-2" onclick="return confirm('¿Eliminar las empresas seleccionadas?')">
                            🗑️ Eliminar Seleccionadas
                        </button>
                    @endif
                </form>

                <!-- Paginación corregida -->
                @if($empresas->hasPages())
                    @php 
                        $queryParams = request()->all();
                    @endphp
                    <div class="d-flex justify-content-between align-items-center mt-3">
                        <div class="text-muted">
                            Mostrando {{ $empresas->firstItem() }}–{{ $empresas->lastItem() }} de {{ $empresas->total() }} registros
                        </div>
                        <nav>
                            <ul class="pagination mb-0">
                                <li class="page-item {{ $empresas->onFirstPage() ? 'disabled' : '' }}">
                                    @php $queryParams['page'] = 1; @endphp
                                    <a class="page-link" href="{{ route('nomencladores.importing-companies.index', $queryParams) }}">« Primera</a>
                                </li>
                                <li class="page-item {{ $empresas->onFirstPage() ? 'disabled' : '' }}">
                                    @php $queryParams['page'] = $empresas->currentPage() - 1; @endphp
                                    <a class="page-link" href="{{ route('nomencladores.importing-companies.index', $queryParams) }}">‹</a>
                                </li>
                                <li class="page-item disabled">
                                    <span class="page-link">Página {{ $empresas->currentPage() }} de {{ $empresas->lastPage() }}</span>
                                </li>
                                <li class="page-item {{ $empresas->hasMorePages() ? '' : 'disabled' }}">
                                    @php $queryParams['page'] = $empresas->currentPage() + 1; @endphp
                                    <a class="page-link" href="{{ route('nomencladores.importing-companies.index', $queryParams) }}">›</a>
                                </li>
                                <li class="page-item {{ $empresas->hasMorePages() ? '' : 'disabled' }}">
                                    @php $queryParams['page'] = $empresas->lastPage(); @endphp
                                    <a class="page-link" href="{{ route('nomencladores.importing-companies.index', $queryParams) }}">Última »</a>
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