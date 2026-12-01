@extends('layouts.app')
@section('title', 'Verificación en dos pasos')
@section('page_title', 'Verificación en dos pasos')

@section('content')
<div class="container-fluid px-0">
    <div class="card" style="max-width:760px">
        <div class="card-header bg-transparent fw-700"><i class="fas fa-shield-halved me-2"></i>Verificación en dos pasos (TOTP)</div>
        <div class="card-body">
            @if($row && $row->enabled)
                <div class="alert alert-success">La verificación en dos pasos está <strong>activa</strong>.</div>
                <form method="POST" action="{{ route('avanzado.twofa.disable') }}" class="row g-2 align-items-end">
                    @csrf
                    <div class="col-md-6"><label class="small">Código actual para desactivar</label><input name="codigo" class="form-control" maxlength="6" required></div>
                    <div class="col-md-6"><button class="btn btn-outline-danger">Desactivar</button></div>
                </form>
            @else
                <p class="small text-muted">Escanea el URI con Google Authenticator, Authy o cualquier app TOTP, luego escribe el código de 6 dígitos.</p>
                <div class="alert alert-light"><code style="word-break:break-all">{{ $uri }}</code></div>
                <p class="small"><strong>Secreto:</strong> <code>{{ $secret }}</code></p>
                <form method="POST" action="{{ route('avanzado.twofa.enable') }}" class="row g-2 align-items-end">
                    @csrf
                    <div class="col-md-6"><label class="small">Código de 6 dígitos</label><input name="codigo" class="form-control" maxlength="6" required></div>
                    <div class="col-md-6"><button class="btn btn-primary">Activar 2FA</button></div>
                </form>
            @endif
        </div>
    </div>
</div>
@endsection
