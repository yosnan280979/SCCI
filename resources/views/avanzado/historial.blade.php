@extends('layouts.app')
@section('title', 'Historial y deshacer')
@section('page_title', 'Historial y deshacer')

@section('content')
<div class="container-fluid px-0">
    <h2 class="fw-800 mb-1"><i class="fas fa-rotate-left text-cyan me-2"></i>Historial de cambios</h2>
    <p class="text-muted mb-4">Registro de ediciones masivas y restauraciones. Puedes volver a los valores anteriores.</p>
    <div class="card"><div class="card-body p-0">
        <div class="table-responsive"><table class="table table-hover mb-0">
            <thead><tr><th>ID</th><th>Tabla</th><th>Acción</th><th>Usuario</th><th>Fecha</th><th></th></tr></thead>
            <tbody>
            @forelse($items as $h)
                <tr>
                    <td>{{ $h->id }}</td>
                    <td><code>{{ $h->tabla }}</code></td>
                    <td><small>{{ $h->accion }}</small></td>
                    <td><small>{{ $h->usuario }}</small></td>
                    <td><small>{{ $h->created_at->format('d/m/Y H:i') }}</small></td>
                    <td>
                        @if(str_starts_with($h->accion, 'edicion_masiva') || str_starts_with($h->accion, 'edicion_individual'))
                        <form method="POST" action="{{ route('avanzado.historial.restore', $h->id) }}" onsubmit="return confirm('¿Restaurar los valores anteriores?')">
                            @csrf <button class="btn btn-sm btn-outline-warning"><i class="fas fa-undo me-1"></i>Deshacer</button>
                        </form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center py-4 text-muted">Sin cambios registrados.</td></tr>
            @endforelse
            </tbody>
        </table></div>
        {{ $items->links() }}
    </div></div>
</div>
@endsection
