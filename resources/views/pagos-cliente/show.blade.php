@extends('layouts.app')

@section('title','Detalle Pago por el Cliente')

@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Pago #{{ $item->Id }}</h5>
            <div class="d-flex gap-2">
                <a href="{{ route('pagos.edit', $item->Id) }}" class="btn btn-warning btn-sm">✏️ Editar</a>
                <form action="{{ route('pagos.destroy', $item->Id) }}" method="POST" style="display:inline-block">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar este pago?')">🗑️ Eliminar</button>
                </form>
                <a href="{{ route('pagos.index') }}" class="btn btn-secondary btn-sm">⬅️ Volver</a>
            </div>
        </div>
        <div class="card-body">
            <table class="table table-bordered table-sm">
                <tr><th>ID</th><td>{{ $item->Id }}</td></tr>
                <tr><th>Contrato Suministro</th><td>{{ $item->contratoSuministro->Descripcion ?? 'N/A' }}</td></tr>
                <tr><th>No. Elemento Pago</th><td>{{ $item->No_Elemento_Pago }}</td></tr>
                <tr><th>Valor MN</th><td>${{ number_format($item->Valor_MN, 2) }}</td></tr>
                <tr><th>Valor USD</th><td>${{ number_format($item->Valor_USD, 2) }}</td></tr>
                <tr><th>Observaciones</th><td>{{ $item->Observaciones }}</td></tr>
            </table>
        </div>
    </div>
</div>
@endsection
