@extends('layouts.app')
@section('title','Firmas de contratos')
@section('page_title','Firmas de contratos')

@section('content')
<div class="container-fluid px-0">
  <h2 class="fw-800 mb-3"><i class="fas fa-signature text-cyan me-2"></i>Firmas de contratos</h2>
  <div class="card"><div class="card-body">
    <form method="GET" class="row g-2 mb-3">
      <div class="col-md-3"><input name="buscar" class="form-control" placeholder="No. contrato" value="{{ request('buscar') }}"></div>
      <div class="col-md-3"><select name="estado" class="form-select">
        <option value="">Todos</option>@foreach(['pendiente','enviada','firmada','rechazada'] as $e)<option value="{{ $e }}" {{ request('estado')===$e?'selected':'' }}>{{ $e }}</option>@endforeach
      </select></div>
      <div class="col-md-2"><button class="btn btn-outline-primary">Filtrar</button></div>
    </form>
    <div class="table-responsive"><table class="table table-hover mb-0">
      <thead><tr><th>Contrato</th><th>Estado</th><th>Fecha</th><th>Usuario</th><th>Cambiar</th></tr></thead>
      <tbody>@foreach($contratos as $c)
        <tr><td>{{ $c->{'No Ctto'} ?: '#'.$c->{'Id Ctto'} }}</td>
          <td><span class="badge bg-{{ $c->firma_estado==='firmada'?'success':($c->firma_estado==='rechazada'?'danger':'warning') }}">{{ $c->firma_estado }}</span></td>
          <td class="small">{{ optional($c->firma_fecha)->format('d/m/Y H:i') }}</td><td class="small">{{ $c->firma_usuario }}</td>
          <td><form method="POST" action="{{ route('firmas.update',$c->{'Id Ctto'}) }}" class="d-flex gap-1">@csrf
            <select name="firma_estado" class="form-select form-select-sm">@foreach(['pendiente','enviada','firmada','rechazada'] as $e)<option value="{{ $e }}" {{ $c->firma_estado===$e?'selected':'' }}>{{ $e }}</option>@endforeach</select>
            <button class="btn btn-sm btn-primary">Guardar</button></form></td></tr>
      @endforeach</tbody>
    </table></div>
    {{ $contratos->links() }}
  </div></div>
</div>
@endsection
