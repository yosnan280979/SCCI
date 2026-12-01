@extends('layouts.app')

@section('title','Nuevo Tipo de Actualización')

@section('content')
<div class="container-fluid">
    @include('partials.messages')
    <div class="card">
        <div class="card-header">Crear Tipo de Actualización</div>
        <div class="card-body">
            <form method="POST" action="{{ route('nomencladores.actualizar.store') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Nombre</label>
                    <input type="text" name="Tipo Actualizado" class="form-control" value="{{ old('Tipo Actualizado') }}" required>
                </div>
                <button type="submit" class="btn btn-primary">Guardar</button>
                <a href="{{ route('nomencladores.actualizar.index') }}" class="btn btn-secondary">Cancelar</a>
            </form>
        </div>
    </div>
</div>
@endsection
