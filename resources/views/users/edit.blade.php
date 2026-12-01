@extends('layouts.app')

@section('title', 'Editar Usuario')

@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="card-header">
            <h3>Editar Usuario: {{ $user->Usuario }}</h3>
        </div>
        <div class="card-body">
            <form action="{{ route('usuarios.update', $user->Usuario) }}" method="POST">
                @csrf
                @method('PUT')
                
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="Usuario" class="form-label">Usuario *</label>
                        <input type="text" class="form-control" id="Usuario" name="Usuario" 
                               value="{{ old('Usuario', $user->Usuario) }}" required>
                        @error('Usuario')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label for="password" class="form-label">Contraseña (dejar en blanco para no cambiar)</label>
                        <input type="password" class="form-control" id="password" name="password">
                        <small class="text-muted">Mínimo 6 caracteres</small>
                        @error('password')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="Correo" class="form-label">Correo electrónico</label>
                        <input type="email" class="form-control" id="Correo" name="Correo" value="{{ old('Correo', $user->Correo) }}">
                        <label for="nombre_completo" class="form-label">Nombre Completo *</label>
                        <input type="text" class="form-control" id="nombre_completo" name="nombre_completo" 
                               value="{{ old('nombre_completo', $user->{'Nombre completo'}) }}" required>
                        @error('nombre_completo')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label for="id_tipo_usuario" class="form-label">Tipo de Usuario *</label>
                        <select class="form-select" id="id_tipo_usuario" name="id_tipo_usuario" required>
                            <option value="">Seleccionar Tipo</option>
                            @foreach($userTypes as $type)
                                <option value="{{ $type->{'Id Tipo Usuario'} }}" 
                                    {{ (old('id_tipo_usuario', $user->{'Id Tipo Usuario'}) == $type->{'Id Tipo Usuario'}) ? 'selected' : '' }}>
                                    {{ $type->{'Tipo Usuario'} }}
                                </option>
                            @endforeach
                        </select>
                        @error('id_tipo_usuario')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                
                <div class="row mb-3">
                    <div class="col-md-4">
                        <label for="id_area" class="form-label">Área</label>
                        <select class="form-select" id="id_area" name="id_area">
                            <option value="">Sin Área</option>
                            @foreach($areas as $area)
                                <option value="{{ $area->{'Id Area'} }}" 
                                    {{ (old('id_area', $user->{'Id Area'}) == $area->{'Id Area'}) ? 'selected' : '' }}>
                                    {{ $area->{'Area'} }}
                                </option>
                            @endforeach
                        </select>
                        @error('id_area')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-4">
                        <label for="id_especialista" class="form-label">Especialista</label>
                        <select class="form-select" id="id_especialista" name="id_especialista">
                            <option value="">Sin Especialista</option>
                            @foreach($specialists as $specialist)
                                <option value="{{ $specialist->{'Id especialista'} }}" 
                                    {{ (old('id_especialista', $user->{'Id Especialista'}) == $specialist->{'Id especialista'}) ? 'selected' : '' }}>
                                    {{ $specialist->{'Especialista'} }}
                                </option>
                            @endforeach
                        </select>
                        @error('id_especialista')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-4">
                        <label for="Activo" class="form-label">Estado *</label>
                        <select class="form-select" id="Activo" name="Activo" required>
                            <option value="1" {{ (old('Activo', $user->Activo) == 1) ? 'selected' : '' }}>Activo</option>
                            <option value="0" {{ (old('Activo', $user->Activo) == 0) ? 'selected' : '' }}>Inactivo</option>
                        </select>
                        @error('Activo')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                
                <div class="d-flex justify-content-between">
                    <a href="{{ route('usuarios.index') }}" class="btn btn-secondary">Cancelar</a>
                    <button type="submit" class="btn btn-primary">Actualizar Usuario</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Validación del formulario
    const form = document.querySelector('form');
    form.addEventListener('submit', function(e) {
        const password = document.getElementById('password').value;
        if (password !== '' && password.length < 6) {
            e.preventDefault();
            alert('La contraseña debe tener al menos 6 caracteres');
            return false;
        }
    });
});
</script>
@endsection