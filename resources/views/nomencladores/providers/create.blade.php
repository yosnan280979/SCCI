@extends('layouts.app')

@section('title', 'Crear Proveedor')

@section('content')
<div class="container-fluid">
@include('partials.messages')

<div class="card">
  <div class="card-header"><h3>Crear Proveedor</h3></div>
  <div class="card-body">
    @if ($errors->any())
      <div class="alert alert-danger"><strong>Por favor corrija los siguientes errores:</strong>
        <ul class="mb-0">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
      </div>
    @endif

    {{-- IMPORTANTE: novalidate desactiva la validación nativa del navegador para evitar el error "not focusable" en campos dentro de pestañas ocultas --}}
    <form action="{{ route('proveedores.store') }}" method="POST" id="providerCreateForm" novalidate>
      @csrf

      <ul class="nav nav-tabs mb-3" id="providerFormTabs" role="tablist">
        <li class="nav-item"><button class="nav-link active" data-bs-toggle="tab" data-bs-target="#basica" type="button">Información Básica</button></li>
        <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#contacto" type="button">Contacto</button></li>
        <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#legal" type="button">Legal</button></li>
        <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#comites" type="button">Comités</button></li>
        <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#adicional" type="button">Productos</button></li>
        <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#personal" type="button">Personal</button></li>
      </ul>

      <div class="tab-content">
        {{-- Básica --}}
        <div class="tab-pane fade show active" id="basica">
          <div class="row mb-3">
            <div class="col-md-4"><label for="no_exp" class="form-label">No. Exp *</label><input type="text" id="no_exp" name="no_exp" class="form-control" value="{{ old('no_exp') }}" required></div>
            <div class="col-md-8"><label for="proveedor" class="form-label">Proveedor *</label><input type="text" id="proveedor" name="proveedor" class="form-control" value="{{ old('proveedor') }}" required></div>
          </div>

          <div class="row mb-3">
            <div class="col-md-4">
              <label for="pais" class="form-label">País</label>
              <select id="pais" name="pais" class="form-select">
                <option value="">Seleccionar País</option>
                @foreach($paises as $pais)
                  <option value="{{ $pais->{'Id País'} }}" {{ old('pais') == $pais->{'Id País'} ? 'selected' : '' }}>{{ $pais->{'País'} }}</option>
                @endforeach
              </select>
            </div>

            <div class="col-md-4">
              <label for="activo" class="form-label">Estado</label>
              <select id="activo" name="activo" class="form-select"><option value="1" {{ old('activo') == '1' ? 'selected' : '' }}>Activo</option><option value="0" {{ old('activo') == '0' ? 'selected' : '' }}>Inactivo</option></select>
            </div>

            <div class="col-md-4">
              <label for="id_tipo_prov" class="form-label">Tipo Proveedor</label>
              <select id="id_tipo_prov" name="id_tipo_prov" class="form-select">
                <option value="">Seleccionar Tipo</option>
                @foreach($tiposProveedor as $tipo)
                  <option value="{{ $tipo->{'Id Tipo Prov'} }}" {{ old('id_tipo_prov') == $tipo->{'Id Tipo Prov'} ? 'selected' : '' }}>{{ $tipo->{'Tipo Proveedor'} }}</option>
                @endforeach
              </select>
            </div>
          </div>

          <div class="row mb-3">
            <div class="col-md-6">
              <label for="siglas" class="form-label">Siglas</label>
              <input type="text" class="form-control" id="siglas" name="siglas" value="{{ old('siglas') }}" maxlength="10">
            </div>
            <div class="col-md-6">
              <label for="oficina_cuba" class="form-label">Oficina Cuba *</label>
              <select class="form-select" id="oficina_cuba" name="oficina_cuba" required>
                <option value="1" {{ old('oficina_cuba') == '1' ? 'selected' : '' }}>Sí</option>
                <option value="0" {{ old('oficina_cuba') == '0' ? 'selected' : '' }}>No</option>
              </select>
            </div>
          </div>

          <div class="row mb-3">
            <div class="col-md-6">
              <label for="codigo_mincex" class="form-label">Código MINCEX</label>
              <input type="text" class="form-control" id="codigo_mincex" name="codigo_mincex" value="{{ old('codigo_mincex') }}" maxlength="255">
            </div>
            <div class="col-md-6">
              <label for="id_moneda" class="form-label">Moneda</label>
              <select class="form-select" id="id_moneda" name="id_moneda">
                <option value="">Seleccionar Moneda</option>
                @foreach($monedas as $moneda)
                  <option value="{{ $moneda->{'Id Moneda'} }}" {{ old('id_moneda') == $moneda->{'Id Moneda'} ? 'selected' : '' }}>{{ $moneda->{'Moneda'} }}</option>
                @endforeach
              </select>
            </div>
          </div>

          <div class="row mb-3">
            <div class="col-md-6">
              <label for="logo" class="form-label">¿Tiene Logo?</label>
              <select class="form-select" id="logo" name="logo">
                <option value="0" {{ old('logo') == '0' ? 'selected' : '' }}>No</option>
                <option value="1" {{ old('logo') == '1' ? 'selected' : '' }}>Sí</option>
              </select>
            </div>
            <div class="col-md-6">
              <label for="sitio_web" class="form-label">Sitio Web</label>
              <input type="url" class="form-control" id="sitio_web" name="sitio_web" value="{{ old('sitio_web') }}" maxlength="255">
            </div>
          </div>
        </div>

        {{-- Contacto --}}
        <div class="tab-pane fade" id="contacto">
          <div class="row mb-3">
            <div class="col-md-6">
              <label for="correo" class="form-label">Correo Electrónico</label>
              <input type="text" class="form-control" id="correo" name="correo" value="{{ old('correo') }}" maxlength="255">
              <small class="text-muted">Puede ingresar varios correos separados por coma (,).</small>
            </div>
            <div class="col-md-6">
              <label for="correo_cuba" class="form-label">Correo Cuba</label>
              <input type="text" class="form-control" id="correo_cuba" name="correo_cuba" value="{{ old('correo_cuba') }}" maxlength="255">
              <small class="text-muted">Puede ingresar varios correos separados por coma (,).</small>
            </div>
          </div>
          <div class="row mb-3">
            <div class="col-md-6"><label for="telef_cuba" class="form-label">Teléfono Cuba</label><input type="text" class="form-control" id="telef_cuba" name="telef_cuba" value="{{ old('telef_cuba') }}" maxlength="50"></div>
            <div class="col-md-6"><label for="fax_cuba" class="form-label">Fax Cuba</label><input type="text" class="form-control" id="fax_cuba" name="fax_cuba" value="{{ old('fax_cuba') }}" maxlength="50"></div>
          </div>
          <div class="row mb-3">
            <div class="col-md-12"><label for="direccion_cuba" class="form-label">Dirección Cuba</label><input type="text" class="form-control" id="direccion_cuba" name="direccion_cuba" value="{{ old('direccion_cuba') }}" maxlength="500"></div>
          </div>
          <div class="row mb-3">
            <div class="col-md-6">
              <label for="correo_cmatriz" class="form-label">Correo Matriz</label>
              <input type="text" class="form-control" id="correo_cmatriz" name="correo_cmatriz" value="{{ old('correo_cmatriz') }}" maxlength="255">
              <small class="text-muted">Puede ingresar varios correos separados por coma (,).</small>
            </div>
            <div class="col-md-6"><label for="telef_cmatriz" class="form-label">Teléfono Matriz</label><input type="text" class="form-control" id="telef_cmatriz" name="telef_cmatriz" value="{{ old('telef_cmatriz') }}" maxlength="50"></div>
          </div>
          <div class="row mb-3">
            <div class="col-md-6"><label for="fax_cmatriz" class="form-label">Fax Matriz</label><input type="text" class="form-control" id="fax_cmatriz" name="fax_cmatriz" value="{{ old('fax_cmatriz') }}" maxlength="50"></div>
            <div class="col-md-6"><label for="direccion_cmatriz" class="form-label">Dirección Matriz</label><input type="text" class="form-control" id="direccion_cmatriz" name="direccion_cmatriz" value="{{ old('direccion_cmatriz') }}" maxlength="500"></div>
          </div>
        </div>

        {{-- Legal --}}
        <div class="tab-pane fade" id="legal">
          <div class="row mb-3">
            <div class="col-md-6"><label for="registro_mercantil" class="form-label">Registro Mercantil</label><input type="text" class="form-control" id="registro_mercantil" name="registro_mercantil" value="{{ old('registro_mercantil') }}" maxlength="255"></div>
            <div class="col-md-6"><label for="fecha_rm" class="form-label">Fecha RM</label><input type="date" class="form-control" id="fecha_rm" name="fecha_rm" value="{{ old('fecha_rm') }}"></div>
          </div>
          <div class="row mb-3">
            <div class="col-md-6"><label for="fecha_v_rm" class="form-label">Fecha Vencimiento RM</label><input type="date" class="form-control" id="fecha_v_rm" name="fecha_v_rm" value="{{ old('fecha_v_rm') }}"></div>
            <div class="col-md-6"><label for="capital_social" class="form-label">Capital Social</label><input type="number" step="0.01" class="form-control" id="capital_social" name="capital_social" value="{{ old('capital_social') }}"></div>
          </div>
          <div class="row mb-3">
            <div class="col-md-6"><label for="fecha_fundacion" class="form-label">Fecha Fundación</label><input type="date" class="form-control" id="fecha_fundacion" name="fecha_fundacion" value="{{ old('fecha_fundacion') }}"></div>
            <div class="col-md-6"><label for="no_esc_cons" class="form-label">No. Escritura Constitución</label><input type="text" class="form-control" id="no_esc_cons" name="no_esc_cons" value="{{ old('no_esc_cons') }}" maxlength="50"></div>
          </div>
          <div class="row mb-3">
            <div class="col-md-6"><label for="fecha_esc_cons" class="form-label">Fecha Escritura</label><input type="date" class="form-control" id="fecha_esc_cons" name="fecha_esc_cons" value="{{ old('fecha_esc_cons') }}"></div>
            <div class="col-md-6"><label for="notario" class="form-label">Notario</label><input type="text" class="form-control" id="notario" name="notario" value="{{ old('notario') }}" maxlength="50"></div>
          </div>
        </div>

        {{-- Comités --}}
        <div class="tab-pane fade" id="comites">
          <div class="row mb-3">
            <div class="col-md-4"><label for="fecha_alta_comite" class="form-label">Fecha alta comité</label><input type="date" id="fecha_alta_comite" name="fecha_alta_comite" class="form-control" value="{{ old('fecha_alta_comite') }}"></div>
            <div class="col-md-4"><label for="acta_alta_comite" class="form-label">Acta alta comité</label><input type="text" id="acta_alta_comite" name="acta_alta_comite" class="form-control" value="{{ old('acta_alta_comite') }}" maxlength="255"></div>
            <div class="col-md-4"><label for="acuerdo_alta_comite" class="form-label">Acuerdo alta comité</label><input type="text" id="acuerdo_alta_comite" name="acuerdo_alta_comite" class="form-control" value="{{ old('acuerdo_alta_comite') }}" maxlength="255"></div>
          </div>
          <div class="row mb-3">
            <div class="col-md-4"><label for="fecha_alta_consejo" class="form-label">Fecha alta consejo</label><input type="date" id="fecha_alta_consejo" name="fecha_alta_consejo" class="form-control" value="{{ old('fecha_alta_consejo') }}"></div>
            <div class="col-md-4"><label for="acta_alta_consejo" class="form-label">Acta alta consejo</label><input type="text" id="acta_alta_consejo" name="acta_alta_consejo" class="form-control" value="{{ old('acta_alta_consejo') }}" maxlength="255"></div>
            <div class="col-md-4"><label for="acuerdo_alta_consejo" class="form-label">Acuerdo alta consejo</label><input type="text" id="acuerdo_alta_consejo" name="acuerdo_alta_consejo" class="form-control" value="{{ old('acuerdo_alta_consejo') }}" maxlength="255"></div>
          </div>
        </div>

        {{-- Adicional / Productos --}}
        <div class="tab-pane fade" id="adicional">
          <div class="row mb-3">
            <div class="col-md-12">
              <label for="id_tipo_producto" class="form-label">Grupo de Productos (puede seleccionar varios)</label>
              <select class="form-select" id="id_tipo_producto" name="id_tipo_producto[]" multiple size="5">
                @foreach($tiposProducto as $tipo)
                  <option value="{{ $tipo->{'Id Tipo Producto'} }}" {{ in_array($tipo->{'Id Tipo Producto'}, old('id_tipo_producto', [])) ? 'selected' : '' }}>
                    {{ $tipo->{'Tipo Producto'} }} ({{ $tipo->Siglas }})
                  </option>
                @endforeach
              </select>
              <small class="text-muted">Mantenga presionada la tecla Ctrl (Windows) o Cmd (Mac) para seleccionar varios.</small>
            </div>
          </div>
          <div class="row mb-3">
            <div class="col-md-12"><label for="productos" class="form-label">Productos (descripción libre)</label><textarea id="productos" name="productos" class="form-control" rows="3">{{ old('productos') }}</textarea></div>
          </div>
          <div class="row mb-3">
            <div class="col-md-12"><label for="temp_observ" class="form-label">Observaciones</label><textarea id="temp_observ" name="temp_observ" class="form-control" rows="3">{{ old('temp_observ') }}</textarea></div>
          </div>
          <div class="row mb-3">
            <div class="col-md-6"><label for="fecha_cc" class="form-label">Fecha CC</label><input type="date" class="form-control" id="fecha_cc" name="fecha_cc" value="{{ old('fecha_cc') }}"></div>
            <div class="col-md-6"><label for="vigencia_cc" class="form-label">Vigencia CC</label><input type="date" class="form-control" id="vigencia_cc" name="vigencia_cc" value="{{ old('vigencia_cc') }}"></div>
          </div>
          <div class="row mb-3">
            <div class="col-md-6"><label for="no_registro_cc" class="form-label">No. registro CC</label><input type="text" class="form-control" id="no_registro_cc" name="no_registro_cc" value="{{ old('no_registro_cc') }}" maxlength="255"></div>
            <div class="col-md-6"><label for="codigo_postal_cuba" class="form-label">Código Postal Cuba</label><input type="text" class="form-control" id="codigo_postal_cuba" name="codigo_postal_cuba" value="{{ old('codigo_postal_cuba') }}" maxlength="20"></div>
          </div>
        </div>

        {{-- NUEVA PESTAÑA: Personal --}}
        <div class="tab-pane fade" id="personal">
          <div class="row mb-3">
            <div class="col-md-12">
              <h5>Personal Cubano</h5>
              <div id="cubano-wrapper">
                @if(old('personal_cubano'))
                  @foreach(old('personal_cubano') as $index => $item)
                    <div class="row g-2 mb-2">
                      <div class="col-md-5">
                        <input type="text" name="personal_cubano[{{ $index }}][funcionario]" class="form-control" value="{{ $item['funcionario'] ?? '' }}" placeholder="Funcionario cubano">
                      </div>
                      <div class="col-md-5">
                        <input type="text" name="personal_cubano[{{ $index }}][carnet]" class="form-control" value="{{ $item['carnet'] ?? '' }}" placeholder="Carnet Acorec (opcional)">
                      </div>
                      <div class="col-md-2">
                        <button type="button" class="btn btn-danger btn-sm remove-row">Eliminar</button>
                      </div>
                    </div>
                  @endforeach
                @endif
              </div>
              <button type="button" class="btn btn-sm btn-secondary mt-2" id="add-cubano">+ Agregar Cubano</button>
            </div>
          </div>
          
          <hr class="my-4">

          <div class="row mb-3">
            <div class="col-md-12">
              <h5>Personal Extranjero</h5>
              <div id="extranjero-wrapper">
                @if(old('personal_extranjero'))
                  @foreach(old('personal_extranjero') as $index => $item)
                    <div class="row g-2 mb-2">
                      <div class="col-md-5">
                        <input type="text" name="personal_extranjero[{{ $index }}][funcionario]" class="form-control" value="{{ $item['funcionario'] ?? '' }}" placeholder="Funcionario extranjero">
                      </div>
                      <div class="col-md-5">
                        <input type="text" name="personal_extranjero[{{ $index }}][cargo]" class="form-control" value="{{ $item['cargo'] ?? '' }}" placeholder="Cargo (opcional)">
                      </div>
                      <div class="col-md-2">
                        <button type="button" class="btn btn-danger btn-sm remove-row">Eliminar</button>
                      </div>
                    </div>
                  @endforeach
                @endif
              </div>
              <button type="button" class="btn btn-sm btn-secondary mt-2" id="add-extranjero">+ Agregar Extranjero</button>
            </div>
          </div>
        </div>
      </div>

      <div class="d-flex justify-content-between mt-4">
        <a href="{{ route('proveedores.index') }}" class="btn btn-secondary">Cancelar</a>
        <button type="submit" class="btn btn-success">Crear Proveedor</button>
      </div>
    </form>
  </div>
