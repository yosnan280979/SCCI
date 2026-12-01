@extends('layouts.app')

@section('title', 'Crear Fuente de Financiamiento')
@section('header', 'Crear Fuente de Financiamiento')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="mb-0">Crear Fuente de Financiamiento</h3>
                </div>
                <div class="card-body">
                    <form action="{{ route('nomencladores.financing-sources.store') }}" method="POST">
                        @csrf
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="Fuente Financiamiento" class="form-label">Fuente de Financiamiento *</label>
                                    <input type="text" class="form-control @error('Fuente Financiamiento') is-invalid @enderror" 
                                           id="Fuente Financiamiento" name="Fuente Financiamiento" 
                                           value="{{ old('Fuente Financiamiento') }}" 
                                           placeholder="Ej: Fondo Nacional de Desarrollo" required>
                                    @error('Fuente Financiamiento')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="CT" class="form-label">CT *</label>
                                    <select class="form-control @error('CT') is-invalid @enderror" 
                                            id="CT" name="CT" required>
                                        <option value="">Seleccionar...</option>
                                        <option value="1" {{ old('CT') == '1' ? 'selected' : '' }}>Sí</option>
                                        <option value="0" {{ old('CT') == '0' ? 'selected' : '' }}>No</option>
                                    </select>
                                    @error('CT')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        
                        <div class="mt-3">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Guardar
                            </button>
                            <a href="{{ route('nomencladores.financing-sources.index') }}" class="btn btn-secondary">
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