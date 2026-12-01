@extends('layouts.app')

@section('title', 'Detalle de Momento CC')

@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="card-header">
            <h3>Detalle de Momento CC #{{ $momentoCC->{'Id MomentoCC'} }}</h3>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <p><strong>ID:</strong> {{ $momentoCC->{'Id MomentoCC'} }}</p>
                    <p><strong>Momento CC:</strong> {{ $momentoCC->{'Momento CC'} }}</p>
                </div>
            </div>
            
            <div class="mt-3">
                <a href="{{ route('nomencladores.momento-cc.index') }}" class="btn btn-secondary">Volver al Listado</a>
                <a href="{{ route('nomencladores.momento-cc.edit', $momentoCC->{'Id MomentoCC'}) }}" class="btn btn-warning">Editar</a>
                <form action="{{ route('nomencladores.momento-cc.destroy', $momentoCC->{'Id MomentoCC'}) }}" method="POST" style="display:inline-block">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger" onclick="return confirm('¿Eliminar este Momento CC?')">Eliminar</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection