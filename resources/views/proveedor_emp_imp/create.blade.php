@extends('layouts.app')

@section('title','Nueva Relación Proveedor – Empresa Importadora')

@section('content')
<div class="container-fluid">
    @include('partials.messages')

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Nueva Relación</h5>
            <a href="{{ route('proveedor-emp-imp.index') }}" class="btn btn-secondary btn-sm">⬅️ Volver</a>
        </div>

        <div class="card-body">
            <form action="{{ route('proveedor-emp-imp.store') }}" method="POST">
                @csrf
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Proveedor</label>
                        <select name="Id_Proveedor" class="form-select" required>
                            <option value="">Seleccione un proveedor</option>
                            @foreach($proveedores as $prov)
                                <option value="{{ $prov->{'Id Proveedor'} }}">
                                    {{ $prov->Proveedor }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Empresa Importadora</label>
                        <select name="Id_EmpresaImportadora" class="form-select" required>
                            <option value="">Seleccione una empresa importadora</option>
                            @foreach($empresasImportadoras as $emp)
                                <option value="{{ $emp->{'Id Emp Imp'} }}">
                                    {{ $emp->{'Empresa Importadora'} }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="mt-3 d-flex gap-2">
                    <button type="submit" class="btn btn-primary">💾 Guardar</button>
                    <a href="{{ route('proveedor-emp-imp.index') }}" class="btn btn-secondary">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection