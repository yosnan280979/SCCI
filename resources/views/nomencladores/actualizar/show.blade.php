@extends('layouts.app')

@section('title','Detalle Tipo de Actualización')

@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Tipo de Actualización #{{ $actualizacion->{'Id Actualizado'} }}</h5>
            <div class="d-flex gap-2">
                <a href="{{ route('nomencladores.actualizar.edit', $actualizacion->{'Id Actualizado'}) }}" class="btn btn-warning btn-sm">✏️ Editar</a>
                <form action="{{ route('nomencladores.actualizar.destroy', $actualizacion->{'Id Actualizado'}) }}" method="POST" style="display:inline-block">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar este tipo?')">🗑️ Eliminar</button>
                </form>
                <a href="{{ route('nomencladores.actualizar.index') }}" class="btn btn-secondary btn-sm">⬅️ Volver</a>
            </div>
        </div>
        <div class="card-body">
            <table class="table table-bordered table-sm">
                <tr><th>ID</th><td>{{ $actualizacion->{'Id Actualizado'} }}</td></tr>
                <tr><th>Nombre</th><td>{{ $actualizacion->{'Tipo Actualizado'} }}</td></tr>
                <tr><th>Fecha</th><td>{{ $actualizacion->{'Fecha Actualizado'} ? \Carbon\Carbon::parse($actualizacion->{'Fecha Actualizado'})->format('d/m/Y H:i:s') : 'N/A' }}</td></tr>
            </table>
        </div>
    </div>
</div>
@endsection
