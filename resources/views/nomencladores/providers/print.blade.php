@extends('layouts.app')

@section('title','Imprimir Proveedores')

@section('content')
<div class="container-fluid">
  <div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
      <h3 class="mb-0">Imprimir Proveedores</h3>
      <div>
        <a href="{{ route('proveedores.index') }}" class="btn btn-secondary btn-sm">Volver</a>
        <button class="btn btn-primary btn-sm" onclick="window.print();">Imprimir</button>
      </div>
    </div>

    <div class="card-body">
      @if(!empty($filtros) && count($filtros))
        <div class="mb-2"><strong>Filtros:</strong> {{ implode(' · ', $filtros) }}</div>
      @endif

      <div class="table-responsive" style="overflow-x:auto;">
        <table class="table table-bordered table-sm" style="min-width:4200px; font-size:11px;">
          <thead class="table-light">
            <tr>
              <th>Id</th>
              <th>No Exp</th>
              <th>Proveedor</th>
              <th>País</th>
              <th>Activo</th>
              <th>Correo</th>
              <th>Codigo MINCEX</th>
              <th>Fecha CC</th>
              <th>Tipo Prov</th>
              <th>Oficina Cuba</th>
              <th>Correo Cuba</th>
              <th>Direccion Cuba</th>
              <th>Direccion Cmatriz</th>
              <th>Correo Cmatriz</th>
              <th>Telef Cuba</th>
              <th>Telef Cmatriz</th>
              <th>Fax Cuba</th>
              <th>Fax Cmatriz</th>
              <th>Productos</th>
              <th>Vigencia CC</th>
              <th>No registro CC</th>
              <th>Siglas</th>
              <th>Logo</th>
              <th>Sitio Web</th>
              <th>Fecha Fundacion</th>
              <th>Capital Social</th>
              <th>Id Moneda</th>
              <th>Codigo Postal Cmatriz</th>
              <th>Codigo Postal Cuba</th>
              <th>Registro Mercantil</th>
              <th>Fecha RM</th>
              <th>Fecha V RM</th>
              <th>Region Cmatriz</th>
              <th>Ciudad cmatriz</th>
              <th>No Esc Cons</th>
              <th>Fecha Esc Cons</th>
              <th>Notario</th>
              <th>Fecha confa1</th>
              <th>Fecha aval BCuba</th>
              <th>Fecha aval Bext</th>
              <th>Año ultbalance</th>
              <th>Fecha alta comite</th>
              <th>Acta alta comite</th>
              <th>Acuerdo alta comite</th>
              <th>Fecha alta consejo</th>
              <th>Acta alta consejo</th>
              <th>Acuerdo alta consejo</th>
              <th>Fecha baja consejo</th>
              <th>Acta baja consejo</th>
              <th>Acuerdo baja consejo</th>
              <th>temp Observ</th>
              <th>Id Tipo Producto</th>
              <th>Cargo P. Cubano</th>
              <th>Cargo P. Extranjero</th>
            </tr>
          </thead>
          <tbody>
            @foreach($providers as $prov)
              <tr>
                <td>{{ $prov->{'Id Proveedor'} }}</td>
                <td>{{ $prov->{'No Exp'} }}</td>
                <td>{{ $prov->{'Proveedor'} }}</td>
                <td>{{ $prov->pais?->{'País'} ?? $prov->{'País'} }}</td>
                <td>{{ $prov->{'Activo'} ? 'Sí' : 'No' }}</td>
                <td>{{ $prov->{'Correo'} }}</td>
                <td>{{ $prov->{'Codigo MINCEX'} }}</td>
                <td>{{ $prov->{'Fecha CC'} }}</td>
                <td>{{ $prov->tipoProveedor?->{'Tipo Proveedor'} ?? $prov->{'Id Tipo Prov'} }}</td>
                <td>{{ $prov->{'Oficina Cuba'} ? 'Sí' : 'No' }}</td>
                <td>{{ $prov->{'Correo Cuba'} }}</td>
                <td>{{ $prov->{'Direccion Cuba'} }}</td>
                <td>{{ $prov->{'Direccion Cmatriz'} }}</td>
                <td>{{ $prov->{'Correo Cmatriz'} }}</td>
                <td>{{ $prov->{'Telef Cuba'} }}</td>
                <td>{{ $prov->{'Telef Cmatriz'} }}</td>
                <td>{{ $prov->{'Fax Cuba'} }}</td>
                <td>{{ $prov->{'Fax Cmatriz'} }}</td>
                <td class="small">{{ \Illuminate\Support\Str::limit($prov->{'Productos'},80) }}</td>
                <td>{{ $prov->{'Vigencia CC'} }}</td>
                <td>{{ $prov->{'No registro CC'} }}</td>
                <td>{{ $prov->{'Siglas'} }}</td>
                <td>{{ $prov->{'Logo'} ? 'Sí' : 'No' }}</td>
                <td>{{ $prov->{'Sitio Web'} }}</td>
                <td>{{ $prov->{'Fecha Fundacion'} }}</td>
                <td class="text-end">{{ $prov->{'Capital Social'} ? number_format($prov->{'Capital Social'},2) : '' }}</td>
                <td>{{ $prov->{'Id Moneda'} }}</td>
                <td>{{ $prov->{'Codigo Postal Cmatriz'} }}</td>
                <td>{{ $prov->{'Codigo Postal Cuba'} }}</td>
                <td>{{ $prov->{'Registro Mercantil'} }}</td>
                <td>{{ $prov->{'Fecha RM'} }}</td>
                <td>{{ $prov->{'Fecha V RM'} }}</td>
                <td>{{ $prov->{'Region Cmatriz'} }}</td>
                <td>{{ $prov->{'Ciudad cmatriz'} }}</td>
                <td>{{ $prov->{'No Esc Cons'} }}</td>
                <td>{{ $prov->{'Fecha Esc Cons'} }}</td>
                <td>{{ $prov->{'Notario'} }}</td>
                <td>{{ $prov->{'Fecha con fa1'} ?? $prov->{'Fecha confa1'} }}</td>
                <td>{{ $prov->{'Fecha aval BCuba'} }}</td>
                <td>{{ $prov->{'Fecha aval Bext'} }}</td>
                <td>{{ $prov->{'Año ultbalance'} }}</td>
                <td>{{ $prov->{'Fecha alta comite'} }}</td>
                <td>{{ $prov->{'Acta alta comite'} }}</td>
                <td>{{ $prov->{'Acuerdo alta comite'} }}</td>
                <td>{{ $prov->{'Fecha alta consejo'} }}</td>
                <td>{{ $prov->{'Acta alta consejo'} }}</td>
                <td>{{ $prov->{'Acuerdo alta consejo'} }}</td>
                <td>{{ $prov->{'Fecha baja consejo'} }}</td>
                <td>{{ $prov->{'Acta baja consejo'} }}</td>
                <td>{{ $prov->{'Acuerdo baja consejo'} }}</td>
                <td>{{ $prov->{'temp Observ'} }}</td>
                <td>{{ $prov->{'Id Tipo Producto'} }}</td>
                <td>{{ $prov->cargos_cubanos }}</td>
                <td>{{ $prov->cargos_extranjeros }}</td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>

      <div class="mt-3"><strong>Total:</strong> {{ $providers->count() }} proveedores.</div>
    </div>
  </div>
</div>

@push('styles')
<style>
@media print {
  .btn { display: none !important; }
  .navbar, .footer { display: none !important; }
  @page { size: A3 landscape; margin: 6mm; }
  body { font-size: 8px !important; }
  .table th, .table td { font-size: 7px !important; padding: 2px !important; }
  .card-header { display: none !important; }
  .table-responsive { overflow: visible !important; }
  table { width: 100% !important; }
}
.table th, .table td { white-space: nowrap; }
</style>
@endpush

@endsection