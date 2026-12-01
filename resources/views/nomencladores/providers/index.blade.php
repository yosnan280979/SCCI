@extends('layouts.app')

@section('title','Proveedores')

@section('content')
<div class="container-fluid">
  @include('partials.messages')

  <div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
      <h3 class="mb-0">Proveedores</h3>
      <div class="d-flex gap-2 align-items-center">
        <a href="{{ route('proveedores.create') }}" class="btn btn-primary btn-sm">➕ Nuevo</a>

        <form method="GET" action="{{ route('proveedores.export.excel') }}" style="display:inline" id="exportExcelForm">
          <input type="hidden" name="selected_ids" id="exportSelectedExcel" value="">
          <input type="hidden" name="search" value="{{ request('search') }}">
          <input type="hidden" name="pais" value="{{ request('pais') }}">
          <input type="hidden" name="activo" value="{{ request('activo') }}">
          <input type="hidden" name="tipo_proveedor" value="{{ request('tipo_proveedor') }}">
          <input type="hidden" name="oficina_cuba" value="{{ request('oficina_cuba') }}">
          <button type="submit" class="btn btn-success btn-sm">📊 Excel</button>
        </form>

        <form method="GET" action="{{ route('proveedores.export.pdf') }}" style="display:inline" id="exportPdfForm">
          <input type="hidden" name="selected_ids" id="exportSelectedPdf" value="">
          <input type="hidden" name="search" value="{{ request('search') }}">
          <input type="hidden" name="pais" value="{{ request('pais') }}">
          <input type="hidden" name="activo" value="{{ request('activo') }}">
          <input type="hidden" name="tipo_proveedor" value="{{ request('tipo_proveedor') }}">
          <input type="hidden" name="oficina_cuba" value="{{ request('oficina_cuba') }}">
          <button type="submit" class="btn btn-danger btn-sm">📄 PDF</button>
        </form>

        <form method="GET" action="{{ route('proveedores.print') }}" style="display:inline" id="printForm" target="_blank">
          <input type="hidden" name="selected_ids" id="exportSelectedPrint" value="">
          <input type="hidden" name="search" value="{{ request('search') }}">
          <input type="hidden" name="pais" value="{{ request('pais') }}">
          <input type="hidden" name="activo" value="{{ request('activo') }}">
          <input type="hidden" name="tipo_proveedor" value="{{ request('tipo_proveedor') }}">
          <input type="hidden" name="oficina_cuba" value="{{ request('oficina_cuba') }}">
          <button type="submit" class="btn btn-secondary btn-sm">🖨️ Imprimir</button>
        </form>
      </div>
    </div>

    <div class="card-body">
      <form method="GET" action="{{ route('proveedores.index') }}" class="mb-3">
        <div class="row g-2">
          <div class="col-md-4">
            <input type="text" name="search" class="form-control" placeholder="Buscar por Proveedor, No Exp, Correo, Código MINCEX" value="{{ request('search') }}">
          </div>

          <div class="col-md-2">
            <select name="pais" class="form-select">
              <option value="">Todos los países</option>
              @foreach($paises as $pais)
                <option value="{{ $pais->{'Id País'} }}" {{ request('pais') == $pais->{'Id País'} ? 'selected' : '' }}>
                  {{ $pais->{'País'} }}
                </option>
              @endforeach
            </select>
          </div>

          <div class="col-md-2">
            <select name="tipo_proveedor" class="form-select">
              <option value="">Tipo proveedor</option>
              @foreach($tiposProveedor as $tipo)
                <option value="{{ $tipo->{'Id Tipo Prov'} }}" {{ request('tipo_proveedor') == $tipo->{'Id Tipo Prov'} ? 'selected' : '' }}>
                  {{ $tipo->{'Tipo Proveedor'} }}
                </option>
              @endforeach
            </select>
          </div>

          <div class="col-md-1">
            <select name="activo" class="form-select">
              <option value="">Estado</option>
              <option value="1" {{ request('activo') === '1' ? 'selected' : '' }}>Activo</option>
              <option value="0" {{ request('activo') === '0' ? 'selected' : '' }}>Inactivo</option>
            </select>
          </div>

          <div class="col-md-1">
            <select name="oficina_cuba" class="form-select">
              <option value="">Oficina Cuba</option>
              <option value="1" {{ request('oficina_cuba') === '1' ? 'selected' : '' }}>Sí</option>
              <option value="0" {{ request('oficina_cuba') === '0' ? 'selected' : '' }}>No</option>
            </select>
          </div>

          <div class="col-md-2 d-flex gap-2">
            <button type="submit" class="btn btn-primary w-100">Buscar</button>
            <a href="{{ route('proveedores.index') }}" class="btn btn-secondary w-100">Limpiar</a>
          </div>
        </div>

        <input type="hidden" name="sort_by" value="{{ request('sort_by') }}">
        <input type="hidden" name="sort_dir" value="{{ request('sort_dir') }}">
      </form>

      @if($providers->isEmpty())
        <div class="alert alert-info">No se encontraron proveedores.</div>
      @else
        {{-- ⚠️ SIN <form> envolvente: los forms individuales por fila quedan válidos --}}
        <div class="table-responsive" style="overflow-x:auto; -webkit-overflow-scrolling:touch;">
          <table class="table table-bordered table-hover table-sm align-middle" style="min-width:1600px;">
            <thead class="table-light">
              <tr>
                <th style="width:40px;"><input type="checkbox" id="selectAll"></th>
                <th>Id</th>
                <th>No Exp</th>
                <th>Proveedor</th>
                <th>País</th>
                <th>Activo</th>
                <th>Correo</th>
                <th>Codigo MINCEX</th>
                <th>Fecha CC</th>
                <th>Id Tipo Prov</th>
                <th>Oficina Cuba</th>
                <th>Correo Cuba</th>
                <th>Direccion Cuba</th>
                <th>Direccion Cmatriz</th>
                <th>Correo Cmatriz</th>
                <th>Telef Cuba</th>
                <th>Telef Cmatriz</th>
                <th>Fax Cuba</th>
                <th>Fax Cmatriz</th>
                <th>Productos</th>
                <th>Vigencia CC</th>
                <th>No registro CC</th>
                <th>Siglas</th>
                <th>Logo</th>
                <th>Sitio Web</th>
                <th>Fecha Fundacion</th>
                <th>Capital Social</th>
                <th>Id Moneda</th>
                <th>Codigo Postal Cmatriz</th>
                <th>Codigo Postal Cuba</th>
                <th>Registro Mercantil</th>
                <th>Fecha RM</th>
                <th>Fecha V RM</th>
                <th>Region Cmatriz</th>
                <th>Ciudad cmatriz</th>
                <th>No Esc Cons</th>
                <th>Fecha Esc Cons</th>
                <th>Notario</th>
                <th>Fecha confa1</th>
                <th>Fecha aval BCuba</th>
                <th>Fecha aval Bext</th>
                <th>Año ultbalance</th>
                <th>Fecha alta comite</th>
                <th>Acta alta comite</th>
                <th>Acuerdo alta comite</th>
                <th>Fecha alta consejo</th>
                <th>Acta alta consejo</th>
                <th>Acuerdo alta consejo</th>
                <th>Fecha baja consejo</th>
                <th>Acta baja consejo</th>
                <th>Acuerdo baja consejo</th>
                <th>temp Observ</th>
                <th>Id Tipo Producto</th>
                <th>Cargo Personal Cubano</th>
                <th>Cargo Personal Extranjero</th>
                <th style="width:160px;">Acciones</th>
              </tr>
            </thead>

            <tbody>
              @foreach($providers as $prov)
                <tr class="data-row">
                  <td><input type="checkbox" name="selected_ids[]" value="{{ $prov->{'Id Proveedor'} }}" class="rowCheckbox select-item"></td>
                  <td>{{ $prov->{'Id Proveedor'} }}</td>
                  <td>{{ $prov->{'No Exp'} }}</td>
                  <td>{{ $prov->{'Proveedor'} }}</td>
                  <td>{{ $prov->pais?->{'País'} ?? $prov->{'País'} }}</td>
                  <td>{{ $prov->{'Activo'} ? 'Sí' : 'No' }}</td>
                  <td>{{ $prov->{'Correo'} }}</td>
                  <td>{{ $prov->{'Codigo MINCEX'} }}</td>
                  <td>{{ $prov->{'Fecha CC'} }}</td>
                  <td>{{ $prov->tipoProveedor?->{'Tipo Proveedor'} ?? $prov->{'Id Tipo Prov'} }}</td>
                  <td>{{ $prov->{'Oficina Cuba'} ? 'Sí' : 'No' }}</td>
                  <td>{{ $prov->{'Correo Cuba'} }}</td>
                  <td>{{ $prov->{'Direccion Cuba'} }}</td>
                  <td>{{ $prov->{'Direccion Cmatriz'} }}</td>
                  <td>{{ $prov->{'Correo Cmatriz'} }}</td>
                  <td>{{ $prov->{'Telef Cuba'} }}</td>
                  <td>{{ $prov->{'Telef Cmatriz'} }}</td>
                  <td>{{ $prov->{'Fax Cuba'} }}</td>
                  <td>{{ $prov->{'Fax Cmatriz'} }}</td>
                  <td class="small">{{ \Illuminate\Support\Str::limit($prov->{'Productos'}, 80) }}</td>
                  <td>{{ $prov->{'Vigencia CC'} }}</td>
                  <td>{{ $prov->{'No registro CC'} }}</td>
                  <td>{{ $prov->{'Siglas'} }}</td>
                  <td>{{ $prov->{'Logo'} ? 'Sí' : 'No' }}</td>
                  <td>{{ $prov->{'Sitio Web'} }}</td>
                  <td>{{ $prov->{'Fecha Fundacion'} }}</td>
                  <td class="text-end">{{ $prov->{'Capital Social'} ? number_format($prov->{'Capital Social'},2) : '' }}</td>
                  <td>{{ $prov->{'Id Moneda'} }}</td>
                  <td>{{ $prov->{'Codigo Postal Cmatriz'} }}</td>
                  <td>{{ $prov->{'Codigo Postal Cuba'} }}</td>
                  <td>{{ $prov->{'Registro Mercantil'} }}</td>
                  <td>{{ $prov->{'Fecha RM'} }}</td>
                  <td>{{ $prov->{'Fecha V RM'} }}</td>
                  <td>{{ $prov->{'Region Cmatriz'} }}</td>
                  <td>{{ $prov->{'Ciudad cmatriz'} }}</td>
                  <td>{{ $prov->{'No Esc Cons'} }}</td>
                  <td>{{ $prov->{'Fecha Esc Cons'} }}</td>
                  <td>{{ $prov->{'Notario'} }}</td>
                  <td>{{ $prov->{'Fecha confa1'} }}</td>
                  <td>{{ $prov->{'Fecha aval BCuba'} }}</td>
                  <td>{{ $prov->{'Fecha aval Bext'} }}</td>
                  <td>{{ $prov->{'Año ultbalance'} }}</td>
                  <td>{{ $prov->{'Fecha alta comite'} }}</td>
                  <td>{{ $prov->{'Acta alta comite'} }}</td>
                  <td>{{ $prov->{'Acuerdo alta comite'} }}</td>
                  <td>{{ $prov->{'Fecha alta consejo'} }}</td>
                  <td>{{ $prov->{'Acta alta consejo'} }}</td>
                  <td>{{ $prov->{'Acuerdo alta consejo'} }}</td>
                  <td>{{ $prov->{'Fecha baja consejo'} }}</td>
                  <td>{{ $prov->{'Acta baja consejo'} }}</td>
                  <td>{{ $prov->{'Acuerdo baja consejo'} }}</td>
                  <td>{{ $prov->{'temp Observ'} }}</td>
                  <td>{{ $prov->{'Id Tipo Producto'} }}</td>
                  <td>{{ $prov->cargos_cubanos }}</td>
                  <td>{{ $prov->cargos_extranjeros }}</td>
                  <td>
                    <a href="{{ route('proveedores.show', $prov->{'Id Proveedor'}) }}" class="btn btn-sm btn-info">Ver</a>
                    <a href="{{ route('proveedores.edit', $prov->{'Id Proveedor'}) }}" class="btn btn-sm btn-warning">Editar</a>
                    <form action="{{ route('proveedores.destroy', $prov->{'Id Proveedor'}) }}" method="POST" class="d-inline-block" onsubmit="return confirm('¿Eliminar proveedor?');">
                      @csrf @method('DELETE')
                      <button class="btn btn-sm btn-danger">Eliminar</button>
                    </form>
                  </td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>

        <div class="d-flex justify-content-between align-items-center mt-2 w-100">
          <div>
            <button type="button" class="btn btn-danger btn-sm" onclick="deleteSelected()">🗑️ Eliminar seleccionados</button>
          </div>

          @if($providers->hasPages())
            @php $queryParams = request()->query(); $current = $providers->currentPage(); $last = $providers->lastPage(); @endphp
            <div class="d-flex align-items-center">
              <div class="me-3 text-muted">
                Mostrando {{ $providers->firstItem() ?? 0 }}–{{ $providers->lastItem() ?? 0 }} de {{ $providers->total() }} registros
              </div>
              <nav aria-label="Paginación">
                <ul class="pagination mb-0">
                  <li class="page-item {{ $providers->onFirstPage() ? 'disabled' : '' }}">
                    @php $queryParams['page'] = 1; @endphp
                    <a class="page-link" href="{{ route('proveedores.index', $queryParams) }}">« Primera</a>
                  </li>
                  <li class="page-item {{ $providers->onFirstPage() ? 'disabled' : '' }}">
                    @php $queryParams['page'] = max(1, $current - 1); @endphp
                    <a class="page-link" href="{{ route('proveedores.index', $queryParams) }}">‹</a>
                  </li>
                  <li class="page-item disabled"><span class="page-link">Página {{ $current }} de {{ $last }}</span></li>
                  <li class="page-item {{ $providers->hasMorePages() ? '' : 'disabled' }}">
                    @php $queryParams['page'] = min($last, $current + 1); @endphp
                    <a class="page-link" href="{{ route('proveedores.index', $queryParams) }}">›</a>
                  </li>
                  <li class="page-item {{ $providers->hasMorePages() ? '' : 'disabled' }}">
                    @php $queryParams['page'] = $last; @endphp
                    <a class="page-link" href="{{ route('proveedores.index', $queryParams) }}">Última »</a>
                  </li>
                </ul>
              </nav>
            </div>
          @endif
        </div>
      @endif
    </div>
  </div>
