@extends('layouts.app')

@section('title','Listado de Clientes FGNE')

@section('content')
<div class="container-fluid">
    @include('partials.messages')

    <div class="card">
        <div class="card-header bg-gradient-primary text-white d-flex justify-content-between align-items-center flex-wrap gap-2">
            <h3>Listado de Clientes FGNE</h3>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('clientes-fgne.create') }}" class="btn btn-primary btn-sm">➕ Nuevo</a>

                <form method="GET" action="{{ route('clientes-fgne.export.excel') }}" style="display:inline" id="exportExcelForm">
                    <input type="hidden" name="selected" id="exportSelectedExcel" value="">
                    <input type="hidden" name="fgne_codigo" value="{{ request('fgne_codigo') }}">
                    <input type="hidden" name="search"      value="{{ request('search') }}">
                    <input type="hidden" name="sort_by"     value="{{ request('sort_by') }}">
                    <input type="hidden" name="sort_dir"    value="{{ request('sort_dir') }}">
                    <button type="submit" class="btn btn-success btn-sm">📊 Excel</button>
                </form>

                <form method="GET" action="{{ route('clientes-fgne.export.pdf') }}" style="display:inline" id="exportPdfForm">
                    <input type="hidden" name="selected" id="exportSelectedPdf" value="">
                    <input type="hidden" name="fgne_codigo" value="{{ request('fgne_codigo') }}">
                    <input type="hidden" name="search"      value="{{ request('search') }}">
                    <input type="hidden" name="sort_by"     value="{{ request('sort_by') }}">
                    <input type="hidden" name="sort_dir"    value="{{ request('sort_dir') }}">
                    <button type="submit" class="btn btn-danger btn-sm">📄 PDF</button>
                </form>

                <form method="GET" action="{{ route('clientes-fgne.print') }}" style="display:inline" id="printForm" target="_blank">
                    <input type="hidden" name="selected" id="exportSelectedPrint" value="">
                    <input type="hidden" name="fgne_codigo" value="{{ request('fgne_codigo') }}">
                    <input type="hidden" name="search"      value="{{ request('search') }}">
                    <input type="hidden" name="sort_by"     value="{{ request('sort_by') }}">
                    <input type="hidden" name="sort_dir"    value="{{ request('sort_dir') }}">
                    <button type="submit" class="btn btn-secondary btn-sm">🖨️ Imprimir</button>
                </form>
            </div>
        </div>

        <div class="card-body">
            {{-- Filtros --}}
            <form method="GET" action="{{ route('clientes-fgne.index') }}" class="mb-3">
                <div class="row g-2">
                    <div class="col-md-4">
                        <input type="text" name="search" class="form-control"
                               placeholder="Buscar (Nombre, NIT, Código...)"
                               value="{{ request('search') }}">
                    </div>
                    <div class="col-md-3">
                        <select name="fgne_codigo" class="form-select">
                            <option value="">Código FGNE</option>
                            @foreach($codigos as $cod)
                                <option value="{{ $cod }}" {{ request('fgne_codigo') == $cod ? 'selected' : '' }}>
                                    {{ $cod }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3 d-flex gap-2">
                        <button type="submit" class="btn btn-primary w-100">Buscar</button>
                        <a href="{{ route('clientes-fgne.index') }}" class="btn btn-secondary w-100">Limpiar</a>
                    </div>
                </div>
                <input type="hidden" name="sort_by"  value="{{ request('sort_by') }}">
                <input type="hidden" name="sort_dir" value="{{ request('sort_dir') }}">
            </form>

            @if($items->isEmpty())
                <div class="alert alert-info">No hay clientes registrados.</div>
            @else
                <div class="table-responsive" style="overflow-x:auto; -webkit-overflow-scrolling:touch;">
                    <table class="table table-bordered table-hover table-sm align-middle" style="min-width: 2400px;">
                        <thead class="table-light">
                            <tr>
                                <th width="50"><input type="checkbox" id="selectAll"></th>
                                <th>No.</th>
                                <th>FGNE</th>
                                <th>Nombre</th>
                                <th>NIT</th>
                                <th>Objeto Social</th>
                                <th>Dirección</th>
                                <th>Teléfonos</th>
                                <th>Email</th>
                                <th>MN</th>
                                <th>USD</th>
                                <th>MLC</th>
                                <th>Sucursal Banco</th>
                                <th>Representante</th>
                                <th>CI Representante</th>
                                <th>Ficha</th>
                                <th>Actualiz. (1)</th>
                                <th>Actualiz. (2)</th>
                                <th>Bases Grales.</th>
                                <th>Fecha Ref.</th>
                                <th>Actualiz. Ref.</th>
                                <th>Actualiz. Ref. 2</th>
                                <th>Ctto. Consig.</th>
                                <th>Fecha Ctto. Consig.</th>
                                <th>Ctto. In Bond</th>
                                <th>Fecha Ctto. In Bond</th>
                                <th width="200">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($items as $item)
                            <tr class="data-row">
                                <td><input type="checkbox" name="selected[]" value="{{ $item->id }}" class="select-item"></td>
                                <td>{{ $item->no_registro ?? '---' }}</td>
                                <td>{{ $item->fgne_codigo ?? '---' }}</td>
                                <td><strong>{{ $item->nombre }}</strong></td>
                                <td>{{ $item->codigo_nit ?? '---' }}</td>
                                <td>{{ \Illuminate\Support\Str::limit($item->objeto_social, 40) }}</td>
                                <td>{{ \Illuminate\Support\Str::limit($item->direccion, 30) }}</td>
                                <td>{{ $item->telefonos ?? '---' }}</td>
                                <td>{{ $item->email ?? '---' }}</td>
                                <td>{{ $item->cuenta_mn ?? '---' }}</td>
                                <td>{{ $item->cuenta_usd ?? '---' }}</td>
                                <td>{{ $item->cuenta_mlc ?? '---' }}</td>
                                <td>{{ $item->sucursal_banco ?? '---' }}</td>
                                <td>{{ $item->representacion ?? '---' }}</td>
                                <td>{{ $item->ci_representante ?? '---' }}</td>
                                <td>{{ $item->ficha ?? '---' }}</td>
                                <td>{{ optional($item->actualiz_fecha)->format('d/m/Y') }}</td>
                                <td>{{ optional($item->actualiz_fecha2)->format('d/m/Y') }}</td>
                                <td>{{ $item->bases_generales ?? '---' }}</td>
                                <td>{{ $item->fecha_referencia ?? '---' }}</td>
                                <td>{{ $item->actualizacion_referencia ?? '---' }}</td>
                                <td>{{ $item->actualizacion_referencia2 ?? '---' }}</td>
                                <td>{{ $item->ctto_consignacion ?? '---' }}</td>
                                <td>{{ optional($item->fecha_ctto_consignacion)->format('d/m/Y') }}</td>
                                <td>{{ $item->ctto_in_bond ?? '---' }}</td>
                                <td>{{ optional($item->fecha_ctto_in_bond)->format('d/m/Y') }}</td>
                                <td>
                                    <div class="btn-group">
                                        <a href="{{ route('clientes-fgne.show', $item->id) }}" class="btn btn-info btn-sm">Ver</a>
                                        <a href="{{ route('clientes-fgne.edit', $item->id) }}" class="btn btn-warning btn-sm">Editar</a>
                                        <form action="{{ route('clientes-fgne.destroy', $item->id) }}" method="POST"
                                              style="display:inline-block;"
                                              onsubmit="return confirm('¿Eliminar este registro?');">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">Eliminar</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <button type="button" class="btn btn-danger btn-sm mt-2" onclick="deleteSelected()">
                    🗑️ Eliminar Seleccionados
                </button>

                @if($items->hasPages())
                    @php $queryParams = request()->all(); @endphp
                    <div class="d-flex justify-content-between align-items-center mt-3">
                        <div class="text-muted">
                            Mostrando {{ $items->firstItem() }}–{{ $items->lastItem() }} de {{ $items->total() }} registros
                        </div>
                        <nav>
                            <ul class="pagination mb-0">
                                <li class="page-item {{ $items->onFirstPage() ? 'disabled' : '' }}">
                                    @php $queryParams['page'] = 1; @endphp
                                    <a class="page-link" href="{{ route('clientes-fgne.index', $queryParams) }}">« Primera</a>
                                </li>
                                <li class="page-item {{ $items->onFirstPage() ? 'disabled' : '' }}">
                                    @php $queryParams['page'] = $items->currentPage() - 1; @endphp
                                    <a class="page-link" href="{{ route('clientes-fgne.index', $queryParams) }}">‹</a>
                                </li>
                                <li class="page-item disabled">
                                    <span class="page-link">Página {{ $items->currentPage() }} de {{ $items->lastPage() }}</span>
                                </li>
                                <li class="page-item {{ $items->hasMorePages() ? '' : 'disabled' }}">
                                    @php $queryParams['page'] = $items->currentPage() + 1; @endphp
                                    <a class="page-link" href="{{ route('clientes-fgne.index', $queryParams) }}">›</a>
                                </li>
                                <li class="page-item {{ $items->hasMorePages() ? '' : 'disabled' }}">
                                    @php $queryParams['page'] = $items->lastPage(); @endphp
                                    <a class="page-link" href="{{ route('clientes-fgne.index', $queryParams) }}">Última »</a>
                                </li>
                            </ul>
                        </nav>
                    </div>
                @endif
            @endif
        </div>
    </div>
</div>

<style>
.table-responsive { border: 1px solid #dee2e6; border-radius: 4px; margin-bottom: 1rem; }
.table th, .table td { white-space: nowrap; vertical-align: middle; padding: 0.5rem; }
.table-hover tbody tr:hover { background-color: rgba(0, 0, 0, 0.075); }

/* ✅ Fila resaltada cuando está seleccionada */
tr.row-selected > td {
    background-color: #cfe2ff !important;
    box-shadow: inset 0 0 0 9999px rgba(13, 110, 253, .08);
}
tr.row-selected { transition: background-color .15s ease-in-out; }
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const selectAll = document.getElementById('selectAll');
    const items     = document.querySelectorAll('.select-item');

    function pintarFila(cb) {
        const tr = cb.closest('tr');
        if (!tr) return;
        tr.classList.toggle('row-selected', cb.checked);
    }

    function updateExportSelected() {
        const selected = [];
        document.querySelectorAll('.select-item:checked').forEach(cb => selected.push(cb.value));
        const str = selected.join(',');
        const excel = document.getElementById('exportSelectedExcel');
        const pdf   = document.getElementById('exportSelectedPdf');
        const prt   = document.getElementById('exportSelectedPrint');
        if (excel) excel.value = str;
        if (pdf)   pdf.value   = str;
        if (prt)   prt.value   = str;
    }

    if (selectAll) {
        selectAll.addEventListener('click', function (e) {
            items.forEach(cb => {
                cb.checked = e.target.checked;
                pintarFila(cb);
            });
            updateExportSelected();
        });
    }

    items.forEach(cb => {
        cb.addEventListener('change', function () {
            pintarFila(this);
            updateExportSelected();
            if (selectAll) {
                selectAll.checked = document.querySelectorAll('.select-item:checked').length === items.length;
            }
        });
        pintarFila(cb);
    });

    updateExportSelected();
});

/* Eliminar varios con un único POST (sin formularios anidados) */
function deleteSelected() {
    const ids = [];
    document.querySelectorAll('.select-item:checked').forEach(cb => ids.push(cb.value));

    if (ids.length === 0) {
        alert('Seleccione al menos un registro para eliminar.');
        return;
    }
    if (!confirm('¿Eliminar los ' + ids.length + ' registros seleccionados?')) return;

    const form = document.createElement('form');
    form.method = 'POST';
    form.action = '{{ route('clientes-fgne.destroy.multiple') }}';

    const token = document.createElement('input');
    token.type = 'hidden'; token.name = '_token'; token.value = '{{ csrf_token() }}';
    form.appendChild(token);

    const method = document.createElement('input');
    method.type = 'hidden'; method.name = '_method'; method.value = 'DELETE';
    form.appendChild(method);

    ids.forEach(id => {
        const i = document.createElement('input');
        i.type = 'hidden'; i.name = 'selected[]'; i.value = id;
        form.appendChild(i);
    });

    document.body.appendChild(form);
    form.submit();
}
</script>
@endsection