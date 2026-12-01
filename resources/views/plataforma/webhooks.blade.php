@extends('layouts.app')
@section('title', 'Webhooks salientes')
@section('page_title', 'Webhooks salientes')
@section('content')
<div class="container-fluid px-0">
    <h2 class="fw-800 mb-1"><i class="fas fa-plug text-cyan me-2"></i>Webhooks salientes</h2>
    <p class="text-muted mb-4">Entregas firmadas con HMAC y reintentos automáticos.</p>
    <div class="card mb-4"><div class="card-header fw-700">Nuevo webhook</div><div class="card-body">
        <form method="POST" action="{{ route('plataforma.webhooks.store') }}" class="row g-2 align-items-end">
            @csrf
            <div class="col-md-3"><label class="small">Nombre</label><input name="nombre" class="form-control" required></div>
            <div class="col-md-5"><label class="small">URL</label><input name="url" class="form-control" required placeholder="https://..."></div>
            <div class="col-md-2"><label class="small">Evento</label><input name="evento" class="form-control" required placeholder="alerta.creada"></div>
            <div class="col-md-2"><button class="btn btn-primary w-100">Crear</button></div>
        </form>
    </div></div>
    <div class="card mb-4"><div class="card-header fw-700">Webhooks configurados</div><div class="card-body p-0">
        <table class="table table-sm mb-0"><thead><tr><th>Nombre</th><th>Evento</th><th>URL</th><th>Activo</th><th></th></tr></thead><tbody>
        @forelse($hooks as $h)
            <tr><td>{{ $h->nombre }}</td><td><code>{{ $h->evento }}</code></td><td><small>{{ $h->url }}</small></td>
            <td><span class="badge bg-{{ $h->activo ? 'success' : 'secondary' }}">{{ $h->activo ? 'Sí' : 'No' }}</span></td>
            <td>
                <a href="{{ route('plataforma.webhooks.toggle', $h->id) }}" class="btn btn-sm btn-outline-secondary">Toggle</a>
                <a href="{{ route('plataforma.webhooks.test', $h->id) }}" class="btn btn-sm btn-outline-primary">Probar</a>
            </td></tr>
        @empty <tr><td colspan="5" class="text-center text-muted">Sin webhooks.</td></tr>@endforelse
        </tbody></table>
    </div></div>
    <div class="card"><div class="card-header fw-700">Últimas entregas</div><div class="card-body p-0">
        <table class="table table-sm mb-0"><thead><tr><th>Evento</th><th>Estado</th><th>Intentos</th><th>Respuesta</th><th></th></tr></thead><tbody>
        @forelse($entregas as $e)
            <tr><td>{{ $e->evento }}</td><td><span class="badge bg-{{ $e->estado==='entregado'?'success':'danger' }}">{{ $e->estado }}</span></td>
            <td>{{ $e->intentos }}</td><td><small>{{ $e->respuesta }}</small></td>
            <td><a href="{{ route('plataforma.webhooks.retry', $e->id) }}" class="btn btn-sm btn-outline-warning">Reintentar</a></td></tr>
        @empty <tr><td colspan="5" class="text-center text-muted">Sin entregas.</td></tr>@endforelse
        </tbody></table>
    </div></div>
</div>
@endsection
