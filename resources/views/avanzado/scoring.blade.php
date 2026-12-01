@extends('layouts.app')
@section('title', 'Scoring de proveedores')
@section('page_title', 'Scoring de proveedores')

@section('content')
<div class="container-fluid px-0">
    <h2 class="fw-800 mb-1"><i class="fas fa-star-half-stroke text-cyan me-2"></i>Scoring de proveedores</h2>
    <p class="text-muted mb-4">Puntuación 0–100 calculada a partir de actividad, vigencia de CC, contratos y duplicados.</p>

    <div class="row g-4 mb-4">
        <div class="col-lg-4">
            <div class="card h-100">
                <div class="card-header bg-transparent fw-700">Distribución por categoría</div>
                <div class="card-body"><canvas id="chartGrupos" height="250"></canvas></div>
            </div>
        </div>
        <div class="col-lg-8">
            <div class="card h-100">
                <div class="card-header bg-transparent fw-700">Top 10 mejores puntuaciones</div>
                <div class="card-body"><canvas id="chartTop" height="250"></canvas></div>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-4"><div class="scci-kpi"><div class="scci-kpi__label">Mejor puntuación (≥75)</div><div class="scci-kpi__value text-success">{{ $grupos['alto'] }}</div></div></div>
        <div class="col-md-4"><div class="scci-kpi"><div class="scci-kpi__label">Puntuación media (50–74)</div><div class="scci-kpi__value text-warning">{{ $grupos['medio'] }}</div></div></div>
        <div class="col-md-4"><div class="scci-kpi"><div class="scci-kpi__label">Puntuación baja (&lt;50)</div><div class="scci-kpi__value text-danger">{{ $grupos['bajo'] }}</div></div></div>
    </div>

    <form method="GET" class="row g-2 mb-3" style="max-width:420px">
        <div class="col-md-10"><input name="q" class="form-control" placeholder="Buscar proveedor" value="{{ request('q') }}"></div>
        <div class="col-md-2"><button class="btn btn-outline-primary w-100">Filtrar</button></div>
    </form>

    <div class="card"><div class="card-body p-0">
        <div class="table-responsive"><table class="table table-sm table-hover mb-0">
            <thead><tr><th>#</th><th>Proveedor</th><th>Categoría</th><th>Puntaje</th><th>Detalle</th></tr></thead>
            <tbody>
            @foreach($rows as $i => $r)
                @php
                    $cat = $r['score'] >= 75 ? ['Mejor','success'] : ($r['score'] >= 50 ? ['Media','warning'] : ['Baja','danger']);
                @endphp
                <tr>
                    <td>{{ $i+1 }}</td>
                    <td>{{ $r['nombre'] }}</td>
                    <td><span class="badge bg-{{ $cat[1] }}">{{ $cat[0] }}</span></td>
                    <td style="width:180px">
                        <div class="progress" style="height:16px">
                            <div class="progress-bar bg-{{ $cat[1] }}" style="width:{{ $r['score'] }}%">{{ $r['score'] }}</div>
                        </div>
                    </td>
                    <td><small class="text-muted">{{ $r['detalle'] ? implode(' · ', $r['detalle']) : 'Sin observaciones' }}</small></td>
                </tr>
            @endforeach
            </tbody>
        </table></div>
    </div></div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('vendor/chart.js/4.4.1/chart.umd.min.js') }}"></script>
<script>
(function(){
  if (typeof Chart === 'undefined') return;
  new Chart(document.getElementById('chartGrupos'), {
    type: 'doughnut',
    data: {
      labels: ['Mejor (≥75)','Media (50–74)','Baja (<50)'],
      datasets: [{
        data: [{{ $grupos['alto'] }}, {{ $grupos['medio'] }}, {{ $grupos['bajo'] }}],
        backgroundColor: ['#22C55E','#F59E0B','#EF4444']
      }]
    },
    options: { responsive: true, plugins: { legend: { position: 'bottom' } } }
  });
  new Chart(document.getElementById('chartTop'), {
    type: 'bar',
    data: {
      labels: @json($topNombres),
      datasets: [{
        label: 'Puntaje',
        data: @json($topScores),
        backgroundColor: '#0E7490', borderRadius: 5
      }]
    },
    options: { responsive: true, indexAxis: 'y', plugins: { legend: { display: false } },
      scales: { x: { beginAtZero: true, max: 100 } } }
  });
})();
</script>
@endpush
