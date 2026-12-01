@extends('layouts.app')

@section('title', 'Detalle Salida al Mercado')

@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Salida #{{ $item->Id }}</h5>
            <div class="d-flex gap-2">
                <a href="{{ route('operaciones.edit', $item->Id) }}" class="btn btn-warning btn-sm">✏️ Editar</a>
                <form action="{{ route('operaciones.destroy', $item->Id) }}" method="POST" style="display:inline">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar esta salida?')">🗑️ Eliminar</button>
                </form>
                <a href="{{ route('operaciones.index') }}" class="btn btn-secondary btn-sm">⬅️ Volver</a>
            </div>
        </div>
        <div class="card-body">
            <table class="table table-bordered table-sm">
                <tr><th>ID</th><td>{{ $item->Id }}</td></tr>
                <tr><th>Usuario</th><td>{{ $item->user->{'Nombre completo'} ?? $item->Usuario }}</td></tr>
                <tr><th>No. Solicitud</th><td>{{ $item->{'No Solicitud'} }}</td></tr>
                <tr><th>Año Solicitud</th><td>{{ $item->añosol }}</td></tr>
                <tr><th>Tipo Producto</th><td>{{ $item->tipoProducto->{'Tipo Producto'} ?? '' }}</td></tr>
                <tr><th>Proveedor</th><td>{{ $item->proveedor->Proveedor ?? '' }}</td></tr>
                <tr><th>Momento</th><td>{{ $item->Momento ? \Carbon\Carbon::parse($item->Momento)->format('d/m/Y H:i') : '' }}</td></tr>
                <!-- Datos de contacto del proveedor -->
                @if($item->proveedor)
                <tr><td colspan="2" class="fw-bold bg-light">Información del Proveedor</td></tr>
                <tr><th>Correo Cuba</th><td>{{ $item->proveedor->{'Correo Cuba'} ?? 'N/A' }}</td></tr>
                <tr><th>Teléfono Cuba</th><td>{{ $item->proveedor->{'Telef Cuba'} ?? 'N/A' }}</td></tr>
                <tr><th>Correo Matriz</th><td>{{ $item->proveedor->{'Correo Cmatriz'} ?? 'N/A' }}</td></tr>
                <tr><th>Teléfono Matriz</th><td>{{ $item->proveedor->{'Telef Cmatriz'} ?? 'N/A' }}</td></tr>
                @endif
            </table>
        </div>
    </div>
</div>
@endsection