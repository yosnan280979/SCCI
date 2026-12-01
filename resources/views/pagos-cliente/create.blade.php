@extends('layouts.app')

@section('title','Nuevo Pago por el Cliente')

@section('content')
<div class="container-fluid">
    @include('partials.messages')
    <div class="card">
        <div class="card-header">
            <h5>Nuevo Pago por el Cliente</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('pagos.store') }}" method="POST">
                @csrf
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Contrato Suministro</label>
                        <select name="Id_Contrato" class="form-select" required>
                            @foreach($contratos as $contrato)
                                <option value="{{ $contrato->{'Id Contrato'} }}">{{ $contrato->Descripcion }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">No. Elemento Pago</label>
                        <input type="text" name="No_Elemento_Pago" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Valor MN</label>
                        <input type="number" step="0.01" name="Valor_MN" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Valor USD</label>
                        <input type="number" step="0.01" name="Valor_USD" class="form-control" required>
                    </div>
                    <div class="col-md-12">
                        <label class="form-label">Observaciones</label>
                        <textarea name="Observaciones" class="form-control"></textarea>
                    </div>
                </div>
                <div class="mt-3">
                    <button type="submit" class="btn btn-primary">💾 Guardar</button>
                    <a href="{{ route('pagos.index') }}" class="btn btn-secondary">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
