@extends('layouts.app')

@section('title','Editar Empresa Importadora')

@section('content')
<div class="container-fluid">
    @include('partials.messages')
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Editar Empresa Importadora #{{ $empresa->{'Id Emp Imp'} }}</h5>
            <a href="{{ route('nomencladores.importing-companies.index') }}" class="btn btn-secondary btn-sm">⬅️ Volver</a>
        </div>
        <div class="card-body">
            <form action="{{ route('nomencladores.importing-companies.update', $empresa->{'Id Emp Imp'}) }}" method="POST">
                @csrf @method('PUT')
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Nombre Empresa Importadora</label>
                        <input type="text" name="Empresa Importadora" class="form-control" value="{{ $empresa->{'Empresa Importadora'} }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Siglas</label>
                        <input type="text" name="Siglas" class="form-control" value="{{ $empresa->Siglas }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Ministerio</label>
                        <select name="Id Ministerio" class="form-select" required>
                            @foreach($ministerios as $min)
                                <option value="{{ $min->{'Id Ministerio'} }}" {{ $empresa->{'Id Ministerio'} == $min->{'Id Ministerio'} ? 'selected' : '' }}>
                                    {{ $min->{'Ministerio'} }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="mt-3 d-flex gap-2">
                    <button type="submit" class="btn btn-primary">💾 Guardar cambios</button>
                    <a href="{{ route('nomencladores.importing-companies.index') }}" class="btn btn-secondary">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