</div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('providerCreateForm');
    
    // --- Gestión dinámica de personal ---
    let cubanoIndex = document.querySelectorAll('#cubano-wrapper .row').length;
    let extranjeroIndex = document.querySelectorAll('#extranjero-wrapper .row').length;

    document.getElementById('add-cubano').addEventListener('click', function() {
        const wrapper = document.getElementById('cubano-wrapper');
        const row = document.createElement('div');
        row.className = 'row g-2 mb-2';
        row.innerHTML = `
            <div class="col-md-5">
                <input type="text" name="personal_cubano[${cubanoIndex}][funcionario]" class="form-control" placeholder="Funcionario cubano">
            </div>
            <div class="col-md-5">
                <input type="text" name="personal_cubano[${cubanoIndex}][carnet]" class="form-control" placeholder="Carnet Acorec (opcional)">
            </div>
            <div class="col-md-2">
                <button type="button" class="btn btn-danger btn-sm remove-row">Eliminar</button>
            </div>
        `;
        wrapper.appendChild(row);
        cubanoIndex++;
    });

    document.getElementById('add-extranjero').addEventListener('click', function() {
        const wrapper = document.getElementById('extranjero-wrapper');
        const row = document.createElement('div');
        row.className = 'row g-2 mb-2';
        row.innerHTML = `
            <div class="col-md-5">
                <input type="text" name="personal_extranjero[${extranjeroIndex}][funcionario]" class="form-control" placeholder="Funcionario extranjero">
            </div>
            <div class="col-md-5">
                <input type="text" name="personal_extranjero[${extranjeroIndex}][cargo]" class="form-control" placeholder="Cargo (opcional)">
            </div>
            <div class="col-md-2">
                <button type="button" class="btn btn-danger btn-sm remove-row">Eliminar</button>
            </div>
        `;
        wrapper.appendChild(row);
        extranjeroIndex++;
    });

    document.addEventListener('click', function(e) {
        if (e.target.classList.contains('remove-row')) {
            e.target.closest('.row').remove();
        }
    });

    // Validación manual: como el form tiene novalidate, validamos por JS
    // para poder cambiar de pestaña y enfocar el campo inválido correctamente.
    form.addEventListener('submit', function(e) {
        // Forzar validación de campos HTML5
        const invalidFields = form.querySelectorAll(':invalid');
        if (invalidFields.length > 0) {
            e.preventDefault();
            e.stopPropagation();

            const invalidElement = invalidFields[0];
            const tabPane = invalidElement.closest('.tab-pane');
            if (tabPane) {
                const tabId = tabPane.id;
                const tabButton = document.querySelector(`[data-bs-target="#${tabId}"]`);
                if (tabButton) {
                    tabButton.click();
                    // Esperar a que la pestaña se muestre antes de enfocar
                    setTimeout(() => {
                        invalidElement.focus();
                        invalidElement.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    }, 200);
                } else {
                    invalidElement.focus();
                }
            } else {
                invalidElement.focus();
            }
            form.classList.add('was-validated');
        }
    });
});
</script>
@endpush