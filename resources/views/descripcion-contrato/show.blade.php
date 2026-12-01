@extends('layouts.app')

@section('header', 'Ver Descripción de Contrato')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Descripción de Contrato #{{ $descripcionContrato->Id ?? $descripcionContrato->id }}</h5>
                        <div>
                            <a href="{{ route('descripcion-contrato.edit', $descripcionContrato->Id ?? $descripcionContrato->id) }}" class="btn btn-warning btn-sm">
                                <i class="fas fa-edit"></i> Editar
                            </a>
                            <a href="{{ route('descripcion-contrato.index') }}" class="btn btn-secondary btn-sm">
                                <i class="fas fa-arrow-left"></i> Volver
                            </a>
                        </div>
                    </div>
                </div>
                
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <table class="table table-bordered">
                                <tr>
                                    <th width="40%">ID:</th>
                                    <td>{{ $descripcionContrato->Id ?? $descripcionContrato->id }}</td>
                                </tr>
                                <tr>
                                    <th>Solicitud:</th>
                                    <td>
                                        @if($descripcionContrato->solicitud)
                                            {{ $descripcionContrato->solicitud->{'No Solicitud'} }} - 
                                            {{ $descripcionContrato->solicitud->{'Decripción Solicitud'} }}
                                        @else
                                            N/A
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th>Contrato:</th>
                                    <td>
                                        @if($descripcionContrato->contrato)
                                            {{ $descripcionContrato->contrato->{'No Ctto'} }}
                                        @else
                                            N/A
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th>Producto:</th>
                                    <td>{{ $descripcionContrato->Producto }}</td>
                                </tr>
                            </table>
                        </div>
                        
                        <div class="col-md-6">
                            <table class="table table-bordered">
                                <tr>
                                    <th width="40%">Unidad de Medida:</th>
                                    <td>{{ $descripcionContrato->UM }}</td>
                                </tr>
                                <tr>
                                    <th>Cantidad:</th>
                                    <td>{{ number_format($descripcionContrato->Cantidad, 2) }}</td>
                                </tr>
                                <tr>
                                    <th>Precio USD:</th>
                                    <td>${{ number_format($descripcionContrato->{'Precio USD'}, 2) }}</td>
                                </tr>
                                <tr>
                                    <th>Precio Moneda Proveedor:</th>
                                    <td>${{ number_format($descripcionContrato->{'Precio Mon Prov'}, 2) }}</td>
                                </tr>
                                <tr>
                                    <th>Moneda:</th>
                                    <td>
                                        @if($descripcionContrato->moneda)
                                            {{ $descripcionContrato->moneda->Moneda }}
                                        @else
                                            N/A
                                        @endif
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection