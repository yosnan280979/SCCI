@extends('layouts.app')

@section('title', 'Detalles del Perfil')

@section('header', 'Detalles del Perfil')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-8 offset-md-2">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0"><i class="fas fa-user-circle me-2"></i>Detalles del Perfil</h5>
                        <div>
                            <a href="{{ route('profile.edit') }}" class="btn btn-sm btn-warning me-2">
                                <i class="fas fa-edit me-1"></i> Editar
                            </a>
                            <a href="{{ route('profile.index') }}" class="btn btn-sm btn-secondary">
                                <i class="fas fa-arrow-left me-1"></i> Volver
                            </a>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row mb-4">
                        <div class="col-md-4 text-center">
                            <div class="avatar-circle bg-primary text-white d-inline-flex align-items-center justify-content-center rounded-circle" style="width: 100px; height: 100px; font-size: 3rem;">
                                {{ strtoupper(substr($user->{'Nombre completo'}, 0, 1)) }}
                            </div>
                        </div>
                        <div class="col-md-8">
                            <h4>{{ $user->{'Nombre completo'} }}</h4>
                            <p class="text-muted mb-2">{{ $user->Usuario }}</p>
                            @if($user->userType)
                                <span class="badge bg-info">{{ $user->userType->{'Tipo Usuario'} }}</span>
                            @endif
                            <div class="mt-2">
                                @if($user->Activo)
                                    <span class="badge bg-success">Activo</span>
                                @else
                                    <span class="badge bg-danger">Inactivo</span>
                                @endif
                            </div>
                        </div>
                    </div>
                    
                    <hr>
                    
                    <dl class="row">
                        <dt class="col-sm-3">Usuario:</dt>
                        <dd class="col-sm-9">{{ $user->Usuario }}</dd>
                        
                        <dt class="col-sm-3">Nombre Completo:</dt>
                        <dd class="col-sm-9">{{ $user->{'Nombre completo'} }}</dd>
                        
                        <dt class="col-sm-3">Tipo de Usuario:</dt>
                        <dd class="col-sm-9">
                            @if($user->userType)
                                {{ $user->userType->{'Tipo Usuario'} }}
                            @else
                                <span class="text-muted">No asignado</span>
                            @endif
                        </dd>
                        
                        <dt class="col-sm-3">Área:</dt>
                        <dd class="col-sm-9">
                            @if($user->area)
                                {{ $user->area->{'Area'} }}
                            @else
                                <span class="text-muted">No asignada</span>
                            @endif
                        </dd>
                        
                        <dt class="col-sm-3">Especialista:</dt>
                        <dd class="col-sm-9">
                            @if($user->specialist)
                                {{ $user->specialist->{'Especialista'} }}
                            @else
                                <span class="text-muted">No asignado</span>
                            @endif
                        </dd>
                        
                        <dt class="col-sm-3">Estado:</dt>
                        <dd class="col-sm-9">
                            @if($user->Activo)
                                <span class="badge bg-success">Activo</span>
                            @else
                                <span class="badge bg-danger">Inactivo</span>
                            @endif
                        </dd>
                        
                        <dt class="col-sm-3">Creado:</dt>
                        <dd class="col-sm-9">
                            {{ $user->created_at ? $user->created_at->format('d/m/Y H:i') : 'N/A' }}
                        </dd>
                        
                        <dt class="col-sm-3">Última Actualización:</dt>
                        <dd class="col-sm-9">
                            {{ $user->updated_at ? $user->updated_at->format('d/m/Y H:i') : 'N/A' }}
                        </dd>
                    </dl>
                    
                    <div class="row mt-4">
                        <div class="col-12">
                            <div class="d-flex justify-content-end">
                                <a href="{{ route('profile.edit') }}" class="btn btn-primary me-2">
                                    <i class="fas fa-edit me-1"></i> Editar Perfil
                                </a>
                                <a href="{{ route('profile.index') }}" class="btn btn-secondary">
                                    <i class="fas fa-home me-1"></i> Volver al Inicio
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .avatar-circle {
        width: 100px;
        height: 100px;
        font-size: 3rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        background-color: #0d6efd;
        color: white;
        font-weight: bold;
    }
    
    dt {
        font-weight: 600;
        color: #495057;
    }
    
    dd {
        margin-bottom: 0.5rem;
    }
    
    .badge {
        font-size: 0.85em;
        padding: 0.35em 0.65em;
    }
</style>
@endpush