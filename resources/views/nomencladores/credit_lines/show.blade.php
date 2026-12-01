@extends('layouts.app')

@section('title', 'Detalle de Línea de Crédito')

@section('content')
<div class="container-fluid">
    @include('partials.messages')
    
    <div class="card">
        <div class="card-header">
            <h3>Detalle de Línea de Crédito #{{ $creditLine->{'Id Lineacredito'} }}</h3>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <p><strong>ID:</strong> {{ $creditLine->{'Id Lineacredito'} }}</p>
                    <p><strong>Línea de Crédito:</strong> {{ $creditLine->{'Linea de Crédito'} }}</p>
                </div>
            </div>
            
            <div class="mt-3">
                <a href="{{ route('nomencladores.credit-lines.index') }}" class="btn btn-secondary">Volver</a>
                <a href="{{ route('nomencladores.credit-lines.edit', $creditLine->{'Id Lineacredito'}) }}" class="btn btn-warning">Editar</a>
                <form action="{{ route('nomencladores.credit-lines.destroy', $creditLine->{'Id Lineacredito'}) }}" method="POST" style="display:inline-block">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger" onclick="return confirm('¿Eliminar esta línea de crédito?')">Eliminar</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection