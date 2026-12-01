@extends('layouts.app')

@section('title', 'Editar Tipo de Proveedor')
@section('header', 'Editar Tipo de Proveedor')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Editar Tipo de Proveedor</div>

                <div class="card-body">
                    <form method="POST" action="{{ route('nomencladores.tipo-proveedor.update', $tipoProveedor->{'Id Tipo Prov'}) }}">
                        @csrf
                        @method('PUT')

                        <div class="form-group row">
                            <label for="Tipo_Proveedor" class="col-md-4 col-form-label text-md-right">Tipo Proveedor</label>

                            <div class="col-md-6">
                                <input id="Tipo_Proveedor" type="text" class="form-control @error('Tipo Proveedor') is-invalid @enderror" name="Tipo Proveedor" value="{{ old('Tipo Proveedor', $tipoProveedor->{'Tipo Proveedor'}) }}" required autocomplete="Tipo Proveedor" autofocus>

                                @error('Tipo Proveedor')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="form-group row mb-0">
                            <div class="col-md-6 offset-md-4">
                                <button type="submit" class="btn btn-primary">
                                    Actualizar tipo de proveedor
                                </button>
                                <a href="{{ route('nomencladores.tipo-proveedor.index') }}" class="btn btn-secondary">Cancelar</a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection