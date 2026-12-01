@extends('layouts.app')

@section('title','Nueva Empresa Importadora')

@section('content')
<div class="container-fluid">
    @include('partials.messages')
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Nueva Empresa Importadora</h5>
            <a href="{{ route('nomencladores.importing-companies.index') }}" class="btn btn-secondary btn-sm">⬅️ Volver</a>
        </div>
        <div class="card-body">
            <form action="{{ route('nomencladores.importing-companies.store') }}" method="POST">
                @csrf
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Nombre Empresa Importadora</label>
                        <input type="text" name="Empresa Importadora" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Siglas</label>
                        <input type="text" name="Siglas" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Ministerio</label>
                        <select name="Id Ministerio" class="form-select" required>
                            @foreach($ministerios as $min)
                                <option value="{{ $min->{'Id Ministerio'} }}">{{ $min->{'Ministerio'} }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="mt-3 d-flex gap-2">
                    <button type="submit" class="btn btn-primary">💾 Guardar</button>
                    <a href="{{ route('nomencladores.importing-companies.index') }}" class="btn btn-secondary">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
