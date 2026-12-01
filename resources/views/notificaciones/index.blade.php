@extends('layouts.app')

@section('title', 'Notificaciones')

@section('content')
<div class="container-fluid">
    @include('partials.messages')

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h3>Notificaciones</h3>
            <form method="POST" action="{{ route('notificaciones.readAll') }}">@csrf<button class="btn btn-sm btn-outline-primary">Marcar todas como leídas</button></form>
        </div>
        <div class="card-body">
            <div class="list-group">
            @forelse($notifications as $n)
                <div class="list-group-item {{ $n->read_at ? '' : 'list-group-item-primary' }}">
                    <div class="d-flex justify-content-between">
                        <div>
                            <strong>{{ $n->data['title'] ?? 'Notificación' }}</strong>
                            <div class="small">{{ $n->data['message'] ?? '' }}</div>
                            <small class="text-muted">{{ $n->created_at->diffForHumans() }}</small>
                        </div>
                        @unless($n->read_at)
                        <form method="POST" action="{{ route('notificaciones.read', $n->id) }}">@csrf<button class="btn btn-sm btn-link">Marcar leída</button></form>
                        @endunless
                    </div>
                </div>
            @empty
                <div class="list-group-item text-muted">No hay notificaciones.</div>
            @endforelse
            </div>
            @include('partials.pagination', ['paginator' => $notifications, 'routeName' => 'notificaciones.index'])
        </div>
    </div>
</div>
@endsection
