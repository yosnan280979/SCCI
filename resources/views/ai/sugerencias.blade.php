@extends('layouts.app')
@section('title', 'Autocorrección de datos')
@section('page_title', 'Autocorrección de datos')

@section('content')
<div class="container-fluid px-0">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-800 mb-1"><i class="fas fa-magic text-cyan me-2"></i>Autocorrección de datos</h2>
            <p class="text-muted mb-0">Propuestas generadas por IA local. Revisa y aplica solo lo que consideres correcto.</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <form method="POST" action="{{ route('ai.sugerencias.analizar') }}">
                @csrf
                <button class="btn btn-primary"><i class="fas fa-search me-1"></i> Buscar correcciones</button>
            </form>
            @if(\App\Services\AiScopeService::isAdmin(auth()->user()))
            <form method="POST" action="{{ route('ai.sugerencias.auto') }}">
                @csrf
                <button class="btn btn-success"><i class="fas fa-bolt me-1"></i> Aplicar automáticamente</button>
            </form>
            @endif
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-4"><div class="scci-kpi"><div class="scci-kpi__label">Pendientes</div><div class="scci-kpi__value text-warning">{{ $conteo['pendientes'] }}</div></div></div>
        <div class="col-md-4"><div class="scci-kpi"><div class="scci-kpi__label">Aplicadas</div><div class="scci-kpi__value text-success">{{ $conteo['aplicadas'] }}</div></div></div>
        <div class="col-md-4"><div class="scci-kpi"><div class="scci-kpi__label">Rechazadas</div><div class="scci-kpi__value text-muted">{{ $conteo['rechazadas'] }}</div></div></div>
    </div>

    <div class="card">
        <div class="card-body">
            <form method="GET" class="row g-2 mb-3">
                <div class="col-md-3">
                    <select name="estado" class="form-select">
                        <option value="pendiente" {{ request('estado','pendiente')==='pendiente'?'selected':'' }}>Pendientes</option>
                        <option value="aplicada" {{ request('estado')==='aplicada'?'selected':'' }}>Aplicadas</option>
                        <option value="rechazada" {{ request('estado')==='rechazada'?'selected':'' }}>Rechazadas</option>
                        <option value="">Todas</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <select name="tipo" class="form-select">
                        <option value="">Todos los tipos</option>
                        @foreach(['duplicado','alias','normalizar_bl','completar_bl','fechas_bl'] as $t)
                            <option value="{{ $t }}" {{ request('tipo')===$t?'selected':'' }}>{{ $t }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2"><button class="btn btn-outline-primary">Filtrar</button></div>
            </form>

            <form method="POST" action="{{ route('ai.sugerencias.aplicar') }}" id="formAplicar">
                @csrf
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead><tr>
                            <th><input type="checkbox" id="chkAll"></th>
                            <th>Tipo</th><th>Tabla / registro</th><th>Campo</th>
                            <th>Valor actual</th><th>Propuesto</th><th>Confianza</th><th>Motivo</th>
                        </tr></thead>
                        <tbody>
                        @forelse($sugerencias as $s)
                            <tr>
                                <td>
                                    @if($s->estado==='pendiente')
                                        <input type="checkbox" name="ids[]" value="{{ $s->id }}" class="chkSug">
                                    @endif
                                </td>
                                <td><span class="badge bg-info">{{ $s->tipo }}</span></td>
                                <td><small>{{ $s->tabla }} #{{ $s->registro_id }}</small></td>
                                <td><code>{{ $s->campo }}</code></td>
                                <td class="small text-danger" style="max-width:220px;word-break:break-word">{{ $s->valor_actual ?? '—' }}</td>
                                <td class="small text-success" style="max-width:220px;word-break:break-word">{{ $s->valor_propuesto }}</td>
                                <td><span class="badge bg-{{ $s->confianza>=90?'success':($s->confianza>=80?'warning':'secondary') }}">{{ $s->confianza }}%</span></td>
                                <td class="small">{{ $s->motivo }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="8" class="text-center py-4 text-muted">No hay sugerencias con estos filtros. Pulsa “Buscar correcciones”.</td></tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
                @if($sugerencias->where('estado','pendiente')->count())
                <div class="mt-3 d-flex gap-2">
                    <button class="btn btn-success"><i class="fas fa-check me-1"></i> Aplicar seleccionadas</button>
                </div>
                @endif
            </form>

            {{ $sugerencias->links() }}
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.getElementById('chkAll')?.addEventListener('change', function () {
    document.querySelectorAll('.chkSug').forEach(c => c.checked = this.checked);
});
</script>
@endpush
