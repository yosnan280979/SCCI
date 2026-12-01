@extends('layouts.app')

@section('title', 'Crear Tipo de Operación')
@section('header', 'Crear Tipo de Operación')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="mb-0">Crear Tipo de Operación</h3>
                </div>
                <div class="card-body">
                    <form action="{{ route('nomencladores.operation-types.store') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label for="Tipo Operacion" class="form-label">Tipo de Operación *</label>
                            <input type="text" class="form-control @error('Tipo Operacion') is-invalid @enderror" 
                                   id="Tipo Operacion" name="Tipo Operacion" 
                                   value="{{ old('Tipo Operacion') }}" 
                                   placeholder="Ej: Importación" required>
                            @error('Tipo Operacion')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Guardar
                        </button>
                        <a href="{{ route('nomencladores.operation-types.index') }}" class="btn btn-secondary">
                            <i class="fas fa-times"></i> Cancelar
                        </a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection