@extends('layouts.app')
@section('title', 'Gestión documental')
@section('page_title', 'Gestión documental')
@section('content')
<div class="container-fluid px-0">
    <h2 class="fw-800 mb-1"><i class="fas fa-folder-open text-cyan me-2"></i>Gestión documental</h2>
    <p class="text-muted mb-4">Carpetas, versiones, retención y búsqueda de documentos.</p>
    <div class="row g-4">
        <div class="col-lg-4">
            <div class="card mb-4"><div class="card-header fw-700">Carpetas</div><div class="card-body">
                <form method="POST" action="{{ route('plataforma.carpetas.store') }}" class="row g-2">
                    @csrf
                    <div class="col-8"><input name="nombre" class="form-control form-control-sm" placeholder="Nombre de carpeta" required></div>
                    <div class="col-4"><input name="retencion_dias" type="number" class="form-control form-control-sm" placeholder="Retención"></div>
                    <div class="col-12"><button class="btn btn-sm btn-primary">Crear carpeta</button></div>
                </form>
                <ul class="list-group list-group-flush mt-3">
                @foreach($carpetas as $c)<li class="list-group-item small">{{ $c->nombre }} @if($c->retencion_dias)<span class="text-muted">({{ $c->retencion_dias }} días)</span>@endif</li>@endforeach
                </ul>
            </div></div>
        </div>
        <div class="col-lg-8">
            <div class="card mb-4"><div class="card-header fw-700">Nuevo documento</div><div class="card-body">
                <form method="POST" action="{{ route('plataforma.documentos.store') }}" enctype="multipart/form-data" class="row g-2">
                    @csrf
                    <div class="col-md-5"><input name="titulo" class="form-control" placeholder="Título" required></div>
                    <div class="col-md-3"><select name="carpeta_id" class="form-select"><option value="">Sin carpeta</option>@foreach($carpetas as $c)<option value="{{ $c->id }}">{{ $c->nombre }}</option>@endforeach</select></div>
                    <div class="col-md-2"><input name="retencion_dias" type="number" class="form-control" placeholder="Retención"></div>
                    <div class="col-md-2">@include('partials.file_input', ['name' => 'archivo'])</div>
                    <div class="col-12"><textarea name="contenido" class="form-control" rows="2" placeholder="Contenido (opcional)"></textarea></div>
                    <div class="col-12"><button class="btn btn-primary btn-sm">Guardar documento</button></div>
                </form>
            </div></div>
            <div class="card"><div class="card-header fw-700">Documentos y versiones</div><div class="card-body p-0">
                <table class="table table-sm mb-0"><thead><tr><th>Título</th><th>Carpeta</th><th>Versión</th><th>Retención</th><th></th></tr></thead><tbody>
                @forelse($docs as $d)
                    <tr><td>{{ $d->titulo }}</td><td>{{ $d->carpeta_id ? ('Carpeta '.$d->carpeta_id) : '—' }}</td>
                    <td><span class="badge bg-info">v{{ $d->version_actual }}</span></td><td><small>{{ $d->retencion_hasta ?? '—' }}</small></td>
                    <td><form method="POST" action="{{ route('plataforma.documentos.version', $d->id) }}" class="d-flex gap-1">@csrf<input name="contenido" class="form-control form-control-sm" placeholder="Nuevo contenido" required><input name="notas" class="form-control form-control-sm" placeholder="Notas"><button class="btn btn-sm btn-outline-primary">Nueva versión</button></form></td></tr>
                @empty <tr><td colspan="5" class="text-center text-muted">Sin documentos.</td></tr>@endforelse
                </tbody></table>
            </div></div>
        </div>
    </div>
</div>
@endsection
