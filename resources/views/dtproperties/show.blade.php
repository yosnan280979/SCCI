@extends('layouts.app')

@section('title', 'Detalles Dtproperties')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Detalles del Dtproperties</h3>
                    <div class="card-tools">
                        <a href="{{ route('infra.dtproperties.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Volver
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                                                <div class="col-md-6">
                            <div class="info-box">
                                <span class="info-box-icon bg-info"><i class="fas fa-tag"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">ID</span>
                                    <span class="info-box-number">{{ $dtproperty->id }}</span>
                                </div>
                            </div>
                        </div>                        <div class="col-md-6">
                            <div class="info-box">
                                <span class="info-box-icon bg-info"><i class="fas fa-tag"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Object ID</span>
                                    <span class="info-box-number">{{ $dtproperty->objectid }}</span>
                                </div>
                            </div>
                        </div>                        <div class="col-md-4">
                            <div class="info-box">
                                <span class="info-box-icon bg-info"><i class="fas fa-tag"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Property</span>
                                    <span class="info-box-number">{{ $dtproperty->property }}</span>
                                </div>
                            </div>
                        </div>                        <div class="col-md-4">
                            <div class="info-box">
                                <span class="info-box-icon bg-info"><i class="fas fa-tag"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Value</span>
                                    <span class="info-box-number">{{ $dtproperty->value }}</span>
                                </div>
                            </div>
                        </div>                        <div class="col-md-4">
                            <div class="info-box">
                                <span class="info-box-icon bg-info"><i class="fas fa-tag"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">UValue</span>
                                    <span class="info-box-number">{{ $dtproperty->uvalue }}</span>
                                </div>
                            </div>
                        </div>                        <div class="col-md-4">
                            <div class="info-box">
                                <span class="info-box-icon bg-info"><i class="fas fa-tag"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">LValue</span>
                                    <span class="info-box-number">{{ $dtproperty->lvalue }}</span>
                                </div>
                            </div>
                        </div>                        <div class="col-md-4">
                            <div class="info-box">
                                <span class="info-box-icon bg-info"><i class="fas fa-tag"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Version</span>
                                    <span class="info-box-number">{{ $dtproperty->version }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer">
                    <div class="d-flex justify-content-between">
                        <div>
                            <a href="{{ route('infra.dtproperties.index', $dtproperty->id) }}" class="btn btn-warning">
                            <i class="fas fa-edit"></i> Editar
                        </a>
                        </div>
                        <div>
                            <form action="{{ route('infra.dtproperties.index', $dtproperty->id) }}" method="POST" class="d-inline">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger" onclick="return confirm('¿Está seguro de eliminar este registro?')">
                <i class="fas fa-trash"></i> Eliminar
            </button>
        </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection