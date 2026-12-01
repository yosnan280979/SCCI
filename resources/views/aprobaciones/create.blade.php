@extends('layouts.app')
@section('title', 'Nueva aprobación')
@section('page_title', 'Nueva aprobación')

@section('content')
<div class="container-fluid px-0">
    <div class="card" style="max-width:820px">
        <div class="card-header bg-transparent fw-700"><i class="fas fa-paper-plane me-2"></i>Enviar solicitud a aprobación</div>
        <div class="card-body">
            <form method="POST" action="{{ route('aprobaciones.store') }}">
                @csrf
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-600">Módulo</label>
                        <select name="modulo" class="form-select" required>
                            @foreach(['contratos','solicitudes','logistica','finanzas','maestros','sistema','otro'] as $m)
                                <option value="{{ $m }}" {{ old('modulo')===$m?'selected':'' }}>{{ ucfirst($m) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-600">ID del registro (opcional)</label>
                        <input type="number" name="referencia_id" class="form-control" value="{{ old('referencia_id') }}">
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-600">Título</label>
                        <input name="titulo" class="form-control" value="{{ old('titulo') }}" required placeholder="Ej. Autorizar fusión de contratos duplicados">
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-600">Descripción</label>
                        <textarea name="descripcion" rows="3" class="form-control">{{ old('descripcion') }}</textarea>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-600">Aprobador</label>
                        <select name="aprobador" class="form-select">
                            <option value="">Cualquier administrador</option>
                            @foreach($usuarios as $u)
                                <option value="{{ $u }}" {{ old('aprobador')===$u?'selected':'' }}>{{ $u }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="mt-3 d-flex gap-2">
                    <button class="btn btn-primary"><i class="fas fa-paper-plane me-1"></i> Enviar</button>
                    <a href="{{ route('aprobaciones.index') }}" class="btn btn-outline-secondary">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
