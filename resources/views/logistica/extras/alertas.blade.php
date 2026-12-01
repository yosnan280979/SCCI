@extends('layouts.app')
@section('title', 'Alertas CSV')
@section('content')
<div class="container-fluid">
    @include('partials.messages')
<div class="card">
        <div class="card-header d-flex justify-content-between align-items-center gap-3 flex-wrap">
            <h3>Alertas de contenedores</h3>
            <div class="d-flex gap-2 flex-wrap align-items-center">
<button type="button" class="btn btn-sm btn-outline-primary select-all-btn">☑️ Seleccionar todo</button>
        <button type="button" class="btn btn-sm btn-outline-secondary clear-sel-btn">☐ Limpiar selección</button>
        <form class="d-inline" method="GET" action="{{ route('logistica.export', ['modulo' => 'alertas', 'tipo' => 'excel']) }}" target="_blank">
            <input type="hidden" class="sel-excel" name="selected"><button class="btn btn-success btn-sm">📊 Excel</button>
        </form>
        <form class="d-inline" method="GET" action="{{ route('logistica.export', ['modulo' => 'alertas', 'tipo' => 'pdf']) }}" target="_blank">
            <input type="hidden" class="sel-pdf" name="selected"><button class="btn btn-danger btn-sm">📄 PDF</button>
        </form>
        <form class="d-inline" method="GET" action="{{ route('logistica.export', ['modulo' => 'alertas', 'tipo' => 'print']) }}" target="_blank">
            <input type="hidden" class="sel-print" name="selected"><button class="btn btn-secondary btn-sm">🖨️ Imprimir</button>
        </form>
        <span class="text-muted small sel-count">0 seleccionados</span>
            </div>
            <form method="POST" action="{{ route('logistica.extras.alertas.leer-todas') }}">@csrf<button class="btn btn-primary btn-sm">Marcar todas como leídas</button></form>
        </div>
        <div class="card-body">
            <form method="GET" class="row g-2 mb-3"><div class="col-md-6"><input name="search" class="form-control" placeholder="Buscar alerta..." value="{{ request('search') }}"></div><div class="col-md-2"><button class="btn btn-primary btn-sm">Buscar</button></div></form>
            <div class="table-responsive">
                <table class="table table-bordered table-hover table-sm align-middle mb-0">
                    <thead class="table-light"><tr>
                        <th><input type="checkbox" class="select-all"></th>
                        <th>Tipo</th><th>Mensaje</th><th>Nivel</th><th>Fecha</th><th>Estado</th><th></th>
                    </tr></thead>
                    <tbody>
                    @forelse($alertas as $a)
                        <tr>
                            <td><input type="checkbox" class="select-item" value="{{ $a->id }}"></td>
                            <td>{{ $a->tipo }}</td>
                            <td>{{ $a->mensaje }}</td>
                            <td><span class="badge bg-{{ $a->nivel === 'danger' ? 'danger' : 'warning' }}">{{ $a->nivel }}</span></td>
                            <td>{{ $a->fecha_alerta->format('d/m/Y H:i') }}</td>
                            <td>{{ $a->leida ? 'Leída' : 'Pendiente' }}</td>
                            <td>
                                @unless($a->leida)
                                <form method="POST" action="{{ route('logistica.extras.alertas.leer', $a->id) }}">@csrf<button class="btn btn-sm btn-link">Marcar leída</button></form>
                                @endunless
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center text-muted">Sin alertas.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
            @include('partials.pagination', ['paginator' => $alertas, 'routeName' => 'logistica.extras.alertas'])
        </div>
    </div>
</div>
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const boxes = [...document.querySelectorAll('.select-item')];
    const count = document.querySelector('.sel-count');
    function sync(){ const ids=boxes.filter(b=>b.checked).map(b=>b.value).join(','); document.querySelectorAll('.sel-excel,.sel-pdf,.sel-print').forEach(i=>i.value=ids); if(count) count.textContent=boxes.filter(b=>b.checked).length+' seleccionados'; }
    document.querySelectorAll('.select-all-btn').forEach(b=>b.addEventListener('click',()=>{boxes.forEach(x=>x.checked=true);sync();}));
    document.querySelectorAll('.clear-sel-btn').forEach(b=>b.addEventListener('click',()=>{boxes.forEach(x=>x.checked=false);sync();}));
    boxes.forEach(b=>b.addEventListener('change',sync)); sync();
});
</script>
@endpush
@endsection
