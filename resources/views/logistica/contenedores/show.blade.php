@extends('layouts.app')

@section('title', 'Contenedores')
@section('content')
<div class="container-fluid">
    @include('partials.messages')

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h3>Detalle de Contenedores</h3>
            <a href="{{ route('logistica.contenedores.index') }}" class="btn btn-secondary btn-sm">Volver</a>
        </div>
        <div class="card-body">
            <table class="table table-sm table-striped mb-0">
                <tbody>
                <tr><th>Numero</th><td>{{ $item->{'numero'} ?? '-' }}</td></tr>
                <tr><th>Tipo</th><td>{{ $item->{'tipo'} ?? '-' }}</td></tr>
                <tr><th>Cubicaje</th><td>{{ $item->{'cubicaje'} ?? '-' }}</td></tr>
                <tr><th>Peso</th><td>{{ $item->{'peso'} ?? '-' }}</td></tr>
                <tr><th>Estado</th><td>{{ $item->{'estado'} ?? '-' }}</td></tr>
                <tr><th>Canal aduana</th><td>{{ $item->{'canal_aduana'} ?? '-' }}</td></tr>
                <tr><th>Bill of lading id</th><td>{{ $item->{'bill_of_lading_id'} ?? '-' }}</td></tr>
                <tr><th>Area id</th><td>{{ $item->area_nombre }}</td></tr>
                <tr><th>User id</th><td>{{ $item->{'user_id'} ?? '-' }}</td></tr>
                <tr><th>C c</th><td>{{ $item->{'c_c'} ?? '-' }}</td></tr>
                <tr><th>Fecha arribo</th><td>{{ $item->{'fecha_arribo'} ?? '-' }}</td></tr>
                <tr><th>Fecha recepcion doc</th><td>{{ $item->{'fecha_recepcion_doc'} ?? '-' }}</td></tr>
                <tr><th>Fecha entrega cliente</th><td>{{ $item->{'fecha_entrega_cliente'} ?? '-' }}</td></tr>
                <tr><th>Fecha extraccion</th><td>{{ $item->{'fecha_extraccion'} ?? '-' }}</td></tr>
                <tr><th>Fecha devolucion vacio</th><td>{{ $item->{'fecha_devolucion_vacio'} ?? '-' }}</td></tr>
                </tbody>
            </table>
        </div>
    </div>
    <div class="card mt-4">
        <div class="card-header bg-transparent fw-700"><i class="fas fa-route me-2 text-cyan"></i>Línea de tiempo del contenedor</div>
        <div class="card-body">
            <ul class="list-group list-group-flush">
                @foreach([
                    ['Arribo', $item->fecha_arribo ?? null],
                    ['Recepción de documentos', $item->fecha_recepcion_doc ?? null],
                    ['Entrega al cliente', $item->fecha_entrega_cliente ?? null],
                    ['Extracción', $item->fecha_extraccion ?? null],
                    ['Devolución del vacío', $item->fecha_devolucion_vacio ?? null],
                ] as $hito)
                    <li class="list-group-item d-flex justify-content-between">
                        <span>{{ $hito[0] }}</span>
                        <span class="{{ $hito[1] ? 'text-success fw-600' : 'text-muted' }}">{{ $hito[1] ?: 'Pendiente' }}</span>
                    </li>
                @endforeach
                <li class="list-group-item d-flex justify-content-between">
                    <span>Estado actual</span><span class="badge bg-info text-dark">{{ $item->estado ?? '—' }}</span>
                </li>
            </ul>
        </div>
    </div>
</div>
@endsection