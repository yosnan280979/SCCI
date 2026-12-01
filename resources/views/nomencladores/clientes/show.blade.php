@extends('layouts.app')

@section('title', 'Ver Cliente')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-8 offset-md-2">
            <div class="card">
                <div class="card-header">
                    <h3 class="mb-0">Detalles del Cliente</h3>
                </div>
                <div class="card-body">
                    <table class="table table-bordered">
                        <tr>
                            <th>ID:</th>
                            <td>{{ $cliente->{'Id Cliente'} }}</td> <!-- CORREGIDO -->
                        </tr>
                        <tr>
                            <th>Cliente:</th>
                            <td>{{ $cliente->{'Cliente'} ?? '' }}</td>
                        </tr>
                        <tr>
                            <th>Bases Presentadas:</th>
                            <td>{{ $cliente->{'Bases Presentadas'} ? 'Sí' : 'No' }}</td>
                        </tr>
                        <tr>
                            <th>Fecha Bases:</th>
                            <td>{{ $cliente->{'Fecha Bases'} ? date('d/m/Y', strtotime($cliente->{'Fecha Bases'})) : '' }}</td>
                        </tr>
                    </table>
                </div>
                <div class="card-footer">
                    <a href="{{ route('nomencladores.clientes.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Volver
                    </a>
                    @if(auth()->user()->userType->{'Id Tipo Usuario'} != 3)
                    <a href="{{ route('nomencladores.clientes.edit', $cliente->{'Id Cliente'}) }}" class="btn btn-primary">
                        <i class="fas fa-edit"></i> Editar
                    </a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection