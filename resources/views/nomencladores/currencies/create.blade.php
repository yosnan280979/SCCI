@extends('layouts.app')

@section('title', 'Crear Moneda')
@section('header', 'Crear Moneda')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Crear Moneda</div>

                <div class="card-body">
                    <form method="POST" action="{{ route('nomencladores.currencies.store') }}">
                        @csrf

                        <div class="form-group row">
                            <label for="Moneda" class="col-md-4 col-form-label text-md-right">Moneda</label>

                            <div class="col-md-6">
                                <input id="Moneda" type="text" class="form-control @error('Moneda') is-invalid @enderror" name="Moneda" value="{{ old('Moneda') }}" required autocomplete="Moneda" autofocus>

                                @error('Moneda')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="form-group row mb-0">
                            <div class="col-md-6 offset-md-4">
                                <button type="submit" class="btn btn-primary">
                                    Crear Moneda
                                </button>
                                <a href="{{ route('nomencladores.currencies.index') }}" class="btn btn-secondary">Cancelar</a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection