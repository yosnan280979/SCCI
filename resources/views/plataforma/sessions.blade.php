@extends('layouts.app')
@section('title', 'Sesiones y tokens')
@section('page_title', 'Sesiones y tokens')
@section('content')
<div class="container-fluid px-0">
    <h2 class="fw-800 mb-1"><i class="fas fa-shield-halved text-cyan me-2"></i>Sesiones y tokens activos</h2>
    <p class="text-muted mb-4">Dispositivos con sesión abierta y tokens de API. Puedes revocar cualquiera.</p>
    <div class="row g-4">
        <div class="col-lg-6"><div class="card"><div class="card-header fw-700">Sesiones</div><div class="card-body p-0">
            <table class="table table-sm mb-0"><thead><tr><th>ID</th><th>IP</th><th>Última actividad</th><th></th></tr></thead><tbody>
            @forelse($sesiones as $s)
                <tr><td><small>{{ substr($s->id,0,12) }}…</small></td><td>{{ $s->ip_address }}</td>
                <td><small>{{ $s->last_activity ? date('d/m/Y H:i', $s->last_activity) : '—' }}</small></td>
                <td><form method="POST" action="{{ route('plataforma.session.revoke') }}">@csrf<input type="hidden" name="tipo" value="sesion"><input type="hidden" name="id" value="{{ $s->id }}"><button class="btn btn-sm btn-outline-danger">Cerrar</button></form></td></tr>
            @empty <tr><td colspan="4" class="text-center text-muted">Sin sesiones registradas.</td></tr>@endforelse
            </tbody></table>
        </div></div></div>
        <div class="col-lg-6"><div class="card"><div class="card-header fw-700">Tokens de API</div><div class="card-body p-0">
            <table class="table table-sm mb-0"><thead><tr><th>Nombre</th><th>Creado</th><th>Uso</th><th></th></tr></thead><tbody>
            @forelse($tokens as $t)
                <tr><td>{{ $t->name }}</td><td><small>{{ $t->created_at }}</small></td><td>{{ $t->times_used ?? 0 }}</td>
                <td><form method="POST" action="{{ route('plataforma.session.revoke') }}">@csrf<input type="hidden" name="tipo" value="token"><input type="hidden" name="id" value="{{ $t->id }}"><button class="btn btn-sm btn-outline-danger">Revocar</button></form></td></tr>
            @empty <tr><td colspan="4" class="text-center text-muted">Sin tokens.</td></tr>@endforelse
            </tbody></table>
        </div></div></div>
    </div>
</div>
@endsection
