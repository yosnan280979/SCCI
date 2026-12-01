@extends('layouts.app')

@section('title','Editar Documento por Proveedor')

@section('content')
<div class="container-fluid">
    @include('partials.messages')
    <div class="card">
        <div class="card-header">
            <h3>Editar Documento por Proveedor</h3>
        </div>
        <div class="card-body">
            <form action="{{ route('documentos-proveedor.update', [$item->{'Id Proveedor'}, $item->{'Id Documento'}]) }}" method="POST">
                @csrf @method('PUT')
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Proveedor</label>
                        <select name="Id_Proveedor" class="form-select" required>
                            @foreach($proveedores as $prov)
                                <option value="{{ $prov->{'Id Proveedor'} }}" {{ $item->{'Id Proveedor'} == $prov->{'Id Proveedor'} ? 'selected' : '' }}>
                                    {{ $prov->{'Proveedor'} }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Documento</label>
                        <select name="Id_Documento" class="form-select" required>
                            @foreach($documentos as $doc)
                                <option value="{{ $doc->{'Id Documento'} }}" {{ $item->{'Id Documento'} == $doc->{'Id Documento'} ? 'selected' : '' }}>
                                    {{ $doc->{'Documento'} }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Caduca</label>
                        <select name="Caduca" class="form-select" required>
                            <option value="1" {{ $item->Caduca ? 'selected' : '' }}>Sí</option>
                            <option value="0" {{ !$item->Caduca ? 'selected' : '' }}>No</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Fecha Caducidad</label>
                        <input type="date" name="Fecha_Caducidad" class="form-control" value="{{ $item->Fecha_Caducidad }}">
                    </div>
                </div>
                <div class="mt-3">
                    <button type="submit" class="btn btn-primary">Guardar cambios</button>
                    <a href="{{ route('documentos-proveedor.index') }}" class="btn btn-secondary">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
