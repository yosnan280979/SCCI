@extends('layouts.app')

@section('title', 'Editar Relación Tipo Producto-Proveedor')

@section('content')
<div class="container-fluid">
    @include('partials.messages')
    
    <div class="card">
        <div class="card-header">
            <h3>Editar Relación</h3>
        </div>
        <div class="card-body">
            <form action="{{ route('tipo-producto-proveedor.update', ['idTipoProducto' => $item->{'Id Tipo Producto'}, 'idProveedor' => $item->{'Id Proveedor'}]) }}" method="POST">
                @csrf
                @method('PUT')
                
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="Id Tipo Producto" class="form-label">Tipo Producto *</label>
                        <select class="form-select" id="Id Tipo Producto" name="Id Tipo Producto" required>
                            <option value="">Seleccionar Tipo Producto</option>
                            @foreach($tiposProductos as $tipo)
                                <option value="{{ $tipo->{'Id Tipo Producto'} }}" 
                                    {{ $item->{'Id Tipo Producto'} == $tipo->{'Id Tipo Producto'} ? 'selected' : '' }}>
                                    {{ $tipo->{'Tipo Producto'} }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label for="Id Proveedor" class="form-label">Proveedor *</label>
                        <select class="form-select" id="Id Proveedor" name="Id Proveedor" required>
                            <option value="">Seleccionar Proveedor</option>
                            @foreach($proveedores as $proveedor)
                                <option value="{{ $proveedor->{'Id Proveedor'} }}" 
                                    {{ $item->{'Id Proveedor'} == $proveedor->{'Id Proveedor'} ? 'selected' : '' }}>
                                    {{ $proveedor->Proveedor ?: ('Proveedor #'.$proveedor->{'Id Proveedor'}) }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
                
                <div class="row mb-3">
                    <div class="col-md-12">
                        <label for="Datos" class="form-label">Datos</label>
                        <textarea class="form-control" id="Datos" name="Datos" rows="3">{{ $item->Datos }}</textarea>
                    </div>
                </div>
                
                <div class="d-flex justify-content-between">
                    <a href="{{ route('tipo-producto-proveedor.index') }}" class="btn btn-secondary">Cancelar</a>
                    <button type="submit" class="btn btn-primary">Actualizar Relación</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection