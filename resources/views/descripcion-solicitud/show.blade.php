@extends('layouts.app')

@section('title', 'Detalle de Descripción')

@section('content')
<div class="container-fluid">
    @include('partials.messages')
    
    <div class="card">
        <div class="card-header">
            <h3>Detalle de Descripción #{{ $descripcion->Id }}</h3>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <p><strong>Solicitud:</strong> {{ $descripcion->solicitud?->{'No Solicitud'} }}</p>
                    <p><strong>Producto:</strong> {{ $descripcion->Producto }}</p>
                    <p><strong>Unidad de Medida:</strong> {{ $descripcion->UM }}</p>
                    <p><strong>Cantidad:</strong> {{ $descripcion->Cantidad }}</p>
                </div>
                <div class="col-md-6">
                    <p><strong>Precio USD:</strong> {{ number_format($descripcion->{'Precio USD'}, 2) }}</p>
                    <p><strong>Precio Moneda Proveedor:</strong> {{ $descripcion->{'Precio Mon Prov'} ? number_format($descripcion->{'Precio Mon Prov'}, 2) : 'N/A' }}</p>
                    <p><strong>Moneda:</strong> {{ $descripcion->moneda?->Moneda ?? 'N/A' }}</p>
                </div>
            </div>
            
            <div class="mt-3">
                <a href="{{ route('descripcion-solicitud.index') }}" class="btn btn-secondary">Volver</a>
                <a href="{{ route('descripcion-solicitud.edit', $descripcion->Id) }}" class="btn btn-warning">Editar</a>
                <form action="{{ route('descripcion-solicitud.destroy', $descripcion->Id) }}" method="POST" style="display:inline-block">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger" onclick="return confirm('¿Eliminar esta descripción?')">Eliminar</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection