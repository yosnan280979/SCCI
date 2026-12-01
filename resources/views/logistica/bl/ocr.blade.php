@extends('layouts.app')
@section('title', 'Importar B/L con OCR')
@section('page_title', 'Importar B/L con OCR')

@section('content')
<div class="container-fluid px-0">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-800 mb-1"><i class="fas fa-scan text-cyan me-2"></i>Importar B/L o factura</h2>
            <p class="text-muted mb-0">El sistema lee el archivo con OCR local y rellena el formulario para tu revisión.</p>
        </div>
        <a href="{{ route('logistica.bl.index') }}" class="btn btn-outline-secondary"><i class="fas fa-arrow-left me-1"></i> Volver</a>
    </div>

    @if(!$disponible)
        <div class="alert alert-warning">Tesseract OCR no está disponible en este servidor.</div>
    @endif

    <div class="card" style="max-width:760px">
        <div class="card-header"><h5 class="mb-0">Seleccionar archivo</h5></div>
        <div class="card-body">
            <form method="POST" action="{{ route('logistica.bl.ocr.process') }}" enctype="multipart/form-data">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Imagen o PDF (máx. 10 MB)</label>
                    @include('partials.file_input', ['name' => 'archivo', 'accept' => 'image/jpeg,image/png,application/pdf', 'required' => true])
                </div>
                <button class="btn btn-primary" type="submit"><i class="fas fa-magic me-1"></i> Extraer datos</button>
            </form>
        </div>
    </div>
</div>
@endsection
