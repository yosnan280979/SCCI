@extends('layouts.app')

@section('title', 'Editar Cliente')
@section('header', 'Editar Cliente')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Editar Cliente</div>

                <div class="card-body">
                    <form method="POST" action="{{ route('nomencladores.clientes.update', $cliente->{'Id Cliente'}) }}">
                        @csrf
                        @method('PUT')

                        <div class="form-group row">
                            <label for="Cliente" class="col-md-4 col-form-label text-md-right">Cliente</label>

                            <div class="col-md-6">
                                <input id="Cliente" type="text" class="form-control @error('Cliente') is-invalid @enderror" name="Cliente" value="{{ old('Cliente', $cliente->{'Cliente'}) }}" required autocomplete="Cliente" autofocus>

                                @error('Cliente')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="Bases Presentadas" class="col-md-4 col-form-label text-md-right">Bases Presentadas</label>

                            <div class="col-md-6">
                                <select id="Bases Presentadas" class="form-control @error('Bases Presentadas') is-invalid @enderror" name="Bases Presentadas" >
                                    <option value="1" {{ (old('Bases Presentadas', $cliente->{'Bases Presentadas'}) == 1) ? 'selected' : '' }}>Sí</option>
                                    <option value="0" {{ (old('Bases Presentadas', $cliente->{'Bases Presentadas'}) == 0) ? 'selected' : '' }}>No</option>
                                </select>

                                @error('Bases Presentadas')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="Fecha Bases" class="col-md-4 col-form-label text-md-right">Fecha Bases</label>

                            <div class="col-md-6">
                                <input id="Fecha Bases" type="date" class="form-control @error('Fecha Bases') is-invalid @enderror" name="Fecha Bases" value="{{ old('Fecha Bases', $cliente->{'Fecha Bases'}) }}">

                                @error('Fecha Bases')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="form-group row mb-0">
                            <div class="col-md-6 offset-md-4">
                                <button type="submit" class="btn btn-primary">
                                    Actualizar cliente
                                </button>
                                <a href="{{ route('nomencladores.clientes.index') }}" class="btn btn-secondary">Cancelar</a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection