@extends('layouts.app')

@section('title', 'Editar Especialista')

@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="card-header">
            <h3>Editar Especialista #{{ $specialist->{'Id especialista'} }}</h3>
        </div>
        <div class="card-body">
            <form action="{{ route('nomencladores.specialists.update', $specialist->{'Id especialista'}) }}" method="POST">
                @csrf
                @method('PUT')
                
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="Correo" class="form-label">Correo electrónico</label>
                        <input type="email" class="form-control" id="Correo" name="Correo" value="{{ old('Correo', $specialist->Correo) }}">
                        <label for="Especialista" class="form-label">Especialista *</label>
                        <input type="text" class="form-control" id="Especialista" name="Especialista" 
                               value="{{ $specialist->Especialista }}" required>
                    </div>
                    <div class="col-md-6">
                        <label for="Activos" class="form-label">Activo *</label>
                        <select class="form-select" id="Activos" name="Activos" required>
                            <option value="1" {{ $specialist->Activos ? 'selected' : '' }}>Sí</option>
                            <option value="0" {{ !$specialist->Activos ? 'selected' : '' }}>No</option>
                        </select>
                    </div>
                </div>
                
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="Id Tutor" class="form-label">Tutor</label>
                        <select class="form-select" id="Id Tutor" name="Id Tutor">
                            <option value="">Seleccionar Tutor</option>
                            @foreach($tutores as $tutor)
                                <option value="{{ $tutor->{'Id especialista'} }}" 
                                    {{ $specialist->{'Id Tutor'} == $tutor->{'Id especialista'} ? 'selected' : '' }}>
                                    {{ $tutor->Especialista }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
                
                <div class="d-flex justify-content-between">
                    <a href="{{ route('nomencladores.specialists.index') }}" class="btn btn-secondary">Cancelar</a>
                    <button type="submit" class="btn btn-primary">Actualizar</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection