@extends('layouts.app')

@section('title', 'Detalles de Relación Proveedor – Empresa Importadora')

@section('content')
<div class="container-fluid">
    @include('partials.messages')

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Detalles de la Relación</h5>
            <a href="{{ route('proveedor-emp-imp.index') }}" class="btn btn-secondary btn-sm">⬅️ Volver</a>
        </div>

        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <h6>Proveedor:</h6>
                    <p>
                        {{ $relacion->proveedor?->Proveedor ?? '---' }} 
                        <br><small class="text-muted">ID: {{ $relacion->Id_Proveedor }}</small>
                    </p>
                </div>
                <div class="col-md-6">
                    <h6>Empresa Importadora:</h6>
                    <p>
                        {{ $relacion->empresaImportadora?->{'Empresa Importadora'} ?? '---' }} 
                        <br><small class="text-muted">ID: {{ $relacion->Id_EmpresaImportadora }}</small>
                    </p>
                </div>
            </div>
            <div class="mt-3 d-flex gap-2">
                <a href="{{ route('proveedor-emp-imp.edit', $relacion->Id) }}" class="btn btn-warning">Editar</a>
                <form action="{{ route('proveedor-emp-imp.destroy', $relacion->Id) }}" method="POST" style="display:inline-block;">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-danger" onclick="return confirm('¿Eliminar esta relación?')">Eliminar</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection