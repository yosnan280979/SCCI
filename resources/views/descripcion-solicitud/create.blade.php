@extends('layouts.app')

@section('title', 'Crear Descripción de Solicitud')

@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="card-header">
            <h3>Crear Nueva Descripción</h3>
        </div>
        <div class="card-body">
            <form action="{{ route('descripcion-solicitud.store') }}" method="POST">
                @csrf
                
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="Id Solicitud" class="form-label">Solicitud *</label>
                        <select class="form-select" id="Id Solicitud" name="Id Solicitud" required>
                            <option value="">Seleccionar Solicitud</option>
                            @foreach($solicitudes as $solicitud)
                                <option value="{{ $solicitud->{'Id Solicitud'} }}">{{ $solicitud->{'No Solicitud'} }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label for="Producto" class="form-label">Producto *</label>
                        <input type="text" class="form-control" id="Producto" name="Producto" required>
                    </div>
                </div>
                
                <div class="row mb-3">
                    <div class="col-md-4">
                        <label for="UM" class="form-label">Unidad de Medida *</label>
                        <input type="text" class="form-control" id="UM" name="UM" required>
                    </div>
                    <div class="col-md-4">
                        <label for="Cantidad" class="form-label">Cantidad *</label>
                        <input type="number" step="0.01" class="form-control" id="Cantidad" name="Cantidad" required>
                    </div>
                    <div class="col-md-4">
                        <label for="Precio USD" class="form-label">Precio USD *</label>
                        <input type="number" step="0.01" class="form-control" id="Precio USD" name="Precio USD" required>
                    </div>
                </div>
                
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="Precio Mon Prov" class="form-label">Precio Moneda Proveedor</label>
                        <input type="number" step="0.01" class="form-control" id="Precio Mon Prov" name="Precio Mon Prov">
                    </div>
                    <div class="col-md-6">
                        <label for="Id Moneda" class="form-label">Moneda</label>
                        <select class="form-select" id="Id Moneda" name="Id Moneda">
                            <option value="">Seleccionar Moneda</option>
                            @foreach($monedas as $moneda)
                                <option value="{{ $moneda->{'Id Moneda'} }}">{{ $moneda->Moneda }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                
                <div class="d-flex justify-content-between">
                    <a href="{{ route('descripcion-solicitud.index') }}" class="btn btn-secondary">Cancelar</a>
                    <button type="submit" class="btn btn-primary">Guardar Descripción</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection