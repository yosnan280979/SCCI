@extends('layouts.app')

@section('header', 'Detalles de Documento por Proveedor')

@section('content')
<div class="container-fluid">
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h3 class="mb-0">Detalles del Documento por Proveedor</h3>
        <div>
            <a href="{{ route('documentos-proveedor.edit', [$item->{'Id Proveedor'}, $item->{'Id Documento'}]) }}" class="btn btn-warning btn-sm">
                <i class="fas fa-edit"></i> Editar
            </a>
            <a href="{{ route('documentos-proveedor.index') }}" class="btn btn-secondary btn-sm">
                <i class="fas fa-arrow-left"></i> Volver
            </a>
        </div>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <h6>Información del Proveedor</h6>
                <p><strong>Proveedor:</strong> {{ $item->proveedor->Proveedor ?? 'N/A' }}</p>
                <p><strong>ID Proveedor:</strong> {{ $item->{'Id Proveedor'} }}</p>
            </div>
            <div class="col-md-6">
                <h6>Información del Documento</h6>
                <p><strong>Documento:</strong> {{ $item->documento->Documento ?? 'N/A' }}</p>
                <p><strong>ID Documento:</strong> {{ $item->{'Id Documento'} }}</p>
            </div>
        </div>
        
        <div class="row mt-3">
            <div class="col-md-6">
                <p><strong>Caduca:</strong> 
                    <span class="badge bg-{{ $item->Caduca ? 'danger' : 'success' }}">
                        {{ $item->Caduca ? 'Sí' : 'No' }}
                    </span>
                </p>
                @if($item->{'Fecha Caducidad'})
                    <p><strong>Fecha de Caducidad:</strong> {{ \Carbon\Carbon::parse($item->{'Fecha Caducidad'})->format('d/m/Y') }}</p>
                @endif
            </div>
        </div>
    </div>
</div>
</div>
@endsection
