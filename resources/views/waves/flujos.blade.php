@extends('layouts.app')
@section('title', $en ? 'Workflows / SLA' : 'Flujos / SLA')
@section('page_title', $en ? 'Workflows / SLA' : 'Flujos / SLA')
@section('content')
<div class="container-fluid px-0">
  <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <div>
      <h2 class="fw-800 mb-1"><i class="fas fa-diagram-project text-cyan me-2"></i>{{ $en ? 'Workflows / SLA' : 'Flujos / SLA' }}</h2>
      <p class="text-muted mb-0">{{ $en ? 'States, owners, due dates, escalation and alerts.' : 'Estados, responsables, fechas límite, escalamiento y alertas.' }}</p>
    </div>
    <form method="POST" action="{{ route('waves.workflow.escalar') }}">@csrf
      <button class="btn btn-outline-warning btn-sm"><i class="fas fa-bell me-1"></i>{{ $en ? 'Run escalation now' : 'Ejecutar escalado ahora' }}</button>
    </form>
  </div>

  <div class="row g-3 mb-3">
    <div class="col-lg-4">
      <div class="card h-100"><div class="card-header fw-700">{{ $en ? 'New rule' : 'Nueva regla' }}</div><div class="card-body">
        <form method="POST" action="{{ route('waves.rule') }}">@csrf
          <div class="mb-2"><label class="form-label small">{{ $en ? 'Module' : 'Módulo' }}</label><input name="modulo" class="form-control form-control-sm" required></div>
          <div class="mb-2"><label class="form-label small">{{ $en ? 'Value from' : 'Valor desde' }}</label><input name="valor" type="number" step="0.01" class="form-control form-control-sm" required></div>
          <div class="mb-2"><label class="form-label small">{{ $en ? 'Approver' : 'Aprobador' }}</label><input name="aprobador" class="form-control form-control-sm" required></div>
          <div class="mb-2"><label class="form-label small">{{ $en ? 'Order' : 'Orden' }}</label><input name="orden" type="number" class="form-control form-control-sm"></div>
          <button class="btn btn-primary btn-sm">{{ $en ? 'Save' : 'Guardar' }}</button>
        </form>
      </div></div>
    </div>
    <div class="col-lg-4">
      <div class="card h-100"><div class="card-header fw-700">{{ $en ? 'Delegation' : 'Delegación' }}</div><div class="card-body">
        <form method="POST" action="{{ route('waves.delegate') }}">@csrf
          <div class="mb-2"><label class="form-label small">{{ $en ? 'User' : 'Usuario' }}</label><input name="usuario" class="form-control form-control-sm" required></div>
          <div class="mb-2"><label class="form-label small">{{ $en ? 'Delegate' : 'Delegado' }}</label><input name="delegado" class="form-control form-control-sm" required></div>
          <div class="mb-2"><label class="form-label small">{{ $en ? 'From' : 'Desde' }}</label><input name="desde" type="date" class="form-control form-control-sm" required></div>
          <div class="mb-2"><label class="form-label small">{{ $en ? 'To' : 'Hasta' }}</label><input name="hasta" type="date" class="form-control form-control-sm" required></div>
          <button class="btn btn-primary btn-sm">{{ $en ? 'Save' : 'Guardar' }}</button>
        </form>
      </div></div>
    </div>
    <div class="col-lg-4">
      <div class="card h-100"><div class="card-header fw-700">{{ $en ? 'Create task' : 'Crear tarea' }}</div><div class="card-body">
        <form method="POST" action="{{ route('waves.task') }}">@csrf
          <div class="mb-2"><label class="form-label small">{{ $en ? 'Module' : 'Módulo' }}</label><input name="modulo" class="form-control form-control-sm" required></div>
          <div class="mb-2"><label class="form-label small">{{ $en ? 'Task' : 'Tarea' }}</label><input name="titulo" class="form-control form-control-sm" required></div>
          <div class="mb-2"><label class="form-label small">{{ $en ? 'Value' : 'Valor' }}</label><input name="valor" type="number" step="0.01" class="form-control form-control-sm"></div>
          <div class="mb-2"><label class="form-label small">{{ $en ? 'Reference ID' : 'Referencia ID' }}</label><input name="referencia_id" type="number" class="form-control form-control-sm"></div>
          <button class="btn btn-primary btn-sm">{{ $en ? 'Save' : 'Guardar' }}</button>
        </form>
      </div></div>
    </div>
  </div>

  <div class="card mb-3"><div class="card-header fw-700">{{ $en ? 'Tasks / SLA' : 'Tareas / SLA' }}</div>
    <div class="table-responsive"><table class="table table-sm table-hover mb-0 align-middle">
      <thead><tr><th>ID</th><th>{{ $en?'Module':'Módulo' }}</th><th>{{ $en?'Task':'Tarea' }}</th><th>{{ $en?'Owner':'Responsable' }}</th><th>{{ $en?'Due date':'Fecha límite' }}</th><th>{{ $en?'Status':'Estado' }}</th><th>{{ $en?'Action':'Acción' }}</th></tr></thead>
      <tbody>
      @forelse($tareas as $t)
        @php
          $overdue = $t->estado !== 'completada' && $t->estado !== 'cancelada' && $t->fecha_limite && $t->fecha_limite < now()->toDateString();
          $badge = match($t->estado){'completada'=>'bg-success','vencida'=>'bg-danger','en_progreso'=>'bg-primary','cancelada'=>'bg-secondary', default=>'bg-warning text-dark'};
        @endphp
        <tr class="{{ $overdue ? 'table-danger' : '' }}">
          <td>{{ $t->id }}</td>
          <td>{{ $t->modulo }}</td>
          <td><div>{{ $t->titulo }}</div>@if($t->notas)<small class="text-muted">{{ $t->notas }}</small>@endif</td>
          <td colspan="4">
            <form method="POST" action="{{ route('waves.task.update', $t->id) }}" class="d-flex gap-1 flex-wrap">@csrf
              <input name="aprobador" class="form-control form-control-sm" style="width:130px" value="{{ $t->aprobador }}" placeholder="{{ $en?'Owner':'Responsable' }}">
              <input name="fecha_limite" type="date" class="form-control form-control-sm" style="width:140px" value="{{ $t->fecha_limite }}">
              <select name="estado" class="form-select form-select-sm" style="width:140px">
                @foreach(['pendiente','en_progreso','completada','vencida','cancelada'] as $st)
                  <option value="{{ $st }}" @selected($t->estado===$st)>{{ $st }}</option>
                @endforeach
              </select>
              <input name="notas" class="form-control form-control-sm" style="width:180px" value="{{ $t->notas }}" placeholder="{{ $en?'Notes':'Notas' }}">
              <button class="btn btn-sm btn-outline-primary">{{ $en?'Save':'Guardar' }}</button>
              <span class="badge {{ $badge }} align-self-center">{{ $t->estado }}</span>
              @if($overdue)<span class="badge bg-danger align-self-center">SLA</span>@endif
            </form>
          </td>
        </tr>
      @empty
        <tr><td colspan="7" class="text-center text-muted py-3">{{ $en ? 'No tasks' : 'Sin tareas' }}</td></tr>
      @endforelse
      </tbody>
    </table></div>
  </div>

  <div class="row g-3">
    <div class="col-lg-6">
      <div class="card h-100"><div class="card-header fw-700">{{ $en ? 'Rules' : 'Reglas' }}</div><div class="table-responsive"><table class="table table-sm mb-0"><thead><tr><th>{{ $en?'Module':'Módulo' }}</th><th>{{ $en?'Condition':'Condición' }}</th><th>{{ $en?'Approver':'Aprobador' }}</th><th>{{ $en?'Order':'Orden' }}</th><th>{{ $en?'Active':'Activa' }}</th></tr></thead><tbody>
        @forelse($reglas as $r)<tr><td>{{$r->modulo}}</td><td>{{$r->operador}} {{$r->valor}}</td><td>{{$r->aprobador}}</td><td>{{$r->orden}}</td><td>{{$r->activo?'Sí':'No'}}</td></tr>@empty<tr><td colspan="5" class="text-center text-muted">—</td></tr>@endforelse
      </tbody></table></div></div>
    </div>
    <div class="col-lg-6">
      <div class="card h-100"><div class="card-header fw-700">{{ $en ? 'Delegations' : 'Delegaciones' }}</div><div class="table-responsive"><table class="table table-sm mb-0"><thead><tr><th>{{ $en?'User':'Usuario' }}</th><th>{{ $en?'Delegate':'Delegado' }}</th><th>{{ $en?'From':'Desde' }}</th><th>{{ $en?'To':'Hasta' }}</th><th>{{ $en?'Active':'Activa' }}</th></tr></thead><tbody>
        @forelse($del as $d)<tr><td>{{$d->usuario}}</td><td>{{$d->delegado}}</td><td>{{$d->desde}}</td><td>{{$d->hasta}}</td><td>{{$d->activo?'Sí':'No'}}</td></tr>@empty<tr><td colspan="5" class="text-center text-muted">—</td></tr>@endforelse
      </tbody></table></div></div>
    </div>
  </div>
</div>
@endsection
