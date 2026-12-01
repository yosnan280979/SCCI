@extends('layouts.app')

@section('title','Editar Tipo de Producto General')

@section('content')
<div class="container-fluid">
    @include('partials.messages')
    <div class="card">
        <div class="card-header">Editar Tipo de Producto General</div>
        <div class="card-body">
            <form method="POST" action="{{ route('nomencladores.tipo-producto-general.update', $tipoProducto->IdTipoprodg) }}">
                @csrf @method('PUT')
                <div class="mb-3">
                    <label class="form-label">Nombre</label>
                    <input type="text" name="Tipo Prod general" class="form-control" value="{{ $tipoProducto->{'Tipo Prod general'} }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Grupo</label>
                    <input type="text" name="Grupo" class="form-control" value="{{ $tipoProducto->Grupo }}">
                </div>
                <div class="mb-3">
                    <label class="form-label">Arancel USD</label>
                    <input type="number" step="0.01" name="Arancel USD" class="form-control" value="{{ $tipoProducto->{'Arancel USD'} }}">
                </div>
                <div class="mb-3">
                    <label class="form-label">Arancel CUP</label>
                    <input type="number" step="0.01" name="Arancel CUP" class="form-control" value="{{ $tipoProducto->{'Arancel CUP'} }}">
                </div>
                <button type="submit" class="btn btn-primary">💾 Guardar cambios</button>
                <a href="{{ route('nomencladores.tipo-producto-general.index') }}" class="btn btn-secondary">Cancelar</a>
            </form>
        </div>
    </div>
</div>
@endsection
