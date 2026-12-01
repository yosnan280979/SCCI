@extends('layouts.app')

@section('title','Listado de Clientes Estatales')

@section('content')
<div class="container-fluid">
    @include('partials.messages')

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
            <h3>Listado de Clientes Estatales</h3>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('clientes-estatales.create') }}" class="btn btn-primary btn-sm">➕ Nuevo</a>

                <form method="GET" action="{{ route('clientes-estatales.export.excel') }}" style="display:inline" id="exportExcelForm">
                    <input type="hidden" name="selected" id="exportSelectedExcel" value="">
                    <input type="hidden" name="ministerio" value="{{ request('ministerio') }}">
                    <input type="hidden" name="search"     value="{{ request('search') }}">
                    <input type="hidden" name="sort_by"    value="{{ request('sort_by') }}">
                    <input type="hidden" name="sort_dir"   value="{{ request('sort_dir') }}">
                    <button type="submit" class="btn btn-success btn-sm">📊 Excel</button>
                </form>

                <form method="GET" action="{{ route('clientes-estatales.export.pdf') }}" style="display:inline" id="exportPdfForm">
                    <input type="hidden" name="selected" id="exportSelectedPdf" value="">
                    <input type="hidden" name="ministerio" value="{{ request('ministerio') }}">
                    <input type="hidden" name="search"     value="{{ request('search') }}">
                    <input type="hidden" name="sort_by"    value="{{ request('sort_by') }}">
                    <input type="hidden" name="sort_dir"   value="{{ request('sort_dir') }}">
                    <button type="submit" class="btn btn-danger btn-sm">📄 PDF</button>
                </form>

                <form method="GET" action="{{ route('clientes-estatales.print') }}" style="display:inline" id="printForm" target="_blank">
                    <input type="hidden" name="selected" id="exportSelectedPrint" value="">
                    <input type="hidden" name="ministerio" value="{{ request('ministerio') }}">
                    <input type="hidden" name="search"     value="{{ request('search') }}">
                    <input type="hidden" name="sort_by"    value="{{ request('sort_by') }}">
                    <input type="hidden" name="sort_dir"   value="{{ request('sort_dir') }}">
                    <button type="submit" class="btn btn-secondary btn-sm">🖨️ Imprimir</button>
                </form>
            </div>
        </div>

        <div class="card-body">
            <form method="GET" action="{{ route('clientes-estatales.index') }}" class="mb-3">
                <div class="row g-2">
                    <div class="col-md-4">
                        <input type="text" name="search" class="form-control"
                               placeholder="Buscar (Empresa, REEUP, No. Cons....)"
                               value="{{ request('search') }}">
                    </div>
                    <div class="col-md-3">
                        <select name="ministerio" class="form-select">
                            <option value="">Todos los Ministerios</option>
                            @foreach($ministerios as $min)
                                <option value="{{ $min }}" {{ request('ministerio') == $min ? 'selected' : '' }}>
                                    {{ $min }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3 d-flex gap-2">
                        <button type="submit" class="btn btn-primary w-100">Buscar</button>
                        <a href="{{ route('clientes-estatales.index') }}" class="btn btn-secondary w-100">Limpiar</a>
                    </div>
                </div>
                <input type="hidden" name="sort_by"  value="{{ request('sort_by') }}">
                <input type="hidden" name="sort_dir" value="{{ request('sort_dir') }}">
            </form>

            @if($items->isEmpty())
                <div class="alert alert-info">No hay clientes estatales registrados.</div>
            @else
                <div class="table-responsive" style="overflow-x:auto;">
                    <table class="table table-bordered table-hover table-sm align-middle" style="min-width: 1900px;">
                        <thead class="table-light">
                            <tr>
                                <th width="50"><input type="checkbox" id="selectAll"></th>
                                <th>No. Cons.</th>
                                <th>No. Bases Gen.</th>
                                <th>Ministerio</th>
                                <th>Empresa</th>
                                <th>REEUP / NIT</th>
                                <th>Res. Creac.</th>
                                <th>Dirección</th>
                                <th>Teléfono</th>
                                <th>Director</th>
                                <th>Res. Dir.</th>
                                <th>Email</th>
                                <th>Cuentas Banc.</th>
                                <th>Convenios</th>
                                <th>2020</th>
                                <th>2021</th>
                                <th>2022</th>
                                <th>2023</th>
                                <th>2024</th>
                                <th>2025</th>
                                <th>2026</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($items as $item)
                                <tr class="data-row">
                                    <td>
                                        <input type="checkbox" name="selected[]"
                                               value="{{ $item->id }}" class="select-item">
                                    </td>
                                    <td>{{ $item->no_cons ?? '' }}</td>
                                    <td>{{ $item->no_bases_generales ?? '' }}</td>
                                    <td>{{ $item->ministerio ?? '' }}</td>
                                    <td><strong>{{ $item->nombre_empresa }}</strong></td>
                                    <td>{{ $item->codigo_reeup ?? '' }}</td>
                                    <td>{{ $item->resolucion_creacion ? \Illuminate\Support\Str::limit($item->resolucion_creacion, 20) : '' }}</td>
                                    <td>{{ $item->direccion ? \Illuminate\Support\Str::limit($item->direccion, 25) : '' }}</td>
                                    <td>{{ $item->telefono ?? '' }}</td>
                                    <td>{{ $item->director ?? '' }}</td>
                                    <td>{{ $item->resolucion_director ? \Illuminate\Support\Str::limit($item->resolucion_director, 15) : '' }}</td>
                                    <td>{{ $item->email ?? '' }}</td>
                                    <td>{{ $item->cuentas_bancarias ? \Illuminate\Support\Str::limit($item->cuentas_bancarias, 20) : '' }}</td>
                                    <td>{{ $item->convenios ? \Illuminate\Support\Str::limit($item->convenios, 20) : '' }}</td>
                                    <td>{{ $item->anio_2020 ?? '' }}</td>
                                    <td>{{ $item->anio_2021 ?? '' }}</td>
                                    <td>{{ $item->anio_2022 ?? '' }}</td>
                                    <td>{{ $item->anio_2023 ?? '' }}</td>
                                    <td>{{ $item->anio_2024 ?? '' }}</td>
                                    <td>{{ $item->anio_2025 ?? '' }}</td>
                                    <td>{{ $item->anio_2026 ?? '' }}</td>
                                    <td>
                                        <div class="btn-group">
                                            <a href="{{ route('clientes-estatales.show', $item->id) }}" class="btn btn-info btn-sm">Ver</a>
                                            <a href="{{ route('clientes-estatales.edit', $item->id) }}" class="btn btn-warning btn-sm">Editar</a>
                                            <form action="{{ route('clientes-estatales.destroy', $item->id) }}"
                                                  method="POST" style="display:inline-block;"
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
                                    <a class="page-link" href="{{ route('clientes-estatales.index', $queryParams) }}">« Primera</a>
                                </li>
                                <li class="page-item {{ $items->onFirstPage() ? 'disabled' : '' }}">
                                    @php $queryParams['page'] = $items->currentPage() - 1; @endphp
                                    <a class="page-link" href="{{ route('clientes-estatales.index', $queryParams) }}">‹</a>
                                </li>
                                <li class="page-item disabled">
                                    <span class="page-link">Página {{ $items->currentPage() }} de {{ $items->lastPage() }}</span>
                                </li>
                                <li class="page-item {{ $items->hasMorePages() ? '' : 'disabled' }}">
                                    @php $queryParams['page'] = $items->currentPage() + 1; @endphp
                                    <a class="page-link" href="{{ route('clientes-estatales.index', $queryParams) }}">›</a>
                                </li>
                                <li class="page-item {{ $items->hasMorePages() ? '' : 'disabled' }}">
                                    @php $queryParams['page'] = $items->lastPage(); @endphp
                                    <a class="page-link" href="{{ route('clientes-estatales.index', $queryParams) }}">Última »</a>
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
.table-hover tbody tr:hover { background-color: rgba(0,0,0,0.075); }
tr.row-selected > td {
    background-color: #cfe2ff !important;
    box-shadow: inset 0 0 0 9999px rgba(13,110,253,.08);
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
    form.action = '{{ route('clientes-estatales.destroy.multiple') }}';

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