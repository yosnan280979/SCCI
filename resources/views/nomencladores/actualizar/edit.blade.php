@extends('layouts.app')

@section('title','Editar Tipo de Actualización')

@section('content')
<div class="container-fluid">
    @include('partials.messages')
    <div class="card">
        <div class="card-header">Editar Tipo de Actualización</div>
        <div class="card-body">
            <form method="POST" action="{{ route('nomencladores.actualizar.update', $actualizacion->{'Id Actualizado'}) }}">
                @csrf @method('PUT')
                <div class="mb-3">
                    <label class="form-label">Nombre</label>
                    <input type="text" name="Tipo Actualizado" class="form-control" value="{{ $actualizacion->{'Tipo Actualizado'} }}" required>
                </div>
                <button type="submit" class="btn btn-primary">💾 Guardar cambios</button>
                <a href="{{ route('nomencladores.actualizar.index') }}" class="btn btn-secondary">Cancelar</a>
            </form>
        </div>
    </div>
</div>
@endsection
