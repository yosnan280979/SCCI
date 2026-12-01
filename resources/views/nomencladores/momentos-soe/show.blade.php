@extends('layouts.app')

@section('title', 'Ver Momento SOE')

@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="card-header">
            <h3>Detalles del Momento SOE #{{ $momentoSOE->{'Id MomentoSOE'} }}</h3>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <p><strong>ID:</strong> {{ $momentoSOE->{'Id MomentoSOE'} }}</p>
                    <p><strong>Momento SOE:</strong> {{ $momentoSOE->{'Momento SOE'} }}</p>
                </div>
            </div>
            
            <div class="mt-3">
                <a href="{{ route('nomencladores.momento-soe.index') }}" class="btn btn-secondary">Volver</a>
                <a href="{{ route('nomencladores.momento-soe.edit', $momentoSOE->{'Id MomentoSOE'}) }}" class="btn btn-warning">Editar</a>
                <form action="{{ route('nomencladores.momento-soe.destroy', $momentoSOE->{'Id MomentoSOE'}) }}" method="POST" style="display:inline-block">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger" onclick="return confirm('¿Eliminar este Momento SOE?')">Eliminar</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection