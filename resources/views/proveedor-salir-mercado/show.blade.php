@extends('layouts.app')

@section('title', 'Detalle Registro')

@section('content')

<div class="container-fluid">

<div class="card">

<div class="card-header d-flex justify-content-between align-items-center">
<h5 class="mb-0">Registro #{{ $item->Id }}</h5>
<div class="d-flex gap-2">
<a href="{{ route('proveedor-salir-mercado.edit', $item->Id) }}" class="btn btn-warning btn-sm">✏️ Editar</a>
<form action="{{ route('proveedor-salir-mercado.destroy', $item->Id) }}" method="POST" style="display:inline">
@csrf @method('DELETE')
<button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar este registro?')">🗑️ Eliminar</button>
</form>
<a href="{{ route('proveedor-salir-mercado.index') }}" class="btn btn-secondary btn-sm">⬅️ Volver</a>
</div>
</div>

<div class="card-body">
<table class="table table-bordered table-sm">
<tr><th>ID</th><td>{{ $item->Id }}</td></tr>
<tr><th>Usuario</th><td>{{ $item->user->{'Nombre completo'} ?? $item->Usuario }}</td></tr>
<tr><th>No. Solicitud</th><td>{{ $item->{'No Solicitud'} }}</td></tr>
<tr><th>Año Solicitud</th><td>{{ $item->añosol }}</td></tr>
<tr><th>Tipo Producto</th><td>{{ $item->tipoProducto->{'Tipo Producto'} ?? '' }}</td></tr>
<tr><th>Proveedor</th><td>{{ $item->datosProveedor->Proveedor ?? '' }}</td></tr>
<tr><th>Momento</th><td>{{ $item->Momento ? \Carbon\Carbon::parse($item->Momento)->format('d/m/Y H:i') : '' }}</td></tr>

@if($item->datosProveedor)
<tr><td colspan="2" class="fw-bold bg-light">Contacto del Proveedor</td></tr>
<tr><th>Correo Cuba</th><td>{{ $item->datosProveedor->{'Correo Cuba'} ?? 'N/A' }}</td></tr>
<tr><th>Dirección Cuba</th><td>{{ $item->datosProveedor->{'Dirección Cuba'} ?? 'N/A' }}</td></tr>
<tr><th>Dirección Cmatriz</th><td>{{ $item->datosProveedor->{'Dirección Cmatriz'} ?? 'N/A' }}</td></tr>
<tr><th>Correo Matriz</th><td>{{ $item->datosProveedor->{'Correo Cmatriz'} ?? 'N/A' }}</td></tr>
<tr><th>Teléfono Cuba</th><td>{{ $item->datosProveedor->{'Telef Cuba'} ?? 'N/A' }}</td></tr>
<tr><th>Teléfono Cmatriz</th><td>{{ $item->datosProveedor->{'Telef Cmatriz'} ?? 'N/A' }}</td></tr>
@endif

</table>
</div>

</div>

</div>

@endsection
