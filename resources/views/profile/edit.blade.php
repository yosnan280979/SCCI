@extends('layouts.app')

@section('title', 'Editar Perfil')

@section('header', 'Editar Perfil')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-8 offset-md-2">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0"><i class="fas fa-user-edit me-2"></i>Editar Perfil</h5>
                        <div>
                            <a href="{{ route('profile.index') }}" class="btn btn-sm btn-secondary me-2">
                                <i class="fas fa-arrow-left me-1"></i> Volver
                            </a>
                            <a href="{{ route('profile.show') }}" class="btn btn-sm btn-info">
                                <i class="fas fa-eye me-1"></i> Ver
                            </a>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <form action="{{ route('profile.update') }}" method="POST">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="action" value="update_profile">
                        
                        <div class="row">
                            <!-- Usuario -->
                            <div class="col-md-6 mb-3">
                                <label for="Usuario" class="form-label">Usuario *</label>
                                <input type="text" class="form-control @error('Usuario') is-invalid @enderror" 
                                       id="Usuario" name="Usuario" value="{{ old('Usuario', $user->Usuario) }}" 
                                       required>
                                @error('Usuario')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="text-muted">Nombre único para iniciar sesión</small>
                            </div>
                            
                            <!-- Nombre Completo -->
                            <div class="col-md-6 mb-3">
                                <label for="Nombre_completo" class="form-label">Nombre Completo *</label>
                                <input type="text" class="form-control @error('Nombre completo') is-invalid @enderror" 
                                       id="Nombre_completo" name="Nombre completo" 
                                       value="{{ old('Nombre completo', $user->{'Nombre completo'}) }}" required>
                                @error('Nombre completo')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <!-- Tipo de Usuario -->
                            <div class="col-md-4 mb-3">
                                <label for="Id_Tipo_Usuario" class="form-label">Tipo de Usuario *</label>
                                <select class="form-control @error('Id Tipo Usuario') is-invalid @enderror" 
                                        id="Id_Tipo_Usuario" name="Id Tipo Usuario" required>
                                    <option value="">Seleccione un tipo</option>
                                    @foreach($userTypes as $type)
                                        <option value="{{ $type->{'Id Tipo Usuario'} }}" 
                                            {{ (old('Id Tipo Usuario', $user->{'Id Tipo Usuario'}) == $type->{'Id Tipo Usuario'}) ? 'selected' : '' }}>
                                            {{ $type->{'Tipo Usuario'} }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('Id Tipo Usuario')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <!-- Área -->
                            <div class="col-md-4 mb-3">
                                <label for="Id_Area" class="form-label">Área</label>
                                <select class="form-control @error('Id Area') is-invalid @enderror" 
                                        id="Id_Area" name="Id Area">
                                    <option value="">Sin área asignada</option>
                                    @foreach($areas as $area)
                                        <option value="{{ $area->{'Id Area'} }}" 
                                            {{ (old('Id Area', $user->{'Id Area'}) == $area->{'Id Area'}) ? 'selected' : '' }}>
                                            {{ $area->{'Area'} }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('Id Area')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <!-- Especialista -->
                            <div class="col-md-4 mb-3">
                                <label for="Id_Especialista" class="form-label">Especialista</label>
                                <select class="form-control @error('Id Especialista') is-invalid @enderror" 
                                        id="Id_Especialista" name="Id Especialista">
                                    <option value="">Sin especialista asignado</option>
                                    @foreach($specialists as $specialist)
                                        <option value="{{ $specialist->{'Id Especialista'} }}" 
                                            {{ (old('Id Especialista', $user->{'Id Especialista'}) == $specialist->{'Id Especialista'}) ? 'selected' : '' }}>
                                            {{ $specialist->{'Especialista'} }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('Id Especialista')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <!-- Estado -->
                            <div class="col-md-6 mb-3">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" 
                                           id="Activo" name="Activo" value="1" 
                                           {{ old('Activo', $user->Activo) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="Activo">Usuario Activo</label>
                                </div>
                                <small class="text-muted">Desactive para inhabilitar el usuario</small>
                            </div>
                        </div>
                        
                        <!-- Botones -->
                        <div class="row mt-4">
                            <div class="col-12">
                                <div class="d-flex justify-content-end gap-2">
                                    <a href="{{ route('profile.index') }}" class="btn btn-secondary">
                                        <i class="fas fa-times me-1"></i> Cancelar
                                    </a>
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-save me-1"></i> Guardar Cambios
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        // Inicializar Select2
        $('#Id_Tipo_Usuario, #Id_Area, #Id_Especialista').select2({
            theme: 'bootstrap-5',
            placeholder: 'Seleccione una opción',
            allowClear: true
        });
    });
</script>
@endpush