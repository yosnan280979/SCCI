@extends('layouts.app')

@section('title', 'Editar Documento')
@section('header', 'Editar Documento')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Editar Documento</div>

                <div class="card-body">
                    <form method="POST" action="{{ route('nomencladores.documents.update', $document->{'Id Documento'}) }}">
                        @csrf
                        @method('PUT')

                        <div class="form-group row">
                            <label for="Documento" class="col-md-4 col-form-label text-md-right">Documento *</label>

                            <div class="col-md-6">
                                <input id="Documento" type="text" class="form-control @error('Documento') is-invalid @enderror" 
                                       name="Documento" value="{{ old('Documento', $document->Documento) }}" 
                                       required autocomplete="Documento" autofocus
                                       placeholder="Nombre del documento">

                                @error('Documento')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="Imprescindible" class="col-md-4 col-form-label text-md-right">Imprescindible</label>

                            <div class="col-md-6">
                                <select id="Imprescindible" class="form-control @error('Imprescindible') is-invalid @enderror" name="Imprescindible">
                                    <option value="0" {{ old('Imprescindible', $document->Imprescindible) == '0' ? 'selected' : '' }}>No</option>
                                    <option value="1" {{ old('Imprescindible', $document->Imprescindible) == '1' ? 'selected' : '' }}>Sí</option>
                                </select>

                                @error('Imprescindible')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="form-group row mb-0">
                            <div class="col-md-6 offset-md-4">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save"></i> Actualizar documento
                                </button>
                                <a href="{{ route('nomencladores.documents.index') }}" class="btn btn-secondary">
                                    <i class="fas fa-times"></i> Cancelar
                                </a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection