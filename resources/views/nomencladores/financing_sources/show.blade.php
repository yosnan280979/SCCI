@extends('layouts.app')

@section('title', 'Ver Fuente de Financiamiento')
@section('header', 'Ver Fuente de Financiamiento')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="mb-0">Detalles de la Fuente de Financiamiento</h3>
                </div>
                <div class="card-body">
                    <table class="table table-bordered">
                        <tr>
                            <th>ID</th>
                            <td>{{ $financingSource->{'Id Fuentefinan'} }}</td>
                        </tr>
                        <tr>
                            <th>Fuente Financiamiento</th>
                            <td>{{ $financingSource->{'Fuente Financiamiento'} ?? '' }}</td>
                        </tr>
                        <tr>
                            <th>CT</th>
                            <td>{{ $financingSource->{'CT'} ? 'Sí' : 'No' }}</td>
                        </tr>
                    </table>
                    
                    <div class="mt-3">
                        <a href="{{ route('nomencladores.financing-sources.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Volver
                        </a>
                        @if(auth()->user()->userType->{'Id Tipo Usuario'} != 3)
                        <a href="{{ route('nomencladores.financing-sources.edit', $financingSource->{'Id Fuentefinan'}) }}" class="btn btn-primary">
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