@extends('layouts.app')

@section('title','Editar Proveedor para Salir al Mercado')

@section('content')

<div class="container-fluid d-flex justify-content-center">

@include('partials.messages')

<div class="card shadow-sm" style="max-width: 800px; width: 100%;">

<div class="card-header bg-white d-flex justify-content-between align-items-center">
    <h5 class="mb-0">Editar Registro #{{ $item->Id }}</h5>
    <a href="{{ route('proveedor-salir-mercado.index') }}" class="btn btn-secondary btn-sm">
        <i class="fas fa-arrow-left"></i> Volver
    </a>
</div>

<div class="card-body">

<form action="{{ route('proveedor-salir-mercado.update', $item->Id) }}" method="POST" autocomplete="off">
@csrf @method('PUT')

<div class="mb-3">
    <label class="form-label">Usuario (creador)</label>

    {{-- Mostrar solo el usuario creador como opción seleccionada --}}
    @if(isset($creatorUser) && $creatorUser)
        <select name="Usuario" class="form-select" required>
            <option value="{{ $creatorUser->Usuario }}" selected>{{ $creatorUser->Usuario }}</option>
        </select>
        {{-- Hidden para asegurar que el valor se envíe si por alguna razón el select se deshabilita --}}
        <input type="hidden" name="Usuario" value="{{ $creatorUser->Usuario }}">
    @else
        {{-- Fallback: si no se encontró el usuario creador, mostrar el valor almacenado --}}
        <select name="Usuario" class="form-select" required>
            <option value="{{ $item->Usuario }}" selected>{{ $item->Usuario }}</option>
        </select>
        <input type="hidden" name="Usuario" value="{{ $item->Usuario }}">
    @endif
</div>

<div class="mb-3">
    <label class="form-label">No. Solicitud</label>
    <input type="text" name="No_Solicitud" class="form-control" value="{{ old('No_Solicitud', $item->{'No Solicitud'}) }}" required>
</div>

<div class="mb-3">
    <label class="form-label">Año</label>
    <input type="number" name="añosol" class="form-control" value="{{ old('añosol', $item->añosol) }}">
</div>

<div class="mb-3 position-relative">
    <label class="form-label">Tipo Producto</label>
    <input type="text" id="tipo-producto-search" class="form-control" value="{{ $item->tipoProducto->{'Tipo Producto'} ?? $item->{'Tipo Producto'} ?? '' }}" placeholder="Buscar..." autocomplete="off">
    <input type="hidden" name="Tipo_Producto" id="tipo-producto-id" value="{{ old('Tipo_Producto', $item->{'Tipo Producto'}) }}">
    <div id="tipo-producto-suggestions" class="list-group position-absolute w-100" style="z-index:1000; max-height: 200px; overflow-y: auto; display: none;"></div>
</div>

<div class="mb-3">
    <label class="form-label">Proveedor</label>
    <select name="Proveedor" id="select-proveedor" class="form-select" required>
        <option value="">Seleccione un proveedor</option>

        {{-- Iteramos sobre la colección $proveedoresAsociados que siempre se pasa desde el controlador --}}
        @foreach($proveedoresAsociados ?? collect() as $prov)
            @php
                $stored = old('Proveedor', $item->Proveedor);
                $isSelected = false;
                if ((string)$stored === (string)$prov->{'Id Proveedor'}) {
                    $isSelected = true;
                } elseif (is_string($stored) && trim($stored) !== '' && mb_strtolower(trim($stored)) === mb_strtolower(trim($prov->Proveedor))) {
                    $isSelected = true;
                }
            @endphp
            <option value="{{ $prov->{'Id Proveedor'} }}" {{ $isSelected ? 'selected' : '' }}
                data-correocuba="{{ $prov->{'Correo Cuba'} ?? '' }}"
                data-telfcuba="{{ $prov->{'Telef Cuba'} ?? '' }}"
                data-correomatriz="{{ $prov->{'Correo Cmatriz'} ?? '' }}"
                data-telfmatriz="{{ $prov->{'Telef Cmatriz'} ?? '' }}"
                data-direccioncuba="{{ $prov->{'Dirección Cuba'} ?? $prov->{'Direccion Cuba'} ?? '' }}"
                data-direccioncmatriz="{{ $prov->{'Dirección Cmatriz'} ?? $prov->{'Direccion Cmatriz'} ?? '' }}">
                {{ $prov->Proveedor }}
            </option>
        @endforeach
    </select>

    <div id="proveedor-details" class="mt-2 text-muted small bg-light p-2 rounded d-none"></div>
</div>

<div class="mb-3">
    <label class="form-label">Momento</label>
    <input type="datetime-local" name="Momento" class="form-control"
        value="{{ old('Momento', $item->Momento ? \Carbon\Carbon::parse($item->Momento)->format('Y-m-d\TH:i') : now()->format('Y-m-d\TH:i')) }}">
</div>

<div class="d-flex gap-2">
    <button type="submit" class="btn btn-primary">
        <i class="fas fa-save"></i> Guardar cambios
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
    const provSelect = document.getElementById('select-proveedor');
    const detallesDiv = document.getElementById('proveedor-details');

    function mostrarDetalles() {
        const selected = provSelect.options[provSelect.selectedIndex];
        if (!selected || selected.value === '') {
            detallesDiv.classList.add('d-none');
            return;
        }
        let html = '';
        if (selected.dataset?.correocuba) html += `<strong>Correo Cuba:</strong> ${selected.dataset.correocuba}<br>`;
        if (selected.dataset?.telfcuba) html += `<strong>Teléfono Cuba:</strong> ${selected.dataset.telfcuba}<br>`;
        if (selected.dataset?.correomatriz) html += `<strong>Correo Matriz:</strong> ${selected.dataset.correomatriz}<br>`;
        if (selected.dataset?.telfmatriz) html += `<strong>Teléfono Matriz:</strong> ${selected.dataset.telfmatriz}<br>`;
        if (selected.dataset?.direccioncuba) html += `<strong>Dirección Cuba:</strong> ${selected.dataset.direccioncuba}<br>`;
        if (selected.dataset?.direccioncmatriz) html += `<strong>Dirección Cmatriz:</strong> ${selected.dataset.direccioncmatriz}<br>`;
        detallesDiv.innerHTML = html || 'Sin información de contacto';
        detallesDiv.classList.remove('d-none');
    }

    if (provSelect) {
        provSelect.addEventListener('change', mostrarDetalles);
        mostrarDetalles(); // inicial
    }

    // Autocompletado tipo producto (igual que en create)
    const searchInput = document.getElementById('tipo-producto-search');
    const hiddenId = document.getElementById('tipo-producto-id');
    const suggestionsDiv = document.getElementById('tipo-producto-suggestions');
    let timeout;

    if (searchInput) {
        searchInput.addEventListener('input', function() {
            let query = this.value.trim();
            clearTimeout(timeout);
            if (query.length < 1) { suggestionsDiv.style.display = 'none'; return; }
            timeout = setTimeout(() => {
                fetch(`{{ route("api.tipos-producto.search") }}?q=${encodeURIComponent(query)}`)
                .then(res => res.json())
                .then(data => {
                    suggestionsDiv.innerHTML = '';
                    if (data.length === 0) {
                        suggestionsDiv.style.display = 'none';
                        return;
                    }
                    suggestionsDiv.style.display = 'block';
                    data.forEach(item => {
                        const a = document.createElement('a');
                        a.href = '#';
                        a.className = 'list-group-item list-group-item-action';
                        a.dataset.id = item['Id Tipo Producto'];
                        a.textContent = item['Tipo Producto'] + (item.Siglas ? ` (${item.Siglas})` : '');
                        a.addEventListener('click', function(e) {
                            e.preventDefault();
                            hiddenId.value = this.dataset.id;
                            searchInput.value = this.textContent;
                            suggestionsDiv.style.display = 'none';
                            cargarProveedores(this.dataset.id);
                        });
                        suggestionsDiv.appendChild(a);
                    });
                });
            }, 300);
        });

        document.addEventListener('click', function(e) {
            if (!searchInput.contains(e.target) && !suggestionsDiv.contains(e.target)) {
                suggestionsDiv.style.display = 'none';
            }
        });
    }

    function cargarProveedores(idTipo) {
        const select = document.getElementById('select-proveedor');
        select.innerHTML = '<option value="">Cargando...</option>';
        fetch(`{{ route("api.proveedores.by-tipo") }}?id_tipo=${idTipo}`)
        .then(res => res.json())
        .then(data => {
            select.innerHTML = '<option value="">Seleccione un proveedor</option>';
            detallesDiv.classList.add('d-none');
            detallesDiv.innerHTML = '';
            data.forEach(prov => {
                const option = document.createElement('option');
                option.value = prov['Id Proveedor'];
                option.textContent = prov['Proveedor'];
                option.dataset.correocuba = prov['Correo Cuba'] || '';
                option.dataset.telfcuba = prov['Telef Cuba'] || '';
                option.dataset.correomatriz = prov['Correo Cmatriz'] || '';
                option.dataset.telfmatriz = prov['Telef Cmatriz'] || '';
                option.dataset.direccioncuba = prov['Dirección Cuba'] || prov['Direccion Cuba'] || '';
                option.dataset.direccioncmatriz = prov['Dirección Cmatriz'] || prov['Direccion Cmatriz'] || '';
                select.appendChild(option);
            });
            if (data.length === 1) {
                select.value = data[0]['Id Proveedor'];
                mostrarDetalles();
            }
        });
    }

});
</script>
@endpush

@endsection
