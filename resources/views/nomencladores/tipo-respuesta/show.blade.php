@extends('layouts.app')

@section('title', 'Ver Tipo de Respuesta')
@section('header', 'Ver Tipo de Respuesta')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="mb-0">Detalles del Tipo de Respuesta</h3>
                </div>
                <div class="card-body">
                    <table class="table table-bordered">
                        <tr>
                            <th width="30%">ID</th>
                            <td>{{ $tipoRespuesta->{'Id Tipo respuesta'} }}</td>
                        </tr>
                        <tr>
                            <th>Tipo de Respuesta</th>
                            <td>{{ $tipoRespuesta->{'Tipo Respuesta'} }}</td>
                        </tr>
                    </table>
                    
                    <div class="mt-3">
                        <a href="{{ route('nomencladores.tipo-respuesta.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Volver
                        </a>
                        @if(auth()->user()->userType->{'Id Tipo Usuario'} != 3)
                        <a href="{{ route('nomencladores.tipo-respuesta.edit', $tipoRespuesta->{'Id Tipo respuesta'}) }}" class="btn btn-primary">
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