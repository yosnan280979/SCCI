@extends('layouts.app')

@section('title','Nuevo Tipo de Usuario')

@section('content')
<div class="container-fluid">
    @include('partials.messages')
    <div class="card">
        <div class="card-header">Crear Tipo de Usuario</div>
        <div class="card-body">
            <form method="POST" action="{{ route('nomencladores.user-types.store') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Nombre</label>
                    <input type="text" name="Tipo Usuario" class="form-control" value="{{ old('Tipo Usuario') }}" required>
                </div>
                <button type="submit" class="btn btn-primary">Guardar</button>
                <a href="{{ route('nomencladores.user-types.index') }}" class="btn btn-secondary">Cancelar</a>
            </form>
        </div>
    </div>
</div>
@endsection
