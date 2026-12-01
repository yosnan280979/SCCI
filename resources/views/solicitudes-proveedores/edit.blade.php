@extends('layouts.app')

@section('title', 'Editar Solicitud Proveedor')

@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="card-header">
            <h3>Editar Solicitud Proveedor #{{ $solicitud->Id }}</h3>
        </div>
        <div class="card-body">
            <form action="{{ route('solicitudes-proveedores.update', $solicitud->Id) }}" method="POST">
                @csrf
                @method('PUT')
                
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="Id Solicitud" class="form-label">Id Solicitud *</label>
                        <input type="number" class="form-control" id="Id Solicitud" name="Id Solicitud" 
                               value="{{ $solicitud->{'Id Solicitud'} }}" required>
                    </div>
                    <div class="col-md-6">
                        <label for="Id Proveedor" class="form-label">Id Proveedor *</label>
                        <input type="number" class="form-control" id="Id Proveedor" name="Id Proveedor" 
                               value="{{ $solicitud->{'Id Proveedor'} }}" required>
                    </div>
                </div>
                
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="Respuesta" class="form-label">Respuesta</label>
                        <select class="form-select" id="Respuesta" name="Respuesta">
                            <option value="0" {{ !$solicitud->Respuesta ? 'selected' : '' }}>No</option>
                            <option value="1" {{ $solicitud->Respuesta ? 'selected' : '' }}>Sí</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label for="Fecha Oferta" class="form-label">Fecha Oferta</label>
                        <input type="date" class="form-control" id="Fecha Oferta" name="Fecha Oferta" 
                               value="{{ $solicitud->{'Fecha Oferta'} ? \Carbon\Carbon::parse($solicitud->{'Fecha Oferta'})->format('Y-m-d') : '' }}">
                    </div>
                </div>
                
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="Selecionado" class="form-label">Seleccionado</label>
                        <select class="form-select" id="Selecionado" name="Selecionado">
                            <option value="0" {{ !$solicitud->Selecionado ? 'selected' : '' }}>No</option>
                            <option value="1" {{ $solicitud->Selecionado ? 'selected' : '' }}>Sí</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label for="Id Ctto" class="form-label">Id Ctto</label>
                        <input type="number" class="form-control" id="Id Ctto" name="Id Ctto" 
                               value="{{ $solicitud->{'Id Ctto'} ?? '' }}">
                    </div>
                </div>
                
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="Observaciones" class="form-label">Observaciones</label>
                        <textarea class="form-control" id="Observaciones" name="Observaciones" rows="3">{{ $solicitud->Observaciones ?? '' }}</textarea>
                    </div>
                    <div class="col-md-6">
                        <label for="Id Tipo Producto" class="form-label">Id Tipo Producto</label>
                        <input type="number" class="form-control" id="Id Tipo Producto" name="Id Tipo Producto" 
                               value="{{ $solicitud->{'Id Tipo Producto'} ?? '' }}">
                        <label for="Id Tipo Respuesta" class="form-label mt-2">Id Tipo Respuesta</label>
                        <input type="number" class="form-control" id="Id Tipo Respuesta" name="Id Tipo Respuesta" 
                               value="{{ $solicitud->{'Id Tipo Respuesta'} ?? '' }}">
                    </div>
                </div>
                
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="Fecha Dictec" class="form-label">Fecha Dictec</label>
                        <input type="date" class="form-control" id="Fecha Dictec" name="Fecha Dictec" 
                               value="{{ $solicitud->{'Fecha Dictec'} ? \Carbon\Carbon::parse($solicitud->{'Fecha Dictec'})->format('Y-m-d') : '' }}">
                    </div>
                </div>
                
                <div class="d-flex justify-content-between">
                    <a href="{{ route('solicitudes-proveedores.index') }}" class="btn btn-secondary">Cancelar</a>
                    <button type="submit" class="btn btn-primary">Actualizar Solicitud</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection