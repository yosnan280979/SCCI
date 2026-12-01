@extends('layouts.app')

@section('title', 'Crear Momento SOE')

@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="card-header">
            <h3>Crear Nuevo Momento SOE</h3>
        </div>
        <div class="card-body">
            <form action="{{ route('nomencladores.momento-soe.store') }}" method="POST">
                @csrf
                
                <div class="mb-3">
                    <label for="Momento SOE" class="form-label">Momento SOE *</label>
                    <input type="text" class="form-control" id="Momento SOE" name="Momento SOE" 
                           required maxlength="50" placeholder="Ingrese el nombre del Momento SOE">
                    <div class="form-text">Nombre del momento SOE (máximo 50 caracteres)</div>
                </div>
                
                <div class="d-flex justify-content-between">
                    <a href="{{ route('nomencladores.momento-soe.index') }}" class="btn btn-secondary">Cancelar</a>
                    <button type="submit" class="btn btn-primary">Guardar</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection