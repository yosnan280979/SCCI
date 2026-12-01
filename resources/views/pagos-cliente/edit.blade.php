@extends('layouts.app')

@section('title','Editar Pago por el Cliente')

@section('content')
<div class="container-fluid">
    @include('partials.messages')
    <div class="card">
        <div class="card-header">
            <h5>Editar Pago #{{ $item->Id }}</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('pagos.update', $item->Id) }}" method="POST">
                @csrf @method('PUT')
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Contrato Suministro</label>
                        <select name="Id_Contrato" class="form-select" required>
                            @foreach($contratos as $contrato)
                                <option value="{{ $contrato->{'Id Contrato'} }}" {{ $item->{'Id Contrato'} == $contrato->{'Id Contrato'} ? 'selected' : '' }}>
                                    {{ $contrato->Descripcion }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">No. Elemento Pago</label>
                        <input type="text" name="No_Elemento_Pago" class="form-control" value="{{ $item->No_Elemento_Pago }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Valor MN</label>
                        <input type="number" step="0.01" name="Valor_MN" class="form-control" value="{{ $item->Valor_MN }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Valor USD</label>
                        <input type="number" step="0.01" name="Valor_USD" class="form-control" value="{{ $item->Valor_USD }}" required>
                    </div>
                    <div class="col-md-12">
                        <label class="form-label">Observaciones</label>
                        <textarea name="Observaciones" class="form-control">{{ $item->Observaciones }}</textarea>
                    </div>
                </div>
                <div class="mt-3">
                    <button type="submit" class="btn btn-primary">💾 Guardar cambios</button>
                    <a href="{{ route('pagos.index') }}" class="btn btn-secondary">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
