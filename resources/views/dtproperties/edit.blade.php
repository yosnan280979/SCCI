@extends('layouts.app')

@section('title', 'Editar Dtproperties')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Editar Dtproperties</h3>
                    <div class="card-tools">
                        <a href="{{ route('infra.dtproperties.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Volver
                        </a>
                    </div>
                </div>
                <form action="{{ route('infra.dtproperties.index', $dtproperty->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-12">
                                                        <div class="form-group">
                            <label for="id">ID *</label>
                            <input type="number" class="form-control @error('id') is-invalid @enderror" 
                                   id="id" name="id" value="{{ old('id', $dtproperty->id) }}" required>
                            @error('id')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>                        <div class="form-group">
                            <label for="objectid">Object ID *</label>
                            <input type="number" class="form-control @error('objectid') is-invalid @enderror" 
                                   id="objectid" name="objectid" value="{{ old('objectid', $dtproperty->objectid) }}" >
                            @error('objectid')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>                        <div class="form-group">
                            <label for="property">Property *</label>
                            <input type="text" class="form-control @error('property') is-invalid @enderror" 
                                   id="property" name="property" value="{{ old('property', $dtproperty->property) }}" >
                            @error('property')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>                        <div class="form-group">
                            <label for="value">Value *</label>
                            <input type="text" class="form-control @error('value') is-invalid @enderror" 
                                   id="value" name="value" value="{{ old('value', $dtproperty->value) }}" >
                            @error('value')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>                        <div class="form-group">
                            <label for="uvalue">UValue *</label>
                            <input type="text" class="form-control @error('uvalue') is-invalid @enderror" 
                                   id="uvalue" name="uvalue" value="{{ old('uvalue', $dtproperty->uvalue) }}" >
                            @error('uvalue')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>                        <div class="form-group">
                            <label for="lvalue">LValue *</label>
                            <textarea class="form-control @error('lvalue') is-invalid @enderror" 
                                      id="lvalue" name="lvalue" rows="3" >{{ old('lvalue', $dtproperty->lvalue) }}</textarea>
                            @error('lvalue')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>                        <div class="form-group">
                            <label for="version">Version *</label>
                            <input type="number" class="form-control @error('version') is-invalid @enderror" 
                                   id="version" name="version" value="{{ old('version', $dtproperty->version) }}" >
                            @error('version')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Actualizar
                        </button>
                        <a href="{{ route('infra.dtproperties.index') }}" class="btn btn-secondary">
                            <i class="fas fa-times"></i> Cancelar
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection