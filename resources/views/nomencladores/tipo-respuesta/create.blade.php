@extends('layouts.app')

@section('title', 'Crear Tipo de Respuesta')
@section('header', 'Crear Tipo de Respuesta')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="mb-0">Crear Tipo de Respuesta</h3>
                </div>
                <div class="card-body">
                    <form action="{{ route('nomencladores.tipo-respuesta.store') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label for="Tipo Respuesta" class="form-label">Tipo de Respuesta *</label>
                            <input type="text" class="form-control @error('Tipo Respuesta') is-invalid @enderror" 
                                   id="Tipo Respuesta" name="Tipo Respuesta" 
                                   value="{{ old('Tipo Respuesta') }}" 
                                   placeholder="Ej: Aceptada, Rechazada, Pendiente" required>
                            @error('Tipo Respuesta')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="mt-3">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Guardar
                            </button>
                            <a href="{{ route('nomencladores.tipo-respuesta.index') }}" class="btn btn-secondary">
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