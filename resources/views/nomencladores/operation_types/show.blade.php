@extends('layouts.app')

@section('title', 'Ver Tipo de Operación')
@section('header', 'Ver Tipo de Operación')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="mb-0">Detalles del Tipo de Operación</h3>
                </div>
                <div class="card-body">
                    <table class="table table-bordered">
                        <tr>
                            <th width="30%">ID</th>
                            <td>{{ $operationType->{'Id Tipo Operacion'} }}</td>
                        </tr>
                        <tr>
                            <th>Tipo de Operación</th>
                            <td>{{ $operationType->{'Tipo Operacion'} }}</td>
                        </tr>
                    </table>
                    
                    <div class="mt-3">
                        <a href="{{ route('nomencladores.operation-types.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Volver
                        </a>
                        @if(auth()->user()->userType->{'Id Tipo Usuario'} != 3)
                        <a href="{{ route('nomencladores.operation-types.edit', $operationType->{'Id Tipo Operacion'}) }}" class="btn btn-primary">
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