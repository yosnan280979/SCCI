@extends('layouts.app')

@section('title', 'Crear Cliente FGNE')

@section('content')
<div class="container-fluid">
    @include('partials.messages')

    <div class="card">
        <div class="card-header">
            <h3>Crear Cliente FGNE</h3>
        </div>
        <div class="card-body">
            <form action="{{ route('clientes-fgne.store') }}" method="POST">
                @csrf

                <!-- Datos principales -->
                <div class="row mb-3">
                    <div class="col-md-4">
                        <label class="form-label">No. Registro</label>
                        <input type="number" name="no_registro" class="form-control" value="{{ old('no_registro') }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">FGNE (TCP/CNA/MIPYME)</label>
                        <input type="text" name="fgne_codigo" class="form-control" value="{{ old('fgne_codigo') }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Nombre *</label>
                        <input type="text" name="nombre" class="form-control" required value="{{ old('nombre') }}">
                    </div>
                </div>

                <!-- Identificación y objeto social -->
                <div class="row mb-3">
                    <div class="col-md-4">
                        <label class="form-label">Código NIT</label>
                        <input type="text" name="codigo_nit" class="form-control" value="{{ old('codigo_nit') }}">
                    </div>
                    <div class="col-md-8">
                        <label class="form-label">Objeto Social</label>
                        <textarea name="objeto_social" class="form-control" rows="2">{{ old('objeto_social') }}</textarea>
                    </div>
                </div>

                <!-- Dirección -->
                <div class="row mb-3">
                    <div class="col-12">
                        <label class="form-label">Dirección</label>
                        <input type="text" name="direccion" class="form-control" value="{{ old('direccion') }}">
                    </div>
                </div>

                <!-- Contactos -->
                <div class="row mb-3">
                    <div class="col-md-4">
                        <label class="form-label">Teléfonos</label>
                        <input type="text" name="telefonos" class="form-control" value="{{ old('telefonos') }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" value="{{ old('email') }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Representante</label>
                        <input type="text" name="representacion" class="form-control" value="{{ old('representacion') }}">
                    </div>
                </div>

                <!-- CI del representante -->
                <div class="row mb-3">
                    <div class="col-md-4">
                        <label class="form-label">CI Representante</label>
                        <input type="text" name="ci_representante" class="form-control" value="{{ old('ci_representante') }}">
                    </div>
                </div>

                <!-- Datos bancarios -->
                <h6>Datos Bancarios</h6>
                <hr>
                <div class="row mb-3">
                    <div class="col-md-4">
                        <label class="form-label">Cta. MN</label>
                        <input type="text" name="cuenta_mn" class="form-control" value="{{ old('cuenta_mn') }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Cta. USD</label>
                        <input type="text" name="cuenta_usd" class="form-control" value="{{ old('cuenta_usd') }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Cta. MLC</label>
                        <input type="text" name="cuenta_mlc" class="form-control" value="{{ old('cuenta_mlc') }}">
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-12">
                        <label class="form-label">Sucursal Banco</label>
                        <input type="text" name="sucursal_banco" class="form-control" value="{{ old('sucursal_banco') }}">
                    </div>
                </div>

                <!-- Ficha y actualizaciones -->
                <h6>Ficha y Actualizaciones</h6>
                <hr>
                <div class="row mb-3">
                    <div class="col-md-3">
                        <label class="form-label">Ficha</label>
                        <input type="text" name="ficha" class="form-control" value="{{ old('ficha') }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Actualiz. (1)</label>
                        <input type="date" name="actualiz_fecha" class="form-control" value="{{ old('actualiz_fecha') }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Actualiz. (2)</label>
                        <input type="date" name="actualiz_fecha2" class="form-control" value="{{ old('actualiz_fecha2') }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Bases Generales</label>
                        <input type="text" name="bases_generales" class="form-control" value="{{ old('bases_generales') }}">
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-3">
                        <label class="form-label">Fecha Referencia</label>
                        <input type="text" name="fecha_referencia" class="form-control" value="{{ old('fecha_referencia') }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Actualización Ref.</label>
                        <input type="text" name="actualizacion_referencia" class="form-control" value="{{ old('actualizacion_referencia') }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Actualización Ref. 2</label>
                        <input type="text" name="actualizacion_referencia2" class="form-control" value="{{ old('actualizacion_referencia2') }}">
                    </div>
                </div>

                <!-- Contratos -->
                <h6>Contratos</h6>
                <hr>
                <div class="row mb-3">
                    <div class="col-md-4">
                        <label class="form-label">Ctto. Consignación</label>
                        <input type="text" name="ctto_consignacion" class="form-control" value="{{ old('ctto_consignacion') }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Fecha Ctto. Consignación</label>
                        <input type="date" name="fecha_ctto_consignacion" class="form-control" value="{{ old('fecha_ctto_consignacion') }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Ctto. In Bond</label>
                        <input type="text" name="ctto_in_bond" class="form-control" value="{{ old('ctto_in_bond') }}">
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-4">
                        <label class="form-label">Fecha Ctto. In Bond</label>
                        <input type="date" name="fecha_ctto_in_bond" class="form-control" value="{{ old('fecha_ctto_in_bond') }}">
                    </div>
                </div>

                <div class="d-flex justify-content-end mt-4">
                    <a href="{{ route('clientes-fgne.index') }}" class="btn btn-secondary">Cancelar</a>
                    <button type="submit" class="btn btn-primary">Guardar Cliente</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection