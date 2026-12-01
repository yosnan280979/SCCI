@extends('layouts.app')
@php $en = session('scci_locale') === 'en'; $t = fn($es,$enTxt) => $en ? $enTxt : $es; @endphp
@section('title','Duplicados IA')
@section('page_title','Duplicados IA')

@section('content')
<div class="container-fluid px-0">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <div><h2 class="fw-800 mb-1"><i class="fas fa-clone text-cyan me-2"></i>{{ $t('Revisión de duplicados con IA', 'AI duplicate review') }}</h2>
    <p class="text-muted mb-0">{{ $t('La IA detecta clientes, proveedores y contratos repetidos. La fusión reasigna referencias y elimina el duplicado.', 'AI detects repeated clients, suppliers and contracts. Merging reassigns references and removes the duplicate.') }}</p></div>
    <form method="POST" action="{{ route('ai.duplicados.analizar') }}">@csrf<button class="btn btn-primary"><i class="fas fa-search me-1"></i> {{ $t('Buscar duplicados', 'Find duplicates') }}</button></form>
  </div>

  <div class="row g-3 mb-4">
    <div class="col-md-4"><div class="scci-kpi"><div class="scci-kpi__label">{{ $t('Pendientes', 'Pending') }}</div><div class="scci-kpi__value text-warning">{{ $conteo['pendientes'] }}</div></div></div>
    <div class="col-md-4"><div class="scci-kpi"><div class="scci-kpi__label">{{ $t('Fusionados', 'Merged') }}</div><div class="scci-kpi__value text-success">{{ $conteo['fusionados'] }}</div></div></div>
    <div class="col-md-4"><div class="scci-kpi"><div class="scci-kpi__label">{{ $t('Rechazados', 'Rejected') }}</div><div class="scci-kpi__value text-muted">{{ $conteo['rechazados'] }}</div></div></div>
  </div>

  <div class="card"><div class="card-body">
    <form method="GET" class="row g-2 mb-3">
      <div class="col-md-3"><select name="estado" class="form-select">
        <option value="pendiente" {{ request('estado','pendiente')==='pendiente'?'selected':'' }}>{{ $t('Pendientes', 'Pending') }}</option>
        <option value="fusionado" {{ request('estado')==='fusionado'?'selected':'' }}>{{ $t('Fusionados', 'Merged') }}</option>
        <option value="rechazado" {{ request('estado')==='rechazado'?'selected':'' }}>{{ $t('Rechazados', 'Rejected') }}</option>
        <option value="error" {{ request('estado')==='error'?'selected':'' }}>{{ $t('Con error', 'With error') }}</option>
      </select></div>
      <div class="col-md-3"><select name="tabla" class="form-select">
        <option value="">{{ $t('Todas las tablas', 'All tables') }}</option>
        @foreach(['Nomenclador Clientes','Nomenclador Proveedores','Contratos'] as $tb)
          <option value="{{ $tb }}" {{ request('tabla')===$tb?'selected':'' }}>{{ $tb }}</option>
        @endforeach
      </select></div>
      <div class="col-md-2"><button class="btn btn-outline-primary">{{ $t('Filtrar', 'Filter') }}</button></div>
    </form>

    <form method="POST" action="{{ route('ai.duplicados.fusionar') }}" id="frmFusionar">@csrf
    <div class="table-responsive"><table class="table table-hover mb-0">
      <thead><tr>
        <th style="width:38px"><input type="checkbox" id="chkAllDup" title="{{ $t('Seleccionar todos', 'Select all') }}"></th>
        <th>{{ $t('Tabla', 'Table') }}</th><th>{{ $t('Etiqueta', 'Label') }}</th>
        <th>{{ $t('Mantener', 'Keep') }}</th><th>{{ $t('Eliminar', 'Delete') }}</th>
        <th>{{ $t('Motivo', 'Reason') }}</th><th>{{ $t('Estado', 'Status') }}</th>
      </tr></thead>
      <tbody>
      @forelse($duplicados as $d)
        <tr>
          <td>@if($d->estado==='pendiente')<input type="checkbox" name="ids[]" value="{{ $d->id }}" class="chkDup">@endif</td>
          <td><small>{{ $d->tabla }}</small></td>
          <td class="small">{{ $d->etiqueta }}</td>
          <td class="text-success fw-600">#{{ $d->keep_id }}</td>
          <td class="text-danger fw-600">#{{ $d->delete_id }}</td>
          <td class="small">{{ $d->motivo }}</td>
          <td><span class="badge bg-{{ $d->estado==='fusionado'?'success':($d->estado==='error'?'danger':'secondary') }}">{{ $d->estado }}</span></td>
        </tr>
      @empty
        <tr><td colspan="7" class="text-center py-4 text-muted">{{ $t('Sin resultados. Pulsa "Buscar duplicados".', 'No results. Click "Find duplicates".') }}</td></tr>
      @endforelse
      </tbody>
    </table></div>

    @if($duplicados->where('estado','pendiente')->count())
      <div class="mt-3 d-flex gap-2 align-items-center">
        <button class="btn btn-success" onclick="return confirm(@json($t('¿Reasignar referencias y eliminar los duplicados seleccionados?', 'Reassign references and delete the selected duplicates?')))">
          <i class="fas fa-check me-1"></i> {{ $t('Fusionar seleccionados', 'Merge selected') }}
        </button>
        <small class="text-muted"><span id="dupSelCount">0</span> {{ $t('seleccionados', 'selected') }}</small>
      </div>
    @endif
    </form>

    @if($duplicados->where('estado','pendiente')->count())
    <form method="POST" action="{{ route('ai.duplicados.rechazar') }}" class="mt-2">@csrf
      @foreach($duplicados->where('estado','pendiente') as $d)<input type="hidden" name="ids[]" value="{{ $d->id }}">@endforeach
      <button class="btn btn-outline-secondary">{{ $t('Rechazar todos los visibles', 'Reject all visible') }}</button>
    </form>
    @endif

    <div class="mt-3">@include('partials.pagination', ['paginator' => $duplicados, 'routeName' => 'ai.duplicados.index'])</div>
  </div></div>
</div>
@endsection

@push('scripts')
<script>
(function(){
  var all=document.getElementById('chkAllDup');
  var boxes=Array.from(document.querySelectorAll('.chkDup'));
  var count=document.getElementById('dupSelCount');
  function sync(){ if(count) count.textContent=boxes.filter(function(b){return b.checked;}).length;
    if(all) all.checked=boxes.length>0 && boxes.every(function(b){return b.checked;}); }
  if(all) all.addEventListener('change', function(){ boxes.forEach(function(b){b.checked=all.checked;}); sync(); });
  boxes.forEach(function(b){ b.addEventListener('change', sync); });
  sync();
})();
</script>
@endpush
