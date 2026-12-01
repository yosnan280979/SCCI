@extends('layouts.app')
@section('title', 'Solicitud de aprobación')
@section('page_title', 'Solicitud de aprobación')

@section('content')
<div class="container-fluid px-0">
    <div class="card" style="max-width:900px">
        <div class="card-header bg-transparent d-flex justify-content-between align-items-center">
            <strong>{{ $aprobacion->titulo }}</strong>
            <span class="badge bg-{{ $aprobacion->estado==='aprobado'?'success':($aprobacion->estado==='rechazado'?'danger':'warning') }}">{{ $aprobacion->estado }}</span>
        </div>
        <div class="card-body">
            <dl class="row mb-0">
                <dt class="col-sm-3">Módulo</dt><dd class="col-sm-9">{{ $aprobacion->modulo }}{{ $aprobacion->referencia_id ? ' · ref #'.$aprobacion->referencia_id : '' }}</dd>
                <dt class="col-sm-3">Solicitada por</dt><dd class="col-sm-9">{{ $aprobacion->solicitado_por }} el {{ $aprobacion->created_at->format('d/m/Y H:i') }}</dd>
                <dt class="col-sm-3">Aprobador</dt><dd class="col-sm-9">{{ $aprobacion->aprobador ?? 'Cualquier administrador' }}</dd>
                <dt class="col-sm-3">Descripción</dt><dd class="col-sm-9">{{ $aprobacion->descripcion ?: '—' }}</dd>
                @if($aprobacion->resuelto_por)
                    <dt class="col-sm-3">Resuelta por</dt><dd class="col-sm-9">{{ $aprobacion->resuelto_por }} el {{ $aprobacion->resuelto_en?->format('d/m/Y H:i') }}</dd>
                    <dt class="col-sm-3">Notas</dt><dd class="col-sm-9">{{ $aprobacion->notas ?: '—' }}</dd>
                @endif
            </dl>
        </div>
        @if($aprobacion->estado === 'pendiente' && \App\Services\AiScopeService::isAdmin(auth()->user()))
        <div class="card-footer bg-transparent">
            <form method="POST" action="{{ route('aprobaciones.decidir', [$aprobacion, 'aprobar']) }}" class="d-inline">
                @csrf
                <input name="notas" class="form-control d-inline-block w-auto" placeholder="Notas (opcional)" style="width:260px">
                <button class="btn btn-success"><i class="fas fa-check me-1"></i>Aprobar</button>
            </form>
            <form method="POST" action="{{ route('aprobaciones.decidir', [$aprobacion, 'rechazar']) }}" class="d-inline">
                @csrf
                <input name="notas" class="form-control d-inline-block w-auto" placeholder="Motivo" style="width:260px">
                <button class="btn btn-danger"><i class="fas fa-xmark me-1"></i>Rechazar</button>
            </form>
        </div>
        @endif
    </div>
</div>
@endsection
