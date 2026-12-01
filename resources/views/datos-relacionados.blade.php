@extends('layouts.app')
@section('title', 'Conciliación de catálogos')
@section('page_title', 'Conciliación de catálogos')
@section('content')
<div class="container-fluid px-0">
    <h2 class="fw-800 mb-1"><i class="fas fa-link text-cyan me-2"></i>Conciliación de catálogos relacionados</h2>
    <p class="text-muted mb-4">Permite completar los listados vacíos a partir de los módulos hermanos que sí contienen información.</p>

    <div class="row g-4">
        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-header"><h5 class="mb-0"><i class="fas fa-arrow-right-arrow-left text-cyan me-2"></i>Salidas al Mercado</h5></div>
                <div class="card-body">
                    <p class="small text-muted">El listado de <strong>Salidas al Mercado</strong> está vacío, pero <strong>Proveedores para Salir al Mercado</strong> tiene {{ number_format($proveedoresSalir) }} registros agrupables por solicitud.</p>
                    <div class="row g-2 mb-3">
                        <div class="col-6"><div class="scci-kpi"><div class="scci-kpi__label">Salidas actuales</div><div class="scci-kpi__value text-warning">{{ $salidas }}</div></div></div>
                        <div class="col-6"><div class="scci-kpi"><div class="scci-kpi__label">Solicitudes de proveedores</div><div class="scci-kpi__value text-cyan">{{ number_format($proveedoresSalir) }}</div></div></div>
                    </div>
                    <form method="POST" action="{{ route('datos.salidas.importar') }}">@csrf<button class="btn btn-primary"><i class="fas fa-download me-1"></i>Generar salidas desde el listado</button></form>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-header"><h5 class="mb-0"><i class="fas fa-users text-cyan me-2"></i>Listado de Clientes</h5></div>
                <div class="card-body">
                    <p class="small text-muted">Existen <strong>{{ count($nuevosClientes) }}</strong> empresas en *Clientes Estatales* y *aduana_clientes* que aún no están en el nomenclador de clientes. Las personas naturales de FGNE ({{ count($fgne) }}) se excluyen.</p>
                    <form method="POST" action="{{ route('datos.clientes.importar') }}">@csrf<button class="btn btn-primary"><i class="fas fa-user-plus me-1"></i>Incorporar empresas al nomenclador</button></form>
                </div>
            </div>
        </div>

        <div class="col-12">
            <div class="card">
                <div class="card-header"><h5 class="mb-0"><i class="fas fa-layer-group text-cyan me-2"></i>Tipos de Producto / Tipos Generales</h5></div>
                <div class="card-body">
                    <p class="small text-muted">Hay {{ $productos }} tipos de producto, {{ $asignados }} asignados a un tipo general y {{ $generales }} tipos generales creados. El campo <code>Id tipo prodg</code> está vacío en todos los productos, por lo que no existe una fuente directa: se pueden crear tipos generales y asignar productos manualmente.</p>
                    <form method="POST" action="{{ route('datos.general.auto') }}" class="mb-3">@csrf<button class="btn btn-success"><i class="fas fa-magic me-1"></i>Crear tipos generales automáticamente</button></form>
                    <form method="POST" action="{{ route('datos.general.crear') }}" class="row g-2 align-items-end mb-3">
                        @csrf
                        <div class="col-md-4"><label class="small">Nombre del tipo general</label><input name="nombre" class="form-control" required placeholder="Ej. MATERIALES DE CONSTRUCCIÓN"></div>
                        <div class="col-md-7"><label class="small">Productos a asignar</label>
                            <select name="productos[]" class="form-select" multiple size="4" required>
                                @foreach($listaProductos as $p)
                                    @php
                                        $pid = $p->{'Id Tipo Producto'};
                                        $pnombre = $p->{'Tipo Producto'};
                                        $pasignado = $p->{'Id tipo prodg'};
                                    @endphp
                                    <option value="{{ $pid }}">{{ $pnombre }} {{ $pasignado ? '(asignado)' : '' }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-1"><button class="btn btn-primary w-100">Crear</button></div>
                    </form>
                    <div class="table-responsive"><table class="table table-sm mb-0"><thead><tr><th>ID</th><th>Tipo general</th><th>Productos asignados</th></tr></thead><tbody>
                        @forelse($listaGenerales as $g)
                            @php $gnombre = $g->{'Tipo Prod general'}; @endphp
                            <tr><td>{{ $g->IdTipoprodg }}</td><td>{{ $gnombre }}</td>
                            <td>{{ DB::table('Nomenclador Tipos Productos')->where('Id tipo prodg', $g->IdTipoprodg)->count() }}</td></tr>
                        @empty <tr><td colspan="3" class="text-center text-muted">Sin tipos generales.</td></tr>@endforelse
                    </tbody></table></div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
