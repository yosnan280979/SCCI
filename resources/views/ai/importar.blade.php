@extends('layouts.app')
@php
    $en = session('scci_locale') === 'en';
    $t = fn($es, $enTexto) => $en ? $enTexto : $es;
@endphp
@section('title','Importación guiada')
@section('page_title','Importación guiada')

@section('content')
<div class="container-fluid px-0">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <div><h2 class="fw-800 mb-1"><i class="fas fa-file-import text-cyan me-2"></i>{{ $t('Importación guiada', 'Guided import') }}</h2>
    <p class="text-muted mb-0">{{ $t('Sube un Excel/CSV, revisa el mapeo y valida antes de importar. Se omiten duplicados automáticamente.', 'Upload Excel/CSV, review mapping and validate before importing. Duplicates are skipped automatically.') }}</p></div>
    <a href="{{ route('logistica.bl.index') }}" class="btn btn-outline-secondary">{{ $t('Volver', 'Back') }}</a>
  </div>
  <div class="row g-2 mb-3">
    @foreach([['1',$t('Subir archivo','Upload file')],['2',$t('Revisar mapeo/validación','Review mapping/validation')],['3',$t('Confirmar importación','Confirm import')]] as $st)
    <div class="col-md-4"><div class="border rounded p-2 {{ (isset($filas)&&$st[0]=='2')||(!isset($filas)&&$st[0]=='1')?'bg-light border-primary':'' }}"><strong>{{ $st[0] }}.</strong> {{ $st[1] }}</div></div>
    @endforeach
  </div>
  <div class="card mb-3"><div class="card-body">
    <form method="POST" action="{{ route('ai.importar.preview') }}" enctype="multipart/form-data" class="row g-2 align-items-end">
      @csrf
      <div class="col-md-6">
        <label class="form-label">{{ $t('Archivo (xlsx, xls, csv)', 'File (xlsx, xls, csv)') }}</label>
        <div class="input-group">
          <input type="file" name="archivo" id="archivoImportar" class="form-control" style="position:absolute;opacity:0;width:1px;height:1px" required>
          <label for="archivoImportar" class="btn btn-outline-secondary mb-0">{{ $t('Examinar…', 'Choose file…') }}</label>
          <span class="form-control" id="nombreArchivo">{{ $t('Ningún archivo seleccionado', 'No file selected') }}</span>
        </div>
      </div>
      <div class="col-md-2"><button class="btn btn-primary">{{ $t('Analizar columnas', 'Parse columns') }}</button></div>
    </form>
  </div></div>
  @if(isset($filas))
  <div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
      <h5 class="mb-0">{{ $t('Vista previa', 'Preview') }} ({{ count($filas) }} {{ $t('filas', 'rows') }})</h5>
      <form method="POST" action="{{ route('ai.importar.confirmar') }}">@csrf<button class="btn btn-success">{{ $t('Importar todo', 'Import all') }}</button></form>
    </div>
    <div class="card-body">
      @if(isset($stats))
      <div class="row g-2 mb-3">
        <div class="col-md-3"><div class="border rounded p-2 text-center"><div class="small text-muted">{{ $t('Importables','Importable') }}</div><div class="h5 mb-0 text-success">{{ $stats['importables'] }}</div></div></div>
        <div class="col-md-3"><div class="border rounded p-2 text-center"><div class="small text-muted">{{ $t('Duplicados','Duplicates') }}</div><div class="h5 mb-0 text-warning">{{ $stats['duplicados'] }}</div></div></div>
        <div class="col-md-3"><div class="border rounded p-2 text-center"><div class="small text-muted">{{ $t('Sin número','Missing number') }}</div><div class="h5 mb-0 text-danger">{{ $stats['sin_numero'] }}</div></div></div>
        <div class="col-md-3"><div class="border rounded p-2 text-center"><div class="small text-muted">{{ $t('Columnas mapeadas','Mapped columns') }}</div><div class="h5 mb-0">{{ $stats['columnas_mapeadas'] }}/{{ $stats['columnas_archivo'] }}</div></div></div>
      </div>
      @endif
      @if($map)<div class="alert alert-info small mb-2">{{ $t('Columnas reconocidas', 'Recognized columns') }}: {{ implode(', ', array_keys($map)) }}</div>@endif
      <div class="alert alert-warning small">{{ $t('Revisa la vista previa. Los duplicados y filas sin número se omitirán y se reportarán.', 'Review the preview. Duplicates and rows without number will be skipped and reported.') }}</div>
      <div class="table-responsive"><table class="table table-sm table-striped">
        <thead><tr>@foreach(array_keys($map) as $c)<th>{{ $c }}</th>@endforeach</tr></thead>
        <tbody>@foreach($filas as $f)<tr>@foreach($map as $c=>$i)<td class="small">{{ $f[$c] ?? '' }}</td>@endforeach</tr>@endforeach</tbody>
      </table></div>
    </div>
  </div>
  @endif
</div>
@endsection

@push('scripts')
<script>
document.getElementById('archivoImportar').addEventListener('change', function(){
  document.getElementById('nombreArchivo').textContent = this.files.length ? this.files[0].name : '{{ $t('Ningún archivo seleccionado', 'No file selected') }}';
});
</script>
@endpush
