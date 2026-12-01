@extends('layouts.app')

@section('title', 'Ver Banco')
@section('header', 'Ver Banco')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="mb-0">Detalles del Banco</h3>
                </div>
                <div class="card-body">
                    <table class="table table-bordered">
                        <tr>
                            <th width="30%">ID</th>
                            <td>{{ $banco->{'Id Banco'} }}</td>
                        </tr>
                        <tr>
                            <th>Nombre del Banco</th>
                            <td>{{ $banco->Banco }}</td>
                        </tr>
                        <tr>
                            <th>País</th>
                            <td>{{ $banco->pais->{'País'} ?? 'N/A' }}</td>
                        </tr>
                    </table>
                    
                    <div class="mt-3">
                        <a href="{{ route('nomencladores.bancos.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Volver
                        </a>
                        @if(auth()->user()->userType->{'Id Tipo Usuario'} != 3)
                        <a href="{{ route('nomencladores.bancos.edit', $banco->{'Id Banco'}) }}" class="btn btn-primary">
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