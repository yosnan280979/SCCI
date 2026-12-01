@extends('layouts.app')

@section('title', 'Detalle Proveedor')

@section('content')
<div class="container-fluid">
  @include('partials.messages')

  <div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
      <h3 class="mb-0">Proveedor: {{ $provider->{'Proveedor'} }}</h3>
      <div>
        <a href="{{ route('proveedores.edit', $provider->{'Id Proveedor'}) }}" class="btn btn-warning btn-sm">Editar</a>
        <a href="{{ route('proveedores.index') }}" class="btn btn-secondary btn-sm">Volver</a>
      </div>
    </div>

    <div class="card-body">
      <div class="row g-3">
        <div class="col-md-3"><strong>Id</strong><div>{{ $provider->{'Id Proveedor'} }}</div></div>
        <div class="col-md-3"><strong>No Exp</strong><div>{{ $provider->{'No Exp'} }}</div></div>
        <div class="col-md-6"><strong>Proveedor</strong><div>{{ $provider->{'Proveedor'} }}</div></div>

        <div class="col-md-3"><strong>País</strong><div>{{ $provider->pais?->{'País'} ?? $provider->{'País'} }}</div></div>
        <div class="col-md-3"><strong>Activo</strong><div>{{ $provider->{'Activo'} ? 'Sí' : 'No' }}</div></div>
        <div class="col-md-3"><strong>Oficina Cuba</strong><div>{{ $provider->{'Oficina Cuba'} ? 'Sí' : 'No' }}</div></div>
        <div class="col-md-3"><strong>Tipo Proveedor</strong><div>{{ $provider->tipoProveedor?->{'Tipo Proveedor'} ?? $provider->{'Id Tipo Prov'} }}</div></div>

        <div class="col-md-4"><strong>Correo</strong><div>{{ $provider->{'Correo'} }}</div></div>
        <div class="col-md-4"><strong>Correo Cuba</strong><div>{{ $provider->{'Correo Cuba'} }}</div></div>
        <div class="col-md-4"><strong>Correo Cmatriz</strong><div>{{ $provider->{'Correo Cmatriz'} }}</div></div>

        <div class="col-md-6"><strong>Direccion Cuba</strong><div>{{ $provider->{'Direccion Cuba'} }}</div></div>
        <div class="col-md-6"><strong>Direccion Cmatriz</strong><div>{{ $provider->{'Direccion Cmatriz'} }}</div></div>

        <div class="col-md-3"><strong>Telef Cuba</strong><div>{{ $provider->{'Telef Cuba'} }}</div></div>
        <div class="col-md-3"><strong>Telef Cmatriz</strong><div>{{ $provider->{'Telef Cmatriz'} }}</div></div>
        <div class="col-md-3"><strong>Fax Cuba</strong><div>{{ $provider->{'Fax Cuba'} }}</div></div>
        <div class="col-md-3"><strong>Fax Cmatriz</strong><div>{{ $provider->{'Fax Cmatriz'} }}</div></div>

        <div class="col-md-4"><strong>Codigo MINCEX</strong><div>{{ $provider->{'Codigo MINCEX'} }}</div></div>
        <div class="col-md-4"><strong>Id Moneda</strong><div>{{ $provider->{'Id Moneda'} }}</div></div>
        <div class="col-md-4"><strong>Sitio Web</strong><div>{{ $provider->{'Sitio Web'} }}</div></div>

        <div class="col-md-3"><strong>Siglas</strong><div>{{ $provider->{'Siglas'} }}</div></div>
        <div class="col-md-3"><strong>Logo</strong><div>{{ $provider->{'Logo'} ? 'Sí' : 'No' }}</div></div>
        <div class="col-md-3"><strong>Fecha Fundacion</strong><div>{{ $provider->{'Fecha Fundacion'} }}</div></div>
        <div class="col-md-3"><strong>Capital Social</strong><div>{{ $provider->{'Capital Social'} ? number_format($provider->{'Capital Social'},2) : '' }}</div></div>

        <div class="col-md-4"><strong>Registro Mercantil</strong><div>{{ $provider->{'Registro Mercantil'} }}</div></div>
        <div class="col-md-4"><strong>Fecha RM</strong><div>{{ $provider->{'Fecha RM'} }}</div></div>
        <div class="col-md-4"><strong>Fecha V RM</strong><div>{{ $provider->{'Fecha V RM'} }}</div></div>

        <div class="col-md-4"><strong>Region Cmatriz</strong><div>{{ $provider->{'Region Cmatriz'} }}</div></div>
        <div class="col-md-4"><strong>Ciudad cmatriz</strong><div>{{ $provider->{'Ciudad cmatriz'} }}</div></div>
        <div class="col-md-4"><strong>Codigo Postal Cmatriz</strong><div>{{ $provider->{'Codigo Postal Cmatriz'} }}</div></div>

        <div class="col-md-4"><strong>Codigo Postal Cuba</strong><div>{{ $provider->{'Codigo Postal Cuba'} }}</div></div>
        <div class="col-md-4"><strong>No registro CC</strong><div>{{ $provider->{'No registro CC'} }}</div></div>
        <div class="col-md-4"><strong>Vigencia CC</strong><div>{{ $provider->{'Vigencia CC'} }}</div></div>

        <div class="col-md-12 mt-3"><strong>Productos</strong><div style="white-space: pre-line;">{{ $provider->{'Productos'} }}</div></div>
        <div class="col-md-12 mt-2"><strong>Observaciones</strong><div>{{ $provider->{'temp Observ'} }}</div></div>

        <div class="col-md-12 mt-4">
          <hr>
          <h5>Personal Cubano asociado</h5>
          @if($provider->datosPersonalCubano->count())
            <ul>
              @foreach($provider->datosPersonalCubano as $cubano)
                <li>{{ $cubano->{'Funcionario cubano'} }} ({{ $cubano->{'Carnet Acorec'} ?? 'N/A' }})</li>
              @endforeach
            </ul>
          @else
            <p>No hay personal cubano registrado.</p>
          @endif
        </div>

        <div class="col-md-12 mt-3">
          <h5>Personal Extranjero asociado</h5>
          @if($provider->datosPersonalExtranjero->count())
            <ul>
              @foreach($provider->datosPersonalExtranjero as $extranjero)
                <li>{{ $extranjero->{'Funcionario extranjero'} }} - Cargo: {{ $extranjero->Cargo ?? 'N/A' }}</li>
              @endforeach
            </ul>
          @else
            <p>No hay personal extranjero registrado.</p>
          @endif
        </div>

        <div class="col-md-12 mt-3">
          <a href="{{ route('proveedores.index') }}" class="btn btn-secondary">Volver</a>
          <a href="{{ route('proveedores.edit', $provider->{'Id Proveedor'}) }}" class="btn btn-primary">Editar</a>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection