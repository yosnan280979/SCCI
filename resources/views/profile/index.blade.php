@extends('layouts.app')

@section('title', 'Mi Perfil')

@section('header', 'Mi Perfil')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-4">
            <!-- Tarjeta de información del usuario -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white">
                    <h5 class="mb-0"><i class="fas fa-user-circle me-2"></i>Mi Cuenta</h5>
                </div>
                <div class="card-body text-center">
                    <div class="mb-3">
                        <div class="avatar-circle bg-primary text-white d-inline-flex align-items-center justify-content-center rounded-circle" style="width: 80px; height: 80px; font-size: 2rem;">
                            {{ strtoupper(substr($user->{'Nombre completo'}, 0, 1)) }}
                        </div>
                    </div>
                    <h5>{{ $user->{'Nombre completo'} }}</h5>
                    <p class="text-muted mb-1">{{ $user->Usuario }}</p>
                    @if($user->userType)
                        <span class="badge bg-info">{{ $user->userType->{'Tipo Usuario'} }}</span>
                    @endif
                    <div class="mt-3">
                        @if($user->Activo)
                            <span class="badge bg-success">Activo</span>
                        @else
                            <span class="badge bg-danger">Inactivo</span>
                        @endif
                    </div>
                </div>
                <div class="card-footer bg-white">
                    <div class="d-grid gap-2">
                        <a href="{{ route('profile.edit') }}" class="btn btn-primary">
                            <i class="fas fa-edit me-1"></i> Editar Perfil
                        </a>
                        <a href="{{ route('profile.show') }}" class="btn btn-outline-info">
                            <i class="fas fa-eye me-1"></i> Ver Detalles
                        </a>
                    </div>
                </div>
            </div>
            
            <!-- Información rápida -->
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white">
                    <h5 class="mb-0"><i class="fas fa-chart-bar me-2"></i>Resumen</h5>
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-6 mb-3">
                            <div class="text-primary fw-bold fs-4">{{ $user->created_at ? $user->created_at->format('d/m/Y') : 'N/A' }}</div>
                            <small class="text-muted">Fecha de Registro</small>
                        </div>
                        <div class="col-6 mb-3">
                            <div class="text-success fw-bold fs-4">{{ $user->updated_at ? $user->updated_at->format('d/m/Y') : 'N/A' }}</div>
                            <small class="text-muted">Última Actualización</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-8">
            <!-- Información detallada -->
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0"><i class="fas fa-info-circle me-2"></i>Información del Perfil</h5>
                        <a href="{{ route('profile.edit') }}" class="btn btn-sm btn-primary">
                            <i class="fas fa-edit me-1"></i> Editar
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <dl class="row mb-0">
                        <dt class="col-sm-3">Usuario:</dt>
                        <dd class="col-sm-9">{{ $user->Usuario }}</dd>
                        
                        <dt class="col-sm-3">Nombre Completo:</dt>
                        <dd class="col-sm-9">{{ $user->{'Nombre completo'} }}</dd>
                        
                        <dt class="col-sm-3">Tipo de Usuario:</dt>
                        <dd class="col-sm-9">
                            @if($user->userType)
                                <span class="badge bg-primary">{{ $user->userType->{'Tipo Usuario'} }}</span>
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
                </div>
            </div>
            
            <!-- Cambiar contraseña -->
            <div class="card border-0 shadow-sm mt-4">
                <div class="card-header bg-white">
                    <h5 class="mb-0"><i class="fas fa-key me-2"></i>Cambiar Contraseña</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('profile.update') }}" method="POST">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="action" value="change_password">
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="current_password" class="form-label">Contraseña Actual *</label>
                                <input type="password" class="form-control @error('current_password') is-invalid @enderror" 
                                       id="current_password" name="current_password" required>
                                @error('current_password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="PWD" class="form-label">Nueva Contraseña *</label>
                                <input type="password" class="form-control @error('PWD') is-invalid @enderror" 
                                       id="PWD" name="PWD" required minlength="6">
                                @error('PWD')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="text-muted">Mínimo 6 caracteres</small>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="PWD_confirmation" class="form-label">Confirmar Nueva Contraseña *</label>
                                <input type="password" class="form-control" id="PWD_confirmation" name="PWD_confirmation" required>
                            </div>
                        </div>
                        
                        <div class="mt-3">
                            <button type="submit" class="btn btn-warning">
                                <i class="fas fa-save me-1"></i> Cambiar Contraseña
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm mt-4">
        <div class="card-header bg-white"><h5 class="mb-0"><i class="fas fa-bell me-2"></i>Preferencias de notificaciones</h5></div>
        <div class="card-body">
            <form method="POST" action="{{ route('mejoras.prefs.update') }}">
                @csrf
                <div class="table-responsive">
                    <table class="table table-sm align-middle mb-3">
                        <thead><tr><th>Evento</th><th>En la app</th><th>Correo</th></tr></thead>
                        <tbody>
                        @foreach(App\Models\UserNotificationPref::eventos() as $clave => $label)
                            <tr>
                                <td>{{ $label }}</td>
                                <td><input class="form-check-input" type="checkbox" name="inapp[{{ $clave }}]" value="1" {{ optional($prefs->get($clave))->inapp ?? true ? 'checked' : '' }}></td>
                                <td><input class="form-check-input" type="checkbox" name="email[{{ $clave }}]" value="1" {{ optional($prefs->get($clave))->email ?? true ? 'checked' : '' }}></td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
                <button class="btn btn-primary"><i class="fas fa-save me-1"></i> Guardar preferencias</button>
            </form>
        </div>
    </div>

    <div class="card border-0 shadow-sm mt-4">
        <div class="card-header bg-white"><h5 class="mb-0"><i class="fas fa-shield-halved me-2"></i>Seguridad de la cuenta</h5></div>
        <div class="card-body d-flex flex-wrap gap-2 align-items-center">
            @php $twofa = Illuminate\Support\Facades\DB::table('user_2fa')->where('user_id',$user->Usuario)->first(); @endphp
            <span class="badge {{ $twofa && $twofa->enabled ? 'bg-success' : 'bg-secondary' }}">
                2FA {{ $twofa && $twofa->enabled ? 'activada' : 'desactivada' }}
            </span>
            <a href="{{ route('avanzado.twofa.setup') }}" class="btn btn-sm btn-outline-primary">
                <i class="fas fa-qrcode me-1"></i>Configurar verificación en dos pasos
            </a>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .avatar-circle {
        width: 80px;
        height: 80px;
        font-size: 2rem;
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