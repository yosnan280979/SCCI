@extends('layouts.app')

@section('title', 'Detalle de Especialista')

@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="card-header">
            <h3>Detalle de Especialista #{{ $specialist->{'Id especialista'} }}</h3>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <p><strong>ID:</strong> {{ $specialist->{'Id especialista'} }}</p>
                    <p><strong>Especialista:</strong> {{ $specialist->Especialista }}</p>
                    <p><strong>Correo:</strong> {{ $specialist->Correo ?? 'N/A' }}</p>
                    <p><strong>Activo:</strong> {{ $specialist->Activos ? 'Sí' : 'No' }}</p>
                </div>
                <div class="col-md-6">
                    <p><strong>ID Tutor:</strong> {{ $specialist->{'Id Tutor'} ?? 'No tiene' }}</p>
                </div>
            </div>
            
            <div class="mt-3">
                <a href="{{ route('nomencladores.specialists.index') }}" class="btn btn-secondary">Volver</a>
                <a href="{{ route('nomencladores.specialists.edit', $specialist->{'Id especialista'}) }}" class="btn btn-warning">Editar</a>
                <form action="{{ route('nomencladores.specialists.destroy', $specialist->{'Id especialista'}) }}" method="POST" style="display:inline-block">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger" onclick="return confirm('¿Eliminar este especialista?')">Eliminar</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection