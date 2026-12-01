@extends('layouts.app')

@section('title', 'Ver Osde')
@section('header', 'Ver Osde')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Ver Osde</div>

                <div class="card-body">
                    <table class="table table-bordered">
                        <tr>
                            <th>ID</th>
                            {{-- Fix: Use the actual field name instead of dynamic construction --}}
                            <td>{{ $osde->{'Id Osde'} }}</td>
                        </tr>
                        <tr>
                            <th>OSDE</th>
                            <td>{{ $osde->{'OSDE'} ?? '' }}</td>
                        </tr>
                        <tr>
                            <th>MICONS</th>
                            <td>{{ $osde->{'MICONS'} ? 'Sí' : 'No' }}</td>
                        </tr>
                    </table>
                    
                    <div class="mt-4">
                        <a href="{{ route('nomencladores.osde.index') }}" class="btn btn-secondary">Volver</a>
                        
                        @if(auth()->user()->userType->{'Id Tipo Usuario'} != 3)
                        {{-- Fix: Use the actual field name --}}
                        <a href="{{ route('nomencladores.osde.edit', $osde->{'Id Osde'}) }}" class="btn btn-primary">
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