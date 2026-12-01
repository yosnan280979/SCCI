@extends('layouts.app')

@section('title','Detalle País-Proveedor')

@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Relación #{{ $item->Id }}</h5>
            <div class="d-flex gap-2">
                <a href="{{ route('paises-proveedor.edit', $item->Id) }}" class="btn btn-warning btn-sm">✏️ Editar</a>
                <form action="{{ route('paises-proveedor.destroy', $item->Id) }}" method="POST" style="display:inline-block">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar esta relación?')">🗑️ Eliminar</button>
                </form>
                <a href="{{ route('paises-proveedor.index') }}" class="btn btn-secondary btn-sm">⬅️ Volver</a>
            </div>
        </div>
        <div class="card-body">
            <table class="table table-bordered table-sm">
                <tr><th>ID</th><td>{{ $item->Id }}</td></tr>
                <tr><th>Proveedor</th><td>{{ $item->proveedor?->Proveedor ?? 'N/A' }}</td></tr>
                <tr><th>País</th><td>{{ $item->pais?->{'País'} ?? 'N/A' }}</td></tr>
                <tr><th>Oficina</th><td>{{ $item->Oficina ? 'Sí' : 'No' }}</td></tr>
            </table>
        </div>
    </div>
</div>
@endsection
