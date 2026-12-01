<!DOCTYPE html>
<html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Verificación en dos pasos · SCCI</title>
<link href="{{ asset('vendor/bootstrap/5.3.3/css/bootstrap.min.css') }}" rel="stylesheet"></head>
<body class="bg-light">
<div class="container" style="max-width:420px;margin-top:8vh">
    <div class="card shadow-sm">
        <div class="card-body p-4">
            <div class="text-center mb-4">
                <img src="{{ asset('images/icon.png') }}" width="56" alt="SCCI">
                <h4 class="mt-3 mb-1">Verificación en dos pasos</h4>
                <p class="text-muted small mb-0">Introduce el código de tu aplicación autenticadora.</p>
            </div>
            @if($errors->any())<div class="alert alert-danger small">{{ $errors->first() }}</div>@endif
            @if(session('error'))<div class="alert alert-danger small">{{ session('error') }}</div>@endif
            <form method="POST" action="{{ route('avanzado.twofa.verify') }}">
                @csrf
                <input name="codigo" class="form-control text-center fs-4" maxlength="6" placeholder="000000" autocomplete="one-time-code" required>
                <button class="btn btn-primary w-100 mt-3">Verificar</button>
            </form>
            <a href="{{ route('login') }}" class="btn btn-link w-100 btn-sm mt-2">Volver al inicio de sesión</a>
        </div>
    </div>
</div>
</body></html>
