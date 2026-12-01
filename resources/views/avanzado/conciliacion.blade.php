@extends('layouts.app')
@section('title', 'Conciliación financiera')
@section('page_title', 'Conciliación financiera')

@section('content')
<div class="container-fluid px-0">
    <h2 class="fw-800 mb-1"><i class="fas fa-scale-balanced text-cyan me-2"></i>Conciliación financiera</h2>
    <p class="text-muted mb-4">Compara el saldo bancario con el saldo del sistema y deja trazabilidad de la diferencia.</p>

    <div class="card mb-4">
        <div class="card-header bg-transparent fw-700">Nueva conciliación</div>
        <div class="card-body">
            <form method="POST" action="{{ route('avanzado.conciliacion.store') }}" class="row g-3 align-items-end">
                @csrf
                <div class="col-md-2"><label class="small">Fecha</label><input type="date" name="fecha" class="form-control" value="{{ date('Y-m-d') }}" required></div>
                <div class="col-md-2"><label class="small">Cuenta</label><input name="cuenta" class="form-control" placeholder="Ej. Banco custodio"></div>
                <div class="col-md-2"><label class="small">Saldo banco</label><input type="number" step="0.01" name="saldo_banco" class="form-control" required></div>
                <div class="col-md-2"><label class="small">Saldo sistema</label><input type="number" step="0.01" name="saldo_sistema" class="form-control" required></div>
                <div class="col-md-3"><label class="small">Notas</label><input name="notas" class="form-control"></div>
                <div class="col-md-1"><button class="btn btn-primary w-100">Añadir</button></div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-body p-0">
            <div class="table-responsive"><table class="table table-hover mb-0">
                <thead><tr><th>Fecha</th><th>Cuenta</th><th>Saldo banco</th><th>Saldo sistema</th><th>Diferencia</th><th>Estado</th><th>Usuario</th><th></th></tr></thead>
                <tbody>
                @forelse($items as $i)
                    <tr>
                        <td>{{ \Carbon\Carbon::parse($i->fecha)->format('d/m/Y') }}</td>
                        <td>{{ $i->cuenta ?: '—' }}</td>
                        <td>{{ number_format($i->saldo_banco, 2) }}</td>
                        <td>{{ number_format($i->saldo_sistema, 2) }}</td>
                        <td class="{{ abs($i->diferencia) > 0.01 ? 'text-danger fw-700' : 'text-success' }}">{{ number_format($i->diferencia, 2) }}</td>
                        <td><span class="badge bg-{{ $i->estado==='conciliado'?'success':'warning' }}">{{ $i->estado }}</span></td>
                        <td><small>{{ $i->usuario }}</small></td>
                        <td>
                            @if($i->estado === 'pendiente')
                            <form method="POST" action="{{ route('avanzado.conciliacion.decidir', $i->id) }}" class="d-inline">@csrf<button class="btn btn-sm btn-outline-success">Resolver</button></form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="text-center py-4 text-muted">Sin conciliaciones registradas.</td></tr>
                @endforelse
                </tbody>
            </table></div>
            {{ $items->links() }}
        </div>
    </div>
</div>
@endsection