</div>

@push('styles')
<style>
.table-responsive { border:1px solid #dee2e6; border-radius:4px; margin-bottom:1rem; }
.table th, .table td { white-space: nowrap; padding:0.45rem; vertical-align:middle; }
.small { font-size:0.85rem; }
.text-end { font-family: 'Courier New', monospace; font-weight:500; }
@media (max-width:768px) { .table-responsive { -webkit-overflow-scrolling: touch; } }
.table-hover tbody tr:hover { background-color: rgba(0,0,0,0.04); }
.pagination .page-link { min-width: 44px; text-align: center; }

/* ✅ Fila resaltada al seleccionar el checkbox */
tr.row-selected > td {
    background-color: #cfe2ff !important;
    box-shadow: inset 0 0 0 9999px rgba(13, 110, 253, .08);
}
tr.row-selected { transition: background-color .15s ease-in-out; }
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function(){
  const selectAll = document.getElementById('selectAll');
  const items     = document.querySelectorAll('.select-item');

  function pintarFila(cb) {
    const tr = cb.closest('tr');
    if (!tr) return;
    tr.classList.toggle('row-selected', cb.checked);
  }

  function updateExportSelected(){
    const selected = Array.from(document.querySelectorAll('.select-item:checked')).map(cb => cb.value);
    const joined = selected.join(',');
    const excel = document.getElementById('exportSelectedExcel');
    const pdf   = document.getElementById('exportSelectedPdf');
    const print = document.getElementById('exportSelectedPrint');
    if (excel) excel.value = joined;
    if (pdf)   pdf.value   = joined;
    if (print) print.value = joined;
  }

  if (selectAll) {
    selectAll.addEventListener('change', function(e){
      items.forEach(cb => {
        cb.checked = e.target.checked;
        pintarFila(cb);
      });
      updateExportSelected();
    });
  }

  items.forEach(cb => {
    cb.addEventListener('change', function(){
      pintarFila(this);
      updateExportSelected();
      if (selectAll) {
        selectAll.checked = document.querySelectorAll('.select-item:checked').length === items.length;
      }
    });
    pintarFila(cb); // estado inicial por si quedó marcado
  });

  updateExportSelected();
});

/* ✅ Eliminar seleccionados construyendo un form al vuelo (sin formularios anidados) */
function deleteSelected() {
  const ids = Array.from(document.querySelectorAll('.select-item:checked')).map(cb => cb.value);
  if (ids.length === 0) {
    alert('Seleccione al menos un proveedor para eliminar.');
    return;
  }
  if (!confirm('¿Eliminar los ' + ids.length + ' proveedores seleccionados?')) return;

  const form = document.createElement('form');
  form.method = 'POST';
  form.action = '{{ route('proveedores.destroyMultiple') }}';

  const token = document.createElement('input');
  token.type = 'hidden'; token.name = '_token'; token.value = '{{ csrf_token() }}';
  form.appendChild(token);

  const method = document.createElement('input');
  method.type = 'hidden'; method.name = '_method'; method.value = 'DELETE';
  form.appendChild(method);

  ids.forEach(id => {
    const i = document.createElement('input');
    i.type = 'hidden'; i.name = 'selected_ids[]'; i.value = id;
    form.appendChild(i);
  });

  document.body.appendChild(form);
  form.submit();
}
</script>
@endpush

@endsection