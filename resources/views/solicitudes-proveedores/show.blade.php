@extends('layouts.app')

@section('title', 'Detalle de Solicitud Proveedor')

@section('content')
<div class="container-fluid">
    @include('partials.messages')
    
    <div class="card">
        <div class="card-header">
            <h3>Detalle de Solicitud Proveedor #{{ $solicitud->Id }}</h3>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <p><strong>ID:</strong> {{ $solicitud->Id }}</p>
                    <p><strong>Id Solicitud:</strong> {{ $solicitud->{'Id Solicitud'} }}</p>
                    <p><strong>Id Proveedor:</strong> {{ $solicitud->{'Id Proveedor'} }}</p>
                    <p><strong>Respuesta:</strong> {{ $solicitud->Respuesta ? 'Sí' : 'No' }}</p>
                    <p><strong>Fecha Oferta:</strong> {{ $solicitud->{'Fecha Oferta'} ? \Carbon\Carbon::parse($solicitud->{'Fecha Oferta'})->format('d/m/Y') : '' }}</p>
                </div>
                <div class="col-md-6">
                    <p><strong>Seleccionado:</strong> {{ $solicitud->Selecionado ? 'Sí' : 'No' }}</p>
                    <p><strong>Id Ctto:</strong> {{ $solicitud->{'Id Ctto'} ?? '' }}</p>
                    <p><strong>Observaciones:</strong> {{ $solicitud->Observaciones ?? '' }}</p>
                    <p><strong>Id Tipo Producto:</strong> {{ $solicitud->{'Id Tipo Producto'} ?? '' }}</p>
                    <p><strong>Id Tipo Respuesta:</strong> {{ $solicitud->{'Id Tipo Respuesta'} ?? '' }}</p>
                    <p><strong>Fecha Dictec:</strong> {{ $solicitud->{'Fecha Dictec'} ? \Carbon\Carbon::parse($solicitud->{'Fecha Dictec'})->format('d/m/Y') : '' }}</p>
                </div>
            </div>
            
            <div class="mt-3">
                <a href="{{ route('solicitudes-proveedores.index') }}" class="btn btn-secondary">Volver</a>
                <a href="{{ route('solicitudes-proveedores.edit', $solicitud->Id) }}" class="btn btn-warning">Editar</a>
                <form action="{{ route('solicitudes-proveedores.destroy', $solicitud->Id) }}" method="POST" style="display:inline-block">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger" onclick="return confirm('¿Eliminar esta solicitud de proveedor?')">Eliminar</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection