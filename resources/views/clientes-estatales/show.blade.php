@extends('layouts.app')

@section('title', 'Detalle Cliente Estatal')

@section('content')
<div class="container-fluid">
    @include('partials.messages')

    <div class="card">
        <div class="card-header">
            <h3>Detalle del Cliente Estatal</h3>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <p><strong>No. Consecutivo:</strong> {{ $item->no_cons ?? '-' }}</p>
                    <p><strong>No. Bases Generales:</strong> {{ $item->no_bases_generales ?? '-' }}</p>
                    <p><strong>Ministerio:</strong> {{ $item->ministerio ?? '-' }}</p>
                    <p><strong>Empresa:</strong> {{ $item->nombre_empresa }}</p>
                    <p><strong>REEUP / NIT:</strong> {{ $item->codigo_reeup ?? '-' }}</p>
                    <p><strong>Resolución Creación:</strong> {{ $item->resolucion_creacion ?? '-' }}</p>
                    <p><strong>Dirección:</strong> {{ $item->direccion ?? '-' }}</p>
                    <p><strong>Teléfono:</strong> {{ $item->telefono ?? '-' }}</p>
                </div>
                <div class="col-md-6">
                    <p><strong>Director(a):</strong> {{ $item->director ?? '-' }}</p>
                    <p><strong>Resolución Director:</strong> {{ $item->resolucion_director ?? '-' }}</p>
                    <p><strong>Email:</strong> {{ $item->email ?? '-' }}</p>
                    <p><strong>Cuentas Bancarias:</strong><br>{!! nl2br(e($item->cuentas_bancarias ?? '-')) !!}</p>
                    <p><strong>Convenios:</strong><br>{!! nl2br(e($item->convenios ?? '-')) !!}</p>
                </div>
            </div>

            <h5 class="mt-4">Historial por Año</h5>
            <div class="row">
                @foreach(range(2020, 2026) as $anio)
                    <div class="col-md-2">
                        <p><strong>{{ $anio }}:</strong> {{ $item->{'anio_' . $anio} ?? '-' }}</p>
                    </div>
                @endforeach
            </div>

            <div class="mt-4">
                <a href="{{ route('clientes-estatales.index') }}" class="btn btn-secondary">Volver</a>
                <a href="{{ route('clientes-estatales.edit', $item->id) }}" class="btn btn-warning">Editar</a>
            </div>
        </div>
    </div>
</div>
@endsection