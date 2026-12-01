@extends('layouts.app')

@section('title', 'Editar Destino')
@section('header', 'Editar Destino')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Editar Destino</div>

                <div class="card-body">
                    <form method="POST" action="{{ route('nomencladores.destinations.update', $destination->{'Id Destino'}) }}">
                        @csrf
                        @method('PUT')

                        <div class="form-group row">
                            <label for="destino" class="col-md-4 col-form-label text-md-right">Destino *</label>

                            <div class="col-md-6">
                                <input id="destino" type="text" class="form-control @error('destino') is-invalid @enderror" 
                                       name="destino" value="{{ old('destino', $destination->destino) }}" 
                                       required autocomplete="destino" autofocus
                                       placeholder="Ingrese el nombre del destino">

                                @error('destino')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="form-group row mb-0">
                            <div class="col-md-6 offset-md-4">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save"></i> Actualizar destino
                                </button>
                                <a href="{{ route('nomencladores.destinations.index') }}" class="btn btn-secondary">
                                    <i class="fas fa-times"></i> Cancelar
                                </a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection