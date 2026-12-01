@extends('layouts.app')

@section('title', 'Auditoría')

@section('content')
<div class="container-fluid">
    @include('partials.messages')

    <div class="card">
        <div class="card-header"><h3>Bitácora de auditoría</h3></div>
        <div class="card-body">
            <form method="GET" class="row g-2 mb-3">
                <div class="col-md-2"><input name="usuario" class="form-control" placeholder="Usuario" value="{{ request('usuario') }}"></div>
                <div class="col-md-2">
                    <select name="action" class="form-select">
                        <option value="">Todas las acciones</option>
                        @foreach(['created','updated','deleted'] as $a)
                            <option value="{{ $a }}" {{ request('action')==$a ? 'selected' : '' }}>{{ $a }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3"><input name="modelo" class="form-control" placeholder="Modelo" value="{{ request('modelo') }}"></div>
                <div class="col-md-2"><input type="date" name="desde" class="form-control" value="{{ request('desde') }}"></div>
                <div class="col-md-2"><input type="date" name="hasta" class="form-control" value="{{ request('hasta') }}"></div>
                <div class="col-md-1"><button class="btn btn-primary w-100"><i class="fas fa-search"></i></button></div>
            </form>
            <div class="table-responsive">
                <table class="table table-sm table-striped align-middle mb-0">
                    <thead><tr><th>Fecha</th><th>Usuario</th><th>Acción</th><th>Modelo</th><th>Id</th><th>IP</th><th>Cambios</th></tr></thead>
                    <tbody>
                    @forelse($audits as $a)
                        <tr>
                            <td>{{ $a->created_at->format('d/m/Y H:i') }}</td>
                            <td>{{ $a->usuario ?? '-' }}</td>
                            <td><span class="badge bg-{{ $a->action==='created'?'success':($a->action==='deleted'?'danger':'primary') }}">{{ $a->action }}</span></td>
                            <td><small>{{ class_basename($a->model_type) }}</small></td>
                            <td><small>{{ $a->model_id }}</small></td>
                            <td><small>{{ $a->ip }}</small></td>
                            <td><small><pre class="mb-0" style="white-space:pre-wrap">{{ json_encode($a->new_values ?? $a->old_values, JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE) }}</pre></small></td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center text-muted">Sin registros</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
            @include('partials.pagination', ['paginator' => $audits, 'routeName' => 'auditoria.index'])
        </div>
    </div>
</div>
@endsection
