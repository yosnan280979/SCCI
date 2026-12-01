@extends('layouts.app')

@section('title', 'Editar Línea de Crédito')

@section('content')
<div class="container-fluid">
    @include('partials.messages')
    
    <div class="card">
        <div class="card-header">
            <h3>Editar Línea de Crédito #{{ $creditLine->{'Id Lineacredito'} }}</h3>
        </div>
        <div class="card-body">
            <form action="{{ route('nomencladores.credit-lines.update', $creditLine->{'Id Lineacredito'}) }}" method="POST">
                @csrf
                @method('PUT')
                
                <div class="mb-3">
                    <label for="Linea de Crédito" class="form-label">Línea de Crédito *</label>
                    <input type="text" class="form-control" id="Linea de Crédito" name="Linea de Crédito" 
                           value="{{ $creditLine->{'Linea de Crédito'} }}" required>
                    @error('Linea de Crédito')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="d-flex justify-content-between">
                    <a href="{{ route('nomencladores.credit-lines.index') }}" class="btn btn-secondary">Cancelar</a>
                    <button type="submit" class="btn btn-primary">Actualizar Línea de Crédito</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection