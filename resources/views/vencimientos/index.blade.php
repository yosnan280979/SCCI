@extends('layouts.app')

@section('title', 'Vencimientos')

@section('content')
<div class="container-fluid">
    @include('partials.messages')

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h3>Vencimientos de proveedores (Vigencia CC)</h3>
        </div>
        <div class="card-body">
            <div class="row mb-3">
                <div class="col-md-3">
                    <div class="card h-100" style="background:#7f1d1d;color:#fff;">
                        <div class="card-body"><div class="small">Vencidos</div><div class="fs-3 fw-bold">{{ $counts['vencido'] }}</div></div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card h-100" style="background:#92400e;color:#fff;">
                        <div class="card-body"><div class="small">Urgentes (30 días)</div><div class="fs-3 fw-bold">{{ $counts['urgente'] }}</div></div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card h-100" style="background:#0c4a6e;color:#fff;">
                        <div class="card-body"><div class="small">Próximos (90 días)</div><div class="fs-3 fw-bold">{{ $counts['proximo'] }}</div></div>
                    </div>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table table-sm table-striped mb-0">
                    <thead><tr><th>Proveedor</th><th>Vigencia</th><th>Días</th><th>Estado</th></tr></thead>
                    <tbody>
                    @forelse($vencimientos as $v)
                        <tr>
                            <td>{{ $v->Proveedor }}</td>
                            <td>{{ $v->{'Vigencia CC'} }}</td>
                            <td>{{ $v->dias }}</td>
                            <td><span class="badge bg-{{ $v->estado==='vencido'?'danger':($v->estado==='urgente'?'warning':'info') }}">{{ $v->estado }}</span></td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-center text-muted">Sin vencimientos en los próximos 90 días.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
            @include('partials.pagination', ['paginator' => $vencimientos, 'routeName' => 'vencimientos.index'])
        </div>
    </div>
</div>
@endsection
