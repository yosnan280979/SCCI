@extends('layouts.app')

@section('title', 'Editar Centro de Balance')

@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="card-header">
            <h3>Editar Centro de Balance #{{ $balanceCenter->{'Id Centro Balnce'} }}</h3>
        </div>
        <div class="card-body">
            <form action="{{ route('nomencladores.balance-centers.update', $balanceCenter->{'Id Centro Balnce'}) }}" method="POST">
                @csrf
                @method('PUT')
                
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="Centro Balance" class="form-label">Nombre *</label>
                        <input type="text" class="form-control" id="Centro Balance" name="Centro Balance" 
                               value="{{ $balanceCenter->{'Centro Balance'} }}" required>
                    </div>
                    <div class="col-md-6">
                        <label for="Activos" class="form-label">Estado *</label>
                        <select class="form-select" id="Activos" name="Activos" required>
                            <option value="1" {{ $balanceCenter->Activos ? 'selected' : '' }}>Activo</option>
                            <option value="0" {{ !$balanceCenter->Activos ? 'selected' : '' }}>Inactivo</option>
                        </select>
                    </div>
                </div>
                
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="Id OSDE" class="form-label">OSDE</label>
                        <select class="form-select" id="Id OSDE" name="Id OSDE">
                            <option value="">Seleccionar OSDE</option>
                            @foreach($osdes as $osde)
                                <option value="{{ $osde->{'Id Osde'} }}" 
                                    {{ $balanceCenter->{'Id OSDE'} == $osde->{'Id Osde'} ? 'selected' : '' }}>
                                    {{ $osde->{'OSDE'} }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
                
                <div class="d-flex justify-content-between">
                    <a href="{{ route('nomencladores.balance-centers.index') }}" class="btn btn-secondary">Cancelar</a>
                    <button type="submit" class="btn btn-primary">Actualizar</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection