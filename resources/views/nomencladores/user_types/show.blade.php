@extends('layouts.app')

@section('title', 'Detalle Tipo de Usuario')

@section('content')
<div class="container-fluid">
    @include('partials.messages')
    
    <div class="card">
        <div class="card-header">
            <h3>Detalle Tipo de Usuario #{{ $userType->{'Id Tipo Usuario'} }}</h3>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <p><strong>ID:</strong> {{ $userType->{'Id Tipo Usuario'} }}</p>
                    <p><strong>Tipo de Usuario:</strong> {{ $userType->{'Tipo Usuario'} }}</p>
                </div>
            </div>
            
            <div class="mt-3">
                <a href="{{ route('nomencladores.user-types.index') }}" class="btn btn-secondary">Volver</a>
                @if(auth()->user()->userType->{'Id Tipo Usuario'} != 3)
                    <a href="{{ route('nomencladores.user-types.edit', $userType->{'Id Tipo Usuario'}) }}" class="btn btn-warning">Editar</a>
                    <form action="{{ route('nomencladores.user-types.destroy', $userType->{'Id Tipo Usuario'}) }}" method="POST" style="display:inline-block">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger" onclick="return confirm('¿Eliminar este tipo de usuario?')">Eliminar</button>
                    </form>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection