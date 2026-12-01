@extends('layouts.app')

@section('title', 'Crear País')
@section('header', 'Crear País')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            @include('partials.messages')

            <div class="card">
                <div class="card-header">
                    <h3 class="mb-0">Crear País</h3>
                </div>
                <div class="card-body">
                    <form action="{{ route('nomencladores.paises.store') }}" method="POST">
                        @csrf
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="Id País" class="form-label">ID *</label>
                                    <input type="number" class="form-control @error('Id País') is-invalid @enderror" 
                                           id="Id País" name="Id País" 
                                           value="{{ old('Id País') }}" 
                                           placeholder="Ingrese el ID numérico" required>
                                    @error('Id País')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="País" class="form-label">Nombre del País *</label>
                                    <input type="text" class="form-control @error('País') is-invalid @enderror" 
                                           id="País" name="País" 
                                           value="{{ old('País') }}" 
                                           placeholder="Ej: Cuba" required>
                                    @error('País')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        
                        <div class="mt-3">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Guardar
                            </button>
                            <a href="{{ route('nomencladores.paises.index') }}" class="btn btn-secondary">
                                <i class="fas fa-times"></i> Cancelar
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection