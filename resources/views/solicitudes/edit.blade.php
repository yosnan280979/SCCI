@extends('layouts.app')

@section('title', 'Editar Solicitud')

@section('content')
<div class="container-fluid">
    @include('partials.messages')

    @php
        // Pre-formateo seguro de fechas: funciona tanto si el atributo
        // viene como string desde PDO (DATE o DATETIME) como si viniera
        // como instancia de Carbon.
        $fmtDate = fn($v) => $v ? \Carbon\Carbon::parse($v)->format('Y-m-d') : '';
        $fmtDateTime = fn($v) => $v ? \Carbon\Carbon::parse($v)->format('Y-m-d\TH:i') : '';
    @endphp

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h3>Editar Solicitud #{{ $solicitud->{'Id Solicitud'} }}</h3>
            <a href="{{ route('solicitudes.index') }}" class="btn btn-secondary btn-sm">Volver</a>
        </div>

        <div class="card-body">
            <form action="{{ route('solicitudes.update', $solicitud->{'Id Solicitud'}) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label">No. Solicitud</label>
                        <input type="text" name="No_Solicitud" id="noSolicitudInput" class="form-control"
                               value="{{ old('No_Solicitud', $solicitud->{'No Solicitud'}) }}" maxlength="50">
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Fecha Solicitud</label>
                        <input type="datetime-local" name="Fecha_Solicitud" class="form-control"
                               value="{{ old('Fecha_Solicitud', $fmtDateTime($solicitud->{'Fecha Solicitud'})) }}" required>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Especialista</label>
                        <select name="Id_Especialista" class="form-select" required>
                            <option value="">Seleccione especialista</option>
                            @foreach($especialistas as $esp)
                                <option value="{{ $esp->{'Id especialista'} }}"
                                    {{ (old('Id_Especialista', $solicitud->{'Id Especialista'}) == $esp->{'Id especialista'}) ? 'selected' : '' }}>
                                    {{ $esp->{'Especialista'} }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Centro Balance</label>
                        <select name="Id_Centro_Balance" id="centroBalanceSelectEdit" class="form-select" required>
                            <option value="">Seleccione centro</option>
                            @foreach($centrosBalance as $cb)
                                <option value="{{ $cb->{'Id Centro Balnce'} }}"
                                    {{ (old('Id_Centro_Balance', $solicitud->{'Id Centro Balance'}) == $cb->{'Id Centro Balnce'}) ? 'selected' : '' }}>
                                    {{ $cb->{'Centro Balance'} ?? $cb->{'Centro Balnce'} }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- SELECT2 PARA CLIENTES -->
                    <div class="col-md-3">
                        <label class="form-label">Cliente</label>
                        <select name="Id_Cliente" id="clienteSelectEdit" class="form-select" style="width:100%">
                            @if($clienteActual)
                                <option value="{{ $clienteActual->id }}" selected>{{ $clienteActual->text }}</option>
                            @endif
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Fecha rec sol</label>
                        <input type="date" name="Fecha_rec_sol" class="form-control"
                               value="{{ old('Fecha_rec_sol', $fmtDate($solicitud->{'Fecha rec sol'})) }}">
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Fecha acep aduana</label>
                        <input type="date" name="Fecha_acep_aduana" id="fechaAcepAduana" class="form-control"
                               value="{{ old('Fecha_acep_aduana', $fmtDate($solicitud->{'Fecha acep aduana'})) }}">
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Fecha acep esp</label>
                        <input type="date" name="Fecha_acep_esp" id="fechaAcepEsp" class="form-control"
                               value="{{ old('Fecha_acep_esp', $fmtDate($solicitud->{'Fecha acep esp'})) }}">
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Fecha primera oferta</label>
                        <input type="date" name="Fecha_primera_oferta" class="form-control"
                               value="{{ old('Fecha_primera_oferta', $fmtDate($solicitud->{'Fecha primera oferta'})) }}">
                    </div>

                    <div class="col-md-12">
                        <label class="form-label">Descripción Solicitud</label>
                        <input type="text" name="Descripcion_Solicitud" class="form-control"
                               value="{{ old('Descripcion_Solicitud', $solicitud->{'Decripción Solicitud'}) }}" maxlength="500">
                    </div>

                    <div class="col-md-12">
                        <label class="form-label">Observaciones</label>
                        <textarea name="Observaciones" class="form-control" rows="3" maxlength="1000">{{ old('Observaciones', $solicitud->{'Observaciones'}) }}</textarea>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">No correo</label>
                        <input type="text" name="No_correo" class="form-control"
                               value="{{ old('No_correo', $solicitud->{'No correo'}) }}" maxlength="20">
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Año correo</label>
                        <input type="number" name="Anio_correo" class="form-control"
                               value="{{ old('Anio_correo', $solicitud->{'Añocorreo'}) }}" min="1900" max="2099" step="1">
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Contratado real USD</label>
                        <input type="number" step="0.01" name="Contratado_real_USD" class="form-control"
                               value="{{ old('Contratado_real_USD', $solicitud->{'Contratado real USD'}) }}" min="0">
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Días Oferta</label>
                        <input type="number" name="Dias_Oferta" class="form-control"
                               value="{{ old('Dias_Oferta', $solicitud->{'Dias Oferta'}) }}" min="0">
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Devuelta</label>
                        <select name="Devuelta" class="form-select">
                            <option value="">--</option>
                            <option value="1" {{ old('Devuelta', $solicitud->{'Devuelta'}) == '1' ? 'selected' : '' }}>Sí</option>
                            <option value="0" {{ old('Devuelta', $solicitud->{'Devuelta'}) == '0' ? 'selected' : '' }}>No</option>
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Cancelada</label>
                        <select name="Cancelada" class="form-select">
                            <option value="">--</option>
                            <option value="1" {{ old('Cancelada', $solicitud->{'Cancelada'}) == '1' ? 'selected' : '' }}>Sí</option>
                            <option value="0" {{ old('Cancelada', $solicitud->{'Cancelada'}) == '0' ? 'selected' : '' }}>No</option>
                        </select>
                    </div>
                </div>

                <div class="mt-3 d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Actualizar</button>
                    <a href="{{ route('solicitudes.index') }}" class="btn btn-secondary">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
</div>

@push('styles')
<link href="{{ asset('vendor/select2/4.1.0-rc.0/css/select2.min.css') }}" rel="stylesheet" />
<link href="{{ asset('vendor/select2-bootstrap-5-theme/1.3.0/select2-bootstrap-5-theme.min.css') }}" rel="stylesheet" />
@endpush

@push('scripts')
<script src="{{ asset('vendor/jquery/3.6.0/jquery-3.6.0.min.js') }}"></script>
<script src="{{ asset('vendor/select2/4.1.0-rc.0/js/select2.min.js') }}"></script>
<script>
$(document).ready(function() {
    $('#clienteSelectEdit').select2({
        theme: 'bootstrap-5',
        placeholder: 'Buscar cliente...',
        allowClear: true,
        minimumInputLength: 0,
        ajax: {
            url: '{{ route("solicitudes.clientes") }}',
            dataType: 'json',
            delay: 250,
            data: function(params) {
                return { q: params.term };
            },
            processResults: function(data) {
                if (data.error) {
                    console.error('Error en Select2:', data.error);
                }
                return { results: data.results };
            },
            cache: true
        }
    });

    $('#centroBalanceSelectEdit').on('change', function() {
        $('#clienteSelectEdit').val(null).trigger('change');
    });

    // Autocompletar No Solicitud
    const fechaAduana = document.getElementById('fechaAcepAduana');
    const fechaEsp = document.getElementById('fechaAcepEsp');
    const noSolicitudInput = document.getElementById('noSolicitudInput');

    function autocompletarNoSolicitud() {
        if (!noSolicitudInput.value.trim()) {
            fetch('{{ route("solicitudes.next-number") }}')
                .then(response => response.json())
                .then(data => {
                    if (data.next_number) {
                        noSolicitudInput.value = data.next_number;
                    }
                })
                .catch(err => console.error('Error al obtener el número:', err));
        }
    }

    if (fechaAduana) fechaAduana.addEventListener('change', autocompletarNoSolicitud);
    if (fechaEsp) fechaEsp.addEventListener('change', autocompletarNoSolicitud);

    console.log('Select2 edit inicializado. URL: ' + '{{ route("solicitudes.clientes") }}');
});
</script>
@endpush
@endsection