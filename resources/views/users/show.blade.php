@extends('layouts.app')

@section('title', 'Detalles del Usuario')

@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="card-header">
            <h3>Detalles del Usuario: {{ $user->Usuario }}</h3>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <p><strong>Usuario:</strong> {{ $user->Usuario }}</p>
                    <p><strong>Nombre Completo:</strong> {{ $user->{'Nombre completo'} }}</p>
                    <p><strong>Correo:</strong> {{ $user->Correo ?? 'N/A' }}</p>
                    <p><strong>Tipo de Usuario:</strong> {{ $user->userType ? $user->userType->{'Tipo Usuario'} : 'N/A' }}</p>
                </div>
                <div class="col-md-6">
                    <p><strong>Área:</strong> {{ $user->area ? $user->area->{'Area'} : 'N/A' }}</p>
                    <p><strong>Especialista:</strong> {{ $user->specialist ? $user->specialist->{'Especialista'} : 'N/A' }}</p>
                    <p><strong>Estado:</strong> 
                        @if($user->Activo)
                            <span class="badge bg-success">Activo</span>
                        @else
                            <span class="badge bg-danger">Inactivo</span>
                        @endif
                    </p>
                </div>
            </div>
            
            <div class="mt-3">
                <a href="{{ route('usuarios.index') }}" class="btn btn-secondary">Volver</a>
                <a href="{{ route('usuarios.edit', $user->Usuario) }}" class="btn btn-warning">Editar</a>
                <form action="{{ route('usuarios.destroy', $user->Usuario) }}" method="POST" style="display:inline-block">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger" onclick="return confirm('¿Eliminar este usuario?')">Eliminar</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection