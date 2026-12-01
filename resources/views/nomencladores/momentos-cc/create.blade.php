@extends('layouts.app')

@section('title', 'Crear Momento CC')

@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="card-header">
            <h3>Crear Nuevo Momento CC</h3>
        </div>
        <div class="card-body">
            <form action="{{ route('nomencladores.momento-cc.store') }}" method="POST">
                @csrf
                
                <div class="mb-3">
                    <label for="Momento CC" class="form-label">Momento CC *</label>
                    <input type="text" class="form-control" id="Momento CC" name="Momento CC" 
                           required maxlength="50" placeholder="Ej: Inicio de proceso">
                    <div class="form-text">Nombre del momento del centro de costo.</div>
                </div>
                
                <div class="d-flex justify-content-between">
                    <a href="{{ route('nomencladores.momento-cc.index') }}" class="btn btn-secondary">Cancelar</a>
                    <button type="submit" class="btn btn-primary">Guardar Momento CC</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection