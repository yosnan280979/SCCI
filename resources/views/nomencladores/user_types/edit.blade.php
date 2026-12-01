@extends('layouts.app')

@section('title', 'Editar Tipo de Usuario')

@section('content')
<div class="container-fluid">
    @include('partials.messages')
    
    <div class="card">
        <div class="card-header">
            <h3>Editar Tipo de Usuario #{{ $userType->{'Id Tipo Usuario'} }}</h3>
        </div>
        <div class="card-body">
            <form action="{{ route('nomencladores.user-types.update', $userType->{'Id Tipo Usuario'}) }}" method="POST">
                @csrf
                @method('PUT')
                
                <div class="mb-3">
                    <label for="Tipo Usuario" class="form-label">Tipo de Usuario *</label>
                    <input type="text" class="form-control" id="Tipo Usuario" name="Tipo Usuario" 
                           value="{{ old('Tipo Usuario', $userType->{'Tipo Usuario'}) }}" required>
                </div>
                
                <div class="d-flex justify-content-between">
                    <a href="{{ route('nomencladores.user-types.show', $userType->{'Id Tipo Usuario'}) }}" class="btn btn-secondary">Cancelar</a>
                    <button type="submit" class="btn btn-primary">Actualizar Tipo de Usuario</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection