@extends('layouts.app')
@section('title', 'Configuración de plataforma')
@section('page_title', 'Configuración de plataforma')
@section('content')
<div class="container-fluid px-0">
    <h2 class="fw-800 mb-1"><i class="fas fa-sliders text-cyan me-2"></i>Configuración de plataforma</h2>
    <p class="text-muted mb-4">Política de contraseñas, alertas y webhooks.</p>
    <div class="card" style="max-width:820px"><div class="card-body">
        <form method="POST" action="{{ route('plataforma.settings.save') }}">
            @csrf
            <div class="row g-3">
                @foreach([
                    'pwd_min_length' => 'Longitud mínima de contraseña',
                    'pwd_expire_days' => 'Caducidad de contraseña (días)',
                    'pwd_history_count' => 'Historial de contraseñas',
                    'pwd_require_upper' => 'Exigir mayúscula (1/0)',
                    'pwd_require_digit' => 'Exigir número (1/0)',
                    'pwd_require_symbol' => 'Exigir símbolo (1/0)',
                    'security_alerts' => 'Alertas de seguridad (1/0)',
                    'webhook_retries' => 'Reintentos de webhook',
                ] as $clave => $label)
                    <div class="col-md-6">
                        <label class="form-label small">{{ $label }}</label>
                        <input name="{{ $clave }}" type="number" class="form-control" value="{{ $valores[$clave] ?? '' }}">
                    </div>
                @endforeach
            </div>
            <button class="btn btn-primary mt-3">Guardar</button>
        </form>
    </div></div>
</div>
@endsection
