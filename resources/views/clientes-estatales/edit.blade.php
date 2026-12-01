@extends('layouts.app')

@section('title', 'Editar Cliente Estatal')

@section('content')
<div class="container-fluid">
    @include('partials.messages')

    <div class="card">
        <div class="card-header">
            <h3>Editar Cliente Estatal</h3>
        </div>
        <div class="card-body">
            <form action="{{ route('clientes-estatales.update', $item->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row mb-3">
                    <div class="col-md-2">
                        <label for="no_cons" class="form-label">No. Cons.</label>
                        <input type="number" id="no_cons" name="no_cons" class="form-control"
                               value="{{ old('no_cons', $item->no_cons) }}">
                    </div>
                    <div class="col-md-3">
                        <label for="no_bases_generales" class="form-label">No. Bases Generales</label>
                        <input type="text" id="no_bases_generales" name="no_bases_generales"
                               class="form-control" value="{{ old('no_bases_generales', $item->no_bases_generales) }}">
                    </div>
                    <div class="col-md-3">
                        <label for="ministerio" class="form-label">Ministerio</label>
                        <input type="text" id="ministerio" name="ministerio" class="form-control"
                               value="{{ old('ministerio', $item->ministerio) }}">
                    </div>
                    <div class="col-md-4">
                        <label for="nombre_empresa" class="form-label">Nombre de la Empresa *</label>
                        <input type="text" id="nombre_empresa" name="nombre_empresa" class="form-control"
                               required value="{{ old('nombre_empresa', $item->nombre_empresa) }}">
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="codigo_reeup" class="form-label">Código REEUP / NIT</label>
                        <input type="text" id="codigo_reeup" name="codigo_reeup" class="form-control"
                               value="{{ old('codigo_reeup', $item->codigo_reeup) }}">
                    </div>
                    <div class="col-md-6">
                        <label for="resolucion_creacion" class="form-label">Resolución Creación</label>
                        <input type="text" id="resolucion_creacion" name="resolucion_creacion"
                               class="form-control" value="{{ old('resolucion_creacion', $item->resolucion_creacion) }}">
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-12">
                        <label for="direccion" class="form-label">Dirección</label>
                        <input type="text" id="direccion" name="direccion" class="form-control"
                               value="{{ old('direccion', $item->direccion) }}">
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-3">
                        <label for="telefono" class="form-label">Teléfono</label>
                        <input type="text" id="telefono" name="telefono" class="form-control"
                               value="{{ old('telefono', $item->telefono) }}">
                    </div>
                    <div class="col-md-3">
                        <label for="director" class="form-label">Director(a)</label>
                        <input type="text" id="director" name="director" class="form-control"
                               value="{{ old('director', $item->director) }}">
                    </div>
                    <div class="col-md-3">
                        <label for="resolucion_director" class="form-label">Resolución Director</label>
                        <input type="text" id="resolucion_director" name="resolucion_director"
                               class="form-control" value="{{ old('resolucion_director', $item->resolucion_director) }}">
                    </div>
                    <div class="col-md-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" id="email" name="email" class="form-control"
                               value="{{ old('email', $item->email) }}">
                    </div>
                </div>

                <h6>Información Bancaria y Convenios</h6>
                <hr>
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="cuentas_bancarias" class="form-label">Cuentas Bancarias</label>
                        <textarea id="cuentas_bancarias" name="cuentas_bancarias" class="form-control"
                                  rows="3">{{ old('cuentas_bancarias', $item->cuentas_bancarias) }}</textarea>
                    </div>
                    <div class="col-md-6">
                        <label for="convenios" class="form-label">Convenios</label>
                        <textarea id="convenios" name="convenios" class="form-control"
                                  rows="3">{{ old('convenios', $item->convenios) }}</textarea>
                    </div>
                </div>

                <h6>Historial por Año</h6>
                <hr>
                <div class="row">
                    @foreach(range(2020, 2026) as $anio)
                        <div class="col-md-3 mb-3">
                            <label for="anio_{{ $anio }}" class="form-label">{{ $anio }}</label>
                            <input type="text" id="anio_{{ $anio }}" name="anio_{{ $anio }}"
                                   class="form-control"
                                   value="{{ old('anio_' . $anio, $item->{'anio_' . $anio}) }}">
                        </div>
                    @endforeach
                </div>

                <div class="d-flex justify-content-end mt-4">
                    <a href="{{ route('clientes-estatales.index') }}" class="btn btn-secondary">Cancelar</a>
                    <button type="submit" class="btn btn-primary">Actualizar Cliente</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection