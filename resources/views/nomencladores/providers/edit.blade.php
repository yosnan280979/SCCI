@extends('layouts.app')

@section('title', 'Editar Proveedor')

@section('content')
<div class="container-fluid">
@include('partials.messages')
<div class="card">
<div class="card-header">
<h3>Editar Proveedor: {{ $provider->{'Proveedor'} }}</h3>
</div>
<div class="card-body">
@if ($errors->any())
 <div class="alert alert-danger">
 <strong>Por favor corrija los siguientes errores:</strong>
 <ul class="mb-0">
@foreach ($errors->all() as $error)
 <li>{{ $error }}</li>
@endforeach
 </ul>
 </div>
@endif
{{--
  IMPORTANTE: el atributo novalidate desactiva la validación nativa del navegador.
  Esto resuelve el error: "An invalid form control with name='correo_cmatriz' is not focusable."
  que ocurría porque el navegador intentaba enfocar un campo email inválido que estaba
  dentro de una pestaña oculta (display:none). Ahora la validación se hace manualmente en JS.
--}}
<form action="{{ route('proveedores.update', $provider->{'Id Proveedor'}) }}" method="POST" id="providerForm" novalidate>
  @csrf
  @method('PUT')

   <ul class="nav nav-tabs mb-3" id="providerFormTabs" role="tablist">
     <li class="nav-item" role="presentation">
       <button class="nav-link active" id="basica-tab" data-bs-toggle="tab" data-bs-target="#basica" type="button" role="tab">Información Básica</button>
     </li>
     <li class="nav-item" role="presentation">
       <button class="nav-link" id="contacto-tab" data-bs-toggle="tab" data-bs-target="#contacto" type="button" role="tab">Información de Contacto</button>
     </li>
     <li class="nav-item" role="presentation">
       <button class="nav-link" id="legal-tab" data-bs-toggle="tab" data-bs-target="#legal" type="button" role="tab">Información Legal</button>
     </li>
     <li class="nav-item" role="presentation">
       <button class="nav-link" id="comites-tab" data-bs-toggle="tab" data-bs-target="#comites" type="button" role="tab">Comités y Consejos</button>
     </li>
     <li class="nav-item" role="presentation">
       <button class="nav-link" id="adicional-tab" data-bs-toggle="tab" data-bs-target="#adicional" type="button" role="tab">Productos y Observaciones</button>
     </li>
     <li class="nav-item" role="presentation">
       <button class="nav-link" id="personal-tab" data-bs-toggle="tab" data-bs-target="#personal" type="button" role="tab">Personal</button>
     </li>
   </ul>

   <div class="tab-content" id="providerFormTabsContent">
     <div class="tab-pane fade show active" id="basica" role="tabpanel">
       <div class="row mb-3">
         <div class="col-md-4">
           <label for="no_exp" class="form-label">No. Exp *</label>
           <input type="text" class="form-control" id="no_exp" name="no_exp" value="{{ old('no_exp', $provider->{'No Exp'}) }}" required maxlength="255">
         </div>
         <div class="col-md-8">
           <label for="proveedor" class="form-label">Proveedor *</label>
           <input type="text" class="form-control" id="proveedor" name="proveedor" value="{{ old('proveedor', $provider->{'Proveedor'}) }}" required maxlength="255">
         </div>
       </div>
       <div class="row mb-3">
         <div class="col-md-4">
           <label for="pais" class="form-label">País</label>
           <select class="form-select @error('pais') is-invalid @enderror" id="pais" name="pais">
             <option value="">Seleccionar País</option>
            @foreach($paises as $pais)
               <option value="{{ $pais->{'Id País'} }}" {{ (string) old('pais', $provider->{'País'}) === (string) $pais->{'Id País'} ? 'selected' : '' }}>
                {{ $pais->{'País'} }}
               </option>
            @endforeach
           </select>
          @error('pais')  <div class="invalid-feedback">{{ $message }}</div> @enderror
         </div>
         <div class="col-md-4">
           <label for="activo" class="form-label">Estado *</label>
           <select class="form-select" id="activo" name="activo" required>
             <option value="1" {{ old('activo', $provider->{'Activo'}) == '1' ? 'selected' : '' }}>Activo</option>
             <option value="0" {{ old('activo', $provider->{'Activo'}) === '0' ? 'selected' : '' }}>Inactivo</option>
           </select>
         </div>
         <div class="col-md-4">
           <label for="id_tipo_prov" class="form-label">Tipo Proveedor</label>
           <select class="form-select" id="id_tipo_prov" name="id_tipo_prov">
             <option value="">Seleccionar Tipo</option>
            @foreach($tiposProveedor as $tipo)
               <option value="{{ $tipo->{'Id Tipo Prov'} }}" {{ old('id_tipo_prov', $provider->{'Id Tipo Prov'}) == $tipo->{'Id Tipo Prov'} ? 'selected' : '' }}>
                {{ $tipo->{'Tipo Proveedor'} }}
               </option>
            @endforeach
           </select>
         </div>
       </div>
       <div class="row mb-3">
         <div class="col-md-6">
           <label for="siglas" class="form-label">Siglas</label>
           <input type="text" class="form-control" id="siglas" name="siglas" value="{{ old('siglas', $provider->{'Siglas'}) }}" maxlength="50">
         </div>
         <div class="col-md-6">
           <label for="oficina_cuba" class="form-label">Oficina Cuba *</label>
           <select class="form-select" id="oficina_cuba" name="oficina_cuba" required>
             <option value="1" {{ old('oficina_cuba', $provider->{'Oficina Cuba'}) == '1' ? 'selected' : '' }}>Sí</option>
             <option value="0" {{ old('oficina_cuba', $provider->{'Oficina Cuba'}) === '0' ? 'selected' : '' }}>No</option>
           </select>
         </div>
       </div>
       <div class="row mb-3">
         <div class="col-md-6">
           <label for="codigo_mincex" class="form-label">Código MINCEX</label>
           <input type="text" class="form-control" id="codigo_mincex" name="codigo_mincex" value="{{ old('codigo_mincex', $provider->{'Codigo MINCEX'} ?? '') }}" maxlength="255">
         </div>
         <div class="col-md-6">
           <label for="id_moneda" class="form-label">Moneda</label>
           <select class="form-select" id="id_moneda" name="id_moneda">
             <option value="">Seleccionar Moneda</option>
            @foreach($monedas as $moneda)
               <option value="{{ $moneda->{'Id Moneda'} }}" {{ old('id_moneda', $provider->{'Id Moneda'}) == $moneda->{'Id Moneda'} ? 'selected' : '' }}>
                {{ $moneda->{'Moneda'} }}
               </option>
            @endforeach
           </select>
         </div>
       </div>
       <div class="row mb-3">
         <div class="col-md-6">
           <label for="logo" class="form-label">¿Tiene Logo?</label>
           <select class="form-select" id="logo" name="logo">
             <option value="0" {{ old('logo', $provider->{'Logo'}) == '0' ? 'selected' : '' }}>No</option>
             <option value="1" {{ old('logo', $provider->{'Logo'}) == '1' ? 'selected' : '' }}>Sí</option>
           </select>
         </div>
         <div class="col-md-6">
           <label for="sitio_web" class="form-label">Sitio Web</label>
           <input type="url" class="form-control" id="sitio_web" name="sitio_web" value="{{ old('sitio_web', $provider->{'Sitio Web'} ?? '') }}" maxlength="255">
         </div>
       </div>
     </div>

    {{-- Contacto --}}
     <div class="tab-pane fade" id="contacto" role="tabpanel">
       <div class="row mb-3">
         <div class="col-md-6">
           <label for="correo" class="form-label">Correo Electrónico</label>
           <input type="text" class="form-control" id="correo" name="correo" value="{{ old('correo', $provider->{'Correo'} ?? '') }}" maxlength="255">
           <small class="text-muted">Puede ingresar varios correos separados por coma (,).</small>
         </div>
         <div class="col-md-6">
           <label for="correo_cuba" class="form-label">Correo Cuba</label>
           <input type="text" class="form-control" id="correo_cuba" name="correo_cuba" value="{{ old('correo_cuba', $provider->{'Correo Cuba'} ?? '') }}" maxlength="255">
           <small class="text-muted">Puede ingresar varios correos separados por coma (,).</small>
         </div>
       </div>
       <div class="row mb-3">
         <div class="col-md-6"> <label for="telef_cuba" class="form-label">Teléfono Cuba</label> <input type="text" class="form-control" id="telef_cuba" name="telef_cuba" value="{{ old('telef_cuba', $provider->{'Telef Cuba'} ?? '') }}" maxlength="50"> </div>
         <div class="col-md-6"> <label for="fax_cuba" class="form-label">Fax Cuba</label> <input type="text" class="form-control" id="fax_cuba" name="fax_cuba" value="{{ old('fax_cuba', $provider->{'Fax Cuba'} ?? '') }}" maxlength="50"> </div>
       </div>
       <div class="row mb-3">
         <div class="col-md-12"> <label for="direccion_cuba" class="form-label">Dirección Cuba</label> <input type="text" class="form-control" id="direccion_cuba" name="direccion_cuba" value="{{ old('direccion_cuba', $provider->{'Direccion Cuba'} ?? '') }}" maxlength="500"> </div>
       </div>
       <div class="row mb-3">
         <div class="col-md-6">
           <label for="correo_cmatriz" class="form-label">Correo Matriz</label>
           <input type="text" class="form-control" id="correo_cmatriz" name="correo_cmatriz" value="{{ old('correo_cmatriz', $provider->{'Correo Cmatriz'} ?? '') }}" maxlength="255">
           <small class="text-muted">Puede ingresar varios correos separados por coma (,).</small>
         </div>
         <div class="col-md-6"> <label for="telef_cmatriz" class="form-label">Teléfono Matriz</label> <input type="text" class="form-control" id="telef_cmatriz" name="telef_cmatriz" value="{{ old('telef_cmatriz', $provider->{'Telef Cmatriz'} ?? '') }}" maxlength="50"> </div>
       </div>
       <div class="row mb-3">
         <div class="col-md-6"> <label for="fax_cmatriz" class="form-label">Fax Matriz</label> <input type="text" class="form-control" id="fax_cmatriz" name="fax_cmatriz" value="{{ old('fax_cmatriz', $provider->{'Fax Cmatriz'} ?? '') }}" maxlength="50"> </div>
         <div class="col-md-6"> <label for="direccion_cmatriz" class="form-label">Dirección Matriz</label> <input type="text" class="form-control" id="direccion_cmatriz" name="direccion_cmatriz" value="{{ old('direccion_cmatriz', $provider->{'Direccion Cmatriz'} ?? '') }}" maxlength="500"> </div>
       </div>
     </div>

    {{-- Legal --}}
     <div class="tab-pane fade" id="legal" role="tabpanel">
       <div class="row mb-3">
         <div class="col-md-6"> <label for="registro_mercantil" class="form-label">Registro Mercantil</label> <input type="text" class="form-control" id="registro_mercantil" name="registro_mercantil" value="{{ old('registro_mercantil', $provider->{'Registro Mercantil'} ?? '') }}" maxlength="255"> </div>
         <div class="col-md-6"> <label for="fecha_rm" class="form-label">Fecha RM</label> <input type="date" class="form-control" id="fecha_rm" name="fecha_rm" value="{{ old('fecha_rm', $provider->{'Fecha RM'} ? \Carbon\Carbon::parse($provider->{'Fecha RM'})->format('Y-m-d') : '') }}"> </div>
       </div>
       <div class="row mb-3">
         <div class="col-md-6"> <label for="fecha_v_rm" class="form-label">Fecha Vencimiento RM</label> <input type="date" class="form-control" id="fecha_v_rm" name="fecha_v_rm" value="{{ old('fecha_v_rm', $provider->{'Fecha V RM'} ? \Carbon\Carbon::parse($provider->{'Fecha V RM'})->format('Y-m-d') : '') }}"> </div>
         <div class="col-md-6"> <label for="capital_social" class="form-label">Capital Social</label> <input type="number" step="0.01" class="form-control" id="capital_social" name="capital_social" value="{{ old('capital_social', $provider->{'Capital Social'}) }}"> </div>
       </div>
       <div class="row mb-3">
         <div class="col-md-6"> <label for="fecha_fundacion" class="form-label">Fecha Fundación</label> <input type="date" class="form-control" id="fecha_fundacion" name="fecha_fundacion" value="{{ old('fecha_fundacion', $provider->{'Fecha Fundacion'} ? \Carbon\Carbon::parse($provider->{'Fecha Fundacion'})->format('Y-m-d') : '') }}"> </div>
         <div class="col-md-6"> <label for="no_esc_cons" class="form-label">No. Escritura Constitución</label> <input type="text" class="form-control" id="no_esc_cons" name="no_esc_cons" value="{{ old('no_esc_cons', $provider->{'No Esc Cons'} ?? '') }}" maxlength="50"> </div>
       </div>
       <div class="row mb-3">
         <div class="col-md-6"> <label for="fecha_esc_cons" class="form-label">Fecha Escritura</label> <input type="date" class="form-control" id="fecha_esc_cons" name="fecha_esc_cons" value="{{ old('fecha_esc_cons', $provider->{'Fecha Esc Cons'} ? \Carbon\Carbon::parse($provider->{'Fecha Esc Cons'})->format('Y-m-d') : '') }}"> </div>
         <div class="col-md-6"> <label for="notario" class="form-label">Notario</label> <input type="text" class="form-control" id="notario" name="notario" value="{{ old('notario', $provider->{'Notario'} ?? '') }}" maxlength="50"> </div>
       </div>
     </div>

    {{-- Comités --}}
     <div class="tab-pane fade" id="comites" role="tabpanel">
       <div class="row mb-3">
         <div class="col-md-4"> <label for="fecha_alta_comite" class="form-label">Fecha alta comité</label> <input type="date" class="form-control" id="fecha_alta_comite" name="fecha_alta_comite" value="{{ old('fecha_alta_comite', $provider->{'Fecha alta comite'} ? \Carbon\Carbon::parse($provider->{'Fecha alta comite'})->format('Y-m-d') : '') }}"> </div>
         <div class="col-md-4"> <label for="acta_alta_comite" class="form-label">Acta alta comité</label> <input type="text" class="form-control" id="acta_alta_comite" name="acta_alta_comite" value="{{ old('acta_alta_comite', $provider->{'Acta alta comite'} ?? '') }}" maxlength="255"> </div>
         <div class="col-md-4"> <label for="acuerdo_alta_comite" class="form-label">Acuerdo alta comité</label> <input type="text" class="form-control" id="acuerdo_alta_comite" name="acuerdo_alta_comite" value="{{ old('acuerdo_alta_comite', $provider->{'Acuerdo alta comite'} ?? '') }}" maxlength="255"> </div>
       </div>
       <div class="row mb-3">
         <div class="col-md-4"> <label for="fecha_alta_consejo" class="form-label">Fecha alta consejo</label> <input type="date" class="form-control" id="fecha_alta_consejo" name="fecha_alta_consejo" value="{{ old('fecha_alta_consejo', $provider->{'Fecha alta consejo'} ? \Carbon\Carbon::parse($provider->{'Fecha alta consejo'})->format('Y-m-d') : '') }}"> </div>
         <div class="col-md-4"> <label for="acta_alta_consejo" class="form-label">Acta alta consejo</label> <input type="text" class="form-control" id="acta_alta_consejo" name="acta_alta_consejo" value="{{ old('acta_alta_consejo', $provider->{'Acta alta consejo'} ?? '') }}" maxlength="255"> </div>
         <div class="col-md-4"> <label for="acuerdo_alta_consejo" class="form-label">Acuerdo alta consejo</label> <input type="text" class="form-control" id="acuerdo_alta_consejo" name="acuerdo_alta_consejo" value="{{ old('acuerdo_alta_consejo', $provider->{'Acuerdo alta consejo'} ?? '') }}" maxlength="255"> </div>
       </div>
     </div>

    {{-- Adicional / Productos --}}
     <div class="tab-pane fade" id="adicional" role="tabpanel">
       <div class="row mb-3">
         <div class="col-md-12">
           <label for="id_tipo_producto" class="form-label">Grupos de Productos <small class="text-muted">(Mantén presionado Ctrl/Cmd para seleccionar varios)</small></label>
           @php
               $oldProductos = old('id_tipo_producto');
               if ($oldProductos) {
                   $selectedProductos = is_array($oldProductos) ? $oldProductos : explode(',', $oldProductos);
               } else {
                   $dbValue = $provider->{'Id Tipo Producto'} ?? '';
                   $selectedProductos = !empty($dbValue) ? explode(',', $dbValue) : [];
               }
               $selectedProductos = array_map('trim', array_map('strval', $selectedProductos));
           @endphp
           <select class="form-select" id="id_tipo_producto" name="id_tipo_producto[]" multiple size="6">
             @foreach($tiposProducto as $tipo)
                <option value="{{ $tipo->{'Id Tipo Producto'} }}" {{ in_array((string)$tipo->{'Id Tipo Producto'}, $selectedProductos) ? 'selected' : '' }}>
                 {{ $tipo->{'Tipo Producto'} }} ({{ $tipo->Siglas }})
                </option>
             @endforeach
           </select>
         </div>
       </div>

       <div class="row mb-3">
         <div class="col-md-12"> <label for="productos" class="form-label">Productos (descripción libre)</label> <textarea class="form-control" id="productos" name="productos" rows="3">{{ old('productos', $provider->{'Productos'}) }}</textarea> </div>
       </div>

       <div class="row mb-3">
         <div class="col-md-12"> <label for="temp_observ" class="form-label">Observaciones</label> <textarea class="form-control" id="temp_observ" name="temp_observ" rows="3" maxlength="250">{{ old('temp_observ', $provider->{'temp Observ'}) }}</textarea> </div>
       </div>
     </div>

     {{-- NUEVA PESTAÑA: Personal --}}
     <div class="tab-pane fade" id="personal" role="tabpanel">
       <div class="row mb-3">
         <div class="col-md-12">
           <h5>Personal Cubano</h5>
           <div id="cubano-wrapper">
             @php 
               // Si hay error de validación, usa lo que el usuario escribió. Si no, usa la base de datos.
               $editCubanoData = old('personal_cubano', $provider->datosPersonalCubano->toArray()); 
             @endphp
             @foreach($editCubanoData as $index => $item)
               <div class="row g-2 mb-2">
                 <div class="col-md-5">
                   <input type="text" name="personal_cubano[{{ $index }}][funcionario]" class="form-control" value="{{ $item['funcionario'] ?? $item['Funcionario cubano'] ?? '' }}" placeholder="Funcionario cubano">
                 </div>
                 <div class="col-md-5">
                   <input type="text" name="personal_cubano[{{ $index }}][carnet]" class="form-control" value="{{ $item['carnet'] ?? $item['Carnet Acorec'] ?? '' }}" placeholder="Carnet Acorec (opcional)">
                 </div>
                 <div class="col-md-2">
                   <button type="button" class="btn btn-danger btn-sm remove-row">Eliminar</button>
                 </div>
               </div>
             @endforeach
           </div>
           <button type="button" class="btn btn-sm btn-secondary mt-2" id="add-cubano">+ Agregar Cubano</button>
         </div>
       </div>

       <hr class="my-4">

       <div class="row mb-3">
         <div class="col-md-12">
           <h5>Personal Extranjero</h5>
           <div id="extranjero-wrapper">
             @php 
               $editExtranjeroData = old('personal_extranjero', $provider->datosPersonalExtranjero->toArray()); 
             @endphp
             @foreach($editExtranjeroData as $index => $item)
               <div class="row g-2 mb-2">
                 <div class="col-md-5">
                   <input type="text" name="personal_extranjero[{{ $index }}][funcionario]" class="form-control" value="{{ $item['funcionario'] ?? $item['Funcionario extranjero'] ?? '' }}" placeholder="Funcionario extranjero">
                 </div>
                 <div class="col-md-5">
                   <input type="text" name="personal_extranjero[{{ $index }}][cargo]" class="form-control" value="{{ $item['cargo'] ?? $item['Cargo'] ?? '' }}" placeholder="Cargo (opcional)">
                 </div>
                 <div class="col-md-2">
                   <button type="button" class="btn btn-danger btn-sm remove-row">Eliminar</button>
                 </div>
               </div>
             @endforeach
           </div>
           <button type="button" class="btn btn-sm btn-secondary mt-2" id="add-extranjero">+ Agregar Extranjero</button>
         </div>
       </div>
     </div>
   </div>

   <div class="d-flex justify-content-between mt-4">
     <a href="{{ route('proveedores.index') }}" class="btn btn-secondary">Cancelar</a>
     <button type="submit" class="btn btn-primary">Actualizar Proveedor</button>
   </div>
 </form>
</div>
</div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('providerForm');

    // Cuenta automáticamente las filas cargadas desde la BD o del Old input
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

    // ============================================================
    // VALIDACIÓN MANUAL (porque el form tiene novalidate)
    // Esto resuelve el error:
    //   "An invalid form control with name='correo_cmatriz' is not focusable"
    // El navegador no podía enfocar campos email inválidos dentro de
    // pestañas ocultas. Ahora validamos por JS y cambiamos de pestaña
    // antes de enfocar el campo inválido.
    // ============================================================
    form.addEventListener('submit', function(e) {
        // Buscar todos los campos inválidos según las reglas HTML5
        const invalidFields = form.querySelectorAll(':invalid');

        if (invalidFields.length > 0) {
            e.preventDefault();
            e.stopPropagation();

            const invalidElement = invalidFields[0];

            // Si el campo inválido está dentro de una pestaña, activar esa pestaña
            const tabPane = invalidElement.closest('.tab-pane');
            if (tabPane) {
                const tabId = tabPane.id;
                const tabButton = document.querySelector(`[data-bs-target="#${tabId}"]`);
                if (tabButton) {
                    tabButton.click();
                    // Esperar a que Bootstrap muestre la pestaña antes de enfocar
                    setTimeout(() => {
                        invalidElement.focus();
                        invalidElement.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    }, 250);
                } else {
                    invalidElement.focus();
                }
            } else {
                invalidElement.focus();
            }

            form.classList.add('was-validated');
            return false;
        }

        // Si todo es válido, el formulario se envía normalmente
    });
});
</script>
@endpush
@endsection