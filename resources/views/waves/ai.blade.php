@extends('layouts.app')
@php $en = session('scci_locale') === 'en'; $t = fn($es, $enTxt) => $en ? $enTxt : $es; @endphp
@section('title', 'IA · Tres Olas')
@section('page_title', 'IA · Tres Olas')
@section('content')
<div class="container-fluid px-0">
    <h2 class="fw-800 mb-1"><i class="fas fa-robot text-cyan me-2"></i>{{ $t('Agentes IA de las tres olas', 'AI agents for the three waves') }}</h2>
    <p class="text-muted mb-4">{{ $t('Clasificación aduanera, obligaciones, excepciones, adjudicación, riesgo y gasto, con modelo local y respaldo determinista.', 'Customs classification, obligations, exceptions, award, risk and spend, using the local model with deterministic fallback.') }}</p>

    <div class="row g-3 mb-4">
        <div class="col-md-4"><div class="scci-kpi"><div class="scci-kpi__label">{{ $t('Evaluaciones sin explicación', 'Assessments without explanation') }}</div><div class="scci-kpi__value text-warning">{{ $pendientes['evaluaciones'] }}</div></div></div>
        <div class="col-md-4"><div class="scci-kpi"><div class="scci-kpi__label">{{ $t('Excepciones sin diagnóstico', 'Exceptions without diagnosis') }}</div><div class="scci-kpi__value text-danger">{{ $pendientes['excepciones'] }}</div></div></div>
        <div class="col-md-4"><div class="scci-kpi"><div class="scci-kpi__label">{{ $t('Hallazgos sin evaluar', 'Findings not reviewed') }}</div><div class="scci-kpi__value text-info">{{ $pendientes['hallazgos'] }}</div></div></div>
    </div>

    <div class="row g-4">
        <div class="col-lg-6">
            <div class="card mb-3"><div class="card-header fw-700">{{ $t('Clasificar producto con IA', 'Classify product with AI') }}</div><div class="card-body">
                <form method="POST" action="{{ route('waves.ai.clasificar') }}">@csrf
                    <input name="descripcion" class="form-control mb-2" placeholder="{{ $t('Producto o descripción', 'Product or description') }}" required>
                    <div class="row g-2">
                        <div class="col-6"><input name="pais_origen" class="form-control" placeholder="{{ $t('País de origen', 'Country of origin') }}"></div>
                        <div class="col-6"><input name="valor_cuc" type="number" step="0.01" class="form-control" placeholder="Valor CUC"></div>
                    </div>
                    <button class="btn btn-primary btn-sm mt-3">{{ $t('Clasificar y evaluar', 'Classify and assess') }}</button>
                </form>
            </div></div>

            <div class="card mb-3"><div class="card-header fw-700">{{ $t('Extraer obligaciones de contrato', 'Extract contract obligations') }}</div><div class="card-body">
                <form method="POST" action="{{ route('waves.ai.obligaciones') }}">@csrf
                    <input name="contrato_id" type="number" class="form-control" placeholder="ID {{ $t('contrato', 'contract') }}" required>
                    <button class="btn btn-primary btn-sm mt-3">{{ $t('Extraer', 'Extract') }}</button>
                </form>
            </div></div>

            <div class="card mb-3"><div class="card-header fw-700">{{ $t('Diagnosticar excepción de factura', 'Diagnose invoice exception') }}</div><div class="card-body">
                <form method="POST" action="{{ route('waves.ai.excepcion') }}">@csrf
                    <input name="exception_id" type="number" class="form-control" placeholder="ID {{ $t('excepción', 'exception') }}" required>
                    <button class="btn btn-primary btn-sm mt-3">{{ $t('Diagnosticar', 'Diagnose') }}</button>
                </form>
            </div></div>
        </div>

        <div class="col-lg-6">
            <div class="card mb-3"><div class="card-header fw-700">{{ $t('Justificar adjudicación', 'Justify award') }}</div><div class="card-body">
                <form method="POST" action="{{ route('waves.ai.adjudicacion') }}">@csrf
                    <input name="event_id" type="number" class="form-control" placeholder="ID {{ $t('evento RFQ', 'RFQ event') }}" required>
                    <button class="btn btn-primary btn-sm mt-3">{{ $t('Justificar', 'Justify') }}</button>
                </form>
            </div></div>

            <div class="card mb-3"><div class="card-header fw-700">{{ $t('Evaluar hallazgo de riesgo', 'Assess risk finding') }}</div><div class="card-body">
                <form method="POST" action="{{ route('waves.ai.riesgo') }}">@csrf
                    <input name="finding_id" type="number" class="form-control" placeholder="ID {{ $t('hallazgo', 'finding') }}" required>
                    <button class="btn btn-primary btn-sm mt-3">{{ $t('Evaluar', 'Assess') }}</button>
                </form>
            </div></div>

            <div class="card mb-3"><div class="card-header fw-700">{{ $t('Resumen de gasto', 'Spend summary') }}</div><div class="card-body">
                <form method="POST" action="{{ route('waves.ai.spend') }}">@csrf
                    <input name="anio" type="number" class="form-control" value="{{ date('Y') }}">
                    <button class="btn btn-primary btn-sm mt-3">{{ $t('Generar', 'Generate') }}</button>
                </form>
            </div></div>
        </div>
    </div>

    <div class="card"><div class="card-header fw-700 d-flex justify-content-between"><span>{{ $t('Resultados de IA', 'AI results') }}</span><small class="text-muted">{{ count($insights) }}</small></div>
        <div class="card-body"><div class="table-responsive"><table class="table table-sm table-hover mb-0">
            <thead><tr><th>{{ $t('Tipo', 'Type') }}</th><th>{{ $t('Título', 'Title') }}</th><th>{{ $t('Texto', 'Text') }}</th><th>{{ $t('Fecha', 'Date') }}</th></tr></thead>
            <tbody>@forelse($insights as $i)
                <tr><td><span class="badge bg-info">{{ $i->tipo }}</span></td><td>{{ $i->titulo }}</td><td class="small">{{ $i->texto }}</td><td><small>{{ $i->created_at }}</small></td></tr>
            @empty
                <tr><td colspan="4" class="text-center py-4 text-muted">{{ $t('Sin resultados todavía.', 'No results yet.') }}</td></tr>
            @endforelse</tbody>
        </table></div></div>
    </div>
</div>
@endsection
