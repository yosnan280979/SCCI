@extends('layouts.app')

@section('title', 'Editar País por Proveedor')

@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="card-header">
            <h3>Editar Relación País-Proveedor #{{ $item->Id }}</h3>
        </div>
        <div class="card-body">
            <form action="{{ route('paises-proveedor.update', $item->Id) }}" method="POST">
                @csrf
                @method('PUT')
                
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="Id_proveedor" class="form-label">Proveedor</label>
                        <select class="form-select" id="Id_proveedor" name="Id_proveedor">
                            <option value="">Seleccionar Proveedor</option>
                            @foreach($proveedores as $proveedor)
                                <option value="{{ $proveedor->{'Id Proveedor'} }}" 
                                    {{ $item->Id_proveedor == $proveedor->{'Id Proveedor'} ? 'selected' : '' }}>
                                    {{ $proveedor->Proveedor }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label for="Id_Pais" class="form-label">País</label>
                        <select class="form-select" id="Id_Pais" name="Id_Pais">
                            <option value="">Seleccionar País</option>
                            @foreach($paises as $pais)
                                <option value="{{ $pais->{'Id País'} }}" 
                                    {{ $item->Id_Pais == $pais->{'Id País'} ? 'selected' : '' }}>
                                    {{ $pais->País }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
                
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="Oficina" class="form-label">Oficina *</label>
                        <select class="form-select" id="Oficina" name="Oficina" required>
                            <option value="1" {{ $item->Oficina == 1 ? 'selected' : '' }}>Sí</option>
                            <option value="0" {{ $item->Oficina == 0 ? 'selected' : '' }}>No</option>
                        </select>
                    </div>
                </div>
                
                <div class="d-flex justify-content-between">
                    <a href="{{ route('paises-proveedor.index') }}" class="btn btn-secondary">Cancelar</a>
                    <button type="submit" class="btn btn-primary">Actualizar</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection