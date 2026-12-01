@extends('layouts.app')

@section('title', 'Ver Tipo de Proveedor')
@section('header', 'Ver Tipo de Proveedor')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Ver Tipo de Proveedor</div>

                <div class="card-body">
                    <table class="table table-bordered">
                        <tr>
                            <th>ID</th>
                            <td>{{ $tipoProveedor->{'Id Tipo Prov'} }}</td>
                        </tr>
                        <tr>
                            <th>Tipo Proveedor</th>
                            <td>{{ $tipoProveedor->{'Tipo Proveedor'} }}</td>
                        </tr>
                    </table>
                    
                    <div class="mt-4">
                        <a href="{{ route('nomencladores.tipo-proveedor.index') }}" class="btn btn-secondary">Volver</a>
                        
                        @if(auth()->user()->userType->{'Id Tipo Usuario'} != 3)
                        <a href="{{ route('nomencladores.tipo-proveedor.edit', $tipoProveedor->{'Id Tipo Prov'}) }}" class="btn btn-primary">
                            <i class="fas fa-edit"></i> Editar
                        </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection