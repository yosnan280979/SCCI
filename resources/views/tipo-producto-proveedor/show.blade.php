@extends('layouts.app')

@section('title', 'Detalle de Relación Tipo Producto-Proveedor')

@section('content')
<div class="container-fluid">
    @include('partials.messages')

    <div class="card">
        <div class="card-header">
            <h3>Detalle de Relación</h3>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <p><strong>Tipo Producto:</strong> {{ $item->tipoProducto?->{'Tipo Producto'} ?? 'N/A' }}</p>
                    <p><strong>ID Tipo Producto:</strong> {{ $item->{'Id Tipo Producto'} }}</p>
                </div>
                <div class="col-md-6">
                    <p><strong>Proveedor:</strong> {{ $item->proveedor?->Proveedor ?? 'N/A' }}</p>
                    <p><strong>ID Proveedor:</strong> {{ $item->{'Id Proveedor'} }}</p>
                </div>
            </div>

            <div class="row mt-3">
                <div class="col-md-12">
                    <p><strong>Datos / Contacto del proveedor:</strong></p>
                    <div class="border p-3">
                        @if($item->tiene_datos_reales)
                            {{ $item->Datos }}
                        @else
                            <span class="text-muted fst-italic">{{ $item->datos_con_fallback }}</span>
                            <small class="text-muted d-block mt-1">
                                <em>(Este registro no tiene datos propios; se muestra la información de contacto del proveedor)</em>
                            </small>
                        @endif
                    </div>
                </div>
            </div>

            <div class="mt-3">
                <a href="{{ route('tipo-producto-proveedor.index') }}" class="btn btn-secondary">Volver</a>
                <a href="{{ route('tipo-producto-proveedor.edit', ['idTipoProducto' => $item->{'Id Tipo Producto'}, 'idProveedor' => $item->{'Id Proveedor'}]) }}" class="btn btn-warning">Editar</a>
                <form action="{{ route('tipo-producto-proveedor.destroy', ['idTipoProducto' => $item->{'Id Tipo Producto'}, 'idProveedor' => $item->{'Id Proveedor'}]) }}" method="POST" style="display:inline-block">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger" onclick="return confirm('¿Eliminar esta relación?')">Eliminar</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection