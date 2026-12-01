@extends('layouts.app')

@section('title', 'Editar Salida al Mercado')

@section('content')
<div class="container-fluid">
    @include('partials.messages')
    <div class="card">
        <div class="card-header">Editar Salida al Mercado #{{ $item->Id }}</div>
        <div class="card-body">
            <form method="POST" action="{{ route('operaciones.update', $item->Id) }}">
                @csrf @method('PUT')

                <input type="hidden" name="Usuario" value="{{ auth()->user()->Usuario }}">

                <!-- Solicitud -->
                <div class="mb-3">
                    <label class="form-label">No. Solicitud</label>
                    <select name="No Solicitud" id="select-solicitud" class="form-control" required>
                        @foreach($solicitudes as $sol)
                            <option value="{{ $sol->{'No Solicitud'} }}" data-year="{{ $sol->añosol }}"
                                {{ $item->{'No Solicitud'} == $sol->{'No Solicitud'} ? 'selected' : '' }}>
                                {{ $sol->{'No Solicitud'} }} - {{ $sol->{'Decripción Solicitud'} ?? '' }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Año Solicitud</label>
                    <input type="number" name="añosol" id="aniosol" class="form-control" value="{{ $item->añosol }}" readonly>
                </div>

                <!-- Tipo Producto autocompletar -->
                <div class="mb-3">
                    <label class="form-label">Tipo Producto</label>
                    <input type="text" id="tipo-producto-search" class="form-control" 
                           value="{{ $item->tipoProducto->{'Tipo Producto'} ?? '' }}" placeholder="Buscar...">
                    <input type="hidden" name="Tipo Producto" id="tipo-producto-id" value="{{ $item->{'Tipo Producto'} }}">
                    <div id="tipo-producto-suggestions" class="list-group mt-1" style="position:absolute;z-index:1000;width:100%"></div>
                </div>

                <!-- Proveedor -->
                <div class="mb-3">
                    <label class="form-label">Proveedor</label>
                    <select name="Proveedor" id="select-proveedor" class="form-control" required>
                        @foreach($proveedoresAsociados as $prov)
                            <option value="{{ $prov->{'Id Proveedor'} }}"
                                {{ $item->Proveedor == $prov->{'Id Proveedor'} ? 'selected' : '' }}
                                data-correocuba="{{ $prov->{'Correo Cuba'} }}"
                                data-telfcuba="{{ $prov->{'Telef Cuba'} }}"
                                data-correomatriz="{{ $prov->{'Correo Cmatriz'} }}"
                                data-telfmatriz="{{ $prov->{'Telef Cmatriz'} }}">
                                {{ $prov->Proveedor }}
                            </option>
                        @endforeach
                    </select>
                    <div id="proveedor-details" class="mt-2 text-muted small"></div>
                </div>

                <!-- Momento -->
                <div class="mb-3">
                    <label class="form-label">Momento</label>
                    <input type="datetime-local" name="Momento" class="form-control"
                           value="{{ $item->Momento ? \Carbon\Carbon::parse($item->Momento)->format('Y-m-d\TH:i') : now()->format('Y-m-d\TH:i') }}">
                </div>

                <button type="submit" class="btn btn-primary">💾 Guardar cambios</button>
                <a href="{{ route('operaciones.index') }}" class="btn btn-secondary">Cancelar</a>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
// Mismo script JS que en create, pero respeta los valores existentes
$(document).ready(function() {
    // Llenar año al cambiar solicitud
    $('#select-solicitud').on('change', function() {
        let selected = $(this).find('option:selected');
        $('#aniosol').val(selected.data('year'));
    });

    // Inicializar detalles del proveedor actual
    let provSelected = $('#select-proveedor').find('option:selected');
    if(provSelected.length) mostrarDetallesProveedor(provSelected);

    function mostrarDetallesProveedor(option) {
        let details = '';
        if (option.data('correocuba')) details += `<strong>Correo Cuba:</strong> ${option.data('correocuba')}<br>`;
        if (option.data('telfcuba')) details += `<strong>Teléfono Cuba:</strong> ${option.data('telfcuba')}<br>`;
        if (option.data('correomatriz')) details += `<strong>Correo Matriz:</strong> ${option.data('correomatriz')}<br>`;
        if (option.data('telfmatriz')) details += `<strong>Teléfono Matriz:</strong> ${option.data('telfmatriz')}<br>`;
        $('#proveedor-details').html(details || 'Sin información de contacto');
    }

    $('#select-proveedor').on('change', function() {
        mostrarDetallesProveedor($(this).find('option:selected'));
    });

    // Autocompletar Tipo Producto (igual que en create)
    let timeout;
    $('#tipo-producto-search').on('input', function() {
        let query = $(this).val();
        clearTimeout(timeout);
        let $suggestions = $('#tipo-producto-suggestions');
        if (query.length < 1) { $suggestions.html(''); return; }
        timeout = setTimeout(() => {
            $.get('{{ route("api.tipos-producto.search") }}', { q: query }, function(data) {
                $suggestions.html('');
                data.forEach(item => {
                    $suggestions.append(`<a href="#" class="list-group-item list-group-item-action tipo-option"
                        data-id="${item['Id Tipo Producto']}" data-text="${item['Tipo Producto']}">
                        ${item['Tipo Producto']} <small>(${item.Siglas ?? ''})</small></a>`);
                });
            });
        }, 300);
    });

    $(document).on('click', '.tipo-option', function(e) {
        e.preventDefault();
        let id = $(this).data('id');
        let text = $(this).data('text');
        $('#tipo-producto-id').val(id);
        $('#tipo-producto-search').val(text);
        $('#tipo-producto-suggestions').html('');
        cargarProveedores(id);
    });

    function cargarProveedores(idTipo) {
        let $select = $('#select-proveedor');
        $select.html('<option value="">Cargando...</option>');
        $.get('{{ route("api.proveedores.by-tipo") }}', { id_tipo: idTipo }, function(data) {
            $select.html('<option value="">Seleccione un proveedor</option>');
            $('#proveedor-details').html('');
            data.forEach(function(prov) {
                $select.append(`<option value="${prov['Id Proveedor']}"
                    data-correocuba="${prov['Correo Cuba']??''}"
                    data-telfcuba="${prov['Telef Cuba']??''}"
                    data-correomatriz="${prov['Correo Cmatriz']??''}"
                    data-telfmatriz="${prov['Telef Cmatriz']??''}">
                    ${prov['Proveedor']}</option>`);
            });
            if (data.length === 1) {
                $select.val(data[0]['Id Proveedor']);
                mostrarDetallesProveedor($select.find('option:selected'));
            }
        });
    }
});
</script>
@endpush