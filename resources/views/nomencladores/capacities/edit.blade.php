@extends('layouts.app')

@section('title', 'Editar Capacidad')
@section('header', 'Editar Capacidad')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="mb-0">Editar Capacidad</h3>
                </div>
                <div class="card-body">
                    <form action="{{ route('nomencladores.capacities.update', $capacidad->{'Id Capacidad'}) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="Capacidad" class="form-label">Capacidad *</label>
                                    <input type="text" class="form-control @error('Capacidad') is-invalid @enderror" 
                                           id="Capacidad" name="Capacidad" 
                                           value="{{ old('Capacidad', $capacidad->Capacidad) }}" 
                                           placeholder="Ej: ABC" maxlength="3" required>
                                    <small class="form-text text-muted">Máximo 3 caracteres</small>
                                    @error('Capacidad')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="Descripcion" class="form-label">Descripción *</label>
                                    <input type="text" class="form-control @error('Descripcion') is-invalid @enderror" 
                                           id="Descripcion" name="Descripcion" 
                                           value="{{ old('Descripcion', $capacidad->Descripcion) }}" 
                                           placeholder="Ej: Capacidad de Ejemplo" maxlength="50" required>
                                    <small class="form-text text-muted">Máximo 50 caracteres</small>
                                    @error('Descripcion')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        
                        <div class="mt-3">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Actualizar
                            </button>
                            <a href="{{ route('nomencladores.capacities.index') }}" class="btn btn-secondary">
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