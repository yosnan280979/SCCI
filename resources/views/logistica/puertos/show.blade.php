@extends('layouts.app')

@section('title', 'Puertos de Carga')
@section('content')
<div class="container-fluid">
    @include('partials.messages')

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h3>Detalle de Puertos de Carga</h3>
            <a href="{{ route('logistica.puertos.index') }}" class="btn btn-secondary btn-sm">Volver</a>
        </div>
        <div class="card-body">
            <table class="table table-sm table-striped mb-0">
                <tbody>
                <tr><th>Nombre</th><td>{{ $item->{'nombre'} ?? '-' }}</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection