@extends('layouts.app')

@section('header', 'Nueva Relación Solicitud-Contrato')

@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="card-header">
            <h5>Crear Nueva Relación Solicitud-Contrato</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('sol-ctto.store') }}" method="POST">
                @csrf
                
                <div class="row g-3">
                    <!-- Solicitud -->
                    <div class="col-md-6">
                        <label for="Id_Solicitud" class="form-label">Solicitud *</label>
                        <select class="form-select" id="Id_Solicitud" name="Id_Solicitud" required>
                            <option value="">Seleccionar Solicitud</option>
                            @foreach($solicitudes as $solicitud)
                                <option value="{{ $solicitud->{'Id Solicitud'} }}" {{ old('Id_Solicitud') == $solicitud->{'Id Solicitud'} ? 'selected' : '' }}>
                                    #{{ $solicitud->{'No Solicitud'} }} - {{ $solicitud->{'Decripción Solicitud'} }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Contrato -->
                    <div class="col-md-6">
                        <label for="Id_Ctto" class="form-label">Contrato *</label>
                        <select class="form-select" id="Id_Ctto" name="Id_Ctto" required>
                            <option value="">Seleccionar Contrato</option>
                            @foreach($contratos as $contrato)
                                <option value="{{ $contrato->{'Id Ctto'} }}" {{ old('Id_Ctto') == $contrato->{'Id Ctto'} ? 'selected' : '' }}>
                                    {{ $contrato->{'No Ctto'} }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- SOE -->
                    <div class="col-md-6">
                        <label for="Id_SOE" class="form-label">SOE</label>
                        <select class="form-select" id="Id_SOE" name="Id_SOE">
                            <option value="">Seleccionar SOE</option>
                            @foreach($soes as $soe)
                                <option value="{{ $soe->{'Id SOE'} }}" {{ old('Id_SOE') == $soe->{'Id SOE'} ? 'selected' : '' }}>
                                    {{ $soe->{'No Suplemento'} }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Clasificación -->
                    <div class="col-md-6">
                        <label for="Id_Clasificacion" class="form-label">Clasificación</label>
                        <input type="number" class="form-control" id="Id_Clasificacion" name="Id_Clasificacion" value="{{ old('Id_Clasificacion') }}">
                    </div>

                    <!-- Actualizado -->
                    <div class="col-md-6">
                        <label for="Id_Actualizado" class="form-label">Actualizado</label>
                        <input type="number" class="form-control" id="Id_Actualizado" name="Id_Actualizado" value="{{ old('Id_Actualizado') }}">
                    </div>

                    <!-- Valor Real -->
                    <div class="col-md-6">
                        <label for="Valor_Real_Sol" class="form-label">Valor Real</label>
                        <div class="input-group">
                            <span class="input-group-text">$</span>
                            <input type="number" step="0.01" class="form-control" id="Valor_Real_Sol" name="Valor_Real_Sol" value="{{ old('Valor_Real_Sol') }}">
                        </div>
                    </div>

                    <!-- Observaciones -->
                    <div class="col-md-12">
                        <label for="Observaciones" class="form-label">Observaciones</label>
                        <textarea class="form-control" id="Observaciones" name="Observaciones" rows="3" maxlength="255">{{ old('Observaciones') }}</textarea>
                        <div class="form-text">Máximo 255 caracteres.</div>
                    </div>

                    <!-- Botones -->
                    <div class="col-12 mt-3">
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Guardar
                            </button>
                            <a href="{{ route('sol-ctto.index') }}" class="btn btn-secondary">
                                <i class="fas fa-times"></i> Cancelar
                            </a>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Inicializar Select2
    $('#Id_Solicitud, #Id_Ctto, #Id_SOE').select2({
        theme: 'bootstrap-5',
        placeholder: 'Seleccionar...'
    });

    // Validación del formulario
    const form = document.querySelector('form');
    form.addEventListener('submit', function(e) {
        if (!form.checkValidity()) {
            e.preventDefault();
            e.stopPropagation();
        }
        form.classList.add('was-validated');
    });
});
</script>
@endsection