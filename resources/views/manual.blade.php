@extends('layouts.app')
@php $en = session('scci_locale') === 'en'; @endphp
@section('title', $en ? 'Manual' : 'Manual del sistema')
@section('content')
<div class="d-flex flex-wrap gap-2 mb-3">
    <a href="{{ route('manual.pdf') }}" class="btn btn-primary btn-sm"><i class="fas fa-file-pdf me-1"></i>{{ $en ? 'Manual PDF · Spanish' : 'Manual PDF · Español' }}</a>
    <a href="{{ url('/manual/pdf?lang=en') }}" class="btn btn-outline-primary btn-sm"><i class="fas fa-file-pdf me-1"></i>{{ $en ? 'Manual PDF · English' : 'Manual PDF · Inglés' }}</a>
</div>

<div class="card mb-4">
    <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
        <h5 class="mb-0 d-flex align-items-center gap-2">
            <img src="{{ asset('images/logo.png') }}" alt="{{ $en ? 'SCCI logo' : 'Logo de SCCI' }}" style="height:38px;width:auto;border-radius:6px;">
            <i class="fas fa-film text-cyan"></i>{{ $en ? 'Promotional video' : 'Video promocional' }}
        </h5>
        <div class="btn-group btn-group-sm" role="group" aria-label="{{ $en ? 'Video language' : 'Idioma del video' }}">
            <button type="button" class="btn btn-outline-primary video-lang @if(!$en) active @endif" data-target="video-es">Español</button>
            <button type="button" class="btn btn-outline-primary video-lang @if($en) active @endif" data-target="video-en">English</button>
        </div>
    </div>
    <div class="card-body">
        <p class="text-muted small mb-3">
            @if($en)
                Two complete promotional videos (one per language): professional narration, SCCI colors and logo, real screenshots, and creator credit.
            @else
                Dos videos promocionales completos (uno por idioma): narración profesional, colores y logo de SCCI, capturas reales y crédito del creador.
            @endif
        </p>

        <div class="mb-4">
            <h6 class="mb-2">{{ $en ? 'Spanish (Latin America)' : 'Español (Latinoamérica)' }}</h6>
            <video class="w-100" controls playsinline preload="metadata" poster="{{ asset('images/manual/all/dashboard_dark.jpg') }}" style="max-height:480px;background:#060913;">
                <source src="{{ asset('videos/SCCI_Promocional_ES.mp4') }}" type="video/mp4">
            </video>
            <div class="mt-2 d-flex flex-wrap align-items-center gap-2">
                <a href="{{ asset('videos/SCCI_Promocional_ES.mp4') }}" class="btn btn-primary btn-sm" download><i class="fas fa-download me-1"></i>{{ $en ? 'Download ES video' : 'Descargar video ES' }}</a>
                <span class="text-muted small">Narración: es-MX-JorgeNeural · <strong>Yosnan Freyre González</strong></span>
            </div>
        </div>
        <div>
            <h6 class="mb-2">{{ $en ? 'English' : 'Inglés' }}</h6>
            <video class="w-100" controls playsinline preload="metadata" poster="{{ asset('images/manual/all/dashboard_dark.jpg') }}" style="max-height:480px;background:#060913;">
                <source src="{{ asset('videos/SCCI_Promocional_EN.mp4') }}" type="video/mp4">
            </video>
            <div class="mt-2 d-flex flex-wrap align-items-center gap-2">
                <a href="{{ asset('videos/SCCI_Promocional_EN.mp4') }}" class="btn btn-primary btn-sm" download><i class="fas fa-download me-1"></i>{{ $en ? 'Download EN video' : 'Descargar video EN' }}</a>
                <span class="text-muted small">Narration: en-US-GuyNeural · <strong>Yosnan Freyre González</strong></span>
            </div>
        </div>
    </div>
</div>

@if($en)
    @php $archivo = storage_path('app/ai/manual_en.txt'); @endphp
    <div class="card"><div class="card-body">
        @if(is_file($archivo))
            <div style="white-space:pre-wrap;line-height:1.7;font-size:.92rem">{{ file_get_contents($archivo) }}</div>
        @else
            <div class="alert alert-warning">English manual not available. Use the PDF link above.</div>
        @endif
    </div></div>
@else
    @include('partials.manual_content')
@endif
@endsection

@push('scripts')
<script>
document.querySelectorAll('.video-lang').forEach(function (btn) {
    btn.addEventListener('click', function () {
        document.querySelectorAll('.video-lang').forEach(function (b) { b.classList.remove('active'); });
        btn.classList.add('active');
        ['video-es', 'video-en'].forEach(function (id) {
            var panel = document.getElementById(id);
            var video = panel ? panel.querySelector('video') : null;
            if (video) { video.pause(); }
            if (panel) panel.classList.toggle('d-none', id !== btn.dataset.target);
        });
    });
});
</script>
@endpush
