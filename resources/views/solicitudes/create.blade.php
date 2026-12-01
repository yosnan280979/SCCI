@extends('layouts.app')

@section('title', 'Crear Solicitud')

@section('content')
<div class="container-fluid">
    @include('partials.messages')

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h3>Nuevo Solicitud</h3>
            <div class="d-flex gap-2">
                <a href="{{ route('avanzado.solicitud.ocr.form') }}" class="btn btn-sm btn-outline-primary"><i class="fas fa-scan me-1"></i>Importar con OCR</a>
                <a href="{{ route('solicitudes.index') }}" class="btn btn-secondary btn-sm">Volver</a>
            </div>
        </div>

        <div class="card-body">
            <form action="{{ route('solicitudes.store') }}" method="POST">
                @csrf

                <div class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label">No. Solicitud (opcional)</label>
                        <input type="text" name="No_Solicitud" class="form-control @error('No_Solicitud') is-invalid @enderror"
                            value="{{ old('No_Solicitud') }}" maxlength="50">
                        @error('No_Solicitud') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Fecha Solicitud</label>
                        <input type="datetime-local" name="Fecha_Solicitud"
                            class="form-control @error('Fecha_Solicitud') is-invalid @enderror"
                            value="{{ old('Fecha_Solicitud', $serverNow) }}" required>
                        @error('Fecha_Solicitud') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Especialista</label>
                        <select name="Id_Especialista" class="form-select @error('Id_Especialista') is-invalid @enderror" required>
                            <option value="">Seleccione especialista</option>
                            @foreach($especialistas as $esp)
                                <option value="{{ $esp->{'Id especialista'} }}" {{ old('Id_Especialista') == $esp->{'Id especialista'} ? 'selected' : '' }}>
                                    {{ $esp->{'Especialista'} }}
                                </option>
                            @endforeach
                        </select>
                        @error('Id_Especialista') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Centro Balance</label>
                        <select name="Id_Centro_Balance" id="centroBalanceSelect" class="form-select @error('Id_Centro_Balance') is-invalid @enderror" required>
                            <option value="">Seleccione centro</option>
                            @foreach($centrosBalance as $cb)
                                <option value="{{ $cb->{'Id Centro Balnce'} }}" {{ old('Id_Centro_Balance') == $cb->{'Id Centro Balnce'} ? 'selected' : '' }}>
                                    {{ $cb->{'Centro Balance'} ?? $cb->{'Centro Balnce'} }}
                                </option>
                            @endforeach
                        </select>
                        @error('Id_Centro_Balance') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <!-- SELECT2 PARA CLIENTES -->
                    <div class="col-md-3">
                        <label class="form-label">Cliente</label>
                        <select name="Id_Cliente" id="clienteSelect" class="form-select @error('Id_Cliente') is-invalid @enderror" style="width:100%">
                            <option value="">Seleccione cliente</option>
                        </select>
                        @error('Id_Cliente') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Fecha rec sol</label>
                        <input type="date" name="Fecha_rec_sol" class="form-control" value="{{ old('Fecha_rec_sol') }}">
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Fecha acep aduana</label>
                        <input type="date" name="Fecha_acep_aduana" class="form-control" value="{{ old('Fecha_acep_aduana') }}">
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Fecha acep esp</label>
                        <input type="date" name="Fecha_acep_esp" class="form-control" value="{{ old('Fecha_acep_esp') }}">
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Fecha primera oferta</label>
                        <input type="date" name="Fecha_primera_oferta" class="form-control" value="{{ old('Fecha_primera_oferta') }}">
                    </div>

                    <div class="col-md-12">
                        <label class="form-label">Descripción Solicitud</label>
                        <input type="text" name="Descripcion_Solicitud" class="form-control" value="{{ old('Descripcion_Solicitud') }}" maxlength="500">
                    </div>

                    <div class="col-md-12">
                        <label class="form-label">Observaciones</label>
                        <textarea name="Observaciones" class="form-control" rows="3" maxlength="1000">{{ old('Observaciones') }}</textarea>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">No correo</label>
                        <input type="text" name="No_correo" class="form-control" value="{{ old('No_correo') }}" maxlength="20">
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Año correo</label>
                        <input type="number" name="Anio_correo" class="form-control" value="{{ old('Anio_correo') }}" min="1900" max="2099" step="1">
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Contratado real USD</label>
                        <input type="number" step="0.01" name="Contratado_real_USD" class="form-control" value="{{ old('Contratado_real_USD') }}" min="0">
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Días Oferta</label>
                        <input type="number" name="Dias_Oferta" class="form-control" value="{{ old('Dias_Oferta') }}" min="0">
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Devuelta</label>
                        <select name="Devuelta" class="form-select">
                            <option value="">--</option>
                            <option value="1" {{ old('Devuelta') == '1' ? 'selected' : '' }}>Sí</option>
                            <option value="0" {{ old('Devuelta') == '0' ? 'selected' : '' }}>No</option>
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Cancelada</label>
                        <select name="Cancelada" class="form-select">
                            <option value="">--</option>
                            <option value="1" {{ old('Cancelada') == '1' ? 'selected' : '' }}>Sí</option>
                            <option value="0" {{ old('Cancelada') == '0' ? 'selected' : '' }}>No</option>
                        </select>
                    </div>
                </div>

                <div class="mt-3 d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Guardar</button>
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
{{-- Asegurar que jQuery se carga antes de Select2 --}}
<script src="{{ asset('vendor/jquery/3.6.0/jquery-3.6.0.min.js') }}"></script>
<script src="{{ asset('vendor/select2/4.1.0-rc.0/js/select2.min.js') }}"></script>
<script>
$(document).ready(function() {
    $('#clienteSelect').select2({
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

    $('#centroBalanceSelect').on('change', function() {
        $('#clienteSelect').val(null).trigger('change');
    });

    console.log('Select2 inicializado. URL: ' + '{{ route("solicitudes.clientes") }}');
});
</script>
@endpush
@endsection