@extends('layouts.app')
@section('title', 'Indicadores · Inteligencia Comercial')
@section('page_title', 'Indicadores')

@section('content')
<div class="container-fluid px-0">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-800 mb-1"><i class="fas fa-chart-line text-cyan me-2"></i>Indicadores de Inteligencia</h2>
            <p class="text-muted mb-0">Generado: {{ $kpis['generated_at'] ? \Carbon\Carbon::parse($kpis['generated_at'])->format('d/m/Y H:i') : '—' }}</p>
        </div>
        <a href="{{ route('intelligence.dashboard') }}" class="btn btn-primary">
            <i class="fas fa-arrow-left me-1"></i> Panel comercial
        </a>
    </div>

    <!-- KPIs SUPERIORES -->
    <div class="row g-4 mb-4">
        <div class="col-md-3"><div class="scci-kpi h-100">
            <div class="scci-kpi__label">Indicadores generados</div>
            <div class="scci-kpi__value text-blue">{{ number_format((float)($kpis['indicators_generated_pct'] ?? 0), fmod((float)($kpis['indicators_generated_pct'] ?? 0),1) ? 1 : 0) }}%</div>
        </div></div>
        <div class="col-md-3"><div class="scci-kpi h-100">
            <div class="scci-kpi__label">Decisiones apoyadas</div>
            <div class="scci-kpi__value text-success">{{ number_format((float)($kpis['decisions_supported_pct'] ?? 0), 1) }}%</div>
        </div></div>
        <div class="col-md-3"><div class="scci-kpi h-100">
            <div class="scci-kpi__label">Precisión de demandas</div>
            <div class="scci-kpi__value text-cyan">{{ (int)($kpis['demand_forecast_accuracy'] ?? 0) }}%</div>
        </div></div>
        <div class="col-md-3"><div class="scci-kpi h-100">
            <div class="scci-kpi__label">Precisión de precios</div>
            <div class="scci-kpi__value text-warning">{{ (int)($kpis['price_forecast_accuracy'] ?? 0) }}%</div>
        </div></div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-md-3"><div class="scci-kpi h-100">
            <div class="scci-kpi__label">Solicitudes recientes</div>
            <div class="scci-kpi__value text-blue">{{ (int)($kpis['recent_solicitudes'] ?? 0) }}</div>
        </div></div>
        <div class="col-md-3"><div class="scci-kpi h-100">
            <div class="scci-kpi__label">Salidas al mercado</div>
            <div class="scci-kpi__value text-warning">{{ (int)($kpis['recent_market_exits'] ?? 0) }}</div>
        </div></div>
        <div class="col-md-3"><div class="scci-kpi h-100">
            <div class="scci-kpi__label">Proveedores activos</div>
            <div class="scci-kpi__value text-success">{{ (int)($kpis['active_providers'] ?? 0) }}</div>
        </div></div>
        <div class="col-md-3"><div class="scci-kpi h-100">
            <div class="scci-kpi__label">Alertas abiertas</div>
            <div class="scci-kpi__value {{ $alertasAbiertas ? 'text-warning' : 'text-muted' }}">{{ $alertasAbiertas }}</div>
        </div></div>
    </div>

    <!-- GRÁFICOS -->
    <div class="row g-4 mb-4">
        <div class="col-lg-7">
            <div class="card h-100">
                <div class="card-header"><h5 class="mb-0"><i class="fas fa-chart-bar text-cyan me-2"></i> Totales del sistema</h5></div>
                <div class="card-body"><div style="height:300px;position:relative"><canvas id="chartTotales"></canvas></div></div>
            </div>
        </div>
        <div class="col-lg-5">
            <div class="card h-100">
                <div class="card-header"><h5 class="mb-0"><i class="fas fa-chart-pie text-cyan me-2"></i> Calidad de los pronósticos</h5></div>
                <div class="card-body"><div style="height:300px;position:relative"><canvas id="chartPrecision"></canvas></div></div>
            </div>
        </div>
    </div>

    <!-- DETALLE -->
    <div class="card">
        <div class="card-header"><h5 class="mb-0"><i class="fas fa-list text-cyan me-2"></i> Detalle de indicadores</h5></div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead><tr><th>Indicador</th><th>Valor</th></tr></thead>
                    <tbody>
                    @foreach($kpis as $key => $value)
                        @if($key === 'generated_at') @continue @endif
                        <tr>
                            <td>{{ ucwords(str_replace('_',' ',$key)) }}</td>
                            <td class="fw-600">{{ is_scalar($value) ? $value : json_encode($value) }}</td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('vendor/chart.js/4.4.1/chart.umd.min.js') }}"></script>
<script>
(function(){
  if (typeof Chart === 'undefined') return;
  new Chart(document.getElementById('chartTotales'), {
    type: 'bar',
    data: {
      labels: ['Solicitudes','Contratos','B/L','Contenedores'],
      datasets: [{
        label: 'Total de registros',
        data: [{{ (int)($kpis['total_solicitudes'] ?? 0) }}, {{ (int)($kpis['total_contratos'] ?? 0) }}, {{ (int)($kpis['total_bl'] ?? 0) }}, {{ (int)($kpis['total_contenedores'] ?? 0) }}],
        backgroundColor: ['#0E7490','#22D3EE','#F59E0B','#6366F1'], borderRadius: 6
      }]
    },
    options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true } } }
  });
  new Chart(document.getElementById('chartPrecision'), {
    type: 'doughnut',
    data: {
      labels: ['Demandas','Precios','Sin dato'],
      datasets: [{
        data: [{{ (float)($kpis['demand_forecast_accuracy'] ?? 0) }}, {{ (float)($kpis['price_forecast_accuracy'] ?? 0) }}, {{ max(0, 100 - (float)($kpis['demand_forecast_accuracy'] ?? 0) - (float)($kpis['price_forecast_accuracy'] ?? 0)) }}],
        backgroundColor: ['#22D3EE','#F59E0B','#E2E8F0']
      }]
    },
    options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'bottom' } } }
  });
})();
</script>
@endpush
