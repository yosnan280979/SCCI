@extends('layouts.app')

@section('title','Detalle Tipo de Producto General')

@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Tipo de Producto General #{{ $tipoProducto->IdTipoprodg }}</h5>
            <div class="d-flex gap-2">
                <a href="{{ route('nomencladores.tipo-producto-general.edit', $tipoProducto->IdTipoprodg) }}" class="btn btn-warning btn-sm">✏️ Editar</a>
                <form action="{{ route('nomencladores.tipo-producto-general.destroy', $tipoProducto->IdTipoprodg) }}" method="POST" style="display:inline-block">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar este tipo?')">🗑️ Eliminar</button>
                </form>
                <a href="{{ route('nomencladores.tipo-producto-general.index') }}" class="btn btn-secondary btn-sm">⬅️ Volver</a>
            </div>
        </div>
        <div class="card-body">
            <table class="table table-bordered table-sm">
                <tr><th>ID</th><td>{{ $tipoProducto->IdTipoprodg }}</td></tr>
                <tr><th>Nombre</th><td>{{ $tipoProducto->{'Tipo Prod general'} }}</td></tr>
                <tr><th>Grupo</th><td>{{ $tipoProducto->Grupo }}</td></tr>
                <tr><th>Arancel USD</th><td>{{ $tipoProducto->{'Arancel USD'} ?? '0.00' }}</td></tr>
                <tr><th>Arancel CUP</th><td>{{ $tipoProducto->{'Arancel CUP'} ?? '0.00' }}</td></tr>
            </table>
        </div>
    </div>
</div>
@endsection
