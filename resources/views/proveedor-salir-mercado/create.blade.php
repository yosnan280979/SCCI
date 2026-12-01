@extends('layouts.app')

@section('title','Nuevo Proveedor para Salir al Mercado')

@section('content')

<div class="container-fluid d-flex justify-content-center">

@include('partials.messages')

<div class="card shadow-sm" style="max-width: 900px; width: 100%;">

<div class="card-header bg-white d-flex justify-content-between align-items-center">
    <h5 class="mb-0">Nuevo Proveedor para Salir al Mercado</h5>
    <a href="{{ route('proveedor-salir-mercado.index') }}" class="btn btn-secondary btn-sm">
        <i class="fas fa-arrow-left"></i> Volver
    </a>
</div>

<div class="card-body">

<form action="{{ route('proveedor-salir-mercado.store') }}" method="POST" autocomplete="off" id="create-form">
@csrf

@php
    $currentUsuario = $currentUser->Usuario ?? auth()->user()->Usuario ?? '';
    $defaultServerMoment = $serverNow ?? \Carbon\Carbon::now('America/Havana')->format('Y-m-d\TH:i');
@endphp

<div class="mb-3">
    <label class="form-label">Usuario</label>
    <input type="text" class="form-control" value="{{ $currentUsuario }}" readonly>
    <input type="hidden" name="Usuario" value="{{ $currentUsuario }}">
</div>

{{-- Select de solicitudes agrupadas por año --}}
@if(!empty($solicitudesPorAnio) && count($solicitudesPorAnio))
    <div class="mb-3">
        <label class="form-label">No. Solicitud</label>
        <select name="No_Solicitud" id="select-solicitud" class="form-select" required>
            <option value="">Seleccione una solicitud</option>
            @foreach($solicitudesPorAnio as $anio => $solicitudes)
                <optgroup label="{{ $anio }}">
                    @foreach($solicitudes as $sol)
                        <option value="{{ $sol }}" data-year="{{ $anio !== 'Sin año' ? $anio : '' }}">
                            {{ $sol }}
                        </option>
                    @endforeach
                </optgroup>
            @endforeach
        </select>
    </div>
    <div class="mb-3">
        <label class="form-label">Año</label>
        <input type="number" id="aniosol" name="añosol" class="form-control" placeholder="Seleccione una solicitud" value="{{ old('añosol', date('Y')) }}" readonly>
    </div>
@else
    <div class="mb-3">
        <label class="form-label">No. Solicitud</label>
        <input type="text" name="No_Solicitud" class="form-control" placeholder="Ej: 107" value="{{ old('No_Solicitud') }}" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Año</label>
        <input type="number" name="añosol" class="form-control" placeholder="Ej: 2026" value="{{ old('añosol', date('Y')) }}">
    </div>
@endif

{{-- Tipo Producto con autocompletado y botón Cerrar lista --}}
<div class="mb-3 position-relative">
    <label class="form-label">Tipo Producto</label>
    <input type="text" id="tipo-producto-search" class="form-control" placeholder="Escriba para buscar..." autocomplete="off">
    <input type="hidden" name="Tipo_Producto" id="tipo-producto-id" value="{{ old('Tipo_Producto') }}">
    <div id="tipo-producto-suggestions" class="list-group position-absolute w-100" style="z-index:1000; max-height: 200px; overflow-y: auto; display: none;">
        {{-- El botón cerrar se insertará aquí dinámicamente --}}
    </div>
</div>

{{-- Proveedores (checkboxes) con opción de ocultar/mostrar --}}
<div class="mb-3">
    <div class="d-flex justify-content-between align-items-center mb-1">
        <label class="form-label mb-0">Proveedores</label>
        <button type="button" id="toggle-proveedores-btn" class="btn btn-sm btn-outline-secondary" style="display:none;">
            <i class="fas fa-eye-slash"></i> Ocultar lista
        </button>
    </div>
    <div id="proveedores-checkbox-container" class="border rounded p-2" style="max-height: 300px; overflow-y: auto;">
        <div class="form-check">
            <input class="form-check-input" type="checkbox" id="seleccionar-todos" style="display:none;">
            <label class="form-check-label fw-bold" for="seleccionar-todos" style="display:none;">Seleccionar todos</label>
        </div>
        <div id="proveedores-list" class="text-muted">Primero seleccione un tipo de producto</div>
    </div>
    <small class="text-muted">Seleccione uno o varios proveedores. Se creará un registro por cada proveedor seleccionado.</small>
</div>

<div id="proveedor-details" class="mb-3 text-muted small bg-light p-2 rounded d-none"></div>

<div class="mb-3">
    <label class="form-label">Momento</label>
    <input type="datetime-local" name="Momento" class="form-control" value="{{ old('Momento', $defaultServerMoment) }}">
    <div class="form-text">Hora del servidor ({{ \Carbon\Carbon::now('America/Havana')->toDateTimeString() }}).</div>
</div>

{{-- Grupo de botones de acción --}}
<div class="d-flex flex-wrap gap-2">
    <button type="submit" name="action" value="save" class="btn btn-primary">
        <i class="fas fa-save"></i> Guardar
    </button>
    <button type="submit" name="action" value="save_print" class="btn btn-secondary">
        <i class="fas fa-print"></i> Guardar e Imprimir
    </button>
    <button type="submit" name="action" value="save_excel" class="btn btn-success">
        <i class="fas fa-file-excel"></i> Guardar y Exportar a Excel
    </button>
    <button type="submit" name="action" value="save_pdf" class="btn btn-danger">
        <i class="fas fa-file-pdf"></i> Guardar y Exportar a PDF
    </button>
    <a href="{{ route('proveedor-salir-mercado.index') }}" class="btn btn-light border">Cancelar</a>
</div>

</form>

</div>

</div>

