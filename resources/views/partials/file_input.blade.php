@php
    $en = session('scci_locale') === 'en';
    $name = $name ?? 'archivo';
    $accept = $accept ?? '';
    $multiple = !empty($multiple);
    $required = !empty($required);
    $id = 'file_' . preg_replace('/[^A-Za-z0-9]/', '', $name);
    $sinArchivo = $multiple
        ? ($en ? 'No files selected' : 'No se han seleccionado archivos.')
        : ($en ? 'No file selected' : 'No se ha seleccionado ningún archivo.');
@endphp
<div class="input-group">
    <input type="file" id="{{ $id }}" name="{{ $name }}" class="form-control" style="position:absolute;opacity:0;width:1px;height:1px" @if($accept) accept="{{ $accept }}" @endif @if($multiple) multiple @endif @if($required) required @endif>
    <label for="{{ $id }}" class="btn btn-outline-secondary mb-0">{{ $en ? 'Choose file…' : 'Examinar…' }}</label>
    <span class="form-control" id="{{ $id }}_name">{{ $sinArchivo }}</span>
</div>
@push('scripts')
<script>
document.getElementById('{{ $id }}').addEventListener('change', function () {
    var el = document.getElementById('{{ $id }}_name');
    el.textContent = this.files.length > 1
        ? this.files.length + ' {{ $en ? 'files' : 'archivos' }}'
        : (this.files.length ? this.files[0].name : @json($sinArchivo));
});
</script>
@endpush
