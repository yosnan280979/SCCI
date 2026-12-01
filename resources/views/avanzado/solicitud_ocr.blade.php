@extends('layouts.app')
@section('title', 'Importar solicitud con OCR')
@section('page_title', 'Importar solicitud con OCR')

@section('content')
<div class="container-fluid px-0">
    <div class="card" style="max-width:640px">
        <div class="card-header bg-transparent fw-700"><i class="fas fa-scan me-2"></i>OCR local para solicitudes</div>
        <div class="card-body">
            @if(!$disponible)<div class="alert alert-warning">Tesseract no está disponible en el servidor.</div>@endif
            <form method="POST" action="{{ route('avanzado.solicitud.ocr.process') }}" enctype="multipart/form-data">
                @csrf
                <label class="form-label small">Imagen o PDF de la solicitud</label>
                @include('partials.file_input', ['name' => 'archivo', 'accept' => '.jpg,.jpeg,.png,.pdf', 'required' => true])
                <button class="btn btn-primary mt-3"><i class="fas fa-magic me-1"></i> Extraer datos</button>
                <a href="{{ route('solicitudes.create') }}" class="btn btn-outline-secondary mt-3">Ir al formulario manual</a>
            </form>
        </div>
    </div>
</div>
@endsection
