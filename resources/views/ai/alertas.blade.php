@extends('layouts.app')
@section('title', 'Anomalías e IA')
@section('page_title', 'Anomalías e IA')

@section('content')
<div class="container-fluid px-0">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-800 mb-1"><i class="fas fa-shield-alt text-cyan me-2"></i>Anomalías y alertas predictivas</h2>
            <p class="text-muted mb-0">Detección automática de inconsistencias, duplicados, retrasos y vencimientos.</p>
        </div>
        <form method="POST" action="{{ route('ai.alertas.analizar') }}">
            @csrf
            <button class="btn btn-primary"><i class="fas fa-sync-alt me-1"></i> Analizar ahora</button>
        </form>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-3"><div class="scci-kpi"><div class="scci-kpi__label">Alertas abiertas</div><div class="scci-kpi__value text-warning">{{ $conteo['abiertas'] }}</div></div></div>
        <div class="col-md-3"><div class="scci-kpi"><div class="scci-kpi__label">Severidad alta</div><div class="scci-kpi__value text-danger">{{ $conteo['altas'] }}</div></div></div>
    </div>

    @if($arreglar)
    <div class="card border-cyan mb-4">
        <div class="card-header bg-transparent fw-700" style="border-bottom:1px solid rgba(14,116,144,.25)">
            <i class="fas fa-wrench me-2 text-cyan"></i>Corregir alerta: {{ $arreglar->titulo }}
            <span class="badge bg-secondary ms-2">ID {{ $arreglar->id }}</span>
        </div>
        <div class="card-body">
            <p class="small text-muted mb-3">{{ $arreglar->mensaje }}</p>
            <form method="POST" action="{{ route('ai.alertas.aplicar', $arreglar) }}">
                @csrf
                <div class="row g-3">
                    @switch($arreglar->tipo)
                        @case('bl_incompleto')
                            @foreach(($arreglar->datos['faltan'] ?? []) as $f)
                                @if($f === 'cliente')
                                    <div class="col-md-6">
                                        <label class="form-label small fw-600">Cliente</label>
                                        <select name="cliente_id" class="form-select" required>
                                            <option value="">Seleccione el cliente…</option>
                                            @foreach($catalogos['bl_clientes'] as $id => $nombre)
                                                <option value="{{ $id }}" {{ old('cliente_id') == $id ? 'selected' : '' }}>{{ $nombre }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                @elseif($f === 'proveedor')
                                    <div class="col-md-6">
                                        <label class="form-label small fw-600">Proveedor</label>
                                        <select name="proveedor_id" class="form-select" required>
                                            <option value="">Seleccione el proveedor…</option>
                                            @foreach($catalogos['bl_proveedores'] as $id => $nombre)
                                                <option value="{{ $id }}" {{ old('proveedor_id') == $id ? 'selected' : '' }}>{{ $nombre }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                @elseif($f === 'pais_origen')
                                    <div class="col-md-6">
                                        <label class="form-label small fw-600">País de origen</label>
                                        <input type="text" name="pais_origen" class="form-control" list="scci-paises" value="{{ old('pais_origen') }}" required>
                                    </div>
                                @elseif($f === 'producto')
                                    <div class="col-md-6">
                                        <label class="form-label small fw-600">Producto</label>
                                        <input type="text" name="producto" class="form-control" list="scci-productos" value="{{ old('producto') }}" required>
                                    </div>
                                @endif
                            @endforeach
                            <datalist id="scci-paises">@foreach($catalogos['paises'] as $p)<option value="{{ $p }}">@endforeach</datalist>
                            <datalist id="scci-productos">@foreach($catalogos['productos'] as $p)<option value="{{ $p }}">@endforeach</datalist>
                        @break

                        @case('bl_fechas')
                            <div class="col-md-6">
                                <label class="form-label small fw-600">Fecha de embarque</label>
                                <input type="date" name="fecha_embarque" class="form-control" value="{{ old('fecha_embarque') }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-600">Fecha de descarga</label>
                                <input type="date" name="fecha_descarga" class="form-control" value="{{ old('fecha_descarga') }}" required>
                            </div>
                        @break

                        @case('bl_valor_atipico')
                            <div class="col-md-6">
                                <label class="form-label small fw-600">Valor de factura</label>
                                <input type="number" step="0.01" min="0" name="valor_factura" class="form-control" value="{{ old('valor_factura') }}" required>
                            </div>
                        @break

                        @case('contenedor_estancado')
                            <div class="col-md-6">
                                <label class="form-label small fw-600">Estado del contenedor</label>
                                <select name="estado" class="form-select" required>
                                    @foreach($catalogos['estados'] as $e)
                                        <option value="{{ $e }}" {{ old('estado') === $e ? 'selected' : '' }}>{{ $e }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-600">Fecha de arribo</label>
                                <input type="date" name="fecha_arribo" class="form-control" value="{{ old('fecha_arribo') }}">
                            </div>
                        @break

                        @case('vencimiento_cc')
                            <div class="col-md-6">
                                <label class="form-label small fw-600">Nueva vigencia de CC</label>
                                <input type="date" name="vigencia" class="form-control" value="{{ old('vigencia') }}" required>
                            </div>
                        @break

                        @case('duplicado_cliente')
                        @case('duplicado_proveedor')
                            <div class="col-12">
                                <div class="form-check mb-2">
                                    <input class="form-check-input" type="radio" name="accion" id="scci-acc-1" value="conservar_este" {{ old('accion', 'conservar_este') === 'conservar_este' ? 'checked' : '' }}>
                                    <label class="form-check-label" for="scci-acc-1">
                                        Conservar «{{ $arreglar->datos['nombre'] ?? '' }}» (ID {{ $arreglar->referencia_id }}) y eliminar «{{ $arreglar->datos['otro'] ?? '' }}»
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="accion" id="scci-acc-2" value="conservar_otro" {{ old('accion') === 'conservar_otro' ? 'checked' : '' }}>
                                    <label class="form-check-label" for="scci-acc-2">
                                        Conservar «{{ $arreglar->datos['otro'] ?? '' }}» y eliminar «{{ $arreglar->datos['nombre'] ?? '' }}» (ID {{ $arreglar->referencia_id }})
                                    </label>
                                </div>
                                <small class="text-muted d-block mt-2">Se reasignarán los B/L que apuntaban al registro eliminado.</small>
                            </div>
                        @break

                        @default
                            <div class="col-12">
                                <label class="form-label small fw-600">Resolución aplicada</label>
                                <textarea name="resolucion" rows="3" class="form-control" placeholder="Describe cómo se resolvió esta alerta…" required>{{ old('resolucion') }}</textarea>
                                <small class="text-muted">Esta alerta no tiene una corrección automática; se registrará la resolución manual.</small>
                            </div>
                    @endswitch
                </div>
                <div class="mt-3 d-flex flex-wrap gap-2">
                    <button type="submit" class="btn btn-primary"><i class="fas fa-check me-1"></i> Guardar corrección</button>
                    <a href="{{ route('ai.alertas.index') }}" class="btn btn-outline-secondary">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
    @endif

    <div class="card">
        <div class="card-body">
            <form method="GET" class="row g-2 mb-3">
                <div class="col-md-3">
                    <select name="estado" class="form-select">
                        <option value="">Todas</option>
                        <option value="abiertas" {{ request('estado')==='abiertas'?'selected':'' }}>Abiertas</option>
                        <option value="leidas" {{ request('estado')==='leidas'?'selected':'' }}>Leídas</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <select name="severidad" class="form-select">
                        <option value="">Todas las severidades</option>
                        <option value="alta" {{ request('severidad')==='alta'?'selected':'' }}>Alta</option>
                        <option value="media" {{ request('severidad')==='media'?'selected':'' }}>Media</option>
                        <option value="baja" {{ request('severidad')==='baja'?'selected':'' }}>Baja</option>
                    </select>
                </div>
                <div class="col-md-2"><button class="btn btn-outline-primary">Filtrar</button></div>
            </form>

            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead><tr><th>Severidad</th><th>Tipo</th><th>Título</th><th>Detalle</th><th>Fecha</th><th>Acciones</th></tr></thead>
                    <tbody>
                    @forelse($alertas as $a)
                        <tr class="{{ $a->leida ? 'text-muted' : '' }}">
                            <td><span class="badge bg-{{ $a->severidad==='alta'?'danger':($a->severidad==='media'?'warning':'secondary') }}">{{ $a->severidad }}</span></td>
                            <td><small>{{ $a->modulo }} · {{ $a->tipo }}</small></td>
                            <td class="fw-600">{{ $a->titulo }}</td>
                            <td class="small">
                                {{ $a->mensaje }}
                                @php $exp = data_get($a->datos, 'explicacion', []); @endphp
                                @if($exp)
                                    <details class="mt-1"><summary class="text-primary" style="cursor:pointer">{{ session('scci_locale')==='en' ? 'Why / evidence' : 'Por qué / evidencia' }}</summary>
                                        <div class="mt-1 p-2 bg-light rounded border">
                                            @if(!empty($exp['regla']))<div><strong>{{ session('scci_locale')==='en' ? 'Rule' : 'Regla' }}:</strong> {{ $exp['regla'] }}</div>@endif
                                            @if(!empty($exp['evidencia']))<div><strong>{{ session('scci_locale')==='en' ? 'Evidence' : 'Evidencia' }}:</strong> {{ $exp['evidencia'] }}</div>@endif
                                            @if(!empty($exp['impacto']))<div><strong>{{ session('scci_locale')==='en' ? 'Impact' : 'Impacto' }}:</strong> {{ $exp['impacto'] }}</div>@endif
                                            @if(!empty($exp['recomendacion']))<div><strong>{{ session('scci_locale')==='en' ? 'Recommendation' : 'Recomendación' }}:</strong> {{ $exp['recomendacion'] }}</div>@endif
                                        </div>
                                    </details>
                                @endif
                                @if($a->estaResuelta())
                                    <div class="mt-1"><span class="badge bg-success" title="{{ $a->resolucion }}"><i class="fas fa-check me-1"></i>Corregida</span></div>
                                @endif
                            </td>
                            <td class="small">{{ $a->created_at->format('d/m/Y H:i') }}</td>
                            <td class="text-nowrap">
                                @if($a->puedeArreglar(auth()->user()) && !$a->estaResuelta())
                                    <a href="{{ route('ai.alertas.index', array_filter(['estado'=>request('estado'),'severidad'=>request('severidad'),'arreglar'=>$a->id])) }}" class="btn btn-sm btn-outline-primary"><i class="fas fa-wrench me-1"></i>Arreglar</a>
                                @endif
                                @if(!$a->leida)
                                <form method="POST" action="{{ route('ai.alertas.marcar', $a) }}" class="d-inline">@csrf<button class="btn btn-sm btn-outline-success">Leer</button></form>
                                @endif
                                <form method="POST" action="{{ route('ai.alertas.destroy', $a) }}" class="d-inline">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Borrar</button></form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center py-4 text-muted">No hay alertas con estos filtros.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
            {{ $alertas->links() }}
        </div>
    </div>
</div>
@endsection
