@extends('layouts.app')

@section('title', 'Bills of Lading')
@section('content')
<div class="container-fluid">
    @include('partials.messages')
<div class="card">
        <div class="card-header d-flex justify-content-between align-items-center gap-3 flex-wrap">
            <h3>Bills of Lading</h3>
            <div class="d-flex gap-2 flex-wrap align-items-center">
                <a href="{{ route('logistica.bl.create') }}" class="btn btn-primary btn-sm text-nowrap">➕ Nuevo</a>
<button type="button" class="btn btn-sm btn-outline-primary select-all-btn">☑️ Seleccionar todo</button>
        <button type="button" class="btn btn-sm btn-outline-secondary clear-sel-btn">☐ Limpiar selección</button>
        <form class="d-inline" method="GET" action="{{ route('logistica.export', ['modulo' => 'bl', 'tipo' => 'excel']) }}" target="_blank">
            <input type="hidden" class="sel-excel" name="selected">
            <input type="hidden" name="search" value="{{ request('search') }}">
            <button class="btn btn-success btn-sm">📊 Excel</button>
        </form>
        <form class="d-inline" method="GET" action="{{ route('logistica.export', ['modulo' => 'bl', 'tipo' => 'pdf']) }}" target="_blank">
            <input type="hidden" class="sel-pdf" name="selected">
            <input type="hidden" name="search" value="{{ request('search') }}">
            <button class="btn btn-danger btn-sm">📄 PDF</button>
        </form>
        <form class="d-inline" method="GET" action="{{ route('logistica.export', ['modulo' => 'bl', 'tipo' => 'print']) }}" target="_blank">
            <input type="hidden" class="sel-print" name="selected">
            <input type="hidden" name="search" value="{{ request('search') }}">
            <button class="btn btn-secondary btn-sm">🖨️ Imprimir</button>
        </form>
        <span class="text-muted small sel-count">0 seleccionados</span>
            </div>

        </div>
        <div class="card-body">
            <form method="GET" class="row g-2 mb-3">
                <div class="col-md-6"><input name="search" class="form-control" placeholder="Buscar..." value="{{ request('search') }}"></div>
                <div class="col-md-2"><button class="btn btn-primary btn-sm">Buscar</button></div>
                <div class="col-md-2"><a href="{{ route('logistica.bl.index') }}" class="btn btn-secondary btn-sm">Limpiar</a></div>
            </form>
            <div class="table-responsive">
                <table class="table table-bordered table-hover table-sm align-middle mb-0">
                    <thead><tr><th><input type="checkbox" class="select-all"></th>
                        <th>Id</th>
                        <th>Mes reporte</th>
                        <th>Numero</th>
                        <th>C bl</th>
                        <th>Naviera</th>
                        <th>Transitaria</th>
                        <th>Transitaria exterior</th>
                        <th>Puerto carga</th>
                        <th>Pais origen</th>
                        <th>Flete</th>
                        <th>Seguro proveedor</th>
                        <th>Seguro empresa</th>
                        <th>Puerto descarga</th>
                        <th>Fecha embarque</th>
                        <th>Fecha descarga</th>
                        <th>D dev</th>
                        <th>D rect</th>
                        <th>P aduana</th>
                        <th>C b</th>
                        <th>Cliente id</th>
                        <th>Proveedor id</th>
                        <th>Area id</th>
                        <th>User id</th>
                        <th>Created by</th>
                        <th>Updated by</th>
                        <th>Programa</th>
                        <th>Especialista</th>
                        <th>Producto</th>
                        <th>Factura numero</th>
                        <th>Valor factura</th>
                        <th>Moneda</th>
                        <th>Contrato</th>
                        <th>Registro vua</th>
                        <th>Fecha registro vua</th>
                        <th>Documentos vua</th>
                        <th>Fecha recepcion doc</th>
                        <th>Fecha levante</th>
                        <th>Fecha habilitado</th>
                        <th>Fecha entreguese</th>
                        <th>Fecha extraccion</th>
                        <th>Observaciones</th>
                        <th>Tiene errores</th>
                        <th>Created at</th>
                        <th>Updated at</th>
                        <th>Deleted at</th>
                        <th>Servicios</th>
                        <th>Arancel</th>
                        <th>Arancel usd</th>
                        <th>Registro vua numero</th>
                        <th>Prestacion</th>
                        <th>Lev</th>
                        <th>Alerta</th>
                        <th>Acciones</th>
                    </tr></thead>
                    <tbody>
                    @forelse($items as $item)
                        <tr><td><input type="checkbox" class="select-item" value="{{ $item->id }}"></td>
                            <td>{{ $item->{'id'} ?? '-' }}</td>
                            <td>{{ $item->{'mes_reporte'} ?? '-' }}</td>
                            <td>{{ $item->{'numero'} ?? '-' }}</td>
                            <td>{{ $item->{'c_bl'} ?? '-' }}</td>
                            <td>{{ $item->{'naviera'} ?? '-' }}</td>
                            <td>{{ $item->{'transitaria'} ?? '-' }}</td>
                            <td>{{ $item->{'transitaria_exterior'} ?? '-' }}</td>
                            <td>{{ $item->{'puerto_carga'} ?? '-' }}</td>
                            <td>{{ $item->{'pais_origen'} ?? '-' }}</td>
                            <td>{{ $item->{'flete'} ?? '-' }}</td>
                            <td>{{ $item->{'seguro_proveedor'} ?? '-' }}</td>
                            <td>{{ $item->{'seguro_imeco'} ?? '-' }}</td>
                            <td>{{ $item->{'puerto_descarga'} ?? '-' }}</td>
                            <td>{{ $item->{'fecha_embarque'} ?? '-' }}</td>
                            <td>{{ $item->{'fecha_descarga'} ?? '-' }}</td>
                            <td>{{ $item->{'d_dev'} ?? '-' }}</td>
                            <td>{{ $item->{'d_rect'} ?? '-' }}</td>
                            <td>{{ $item->{'p_aduana'} ?? '-' }}</td>
                            <td>{{ $item->{'c_b'} ?? '-' }}</td>
                            <td>{{ $item->cliente_nombre }}</td>
                            <td>{{ $item->proveedor_nombre }}</td>
                            <td>{{ $item->area_nombre ?? '-' }}</td>
                            <td>{{ $item->{'user_id'} ?? '-' }}</td>
                            <td>{{ $item->{'created_by'} ?? '-' }}</td>
                            <td>{{ $item->{'updated_by'} ?? '-' }}</td>
                            <td>{{ $item->{'programa'} ?? '-' }}</td>
                            <td>{{ $item->especialista_nombre ?? '-' }}</td>
                            <td>{{ $item->{'producto'} ?? '-' }}</td>
                            <td>{{ $item->{'factura_numero'} ?? '-' }}</td>
                            <td>{{ $item->{'valor_factura'} ?? '-' }}</td>
                            <td>{{ $item->{'moneda'} ?? '-' }}</td>
                            <td>{{ $item->{'contrato'} ?? '-' }}</td>
                            <td>{{ $item->{'registro_vua'} ?? '-' }}</td>
                            <td>{{ $item->{'fecha_registro_vua'} ?? '-' }}</td>
                            <td>{{ $item->{'documentos_vua'} ?? '-' }}</td>
                            <td>{{ $item->{'fecha_recepcion_doc'} ?? '-' }}</td>
                            <td>{{ $item->{'fecha_levante'} ?? '-' }}</td>
                            <td>{{ $item->{'fecha_habilitado'} ?? '-' }}</td>
                            <td>{{ $item->{'fecha_entreguese'} ?? '-' }}</td>
                            <td>{{ $item->{'fecha_extraccion'} ?? '-' }}</td>
                            <td>{{ $item->{'observaciones'} ?? '-' }}</td>
                            <td>{{ $item->{'tiene_errores'} ?? '-' }}</td>
                            <td>{{ $item->{'created_at'} ?? '-' }}</td>
                            <td>{{ $item->{'updated_at'} ?? '-' }}</td>
                            <td>{{ $item->{'deleted_at'} ?? '-' }}</td>
                            <td>{{ $item->{'servicios'} ?? '-' }}</td>
                            <td>{{ $item->{'arancel'} ?? '-' }}</td>
                            <td>{{ $item->{'arancel_usd'} ?? '-' }}</td>
                            <td>{{ $item->{'registro_vua_numero'} ?? '-' }}</td>
                            <td>{{ $item->{'prestacion'} ?? '-' }}</td>
                            <td>{{ $item->{'lev'} ?? '-' }}</td>
                            <td>{{ $item->{'alerta'} ?? '-' }}</td>
                            <td class="text-nowrap">
                                <a href="{{ route('logistica.bl.show', $item->id) }}" class="btn btn-info btn-sm">Ver</a>
                                <a href="{{ route('logistica.bl.edit', $item->id) }}" class="btn btn-warning btn-sm">Editar</a>
                                <form method="POST" action="{{ route('logistica.bl.destroy', $item->id) }}" class="d-inline" onsubmit="return confirm('¿Eliminar?')">
                                    @csrf @method('DELETE')<button class="btn btn-danger btn-sm">Eliminar</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="{{ count($items->first() ? array_keys($items->first()->getAttributes()) : []) + 1 }}" class="text-center text-muted">Sin registros.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
            @include('partials.pagination', ['paginator' => $items, 'routeName' => 'logistica.bl.index'])
        </div>
    </div>
</div>
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const boxes = [...document.querySelectorAll('.select-item')];
    const all = document.querySelector('.select-all');
    const count = document.querySelector('.sel-count');
    function sync() {
        const ids = boxes.filter(b => b.checked).map(b => b.value).join(',');
        document.querySelectorAll('.sel-excel,.sel-pdf,.sel-print').forEach(i => i.value = ids);
        if (count) count.textContent = boxes.filter(b => b.checked).length + ' seleccionados';
        if (all) all.checked = boxes.length > 0 && boxes.every(b => b.checked);
    }
    if (all) all.addEventListener('change', e => { boxes.forEach(b => b.checked = e.target.checked); sync(); });
    document.querySelectorAll('.select-all-btn').forEach(b => b.addEventListener('click', () => { boxes.forEach(x => x.checked = true); sync(); }));
    document.querySelectorAll('.clear-sel-btn').forEach(b => b.addEventListener('click', () => { boxes.forEach(x => x.checked = false); sync(); }));
    boxes.forEach(b => b.addEventListener('change', sync));
    sync();
});
</script>
@endpush
@endsection
