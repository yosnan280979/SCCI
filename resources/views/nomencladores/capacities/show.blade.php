@extends('layouts.app')

@section('title', 'Ver Capacidad')
@section('header', 'Ver Capacidad')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="mb-0">Detalles de la Capacidad</h3>
                </div>
                <div class="card-body">
                    <table class="table table-bordered">
                        <tr>
                            <th width="30%">ID</th>
                            <td>{{ $capacidad->{'Id Capacidad'} }}</td>
                        </tr>
                        <tr>
                            <th>Capacidad</th>
                            <td>{{ $capacidad->Capacidad }}</td>
                        </tr>
                        <tr>
                            <th>Descripción</th>
                            <td>{{ $capacidad->Descripcion }}</td>
                        </tr>
                    </table>
                    
                    <div class="mt-3">
                        <a href="{{ route('nomencladores.capacities.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Volver
                        </a>
                        @if(auth()->user()->userType->{'Id Tipo Usuario'} != 3)
                        <a href="{{ route('nomencladores.capacities.edit', $capacidad->{'Id Capacidad'}) }}" class="btn btn-primary">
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