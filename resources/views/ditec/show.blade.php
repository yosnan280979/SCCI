@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="card-header"><h3>Detalle del DITEC</h3></div>
        <div class="card-body">
            <table class="table table-bordered">
                <tr><th>ID</th><td>{{ $ditec->{'Id Ditec'} }}</td></tr>
                <tr><th>No DITEC</th><td>{{ $ditec->{'No DITEC'} }}</td></tr>
                <tr><th>Producto</th><td>{{ $ditec->{'Producto'} }}</td></tr>
                <tr><th>Fabricante</th><td>{{ $ditec->{'Fabricante'} }}</td></tr>
                <tr><th>País</th><td>{{ $ditec->pais?->{'País'} ?? '---' }}</td></tr>
                <tr><th>Renueva</th><td>{{ $ditec->Renueva ? 'Sí' : 'No' }}</td></tr>
                <tr><th>Fecha Otorgamiento</th><td>{{ $ditec->{'Fecha Otorgamiento'} }}</td></tr>
                <tr><th>Vencido</th><td>{{ $ditec->Vencido ? 'Sí' : 'No' }}</td></tr>
                <tr><th>En Renovación</th><td>{{ $ditec->{'En renovacion'} ? 'Sí' : 'No' }}</td></tr>
                <tr><th>Suministrador</th><td>{{ $ditec->{'Suministrador'} }}</td></tr>
            </table>
            <div class="mt-3">
                <a href="{{ route('ditec.index') }}" class="btn btn-secondary">Volver</a>
                <a href="{{ route('ditec.edit', $ditec->{'Id Ditec'}) }}" class="btn btn-warning">Editar</a>
                <form action="{{ route('ditec.destroy', $ditec->{'Id Ditec'}) }}" method="POST" style="display:inline-block;">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-danger">Eliminar</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
