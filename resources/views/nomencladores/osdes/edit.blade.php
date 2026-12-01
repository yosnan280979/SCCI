@extends('layouts.app')

@section('title', 'Editar Osde')
@section('header', 'Editar Osde')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Editar Osde</div>

                <div class="card-body">
                    {{-- Fix: Use the actual field name --}}
                    <form method="POST" action="{{ route('nomencladores.osde.update', $osde->{'Id Osde'}) }}">
                        @csrf
                        @method('PUT')

                        <div class="form-group row">
                            <label for="OSDE" class="col-md-4 col-form-label text-md-right">OSDE</label>

                            <div class="col-md-6">
                                <input id="OSDE" type="text" class="form-control @error('OSDE') is-invalid @enderror" name="OSDE" value="{{ old('OSDE', $osde->{'OSDE'}) }}" required autocomplete="OSDE" autofocus>

                                @error('OSDE')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="MICONS" class="col-md-4 col-form-label text-md-right">MICONS</label>

                            <div class="col-md-6">
                                <select id="MICONS" class="form-control @error('MICONS') is-invalid @enderror" name="MICONS" >
                                    <option value="1" {{ (old('MICONS', $osde->{'MICONS'}) == 1) ? 'selected' : '' }}>Sí</option>
                                    <option value="0" {{ (old('MICONS', $osde->{'MICONS'}) == 0) ? 'selected' : '' }}>No</option>
                                </select>

                                @error('MICONS')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="form-group row mb-0">
                            <div class="col-md-6 offset-md-4">
                                <button type="submit" class="btn btn-primary">
                                    Actualizar osde
                                </button>
                                <a href="{{ route('nomencladores.osde.index') }}" class="btn btn-secondary">Cancelar</a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection