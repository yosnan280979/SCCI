@extends('layouts.app')

@section('title', 'Nuevo Ministerio')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h3>Nuevo Ministerio</h3>
                </div>
                <div class="card-body">
                    <form action="{{ route('nomencladores.ministries.store') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label for="Ministerio" class="form-label">Ministerio *</label>
                            <input type="text" class="form-control" id="Ministerio" name="Ministerio" 
                                   maxlength="60" required>
                        </div>
                        <button type="submit" class="btn btn-primary">Guardar</button>
                        <a href="{{ route('nomencladores.ministries.index') }}" class="btn btn-secondary">Cancelar</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection