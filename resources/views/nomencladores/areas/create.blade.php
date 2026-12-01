@extends('layouts.app')

@section('title', 'Crear Area')
@section('header', 'Crear Area')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Crear Area</div>

                <div class="card-body">
                    <form method="POST" action="{{ route('nomencladores.areas.store') }}">
                        @csrf

                        <div class="form-group row">
                            <label for="Area" class="col-md-4 col-form-label text-md-right">Area</label>

                            <div class="col-md-6">
                                <input id="Area" type="text" class="form-control @error('Area') is-invalid @enderror" name="Area" value="{{ old('Area') }}" required autocomplete="Area" autofocus>

                                @error('Area')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="form-group row mb-0">
                            <div class="col-md-6 offset-md-4">
                                <button type="submit" class="btn btn-primary">
                                    Crear area
                                </button>
                                <a href="{{ route('nomencladores.areas.index') }}" class="btn btn-secondary">Cancelar</a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection