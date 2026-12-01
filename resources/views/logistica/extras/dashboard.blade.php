@extends('layouts.app')
@section('title', 'Dashboard Logística')
@section('content')
<div class="container-fluid">
    @include('partials.messages')
    <div class="card mb-3">
        <div class="card-header"><h3>Dashboard de Aduana</h3></div>
        <div class="card-body">
            <div class="row g-3">
                @foreach($stats as $label => $value)
                <div class="col-xl-3 col-md-4"><div class="scci-kpi h-100"><div class="scci-kpi__label">{{ $label }}</div><div class="scci-kpi__value">{{ is_numeric($value) ? number_format($value) : $value }}</div></div></div>
                @endforeach
            </div>
            <div class="row mt-4">
                <div class="col-md-6"><h5>Contenedores por estado</h5><canvas id="chartEstados" height="220"></canvas></div>
                <div class="col-md-6"><h5>Arribos mensuales</h5><canvas id="chartArribos" height="220"></canvas></div>
            </div>
        </div>
    </div>
</div>
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
  const dark = document.documentElement.getAttribute('data-theme') === 'dark';
  const color = dark ? '#94a3b8' : '#64748b';
  new Chart(document.getElementById('chartEstados'), {
    type: 'doughnut',
    data: { labels: @json(array_keys($porEstado)), datasets: [{ data: @json(array_values($porEstado)), backgroundColor: ['#33358a','#10b981','#f59e0b','#8b5cf6','#ec4899','#07acfb','#6366f1'] }] },
    options: { responsive: true, plugins: { legend: { labels: { color } } } }
  });
  new Chart(document.getElementById('chartArribos'), {
    type: 'bar',
    data: { labels: @json(array_keys($arribos)), datasets: [{ label: 'Arribos', data: @json(array_values($arribos)), backgroundColor: '#07acfb', borderRadius: 4 }] },
    options: { responsive: true, scales: { x: { ticks: { color } }, y: { ticks: { color } } }, plugins: { legend: { display: false } } }
  });
});
</script>
@endpush
@endsection
