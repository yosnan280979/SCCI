@extends('layouts.app')

@section('title', 'Crear Usuario')

@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="card-header">
            <h3>Crear Nuevo Usuario</h3>
        </div>
        <div class="card-body">
            <form action="{{ route('usuarios.store') }}" method="POST">
                @csrf
                
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="Usuario" class="form-label">Usuario *</label>
                        <input type="text" class="form-control" id="Usuario" name="Usuario" required>
                        @error('Usuario')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label for="password" class="form-label">Contraseña *</label>
                        <input type="password" class="form-control" id="password" name="password" required>
                        @error('password')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="Correo" class="form-label">Correo electrónico</label>
                        <input type="email" class="form-control" id="Correo" name="Correo" value="{{ old('Correo') }}">
                        <label for="nombre_completo" class="form-label">Nombre Completo *</label>
                        <input type="text" class="form-control" id="nombre_completo" name="nombre_completo" required>
                        @error('nombre_completo')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label for="id_tipo_usuario" class="form-label">Tipo de Usuario *</label>
                        <select class="form-select" id="id_tipo_usuario" name="id_tipo_usuario" required>
                            <option value="">Seleccionar Tipo</option>
                            @foreach($userTypes as $type)
                                <option value="{{ $type->{'Id Tipo Usuario'} }}">{{ $type->{'Tipo Usuario'} }}</option>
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
                                <option value="{{ $area->{'Id Area'} }}">{{ $area->{'Area'} }}</option>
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
                                <option value="{{ $specialist->{'Id especialista'} }}">{{ $specialist->{'Especialista'} }}</option>
                            @endforeach
                        </select>
                        @error('id_especialista')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-4">
                        <label for="Activo" class="form-label">Estado *</label>
                        <select class="form-select" id="Activo" name="Activo" required>
                            <option value="1">Activo</option>
                            <option value="0">Inactivo</option>
                        </select>
                        @error('Activo')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                
                <div class="d-flex justify-content-between">
                    <a href="{{ route('usuarios.index') }}" class="btn btn-secondary">Cancelar</a>
                    <button type="submit" class="btn btn-primary">Guardar Usuario</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection