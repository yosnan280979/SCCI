@extends('layouts.app')

@section('title', 'Crear Especialista')

@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="card-header">
            <h3>Crear Nuevo Especialista</h3>
        </div>
        <div class="card-body">
            <form action="{{ route('nomencladores.specialists.store') }}" method="POST">
                @csrf
                
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="Correo" class="form-label">Correo electrónico</label>
                        <input type="email" class="form-control" id="Correo" name="Correo" value="{{ old('Correo') }}">
                        <label for="Especialista" class="form-label">Especialista *</label>
                        <input type="text" class="form-control" id="Especialista" name="Especialista" required>
                    </div>
                    <div class="col-md-6">
                        <label for="Activos" class="form-label">Activo *</label>
                        <select class="form-select" id="Activos" name="Activos" required>
                            <option value="1">Sí</option>
                            <option value="0">No</option>
                        </select>
                    </div>
                </div>
                
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="Id Tutor" class="form-label">Tutor</label>
                        <select class="form-select" id="Id Tutor" name="Id Tutor">
                            <option value="">Seleccionar Tutor</option>
                            @foreach($tutores as $tutor)
                                <option value="{{ $tutor->{'Id especialista'} }}">{{ $tutor->Especialista }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                
                <div class="d-flex justify-content-between">
                    <a href="{{ route('nomencladores.specialists.index') }}" class="btn btn-secondary">Cancelar</a>
                    <button type="submit" class="btn btn-primary">Guardar</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection