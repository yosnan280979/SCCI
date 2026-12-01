@extends('layouts.app')

@section('title','Detalle de Marca de Proveedor')

@section('content')
<div class="container-fluid">
    @include('partials.messages')

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Marca #{{ $item->Id ?? $item->id }}</h5>
            <div class="d-flex gap-2">
                <a href="{{ route('proveedor-marcas.edit', $item->Id ?? $item->id) }}" class="btn btn-warning btn-sm">✏️ Editar</a>
                <form action="{{ route('proveedor-marcas.destroy', $item->Id ?? $item->id) }}" method="POST" style="display:inline-block">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar esta marca?')">🗑️ Eliminar</button>
                </form>
                <a href="{{ route('proveedor-marcas.index') }}" class="btn btn-secondary btn-sm">⬅️ Volver</a>
            </div>
        </div>

        <div class="card-body">
            <table class="table table-bordered table-sm">
                <tr><th>ID</th><td>{{ $item->Id ?? $item->id }}</td></tr>
                <tr><th>Proveedor</th><td>{{ $item->proveedor?->Proveedor ?? 'N/A' }}</td></tr>
                <tr><th>Marca</th><td>{{ $item->Marca }}</td></tr>
                <tr><th>Productos</th><td>{{ $item->Productos }}</td></tr>
                <tr><th>Vencimiento</th><td>{{ $item->Vencimiento ? \Carbon\Carbon::parse($item->Vencimiento)->format('d/m/Y') : '' }}</td></tr>
            </table>
        </div>
    </div>
</div>
@endsection
