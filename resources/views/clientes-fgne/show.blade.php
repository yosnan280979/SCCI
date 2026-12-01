@extends('layouts.app')

@section('title', 'Detalle Cliente FGNE')

@section('content')
<div class="container-fluid">
    @include('partials.messages')

    <div class="card">
        <div class="card-header">
            <h3>Detalle del Cliente FGNE</h3>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <p><strong>No. Registro:</strong> {{ $item->no_registro ?? '-' }}</p>
                    <p><strong>FGNE (TCP/CNA/MIPYME):</strong> {{ $item->fgne_codigo ?? '-' }}</p>
                    <p><strong>Nombre:</strong> {{ $item->nombre }}</p>
                    <p><strong>Código NIT:</strong> {{ $item->codigo_nit ?? '-' }}</p>
                    <p><strong>Objeto Social:</strong> {{ $item->objeto_social ?? '-' }}</p>
                    <p><strong>Dirección:</strong> {{ $item->direccion ?? '-' }}</p>
                    <p><strong>Teléfonos:</strong> {{ $item->telefonos ?? '-' }}</p>
                    <p><strong>Email:</strong> {{ $item->email ?? '-' }}</p>
                    <p><strong>Cuenta MN:</strong> {{ $item->cuenta_mn ?? '-' }}</p>
                    <p><strong>Cuenta USD:</strong> {{ $item->cuenta_usd ?? '-' }}</p>
                    <p><strong>Cuenta MLC:</strong> {{ $item->cuenta_mlc ?? '-' }}</p>
                    <p><strong>Sucursal Banco:</strong> {{ $item->sucursal_banco ?? '-' }}</p>
                </div>
                <div class="col-md-6">
                    <p><strong>Representante:</strong> {{ $item->representacion ?? '-' }}</p>
                    <p><strong>CI Representante:</strong> {{ $item->ci_representante ?? '-' }}</p>
                    <p><strong>Ficha:</strong> {{ $item->ficha ?? '-' }}</p>
                    <p><strong>Actualiz. (1):</strong> {{ optional($item->actualiz_fecha)->format('d/m/Y') }}</p>
                    <p><strong>Actualiz. (2):</strong> {{ optional($item->actualiz_fecha2)->format('d/m/Y') }}</p>
                    <p><strong>Bases Generales:</strong> {{ $item->bases_generales ?? '-' }}</p>
                    <p><strong>Fecha Referencia:</strong> {{ $item->fecha_referencia ?? '-' }}</p>
                    <p><strong>Actualización Ref.:</strong> {{ $item->actualizacion_referencia ?? '-' }}</p>
                    <p><strong>Actualización Ref. 2:</strong> {{ $item->actualizacion_referencia2 ?? '-' }}</p>
                    <p><strong>Ctto. Consignación:</strong> {{ $item->ctto_consignacion ?? '-' }}</p>
                    <p><strong>Fecha Ctto. Consignación:</strong> {{ optional($item->fecha_ctto_consignacion)->format('d/m/Y') }}</p>
                    <p><strong>Ctto. In Bond:</strong> {{ $item->ctto_in_bond ?? '-' }}</p>
                    <p><strong>Fecha Ctto. In Bond:</strong> {{ optional($item->fecha_ctto_in_bond)->format('d/m/Y') }}</p>
                </div>
            </div>

            <div class="mt-4">
                <a href="{{ route('clientes-fgne.index') }}" class="btn btn-secondary">Volver</a>
                <a href="{{ route('clientes-fgne.edit', $item->id) }}" class="btn btn-warning">Editar</a>
                <form action="{{ route('clientes-fgne.destroy', $item->id) }}" method="POST" style="display:inline-block;">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-danger" onclick="return confirm('¿Eliminar este registro?')">Eliminar</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection