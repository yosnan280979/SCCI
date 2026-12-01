@extends('layouts.app')

@section('title', 'Crear País por Proveedor')

@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="card-header">
            <h3>Crear Nueva Relación País-Proveedor</h3>
        </div>
        <div class="card-body">
            <form action="{{ route('paises-proveedor.store') }}" method="POST">
                @csrf
                
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="Id_proveedor" class="form-label">Proveedor</label>
                        <select class="form-select" id="Id_proveedor" name="Id_proveedor">
                            <option value="">Seleccionar Proveedor</option>
                            @foreach($proveedores as $proveedor)
                                <option value="{{ $proveedor->{'Id Proveedor'} }}">{{ $proveedor->Proveedor }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label for="Id_Pais" class="form-label">País</label>
                        <select class="form-select" id="Id_Pais" name="Id_Pais">
                            <option value="">Seleccionar País</option>
                            @foreach($paises as $pais)
                                <option value="{{ $pais->{'Id País'} }}">{{ $pais->País }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="Oficina" class="form-label">Oficina *</label>
                        <select class="form-select" id="Oficina" name="Oficina" required>
                            <option value="1">Sí</option>
                            <option value="0">No</option>
                        </select>
                    </div>
                </div>
                
                <div class="d-flex justify-content-between">
                    <a href="{{ route('paises-proveedor.index') }}" class="btn btn-secondary">Cancelar</a>
                    <button type="submit" class="btn btn-primary">Guardar</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection