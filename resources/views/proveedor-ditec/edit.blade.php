@extends('layouts.app')

@section('title','Editar Relación Proveedor-DITEC')

@section('content')
<div class="container-fluid">
    @include('partials.messages')
    <div class="card">
        <div class="card-header">
            <h5>Editar Relación #{{ $item->Id }}</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('proveedor-ditec.update', $item->Id) }}" method="POST">
                @csrf @method('PUT')
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">DITEC</label>
                        <select name="Id_DITEC" class="form-select" required>
                            @foreach($ditecs as $ditec)
                                <option value="{{ $ditec->{'Id Ditec'} }}" {{ $item->{'Id DITEC'} == $ditec->{'Id Ditec'} ? 'selected' : '' }}>
                                    {{ $ditec->{'No DITEC'} }} - {{ $ditec->Producto }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Proveedor</label>
                        <select name="Id_Proveedor" class="form-select" required>
                            @foreach($proveedores as $prov)
                                <option value="{{ $prov->{'Id Proveedor'} }}" {{ $item->{'Id Proveedor'} == $prov->{'Id Proveedor'} ? 'selected' : '' }}>
                                    {{ $prov->Proveedor }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="mt-3">
                    <button type="submit" class="btn btn-primary">💾 Guardar cambios</button>
                    <a href="{{ route('proveedor-ditec.index') }}" class="btn btn-secondary">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
