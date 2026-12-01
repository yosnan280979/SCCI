@extends('layouts.app')

@section('title', 'Ver Area')
@section('header', 'Ver Area')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Ver Area</div>

                <div class="card-body">
                    <table class="table table-bordered">
                        <tr>
                            <th>ID</th>
                            {{-- Fix: Use the actual field name --}}
                            <td>{{ $area->{'Id Area'} }}</td>
                        </tr>
                        <tr>
                            <th>Area</th>
                            <td>{{ $area->{'Area'} ?? '' }}</td>
                        </tr>
                    </table>
                    
                    <div class="mt-4">
                        <a href="{{ route('nomencladores.areas.index') }}" class="btn btn-secondary">Volver</a>
                        
                        @if(auth()->user()->userType->{'Id Tipo Usuario'} != 3)
                        {{-- Fix: Use the actual field name --}}
                        <a href="{{ route('nomencladores.areas.edit', $area->{'Id Area'}) }}" class="btn btn-primary">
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