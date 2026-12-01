@extends('layouts.app')

@section('title', 'Nueva Salida al Mercado')

@section('content')
<div class="container-fluid">
    @include('partials.messages')
    <div class="card">
        <div class="card-header">Crear Salida al Mercado</div>
        <div class="card-body">
            <form method="POST" action="{{ route('operaciones.store') }}">
                @csrf

                <input type="hidden" name="Usuario" value="{{ auth()->user()->Usuario }}">

                <!-- Selección de Solicitud -->
                <div class="mb-3">
                    <label class="form-label">No. Solicitud</label>
                    <select name="No Solicitud" id="select-solicitud" class="form-control select2" required>
                        <option value="">Seleccione una solicitud</option>
                        @foreach($solicitudes as $sol)
                            <option value="{{ $sol->{'No Solicitud'} }}" data-year="{{ $sol->añosol }}">
                                {{ $sol->{'No Solicitud'} }} - {{ $sol->{'Decripción Solicitud'} ?? 'Sin descripción' }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Año (se llena automáticamente) -->
                <div class="mb-3">
                    <label class="form-label">Año Solicitud</label>
                    <input type="number" name="añosol" id="aniosol" class="form-control" readonly>
                </div>

                <!-- Tipo Producto con autocompletado -->
                <div class="mb-3">
                    <label class="form-label">Tipo Producto</label>
                    <input type="text" id="tipo-producto-search" class="form-control" placeholder="Escriba para buscar...">
                    <input type="hidden" name="Tipo Producto" id="tipo-producto-id">
                    <div id="tipo-producto-suggestions" class="list-group mt-1" style="position:absolute;z-index:1000;width:100%"></div>
                </div>

                <!-- Proveedor (se llena automáticamente) -->
                <div class="mb-3">
                    <label class="form-label">Proveedor</label>
                    <select name="Proveedor" id="select-proveedor" class="form-control" required>
                        <option value="">Primero seleccione un tipo de producto</option>
                    </select>
                    <div id="proveedor-details" class="mt-2 text-muted small"></div>
                </div>

                <!-- Momento -->
                <div class="mb-3">
                    <label class="form-label">Momento</label>
                    <input type="datetime-local" name="Momento" class="form-control" value="{{ now()->format('Y-m-d\TH:i') }}">
                </div>

                <button type="submit" class="btn btn-primary">Guardar</button>
                <a href="{{ route('operaciones.index') }}" class="btn btn-secondary">Cancelar</a>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
$(document).ready(function() {
    // Llenar año automáticamente al seleccionar solicitud
    $('#select-solicitud').on('change', function() {
        let selected = $(this).find('option:selected');
        let year = selected.data('year') || '';
        $('#aniosol').val(year);
    });

    // Autocompletar Tipo Producto
    let timeout;
    $('#tipo-producto-search').on('input', function() {
        let query = $(this).val();
        clearTimeout(timeout);
        let $suggestions = $('#tipo-producto-suggestions');
        if (query.length < 1) {
            $suggestions.html('');
            return;
        }
        timeout = setTimeout(() => {
            $.get('{{ route("api.tipos-producto.search") }}', { q: query }, function(data) {
                $suggestions.html('');
                data.forEach(item => {
                    $suggestions.append(`<a href="#" class="list-group-item list-group-item-action tipo-option"
                        data-id="${item['Id Tipo Producto']}" data-text="${item['Tipo Producto']}">
                        ${item['Tipo Producto']} <small class="text-muted">(${item.Siglas ?? ''})</small></a>`);
                });
            });
        }, 300);
    });

    // Manejar selección de tipo producto
    $(document).on('click', '.tipo-option', function(e) {
        e.preventDefault();
        let id = $(this).data('id');
        let text = $(this).data('text');
        $('#tipo-producto-id').val(id);
        $('#tipo-producto-search').val(text);
        $('#tipo-producto-suggestions').html('');

        // Cargar proveedores asociados
        cargarProveedores(id);
    });

    // Ocultar sugerencias al hacer clic fuera
    $(document).on('click', function(e) {
        if (!$(e.target).closest('#tipo-producto-search').length) {
            $('#tipo-producto-suggestions').html('');
        }
    });

    function cargarProveedores(idTipo) {
        let $select = $('#select-proveedor');
        $select.html('<option value="">Cargando...</option>');
        $.get('{{ route("api.proveedores.by-tipo") }}', { id_tipo: idTipo }, function(data) {
            $select.html('<option value="">Seleccione un proveedor</option>');
            $('#proveedor-details').html('');
            if (data.length === 0) {
                $select.html('<option value="">No hay proveedores para este producto</option>');
                return;
            }
            data.forEach(function(prov) {
                $select.append(`<option value="${prov['Id Proveedor']}"
                    data-correocuba="${prov['Correo Cuba'] ?? ''}"
                    data-telfcuba="${prov['Telef Cuba'] ?? ''}"
                    data-correomatriz="${prov['Correo Cmatriz'] ?? ''}"
                    data-telfmatriz="${prov['Telef Cmatriz'] ?? ''}">
                    ${prov['Proveedor']}</option>`);
            });
            // Si solo hay uno, seleccionarlo automáticamente
            if (data.length === 1) {
                $select.val(data[0]['Id Proveedor']);
                mostrarDetallesProveedor($select.find('option:selected'));
            }
        });
    }

    $('#select-proveedor').on('change', function() {
        let selected = $(this).find('option:selected');
        mostrarDetallesProveedor(selected);
    });

    function mostrarDetallesProveedor(option) {
        let details = '';
        if (option.data('correocuba')) details += `<strong>Correo Cuba:</strong> ${option.data('correocuba')}<br>`;
        if (option.data('telfcuba')) details += `<strong>Teléfono Cuba:</strong> ${option.data('telfcuba')}<br>`;
        if (option.data('correomatriz')) details += `<strong>Correo Matriz:</strong> ${option.data('correomatriz')}<br>`;
        if (option.data('telfmatriz')) details += `<strong>Teléfono Matriz:</strong> ${option.data('telfmatriz')}<br>`;
        $('#proveedor-details').html(details || 'Sin información de contacto');
    }

    // Inicializar Select2 si lo usas para solicitudes (opcional)
    // $('#select-solicitud').select2();
});
</script>
@endpush