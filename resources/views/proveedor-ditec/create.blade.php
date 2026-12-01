@extends('layouts.app')

@section('header', 'Nueva Relación Proveedor-DITEC')

@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="card-header">
            <h5>Crear Nueva Relación Proveedor-DITEC</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('proveedor-ditec.store') }}" method="POST">
                @csrf
                
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="Id_DITEC" class="form-label">DITEC *</label>
                        <select name="Id_DITEC" id="Id_DITEC" class="form-control select2" required>
                            <option value="">Seleccionar DITEC</option>
                            @foreach($ditecs as $ditec)
                                <option value="{{ $ditec->{'Id Ditec'} }}">
                                    {{ $ditec->{'No DITEC'} }} - {{ $ditec->Producto }} ({{ $ditec->Fabricante }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div class="col-md-6">
                        <label for="Id_Proveedor" class="form-label">Proveedor *</label>
                        <select name="Id_Proveedor" id="Id_Proveedor" class="form-control select2" required>
                            <option value="">Seleccionar Proveedor</option>
                            @foreach($proveedores as $prov)
                                <option value="{{ $prov->{'Id Proveedor'} }}">
                                    {{ $prov->Proveedor }} ({{ $prov->{'País'} ?? 'N/A' }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="d-flex justify-content-between">
                    <a href="{{ route('proveedor-ditec.index') }}" class="btn btn-secondary">Cancelar</a>
                    <button type="submit" class="btn btn-primary">Guardar</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    $('.select2').select2({
        theme: 'bootstrap-5',
        placeholder: 'Seleccione una opción'
    });
});
</script>
@endsection
