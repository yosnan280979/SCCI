@extends('layouts.app')

@section('title', 'Editar Ministerio')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h3>Editar Ministerio</h3>
                </div>
                <div class="card-body">
                    <form action="{{ route('nomencladores.ministries.update', $ministerio->{'Id Ministerio'}) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="mb-3">
                            <label for="Ministerio" class="form-label">Ministerio *</label>
                            <input type="text" class="form-control" id="Ministerio" name="Ministerio" 
                                   value="{{ old('Ministerio', $ministerio->Ministerio) }}" 
                                   maxlength="60" required>
                        </div>
                        <button type="submit" class="btn btn-primary">Actualizar</button>
                        <a href="{{ route('nomencladores.ministries.index') }}" class="btn btn-secondary">Cancelar</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection