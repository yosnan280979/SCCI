@extends('layouts.auth')

@php
    $en = session('scci_locale') === 'en';
    $t = fn($es, $enTexto) => $en ? $enTexto : $es;
@endphp

@section('title', $en ? 'Sign in' : 'Iniciar Sesión')

@section('content')
<div>
    <div class="d-flex justify-content-center gap-2 mb-4">
        <a href="{{ route('idioma','es') }}" class="btn btn-sm px-3 {{ !$en ? 'btn-primary' : 'btn-outline-secondary' }}">ES</a>
        <a href="{{ route('idioma','en') }}" class="btn btn-sm px-3 {{ $en ? 'btn-primary' : 'btn-outline-secondary' }}">EN</a>
    </div>

    <form action="{{ route('login') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label for="Usuario" class="form-label small fw-600">{{ $t('Usuario', 'Username') }}</label>
            <div class="input-group">
                <span class="input-group-text" style="background:var(--bg-surface); border-color:var(--border-strong); color:var(--text-secondary);">
                    <i class="fas fa-user"></i>
                </span>
                <input type="text" id="Usuario" name="Usuario"
                       class="form-control @error('Usuario') is-invalid @enderror"
                       placeholder="{{ $t('Ingresa tu usuario', 'Enter your username') }}"
                       value="{{ old('Usuario') }}" required autofocus autocomplete="username">
                @error('Usuario')
                    <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                @enderror
            </div>
        </div>

        <div class="mb-3">
            <label for="password" class="form-label small fw-600">{{ $t('Contraseña', 'Password') }}</label>
            <div class="input-group">
                <span class="input-group-text" style="background:var(--bg-surface); border-color:var(--border-strong); color:var(--text-secondary);">
                    <i class="fas fa-lock"></i>
                </span>
                <input type="password" id="password" name="password"
                       class="form-control @error('password') is-invalid @enderror"
                       placeholder="{{ $t('Ingresa tu contraseña', 'Enter your password') }}" required autocomplete="current-password">
                <button class="btn btn-outline-secondary" type="button" id="togglePassword" title="{{ $t('Mostrar contraseña', 'Show password') }}" tabindex="-1">
                    <i class="fas fa-eye" id="togglePasswordIcon"></i>
                </button>
                @error('password')
                    <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                @enderror
            </div>
        </div>

        <div class="d-flex justify-content-between align-items-center mb-4">
            <div class="form-check">
                <input class="form-check-input" type="checkbox" id="remember" name="remember">
                <label class="form-check-label small" for="remember">{{ $t('Recordarme', 'Remember me') }}</label>
            </div>
            <small class="text-muted"><i class="fas fa-lock me-1"></i>{{ $t('Conexión segura', 'Secure connection') }}</small>
        </div>

        <button type="submit" class="btn btn-primary w-100 py-2 fw-600">
            <i class="fas fa-sign-in-alt me-1"></i> {{ $t('Iniciar Sesión', 'Sign in') }}
        </button>
    </form>
</div>
@endsection

@push('scripts')
<script>
document.getElementById('togglePassword').addEventListener('click', function () {
    var input = document.getElementById('password');
    var icon = document.getElementById('togglePasswordIcon');
    if (input.type === 'password') { input.type = 'text'; icon.className = 'fas fa-eye-slash'; }
    else { input.type = 'password'; icon.className = 'fas fa-eye'; }
});
</script>
@endpush
