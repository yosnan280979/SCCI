@extends('layouts.app')

@section('title','Detalle Relación Proveedor-DITEC')

@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Relación #{{ $item->Id }}</h5>
            <div class="d-flex gap-2">
                <a href="{{ route('proveedor-ditec.edit', $item->Id) }}" class="btn btn-warning btn-sm">✏️ Editar</a>
                <form action="{{ route('proveedor-ditec.destroy', $item->Id) }}" method="POST" style="display:inline-block">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar esta relación?')">🗑️ Eliminar</button>
                </form>
                <a href="{{ route('proveedor-ditec.index') }}" class="btn btn-secondary btn-sm">⬅️ Volver</a>
            </div>
        </div>
        <div class="card-body">
            <table class="table table-bordered table-sm">
                <tr><th>ID</th><td>{{ $item->Id }}</td></tr>
                <tr><th>No. DITEC</th><td>{{ $item->ditec?->{'No DITEC'} ?? 'N/A' }}</td></tr>
                <tr><th>Producto</th><td>{{ $item->ditec?->Producto ?? 'N/A' }}</td></tr>
                <tr><th>Proveedor</th><td>{{ $item->proveedor?->Proveedor ?? 'N/A' }}</td></tr>
                <tr><th>País</th><td>{{ $item->proveedor?->{'País'} ?? 'N/A' }}</td></tr>
            </table>
        </div>
    </div>
</div>
@endsection
