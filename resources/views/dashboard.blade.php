@extends('layouts.app')

@section('title', 'Dashboard')
@section('page_title', 'Panel de Control')

@php
    $en = session('scci_locale') === 'en';
    $modulosChart = $en
        ? ['Requests','Contracts','Suppliers','Users','Assignments','Logistics','DITEC','Clients','Finance','Operations']
        : ['Solicitudes','Contratos','Proveedores','Usuarios','Asignaciones','Logística','DITEC','Clientes','Finanzas','Operaciones'];
@endphp
@section('content')
<div class="container-fluid px-0">
  <div class="row g-4">

    <!-- FILA 1: KPIs principales (5 tarjetas) -->
    <div class="col-xl-2 col-lg-4 col-md-6">
        <div class="scci-kpi h-100">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="scci-kpi__label">Solicitudes</div>
                    <div class="scci-kpi__value text-blue" data-counter="{{ $totales['solicitudes'] ?? 0 }}">0</div>
                </div>
                <div class="p-2 rounded" style="background: rgba(51, 53, 138, 0.1); color: var(--brand-blue);">
                    <i class="fas fa-file-alt fa-lg"></i>
                </div>
            </div>
            <div class="mt-3">
                <a href="{{ route('solicitudes.index') }}" class="text-muted small text-decoration-none">Ver todas &rarr;</a>
            </div>
        </div>
    </div>

    <div class="col-xl-2 col-lg-4 col-md-6">
        <div class="scci-kpi h-100">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="scci-kpi__label">Contratos</div>
                    <div class="scci-kpi__value text-success" data-counter="{{ $totales['contratos'] ?? 0 }}">0</div>
                </div>
                <div class="p-2 rounded" style="background: rgba(16, 185, 129, 0.1); color: var(--success);">
                    <i class="fas fa-file-signature fa-lg"></i>
                </div>
            </div>
            <div class="mt-3">
                <a href="{{ route('contratos.index') }}" class="text-muted small text-decoration-none">Ver todos &rarr;</a>
            </div>
        </div>
    </div>

    <div class="col-xl-2 col-lg-4 col-md-6">
        <div class="scci-kpi h-100">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="scci-kpi__label">Proveedores</div>
                    <div class="scci-kpi__value text-warning" data-counter="{{ $totales['proveedores'] ?? 0 }}">0</div>
                </div>
                <div class="p-2 rounded" style="background: rgba(245, 158, 11, 0.1); color: var(--warning);">
                    <i class="fas fa-truck fa-lg"></i>
                </div>
            </div>
            <div class="mt-3">
                <a href="{{ route('proveedores.index') }}" class="text-muted small text-decoration-none">Ver todos &rarr;</a>
            </div>
        </div>
    </div>

    <div class="col-xl-2 col-lg-4 col-md-6">
        <div class="scci-kpi h-100">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="scci-kpi__label">Usuarios</div>
                    <div class="scci-kpi__value" style="color: #8b5cf6;" data-counter="{{ $totales['usuarios'] ?? 0 }}">0</div>
                </div>
                <div class="p-2 rounded" style="background: rgba(139, 92, 246, 0.1); color: #8b5cf6;">
                    <i class="fas fa-users fa-lg"></i>
                </div>
            </div>
            <div class="mt-3">
                @if(auth()->check() && auth()->user()->area && auth()->user()->area->Area === 'Informatica')
                    <a href="{{ route('usuarios.index') }}" class="text-muted small text-decoration-none">Ver todos &rarr;</a>
                @else
                    <span class="text-muted small">Solo Informática</span>
                @endif
            </div>
        </div>
    </div>

    <div class="col-xl-2 col-lg-4 col-md-6">
        <div class="scci-kpi h-100">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="scci-kpi__label">Asignaciones</div>
                    <div class="scci-kpi__value" style="color: #ec4899;" data-counter="{{ $totales['asignaciones'] ?? 0 }}">0</div>
                </div>
                <div class="p-2 rounded" style="background: rgba(236, 72, 153, 0.1); color: #ec4899;">
                    <i class="fas fa-money-check-alt fa-lg"></i>
                </div>
            </div>
            <div class="mt-3">
                <a href="{{ route('asignaciones.index') }}" class="text-muted small text-decoration-none">Ver todas &rarr;</a>
            </div>
        </div>
    </div>

    <!-- FILA 2: KPIs secundarios (5 tarjetas) -->
    <div class="col-xl-2 col-lg-4 col-md-6">
        <div class="scci-kpi h-100">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="scci-kpi__label">Logística</div>
                    <div class="scci-kpi__value text-cyan" data-counter="{{ $totales['logistica'] ?? 0 }}">0</div>
                </div>
                <div class="p-2 rounded" style="background: rgba(7, 172, 251, 0.1); color: var(--brand-cyan);">
                    <i class="fas fa-shipping-fast fa-lg"></i>
                </div>
            </div>
            <div class="mt-3">
                <a href="{{ route('logistica.contenedores.index') }}" class="text-muted small text-decoration-none">Ver todos &rarr;</a>
            </div>
        </div>
    </div>

    <div class="col-xl-2 col-lg-4 col-md-6">
        <div class="scci-kpi h-100">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="scci-kpi__label">DITEC</div>
                    <div class="scci-kpi__value" style="color: #6366f1;" data-counter="{{ $totales['ditec'] ?? 0 }}">0</div>
                </div>
                <div class="p-2 rounded" style="background: rgba(99, 102, 241, 0.1); color: #6366f1;">
                    <i class="fas fa-certificate fa-lg"></i>
                </div>
            </div>
            <div class="mt-3">
                <a href="{{ route('ditec.index') }}" class="text-muted small text-decoration-none">Ver todos &rarr;</a>
            </div>
        </div>
    </div>

    <div class="col-xl-2 col-lg-4 col-md-6">
        <div class="scci-kpi h-100">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="scci-kpi__label">Clientes</div>
                    <div class="scci-kpi__value" style="color: #f97316;" data-counter="{{ $totales['clientes'] ?? 0 }}">0</div>
                </div>
                <div class="p-2 rounded" style="background: rgba(249, 115, 22, 0.1); color: #f97316;">
                    <i class="fas fa-building fa-lg"></i>
                </div>
            </div>
            <div class="mt-3">
                <a href="{{ route('nomencladores.clientes.index') }}" class="text-muted small text-decoration-none">Ver todos &rarr;</a>
            </div>
        </div>
    </div>

    <div class="col-xl-2 col-lg-4 col-md-6">
        <div class="scci-kpi h-100">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="scci-kpi__label">Finanzas</div>
                    <div class="scci-kpi__value" style="color: var(--brand-amber);" data-counter="{{ $totales['finanzas'] ?? 0 }}">0</div>
                </div>
                <div class="p-2 rounded" style="background: rgba(245, 158, 11, 0.16); color: var(--brand-amber);">
                    <i class="fas fa-dollar-sign fa-lg"></i>
                </div>
            </div>
            <div class="mt-3">
                <a href="{{ route('pagos.index') }}" class="text-muted small text-decoration-none">Ver todos &rarr;</a>
            </div>
        </div>
    </div>

    <div class="col-xl-2 col-lg-4 col-md-6">
        <div class="scci-kpi h-100">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="scci-kpi__label">Operaciones</div>
                    <div class="scci-kpi__value" style="color: #64748b;" data-counter="{{ $totales['operaciones'] ?? 0 }}">0</div>
                </div>
                <div class="p-2 rounded" style="background: rgba(100, 116, 139, 0.1); color: #64748b;">
                    <i class="fas fa-industry fa-lg"></i>
                </div>
            </div>
            <div class="mt-3">
                <a href="{{ route('operaciones.index') }}" class="text-muted small text-decoration-none">Ver todas &rarr;</a>
            </div>
        </div>
    </div>

    <div class="col-xl-2 col-lg-4 col-md-6">
        <div class="scci-kpi h-100">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="scci-kpi__label">Vencimientos</div>
                    <div class="scci-kpi__value text-warning" data-counter="{{ $vencimientosUrgentes ?? 0 }}">0</div>
                </div>
                <div class="p-2 rounded" style="background: rgba(245, 158, 11, 0.1); color: var(--warning);">
                    <i class="fas fa-calendar-times fa-lg"></i>
                </div>
            </div>
            <div class="mt-3">
                <a href="{{ route('vencimientos.index') }}" class="text-muted small text-decoration-none">Ver todos &rarr;</a>
            </div>
        </div>
    </div>
    <!-- MAIN CHART -->
    <div class="col-12 mt-4">
        <div class="scci-card">
            <div class="scci-card__head">
                <h3 class="scci-card__title"><i class="fas fa-chart-bar text-muted"></i> Resumen General del Sistema</h3>
                <button class="btn btn-sm btn-outline-primary" id="refreshChart">
                    <i class="fas fa-sync-alt"></i> Actualizar
                </button>
            </div>
            <div class="scci-card__body">
                <div class="row">
                    <div class="col-md-8">
                        <div style="height: 350px; width: 100%;">
                            <canvas id="dashboardChart"></canvas>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="table-responsive">
                            <table class="table table-sm table-hover">
                                <thead>
                                    <tr>
                                        <th>Módulo</th>
                                        <th class="text-end">Cant.</th>
                                        <th class="text-end">%</th>
                                    </tr>
                                </thead>
                                <tbody id="statsTableBody"></tbody>
                                <tfoot>
                                    <tr class="table-active">
                                        <td><strong>Total</strong></td>
                                        <td class="text-end"><strong id="totalGeneral">0</strong></td>
                                        <td class="text-end"><strong>100%</strong></td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                        <div class="mt-3 small">
                            <div class="d-flex justify-content-between mb-1">
                                <span class="text-muted">Más registros:</span>
                                <span class="fw-bold" id="maxModule">-</span>
                            </div>
                            <div class="d-flex justify-content-between mb-1">
                                <span class="text-muted">Menos registros:</span>
                                <span class="fw-bold" id="minModule">-</span>
                            </div>
                            <div class="d-flex justify-content-between">
                                <span class="text-muted">Promedio:</span>
                                <span class="fw-bold" id="avgCount">0</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

  </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
  const dashboardData = {
    labels: @json($modulosChart),
    datasets: [{
      label: @json($en ? 'Records by module' : 'Registros por Módulo'),
      data: [
        {{ $totales['solicitudes'] ?? 0 }},
        {{ $totales['contratos'] ?? 0 }},
        {{ $totales['proveedores'] ?? 0 }},
        {{ $totales['usuarios'] ?? 0 }},
        {{ $totales['asignaciones'] ?? 0 }},
        {{ $totales['logistica'] ?? 0 }},
        {{ $totales['ditec'] ?? 0 }},
        {{ $totales['clientes'] ?? 0 }},
        {{ $totales['finanzas'] ?? 0 }},
        {{ $totales['operaciones'] ?? 0 }}
      ],
      backgroundColor: [
        '#0E7490','#10b981','#F59E0B','#8b5cf6','#ec4899',
        '#22D3EE','#6366f1','#f97316','#F59E0B','#64748b'
      ],
      borderRadius: 6,
      barThickness: 28
    }]
  };

  const isDark = document.documentElement.getAttribute('data-theme') === 'dark';
  const textColor = isDark ? '#94a3b8' : '#64748b';
  const gridColor = isDark ? '#334155' : '#e2e8f0';

  const ctx = document.getElementById('dashboardChart').getContext('2d');
  const dashboardChart = new Chart(ctx, {
    type: 'bar',
    data: dashboardData,
    options: {
      responsive: true,
      maintainAspectRatio: false,
      plugins: {
        legend: { display: false },
        tooltip: {
          callbacks: {
            label: function(context) {
              return context.dataset.label + ': ' + context.parsed.y.toLocaleString();
            }
          }
        }
      },
      scales: {
        y: {
          beginAtZero: true,
          ticks: { color: textColor, callback: v => v.toLocaleString() },
          grid: { color: gridColor, borderDash: [5, 5], drawBorder: false }
        },
        x: {
          ticks: { color: textColor, maxRotation: 45, minRotation: 45 },
          grid: { display: false }
        }
      }
    }
  });

  function updateStats() {
    const data = dashboardData.datasets[0].data;
    const labels = dashboardData.labels;
    const colors = dashboardData.datasets[0].backgroundColor;
    let total = 0, maxValue = -Infinity, minValue = Infinity, maxIndex = 0, minIndex = 0;

    data.forEach((value, index) => {
      total += value;
      if (value > maxValue) { maxValue = value; maxIndex = index; }
      if (value < minValue) { minValue = value; minIndex = index; }
    });

    const tbody = document.getElementById('statsTableBody');
    tbody.innerHTML = '';
    data.forEach((value, index) => {
      const percentage = total > 0 ? ((value / total) * 100).toFixed(1) : 0;
      tbody.innerHTML += `
        <tr>
          <td><span style="display:inline-block;width:10px;height:10px;background:${colors[index]};border-radius:2px;margin-right:6px;"></span>${labels[index]}</td>
          <td class="text-end">${value.toLocaleString()}</td>
          <td class="text-end text-muted">${percentage}%</td>
        </tr>
      `;
    });
    document.getElementById('totalGeneral').textContent = total.toLocaleString();
    document.getElementById('maxModule').textContent = `${labels[maxIndex]} (${maxValue})`;
    document.getElementById('minModule').textContent = `${labels[minIndex]} (${minValue})`;
    document.getElementById('avgCount').textContent = Math.round(total / data.length).toLocaleString();
  }

  updateStats();

  document.getElementById('refreshChart').addEventListener('click', function() {
    dashboardChart.update();
    updateStats();
    this.innerHTML = '<i class="fas fa-check"></i> {{ $en ? "Updated" : "Actualizado" }}';
    setTimeout(() => { this.innerHTML = '<i class="fas fa-sync-alt"></i> {{ $en ? "Update" : "Actualizar" }}'; }, 2000);
  });
});
</script>
@endpush