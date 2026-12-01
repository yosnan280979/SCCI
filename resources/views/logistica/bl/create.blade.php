@extends('layouts.app')

@section('title', 'Nuevo Bill of Lading')
@section('content')
<div class="container-fluid">
    @include('partials.messages')

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h3>Nuevo Bill of Lading</h3>
            <a href="{{ route('logistica.bl.ocr') }}" class="btn btn-sm btn-outline-primary"><i class="fas fa-scan me-1"></i> Importar con OCR</a>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('logistica.bl.store') }}">
                @csrf
                
                <div class="row g-3">
        <div class="col-md-4"><label class="form-label">Número B/L</label><input name="numero" class="form-control" value="{{ old('numero', request('numero', $item->{'numero'} ?? '')) }}"></div>
        <div class="col-md-4"><label class="form-label">Mes reporte</label>
            <select name="mes_reporte" class="form-select">
                <option value="">Seleccionar</option>
                @foreach($meses as $mes)
                    <option value="{{ $mes }}" {{ old('mes_reporte', $item->{'mes_reporte'} ?? '') == $mes ? 'selected' : '' }}>{{ $mes }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-4"><label class="form-label">Naviera</label>
            <select name="naviera" class="form-select">
                <option value="">Seleccionar</option>
                @foreach($navieras as $k => $v)
                    @php $val = is_numeric($k) ? $v : $k; @endphp
                    <option value="{{ $val }}" {{ old('naviera', $item->{'naviera'} ?? '') == $val ? 'selected' : '' }}>{{ $v }}</option>
                @endforeach
            </select></div>
        <div class="col-md-4"><label class="form-label">Transitaria</label><input name="transitaria" class="form-control" value="{{ old('transitaria', $item->{'transitaria'} ?? '') }}"></div>
        <div class="col-md-4"><label class="form-label">Transitaria Exterior</label><input name="transitaria_exterior" class="form-control" value="{{ old('transitaria_exterior', $item->{'transitaria_exterior'} ?? '') }}"></div>
        <div class="col-md-4"><label class="form-label">Puerto Carga</label>
            <select name="puerto_carga" class="form-select">
                <option value="">Seleccionar</option>
                @foreach($puertos as $k => $v)
                    @php $val = is_numeric($k) ? $v : $k; @endphp
                    <option value="{{ $val }}" {{ old('puerto_carga', $item->{'puerto_carga'} ?? '') == $val ? 'selected' : '' }}>{{ $v }}</option>
                @endforeach
            </select></div>
        <div class="col-md-4"><label class="form-label">País Origen</label>
            <select name="pais_origen" class="form-select">
                <option value="">Seleccionar</option>
                @foreach($paises as $k => $v)
                    @php $val = is_numeric($k) ? $v : $k; @endphp
                    <option value="{{ $val }}" {{ old('pais_origen', $item->{'pais_origen'} ?? '') == $val ? 'selected' : '' }}>{{ $v }}</option>
                @endforeach
            </select></div>
        <div class="col-md-4"><label class="form-label">Puerto Descarga</label>
            <select name="puerto_descarga" class="form-select">
                <option value="">Seleccionar</option>
                @foreach($puertos as $k => $v)
                    @php $val = is_numeric($k) ? $v : $k; @endphp
                    <option value="{{ $val }}" {{ old('puerto_descarga', $item->{'puerto_descarga'} ?? '') == $val ? 'selected' : '' }}>{{ $v }}</option>
                @endforeach
            </select></div>
        <div class="col-md-4"><label class="form-label">Fecha Embarque</label><input type="date" name="fecha_embarque" class="form-control" value="{{ old('fecha_embarque', $item->{'fecha_embarque'} ?? '') }}"></div>
        <div class="col-md-4"><label class="form-label">Fecha Descarga</label><input type="date" name="fecha_descarga" class="form-control" value="{{ old('fecha_descarga', $item->{'fecha_descarga'} ?? '') }}"></div>
        <div class="col-md-4"><label class="form-label">Fecha Extracción</label><input type="date" name="fecha_extraccion" class="form-control" value="{{ old('fecha_extraccion', $item->{'fecha_extraccion'} ?? '') }}"></div>
        <div class="col-md-4"><label class="form-label">Cliente</label>
            <select name="cliente_nombre" class="form-select">
                <option value="">Seleccionar</option>
                @foreach($clientes as $k => $v)
                    @php $val = is_numeric($k) ? $v : $k; @endphp
                    <option value="{{ $val }}" {{ old('cliente_nombre', $item->{'cliente_nombre'} ?? '') == $val ? 'selected' : '' }}>{{ $v }}</option>
                @endforeach
            </select></div>
        <div class="col-md-4"><label class="form-label">Proveedor</label>
            <select name="proveedor_nombre" class="form-select">
                <option value="">Seleccionar</option>
                @foreach($proveedores as $k => $v)
                    @php $val = is_numeric($k) ? $v : $k; @endphp
                    <option value="{{ $val }}" {{ old('proveedor_nombre', $item->{'proveedor_nombre'} ?? '') == $val ? 'selected' : '' }}>{{ $v }}</option>
                @endforeach
            </select></div>
        <div class="col-md-4"><label class="form-label">Programa</label>
            <select name="programa" class="form-select">
                <option value="">Seleccionar</option>
                @foreach($programas as $k => $v)
                    @php $val = is_numeric($k) ? $v : $k; @endphp
                    <option value="{{ $val }}" {{ old('programa', $item->{'programa'} ?? '') == $val ? 'selected' : '' }}>{{ $v }}</option>
                @endforeach
            </select></div>
        <div class="col-md-4"><label class="form-label">Especialista</label>
            <select name="especialista" class="form-select">
                <option value="">Seleccionar</option>
                @foreach($especialistas as $k => $v)
                    @php $val = is_numeric($k) ? $v : $k; @endphp
                    <option value="{{ $val }}" {{ old('especialista', $item->{'especialista'} ?? '') == $val ? 'selected' : '' }}>{{ $v }}</option>
                @endforeach
            </select></div>
        <div class="col-md-4"><label class="form-label">Producto</label>
            <select name="producto" class="form-select">
                <option value="">Seleccionar</option>
                @foreach($productos as $k => $v)
                    @php $val = is_numeric($k) ? $v : $k; @endphp
                    <option value="{{ $val }}" {{ old('producto', $item->{'producto'} ?? '') == $val ? 'selected' : '' }}>{{ $v }}</option>
                @endforeach
            </select></div>
        <div class="col-md-4"><label class="form-label">Área</label>
            <select name="area_id" class="form-select">
                <option value="">Seleccionar</option>
                @foreach($areas as $id => $nombre)
                    <option value="{{ $id }}" {{ (old('area_id', $item->{'area_id'} ?? '') == $id) ? 'selected' : '' }}>{{ $nombre }}</option>
                @endforeach
            </select></div>

<div class="col-md-4"><label class="form-label">Factura Número</label><input name="factura_numero" class="form-control" value="{{ old('factura_numero', $item->{'factura_numero'} ?? '') }}"></div>
        <div class="col-md-4"><label class="form-label">Valor Factura</label><input type="number" step="0.01" name="valor_factura" class="form-control" value="{{ old('valor_factura', $item->{'valor_factura'} ?? '') }}"></div>
        <div class="col-md-4"><label class="form-label">Moneda</label>
            <select name="moneda" class="form-select">
                <option value="">Seleccionar</option>
                @foreach($monedas as $k => $v)
                    @php $val = is_numeric($k) ? $v : $k; @endphp
                    <option value="{{ $val }}" {{ old('moneda', $item->{'moneda'} ?? '') == $val ? 'selected' : '' }}>{{ $v }}</option>
                @endforeach
            </select></div>
        <div class="col-md-4"><label class="form-label">Contrato</label><input name="contrato" class="form-control" value="{{ old('contrato', $item->{'contrato'} ?? '') }}"></div>
        <div class="col-md-12"><label class="form-label">Observaciones</label><textarea name="observaciones" rows="2" class="form-control">{{ old('observaciones', $item->{'observaciones'} ?? '') }}</textarea></div>
                </div>
                <div class="mt-3">
                    <button class="btn btn-primary">Guardar</button>
                    <a href="{{ route('logistica.bl.index') }}" class="btn btn-secondary">Volver</a>
                </div>
            </form>
        </div>
    </div>
</div>
@include('partials.bl_validacion')
@endsection