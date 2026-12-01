@extends('layouts.app')

@section('title','Detalle de Empresa Importadora')

@section('content')
<div class="container-fluid">
    @include('partials.messages')
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Empresa Importadora #{{ $empresa->{'Id Emp Imp'} }}</h5>
            <div class="d-flex gap-2">
                <a href="{{ route('nomencladores.importing-companies.edit', $empresa->{'Id Emp Imp'}) }}" class="btn btn-warning btn-sm">✏️ Editar</a>
                <form action="{{ route('nomencladores.importing-companies.destroy', $empresa->{'Id Emp Imp'}) }}" method="POST" style="display:inline-block">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar esta empresa?')">🗑️ Eliminar</button>
                </form>
                <a href="{{ route('nomencladores.importing-companies.index') }}" class="btn btn-secondary btn-sm">⬅️ Volver</a>
            </div>
        </div>
        <div class="card-body">
            <table class="table table-bordered table-sm">
                <tr><th>ID</th><td>{{ $empresa->{'Id Emp Imp'} }}</td></tr>
                <tr><th>Empresa Importadora</th><td>{{ $empresa->{'Empresa Importadora'} }}</td></tr>
                <tr><th>Siglas</th><td>{{ $empresa->Siglas }}</td></tr>
                <tr><th>Ministerio</th><td>{{ $empresa->ministerio?->{'Ministerio'} ?? '---' }}</td></tr>
            </table>
        </div>
    </div>
</div>
@endsection
