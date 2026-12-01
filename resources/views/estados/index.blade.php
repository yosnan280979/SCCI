@extends('layouts.app')

@section('title', 'Estados de solicitudes')

@section('content')
<div class="container-fluid">
    @include('partials.messages')

    <div class="card">
        <div class="card-header"><h3>Flujo de estados de solicitudes</h3></div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-sm table-striped mb-0">
                    <thead><tr><th>No. Solicitud</th><th>Fecha</th><th>Estado actual</th><th>Cambiar a</th></tr></thead>
                    <tbody>
                    @forelse($solicitudes as $s)
                        <tr>
                            <td>{{ $s->{'No Solicitud'} }}</td>
                            <td>{{ optional($s->{'Fecha Solicitud'})->format('d/m/Y') }}</td>
                            <td><span class="badge bg-secondary">{{ $s->estado }}</span></td>
                            <td>
                                @forelse($transiciones[$s->estado] ?? [] as $next)
                                    <form method="POST" action="{{ route('estados.update', $s) }}" class="d-inline">
                                        @csrf @method('PUT')
                                        <input type="hidden" name="estado" value="{{ $next }}">
                                        <button class="btn btn-sm btn-outline-primary">{{ $next }}</button>
                                    </form>
                                @empty
                                    <span class="text-muted small">Estado final</span>
                                @endforelse
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-center text-muted">Sin solicitudes.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
            @include('partials.pagination', ['paginator' => $solicitudes, 'routeName' => 'estados.index'])
        </div>
    </div>
</div>
@endsection
