@extends('layouts.app')

@section('title', 'Crear Banco')
@section('header', 'Crear Banco')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="mb-0">Crear Banco</h3>
                </div>
                <div class="card-body">
                    <form action="{{ route('nomencladores.bancos.store') }}" method="POST">
                        @csrf
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="Banco" class="form-label">Nombre del Banco *</label>
                                    <input type="text" class="form-control @error('Banco') is-invalid @enderror" 
                                           id="Banco" name="Banco" 
                                           value="{{ old('Banco') }}" 
                                           placeholder="Ej: Banco Nacional de Cuba" required>
                                    @error('Banco')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="Id País" class="form-label">País</label>
                                    <select class="form-control @error('Id País') is-invalid @enderror" 
                                            id="Id País" name="Id País">
                                        <option value="">Seleccionar país...</option>
                                        @foreach($paises as $pais)
                                        <option value="{{ $pais->{'Id País'} }}" 
                                            {{ old('Id País') == $pais->{'Id País'} ? 'selected' : '' }}>
                                            {{ $pais->{'País'} }}
                                        </option>
                                        @endforeach
                                    </select>
                                    @error('Id País')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        
                        <div class="mt-3">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Guardar
                            </button>
                            <a href="{{ route('nomencladores.bancos.index') }}" class="btn btn-secondary">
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