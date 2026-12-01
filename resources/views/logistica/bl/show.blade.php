@extends('layouts.app')

@section('title', 'Bills of Lading')
@section('content')
<div class="container-fluid">
    @include('partials.messages')

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h3>Detalle de Bills of Lading</h3>
            @include('partials.enviar_aprobacion', ['modulo' => 'logistica', 'titulo' => 'Aprobación de B/L '.($item->numero ?? '#'.$item->id), 'referencia' => $item->id])
            <a href="{{ route('logistica.bl.index') }}" class="btn btn-secondary btn-sm">Volver</a>
        </div>
        <div class="card-body">
            <table class="table table-sm table-striped mb-0">
                <tbody>
                <tr><th>Mes reporte</th><td>{{ $item->{'mes_reporte'} ?? '-' }}</td></tr>
                <tr><th>Numero</th><td>{{ $item->{'numero'} ?? '-' }}</td></tr>
                <tr><th>C bl</th><td>{{ $item->{'c_bl'} ?? '-' }}</td></tr>
                <tr><th>Naviera</th><td>{{ $item->{'naviera'} ?? '-' }}</td></tr>
                <tr><th>Transitaria</th><td>{{ $item->{'transitaria'} ?? '-' }}</td></tr>
                <tr><th>Transitaria exterior</th><td>{{ $item->{'transitaria_exterior'} ?? '-' }}</td></tr>
                <tr><th>Puerto carga</th><td>{{ $item->{'puerto_carga'} ?? '-' }}</td></tr>
                <tr><th>Pais origen</th><td>{{ $item->{'pais_origen'} ?? '-' }}</td></tr>
                <tr><th>Flete</th><td>{{ $item->{'flete'} ?? '-' }}</td></tr>
                <tr><th>Seguro proveedor</th><td>{{ $item->{'seguro_proveedor'} ?? '-' }}</td></tr>
                <tr><th>Seguro empresa</th><td>{{ $item->{'seguro_imeco'} ?? '-' }}</td></tr>
                <tr><th>Puerto descarga</th><td>{{ $item->{'puerto_descarga'} ?? '-' }}</td></tr>
                <tr><th>Fecha embarque</th><td>{{ $item->{'fecha_embarque'} ?? '-' }}</td></tr>
                <tr><th>Fecha descarga</th><td>{{ $item->{'fecha_descarga'} ?? '-' }}</td></tr>
                <tr><th>D dev</th><td>{{ $item->{'d_dev'} ?? '-' }}</td></tr>
                <tr><th>D rect</th><td>{{ $item->{'d_rect'} ?? '-' }}</td></tr>
                <tr><th>P aduana</th><td>{{ $item->{'p_aduana'} ?? '-' }}</td></tr>
                <tr><th>C b</th><td>{{ $item->{'c_b'} ?? '-' }}</td></tr>
                <tr><th>Cliente id</th><td>{{ $item->{'cliente_id'} ?? '-' }}</td></tr>
                <tr><th>Proveedor id</th><td>{{ $item->{'proveedor_id'} ?? '-' }}</td></tr>
                <tr><th>Area id</th><td>{{ $item->area_nombre }}</td></tr>
                <tr><th>User id</th><td>{{ $item->{'user_id'} ?? '-' }}</td></tr>
                <tr><th>Programa</th><td>{{ $item->{'programa'} ?? '-' }}</td></tr>
                <tr><th>Especialista</th><td>{{ $item->{'especialista'} ?? '-' }}</td></tr>
                <tr><th>Producto</th><td>{{ $item->{'producto'} ?? '-' }}</td></tr>
                <tr><th>Factura numero</th><td>{{ $item->{'factura_numero'} ?? '-' }}</td></tr>
                <tr><th>Valor factura</th><td>{{ $item->{'valor_factura'} ?? '-' }}</td></tr>
                <tr><th>Moneda</th><td>{{ $item->{'moneda'} ?? '-' }}</td></tr>
                <tr><th>Contrato</th><td>{{ $item->{'contrato'} ?? '-' }}</td></tr>
                <tr><th>Registro vua</th><td>{{ $item->{'registro_vua'} ?? '-' }}</td></tr>
                <tr><th>Fecha registro vua</th><td>{{ $item->{'fecha_registro_vua'} ?? '-' }}</td></tr>
                <tr><th>Documentos vua</th><td>{{ $item->{'documentos_vua'} ?? '-' }}</td></tr>
                <tr><th>Fecha recepcion doc</th><td>{{ $item->{'fecha_recepcion_doc'} ?? '-' }}</td></tr>
                <tr><th>Fecha levante</th><td>{{ $item->{'fecha_levante'} ?? '-' }}</td></tr>
                <tr><th>Fecha habilitado</th><td>{{ $item->{'fecha_habilitado'} ?? '-' }}</td></tr>
                <tr><th>Fecha entreguese</th><td>{{ $item->{'fecha_entreguese'} ?? '-' }}</td></tr>
                <tr><th>Fecha extraccion</th><td>{{ $item->{'fecha_extraccion'} ?? '-' }}</td></tr>
                <tr><th>Observaciones</th><td>{{ $item->{'observaciones'} ?? '-' }}</td></tr>
                <tr><th>Tiene errores</th><td>{{ $item->{'tiene_errores'} ?? '-' }}</td></tr>
                <tr><th>Servicios</th><td>{{ $item->{'servicios'} ?? '-' }}</td></tr>
                <tr><th>Arancel</th><td>{{ $item->{'arancel'} ?? '-' }}</td></tr>
                <tr><th>Arancel usd</th><td>{{ $item->{'arancel_usd'} ?? '-' }}</td></tr>
                <tr><th>Registro vua numero</th><td>{{ $item->{'registro_vua_numero'} ?? '-' }}</td></tr>
                <tr><th>Prestacion</th><td>{{ $item->{'prestacion'} ?? '-' }}</td></tr>
                <tr><th>Lev</th><td>{{ $item->{'lev'} ?? '-' }}</td></tr>
                <tr><th>Alerta</th><td>{{ $item->{'alerta'} ?? '-' }}</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection