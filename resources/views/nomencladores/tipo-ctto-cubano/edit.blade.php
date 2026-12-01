@extends('layouts.app')

@section('title', 'Editar Tipo de Contrato Cubano')
@section('header', 'Editar Tipo de Contrato Cubano')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="mb-0">Editar Tipo de Contrato Cubano</h3>
                </div>
                <div class="card-body">
                    <form action="{{ route('nomencladores.tipo-ctto-cubano.update', $tipo->{'Id Tipo Ctto'}) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="mb-3">
                            <label for="Tipo Ctto" class="form-label">Tipo de Contrato Cubano *</label>
                            <input type="text" class="form-control @error('Tipo Ctto') is-invalid @enderror" 
                                   id="Tipo Ctto" name="Tipo Ctto" 
                                   value="{{ old('Tipo Ctto', $tipo->{'Tipo Ctto'}) }}" 
                                   placeholder="Ej: Contrato de Servicios" required>
                            @error('Tipo Ctto')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="mt-3">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Actualizar
                            </button>
                            <a href="{{ route('nomencladores.tipo-ctto-cubano.index') }}" class="btn btn-secondary">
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