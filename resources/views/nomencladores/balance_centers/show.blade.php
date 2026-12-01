@extends('layouts.app')

@section('title', 'Detalle Centro de Balance')

@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="card-header">
            <h3>Detalle del Centro de Balance</h3>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <p><strong>ID:</strong> {{ $balanceCenter->{'Id Centro Balnce'} }}</p>
                    <p><strong>Nombre:</strong> {{ $balanceCenter->{'Centro Balance'} }}</p>
                    <p><strong>Activo:</strong> {{ $balanceCenter->Activos ? 'Sí' : 'No' }}</p>
                    <p><strong>OSDE:</strong> {{ $balanceCenter->osde?->{'OSDE'} ?? 'No asignado' }}</p>
                </div>
            </div>
            
            <div class="mt-3">
                <a href="{{ route('nomencladores.balance-centers.index') }}" class="btn btn-secondary">Volver</a>
                <a href="{{ route('nomencladores.balance-centers.edit', $balanceCenter->{'Id Centro Balnce'}) }}" class="btn btn-warning">Editar</a>
                <form action="{{ route('nomencladores.balance-centers.destroy', $balanceCenter->{'Id Centro Balnce'}) }}" method="POST" style="display:inline-block">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-danger" onclick="return confirm('¿Eliminar este centro?')">Eliminar</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection