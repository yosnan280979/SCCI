@extends('layouts.app')

@section('title', 'Editar Contenedor')
@section('content')
<div class="container-fluid">
    @include('partials.messages')

    <div class="card">
        <div class="card-header"><h3>Editar Contenedor</h3></div>
        <div class="card-body">
            <form method="POST" action="{{ route('logistica.contenedores.update', $item->id) }}">
                @csrf
                @method('PUT')
                <div class="row g-3">
        <div class="col-md-4"><label class="form-label">Número</label><input name="numero" class="form-control" value="{{ old('numero', $item->{'numero'} ?? '') }}"></div>
        <div class="col-md-4"><label class="form-label">Tipo</label>
            <select name="tipo" class="form-select">
                <option value="">Seleccionar</option>
                @foreach($tipos as $k => $v)
                    @php $val = is_numeric($k) ? $v : $k; @endphp
                    <option value="{{ $val }}" {{ old('tipo', $item->{'tipo'} ?? '') == $val ? 'selected' : '' }}>{{ $v }}</option>
                @endforeach
            </select></div>
        <div class="col-md-4"><label class="form-label">Estado</label>
            <select name="estado" class="form-select">
                <option value="">Seleccionar</option>
                @foreach($estados as $k => $v)
                    @php $val = is_numeric($k) ? $v : $k; @endphp
                    <option value="{{ $val }}" {{ old('estado', $item->{'estado'} ?? '') == $val ? 'selected' : '' }}>{{ $v }}</option>
                @endforeach
            </select></div>
        <div class="col-md-4"><label class="form-label">Canal Aduana</label>
            <select name="canal_aduana" class="form-select">
                <option value="">Seleccionar</option>
                @foreach($canales as $k => $v)
                    @php $val = is_numeric($k) ? $v : $k; @endphp
                    <option value="{{ $val }}" {{ old('canal_aduana', $item->{'canal_aduana'} ?? '') == $val ? 'selected' : '' }}>{{ $v }}</option>
                @endforeach
            </select></div>
        <div class="col-md-4"><label class="form-label">C/C</label><input name="c_c" class="form-control" value="{{ old('c_c', $item->{'c_c'} ?? '') }}"></div>
        <div class="col-md-4"><label class="form-label">Cubicaje (m³)</label><input type="number" step="0.01" name="cubicaje" class="form-control" value="{{ old('cubicaje', $item->{'cubicaje'} ?? '') }}"></div>
        <div class="col-md-4"><label class="form-label">Peso (kg)</label><input type="number" step="0.01" name="peso" class="form-control" value="{{ old('peso', $item->{'peso'} ?? '') }}"></div>
        <div class="col-md-4"><label class="form-label">Bill of Lading</label>
            <select name="bill_of_lading_id" class="form-select">
                <option value="">Seleccionar</option>
                @foreach($bills as $k => $v)
                    @php $val = is_numeric($k) ? $v : $k; @endphp
                    <option value="{{ $val }}" {{ old('bill_of_lading_id', $item->{'bill_of_lading_id'} ?? '') == $val ? 'selected' : '' }}>{{ $v }}</option>
                @endforeach
            </select></div>
        <div class="col-md-4"><label class="form-label">Área</label>
            <select name="area_id" class="form-select">
                <option value="">Seleccionar</option>
                @foreach($areas as $id => $nombre)
                    <option value="{{ $id }}" {{ (old('area_id', $item->{'area_id'} ?? '') == $id) ? 'selected' : '' }}>{{ $nombre }}</option>
                @endforeach
            </select></div>

<div class="col-md-4"><label class="form-label">Fecha Arribo</label><input type="date" name="fecha_arribo" class="form-control" value="{{ old('fecha_arribo', $item->{'fecha_arribo'} ?? '') }}"></div>
        <div class="col-md-4"><label class="form-label">Fecha Recepción Doc.</label><input type="date" name="fecha_recepcion_doc" class="form-control" value="{{ old('fecha_recepcion_doc', $item->{'fecha_recepcion_doc'} ?? '') }}"></div>
        <div class="col-md-4"><label class="form-label">Fecha Entrega Cliente</label><input type="date" name="fecha_entrega_cliente" class="form-control" value="{{ old('fecha_entrega_cliente', $item->{'fecha_entrega_cliente'} ?? '') }}"></div>
        <div class="col-md-4"><label class="form-label">Fecha Extracción</label><input type="date" name="fecha_extraccion" class="form-control" value="{{ old('fecha_extraccion', $item->{'fecha_extraccion'} ?? '') }}"></div>
        <div class="col-md-4"><label class="form-label">Fecha Devolución Vacío</label><input type="date" name="fecha_devolucion_vacio" class="form-control" value="{{ old('fecha_devolucion_vacio', $item->{'fecha_devolucion_vacio'} ?? '') }}"></div>
                </div>
                <div class="mt-3">
                    <button class="btn btn-primary">Guardar</button>
                    <a href="{{ route('logistica.contenedores.index') }}" class="btn btn-secondary">Volver</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection