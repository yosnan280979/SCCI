@extends('layouts.app')

@section('title', 'Editar Moneda')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                    <h5 class="mb-0">
                        <i class="fas fa-edit me-2"></i>Editar Moneda
                    </h5>
                    <a href="{{ route('nomencladores.currencies.index') }}" class="btn btn-secondary btn-sm">
                        <i class="fas fa-arrow-left me-1"></i> Volver
                    </a>
                </div>

                <div class="card-body">
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                    @endif

                    <form method="POST" action="{{ route('nomencladores.currencies.update', $currency->{'Id Moneda'}) }}">
                        @csrf
                        @method('PUT')

                        <div class="row mb-3">
                            <label for="Moneda" class="col-md-4 col-form-label text-md-end">Moneda *</label>
                            <div class="col-md-6">
                                <input id="Moneda" type="text" class="form-control @error('Moneda') is-invalid @enderror" 
                                       name="Moneda" value="{{ old('Moneda', $currency->Moneda) }}" 
                                       required autocomplete="off" autofocus>
                                @error('Moneda')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="Símbolo" class="col-md-4 col-form-label text-md-end">Símbolo</label>
                            <div class="col-md-6">
                                <input id="Símbolo" type="text" class="form-control @error('Símbolo') is-invalid @enderror" 
                                       name="Símbolo" value="{{ old('Símbolo', $currency->Símbolo) }}" 
                                       autocomplete="off">
                                @error('Símbolo')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="Código" class="col-md-4 col-form-label text-md-end">Código</label>
                            <div class="col-md-6">
                                <input id="Código" type="text" class="form-control @error('Código') is-invalid @enderror" 
                                       name="Código" value="{{ old('Código', $currency->Código) }}" 
                                       autocomplete="off">
                                @error('Código')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="Descripción" class="col-md-4 col-form-label text-md-end">Descripción</label>
                            <div class="col-md-6">
                                <textarea id="Descripción" class="form-control @error('Descripción') is-invalid @enderror" 
                                          name="Descripción" rows="3" autocomplete="off">{{ old('Descripción', $currency->Descripción) }}</textarea>
                                @error('Descripción')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-0">
                            <div class="col-md-6 offset-md-4">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save me-1"></i> Actualizar Moneda
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection