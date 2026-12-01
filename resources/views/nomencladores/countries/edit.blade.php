@extends('layouts.app')

@section('title', 'Editar País')
@section('header', 'Editar País')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            {{-- Mostrar mensajes globales --}}
            @include('partials.messages')

            {{-- Mostrar errores de validación si existen --}}
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="card">
                <div class="card-header">
                    <h3 class="mb-0">Editar País</h3>
                </div>
                <div class="card-body">
                    <form action="{{ route('nomencladores.paises.update', $pais->{'Id País'}) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="Id País" class="form-label">ID</label>
                                    <input type="text" class="form-control" 
                                           id="Id País" 
                                           value="{{ $pais->{'Id País'} }}" 
                                           disabled>
                                    <small class="form-text text-muted">El ID no se puede modificar</small>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="País" class="form-label">Nombre del País *</label>
                                    <input type="text" class="form-control @error('País') is-invalid @enderror" 
                                           id="País" name="País" 
                                           value="{{ old('País', $pais->{'País'}) }}" 
                                           placeholder="Ej: Cuba" required>
                                    @error('País')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        
                        <div class="mt-3">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Actualizar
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