@extends('layouts.app')

@section('title','Editar Marca de Proveedor')

@section('content')
<div class="container-fluid">
    @include('partials.messages')

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Editar Marca #{{ $item->Id ?? $item->id }}</h5>
            <a href="{{ route('proveedor-marcas.index') }}" class="btn btn-secondary btn-sm">⬅️ Volver</a>
        </div>

        <div class="card-body">
            <form action="{{ route('proveedor-marcas.update', $item->Id ?? $item->id) }}" method="POST">
                @csrf @method('PUT')
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Proveedor</label>
                        <select name="Id proveedor" class="form-select" required>
                            @foreach($proveedores as $prov)
                                <option value="{{ $prov->{'Id Proveedor'} }}" {{ $item->{'Id proveedor'} == $prov->{'Id Proveedor'} ? 'selected' : '' }}>
                                    {{ $prov->{'Proveedor'} }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Marca</label>
                        <input type="text" name="Marca" class="form-control" value="{{ $item->Marca }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Productos</label>
                        <textarea name="Productos" class="form-control" rows="3">{{ $item->Productos }}</textarea>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Vencimiento</label>
                        <input type="date" name="Vencimiento" class="form-control" value="{{ $item->Vencimiento }}">
                    </div>
                </div>
                <div class="mt-3 d-flex gap-2">
                    <button type="submit" class="btn btn-primary">💾 Guardar cambios</button>
                    <a href="{{ route('proveedor-marcas.index') }}" class="btn btn-secondary">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