</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // ==================== AUTOLLENAR AÑO DESDE SOLICITUD ====================
    const selectSolicitud = document.getElementById('select-solicitud');
    const inputAnio = document.getElementById('aniosol');
    if (selectSolicitud && inputAnio) {
        selectSolicitud.addEventListener('change', function() {
            const selected = this.options[this.selectedIndex];
            const year = selected.dataset.year || '';
            inputAnio.value = year;
        });
        if (selectSolicitud.value) {
            const initSel = selectSolicitud.options[selectSolicitud.selectedIndex];
            if (initSel && initSel.dataset.year) {
                inputAnio.value = initSel.dataset.year;
            }
        }
    }

    // ==================== AUTOCOMPLETADO TIPO PRODUCTO ====================
    const searchInput = document.getElementById('tipo-producto-search');
    const hiddenId = document.getElementById('tipo-producto-id');
    const suggestionsDiv = document.getElementById('tipo-producto-suggestions');
    const proveedoresContainer = document.getElementById('proveedores-checkbox-container');
    const proveedoresListDiv = document.getElementById('proveedores-list');
    const detallesDiv = document.getElementById('proveedor-details');
    const selectAllCheck = document.getElementById('seleccionar-todos');
    const selectAllLabel = document.querySelector('label[for="seleccionar-todos"]');
    const toggleProveedoresBtn = document.getElementById('toggle-proveedores-btn');
    let timeout;

    // Función para ocultar sugerencias (limpia y esconde)
    function hideSuggestions() {
        suggestionsDiv.innerHTML = '';
        suggestionsDiv.style.display = 'none';
    }

    // Crear botón cerrar dinámico (se inserta en cada actualización)
    function addCloseButtonToList() {
        // Limpiamos primero
        suggestionsDiv.innerHTML = '';
        // Añadir botón cerrar en la parte superior
        const btnWrapper = document.createElement('div');
        btnWrapper.className = 'text-end p-1 border-bottom';
        const closeBtn = document.createElement('button');
        closeBtn.type = 'button';
        closeBtn.className = 'btn btn-sm btn-outline-secondary';
        closeBtn.textContent = 'Cerrar lista';
        closeBtn.addEventListener('click', function(e) {
            e.preventDefault();
            hideSuggestions();
        });
        btnWrapper.appendChild(closeBtn);
        suggestionsDiv.appendChild(btnWrapper);
    }

    // Inicializar botón cerrar al cargar el div vacío
    addCloseButtonToList();
    suggestionsDiv.style.display = 'none';

    searchInput.addEventListener('input', function() {
        let query = this.value.trim();
        clearTimeout(timeout);
        if (query.length < 1) {
            hideSuggestions();
            return;
        }
        timeout = setTimeout(() => {
            fetch(`{{ route("api.tipos-producto.search") }}?q=${encodeURIComponent(query)}`)
            .then(res => res.json())
            .then(data => {
                // Si no hay datos, ocultar
                if (data.length === 0) {
                    hideSuggestions();
                    return;
                }
                // Reconstruir lista con botón cerrar
                addCloseButtonToList();
                // Agregar sugerencias
                data.forEach(item => {
                    const a = document.createElement('a');
                    a.href = '#';
                    a.className = 'list-group-item list-group-item-action';
                    a.dataset.id = item['Id Tipo Producto'];
                    a.textContent = item['Tipo Producto'] + (item.Siglas ? ` (${item.Siglas})` : '');
                    a.addEventListener('click', function(e) {
                        e.preventDefault();
                        e.stopPropagation();
                        hiddenId.value = this.dataset.id;
                        searchInput.value = this.textContent;
                        hideSuggestions();
                        cargarProveedores(this.dataset.id);
                    });
                    suggestionsDiv.appendChild(a);
                });
                suggestionsDiv.style.display = 'block';
            });
        }, 300);
    });

    // Cerrar al hacer clic fuera
    document.addEventListener('click', function(e) {
        if (!searchInput.contains(e.target) && !suggestionsDiv.contains(e.target)) {
            hideSuggestions();
        }
    });

    // Cerrar con Escape
    searchInput.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            hideSuggestions();
        }
    });

    // ==================== CARGA DE PROVEEDORES (CHECKBOXES) ====================
    function cargarProveedores(idTipo) {
        proveedoresListDiv.innerHTML = '<div class="text-muted">Cargando...</div>';
        selectAllCheck.style.display = 'none';
        selectAllLabel.style.display = 'none';
        toggleProveedoresBtn.style.display = 'none'; // Ocultar botón mientras carga

        fetch(`{{ route("api.proveedores.by-tipo") }}?id_tipo=${idTipo}`)
        .then(res => res.json())
        .then(data => {
            proveedoresListDiv.innerHTML = '';

            if (data.length === 0) {
                proveedoresListDiv.innerHTML = '<div class="text-muted">No hay proveedores asociados a este tipo</div>';
                return;
            }

            // Mostrar botón de ocultar/mostrar
            toggleProveedoresBtn.style.display = 'inline-block';
            toggleProveedoresBtn.innerHTML = '<i class="fas fa-eye-slash"></i> Ocultar lista';
            proveedoresContainer.style.display = 'block';

            selectAllCheck.style.display = 'inline-block';
            selectAllLabel.style.display = 'inline-block';
            selectAllCheck.checked = false;

            data.forEach(prov => {
                const div = document.createElement('div');
                div.className = 'form-check';
                const input = document.createElement('input');
                input.className = 'form-check-input proveedor-check';
                input.type = 'checkbox';
                input.name = 'Proveedor[]';
                input.value = prov['Id Proveedor'];
                input.id = 'prov-' + prov['Id Proveedor'];
                input.dataset.proveedor = prov['Proveedor'];
                input.dataset.correocuba = prov['Correo Cuba'] || '';
                input.dataset.telfcuba = prov['Telef Cuba'] || '';
                input.dataset.correomatriz = prov['Correo Cmatriz'] || '';
                input.dataset.telfmatriz = prov['Telef Cmatriz'] || '';
                input.dataset.direccioncuba = prov['Dirección Cuba'] || prov['Direccion Cuba'] || '';
                input.dataset.direccioncmatriz = prov['Dirección Cmatriz'] || prov['Direccion Cmatriz'] || '';
                const label = document.createElement('label');
                label.className = 'form-check-label';
                label.htmlFor = input.id;
                label.textContent = prov['Proveedor'];
                div.appendChild(input);
                div.appendChild(label);
                proveedoresListDiv.appendChild(div);
            });

            if (data.length === 1) {
                const singleCheck = proveedoresListDiv.querySelector('.proveedor-check');
                if (singleCheck) singleCheck.checked = true;
            }

            configurarSelectAll();
        });
    }

    // ==================== TOGGLE MOSTRAR/OCULTAR PROVEEDORES ====================
    toggleProveedoresBtn.addEventListener('click', function() {
        if (proveedoresContainer.style.display === 'none') {
            proveedoresContainer.style.display = 'block';
            toggleProveedoresBtn.innerHTML = '<i class="fas fa-eye-slash"></i> Ocultar lista';
        } else {
            proveedoresContainer.style.display = 'none';
            toggleProveedoresBtn.innerHTML = '<i class="fas fa-eye"></i> Mostrar lista';
        }
    });

    // ==================== SELECCIONAR TODOS ====================
    function configurarSelectAll() {
        if (!selectAllCheck) return;
        const newSelectAll = selectAllCheck.cloneNode(true);
        selectAllCheck.parentNode.replaceChild(newSelectAll, selectAllCheck);
        window.selectAllCheckElem = newSelectAll;

        newSelectAll.addEventListener('change', function() {
            const allChecked = this.checked;
            document.querySelectorAll('.proveedor-check').forEach(cb => {
                cb.checked = allChecked;
            });
            mostrarDetallesSeleccion();
        });
    }

    // Delegación de eventos para los checkboxes de proveedores
    proveedoresContainer.addEventListener('change', function(e) {
        if (e.target.classList.contains('proveedor-check')) {
            mostrarDetallesSeleccion();
            const allProveedorChecks = document.querySelectorAll('.proveedor-check');
            const allChecked = Array.from(allProveedorChecks).every(cb => cb.checked);
            if (window.selectAllCheckElem) {
                window.selectAllCheckElem.checked = allChecked;
            }
        }
    });

    function mostrarDetallesSeleccion() {
        const checked = document.querySelectorAll('.proveedor-check:checked');
        if (checked.length > 0) {
            const first = checked[0];
            let html = `<strong>${first.dataset.proveedor}</strong><br>`;
            if (first.dataset.correocuba) html += `<strong>Correo Cuba:</strong> ${first.dataset.correocuba}<br>`;
            if (first.dataset.telfcuba) html += `<strong>Teléfono Cuba:</strong> ${first.dataset.telfcuba}<br>`;
            if (first.dataset.correomatriz) html += `<strong>Correo Matriz:</strong> ${first.dataset.correomatriz}<br>`;
            if (first.dataset.telfmatriz) html += `<strong>Teléfono Matriz:</strong> ${first.dataset.telfmatriz}<br>`;
            if (first.dataset.direccioncuba) html += `<strong>Dirección Cuba:</strong> ${first.dataset.direccioncuba}<br>`;
            if (first.dataset.direccioncmatriz) html += `<strong>Dirección Cmatriz:</strong> ${first.dataset.direccioncmatriz}<br>`;
            detallesDiv.innerHTML = html;
            detallesDiv.classList.remove('d-none');
        } else {
            detallesDiv.classList.add('d-none');
        }
    }

    // Validación al enviar formulario
    const form = document.getElementById('create-form');
    form.addEventListener('submit', function(e) {
        const checked = document.querySelectorAll('.proveedor-check:checked');
        if (checked.length === 0) {
            e.preventDefault();
            alert('Debe seleccionar al menos un proveedor.');
        }
    });

    configurarSelectAll();
});
</script>
@endpush

@endsection