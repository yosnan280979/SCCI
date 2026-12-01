@extends('layouts.app')

@section('title', 'Editar Puertos de Carga')
@section('content')
<div class="container-fluid">
    @include('partials.messages')

    <div class="card">
        <div class="card-header"><h3>Editar Puertos de Carga</h3></div>
        <div class="card-body">
            <form method="POST" action="{{ route('logistica.puertos.update', $item->id) }}">
                @csrf
                @method('PUT')
                <div class="row g-3">
        <div class="col-md-4"><label class="form-label">Nombre</label><input name="nombre" class="form-control" value="{{ old('nombre', $item->{'nombre'} ?? '') }}"></div>
                </div>
                <div class="mt-3">
                    <button class="btn btn-primary">Guardar</button>
                    <a href="{{ route('logistica.puertos.index') }}" class="btn btn-secondary">Volver</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection