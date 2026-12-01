@extends('layouts.app')

@section('title', 'Ver Ministerio')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h3>Detalles del Ministerio</h3>
                </div>
                <div class="card-body">
                    <table class="table table-bordered">
                        <tr>
                            <th>ID</th>
                            <td>{{ $ministerio->{'Id Ministerio'} }}</td>
                        </tr>
                        <tr>
                            <th>Ministerio</th>
                            <td>{{ $ministerio->Ministerio }}</td>
                        </tr>
                    </table>
                    
                    <div class="mt-3">
                        <a href="{{ route('nomencladores.ministries.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Volver
                        </a>
                        @if(auth()->user()->userType->{'Id Tipo Usuario'} != 3)
                        <a href="{{ route('nomencladores.ministries.edit', $ministerio->{'Id Ministerio'}) }}" class="btn btn-primary">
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