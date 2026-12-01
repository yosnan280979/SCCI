@extends('layouts.app')

@section('title', 'Inteligencia Comercial · SCCI')
@section('page_title', 'Inteligencia Comercial')

@section('content')
<div class="container-fluid px-0">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-800 mb-1">Panel de Inteligencia</h2>
            <p class="text-muted mb-0">Análisis predictivo basado en actividad reciente y oportunidades de mercado.</p>
        </div>
        <button class="btn btn-primary" id="btnRefreshIntel">
            <i class="fas fa-sync-alt me-1"></i> Recalcular
        </button>
    </div>

    <!-- KPIs SUPERIORES -->
    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="scci-kpi h-100">
                <div class="scci-kpi__label">Solicitudes (Últ. 3 meses)</div>
                <div class="scci-kpi__value text-blue">
                    <span data-counter="{{ $kpis['recent_solicitudes'] }}">0</span>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="scci-kpi h-100">
                <div class="scci-kpi__label">Salidas al Mercado (Últ. 3 meses)</div>
                <div class="scci-kpi__value text-warning">
                    <span data-counter="{{ $kpis['recent_market_exits'] }}">0</span>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="scci-kpi h-100">
                <div class="scci-kpi__label">Proveedores Activos</div>
                <div class="scci-kpi__value text-success">
                    <span data-counter="{{ $kpis['active_providers'] }}">0</span>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="scci-kpi h-100">
                <div class="scci-kpi__label">Precisión Previsiones</div>
                <div class="scci-kpi__value text-cyan">
                    <span data-counter="{{ $kpis['demand_forecast_accuracy'] }}">0</span>%
                </div>
            </div>
        </div>
    </div>

    <!-- GRÁFICOS -->
    <div class="row g-4 mb-4">
        <div class="col-lg-7">
            <div class="card h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="fas fa-chart-line text-cyan me-2"></i> Previsión de Demanda (Solicitudes)</h5>
                </div>
                <div class="card-body">
                    <div style="height: 300px; position: relative;">
                        <canvas id="demandChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-5">
            <div class="card h-100">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-dollar-sign text-cyan me-2"></i> Previsión de Precios (USD)</h5>
                </div>
                <div class="card-body">
                    <div style="height: 300px; position: relative;">
                        <canvas id="priceChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-7">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-project-diagram text-cyan me-2"></i> Oportunidades Cross-Selling</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>Producto A</th>
                                    <th>Producto B</th>
                                    <th class="text-end">Clientes en Común</th>
                                </tr>
                            </thead>
                            <tbody id="crossSellBody">
                                <tr><td colspan="3" class="text-center py-4 text-muted"><div class="scci-spinner mx-auto"></div></td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-5">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-wave-square text-cyan me-2"></i> Tendencias de Actividad</h5>
                </div>
                <div class="card-body" id="trendsPanel">
                    <div class="scci-spinner"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- NUEVO: VISION INTEGRAL -->
    <div class="row g-4 mb-4" id="overviewKpis">
        <div class="col-md-3"><div class="scci-kpi h-100"><div class="scci-kpi__label">Solicitudes totales</div><div class="scci-kpi__value text-blue" id="ovSolicitudes">—</div></div></div>
        <div class="col-md-3"><div class="scci-kpi h-100"><div class="scci-kpi__label">Tasa de aprobación</div><div class="scci-kpi__value text-success" id="ovAprobacion">—</div></div></div>
        <div class="col-md-3"><div class="scci-kpi h-100"><div class="scci-kpi__label">Valor contratos (USD)</div><div class="scci-kpi__value text-cyan" id="ovValor">—</div></div></div>
        <div class="col-md-3"><div class="scci-kpi h-100"><div class="scci-kpi__label">Ticket promedio (USD)</div><div class="scci-kpi__value text-warning" id="ovTicket">-</div></div></div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <a href="{{ route('ai.alertas.index') }}" class="text-decoration-none">
                <div class="scci-kpi h-100">
                    <div class="scci-kpi__label">Alertas IA abiertas</div>
                    <div class="scci-kpi__value text-danger">{{ $alertasAbiertas ?? 0 }}</div>
                </div>
            </a>
        </div>
        <div class="col-md-3">
            <a href="{{ route('ai.assistant') }}" class="text-decoration-none">
                <div class="scci-kpi h-100">
                    <div class="scci-kpi__label">Asistente IA local</div>
                    <div class="scci-kpi__value text-cyan" style="font-size:1.4rem">Consultar <i class="fas fa-arrow-right"></i></div>
                </div>
            </a>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-lg-4">
            <div class="card h-100">
                <div class="card-header"><h5 class="mb-0"><i class="fas fa-chart-pie text-cyan me-2"></i> Solicitudes por Estado</h5></div>
                <div class="card-body"><div style="height:260px;position:relative"><canvas id="soliEstadoChart"></canvas></div></div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card h-100">
                <div class="card-header"><h5 class="mb-0"><i class="fas fa-boxes text-cyan me-2"></i> Contenedores por Estado</h5></div>
                <div class="card-body"><div style="height:260px;position:relative"><canvas id="contenedoresChart"></canvas></div></div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card h-100">
                <div class="card-header"><h5 class="mb-0"><i class="fas fa-ship text-cyan me-2"></i> B/L por Mes de Reporte</h5></div>
                <div class="card-body"><div style="height:260px;position:relative"><canvas id="blMesChart"></canvas></div></div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-header"><h5 class="mb-0"><i class="fas fa-users text-cyan me-2"></i> Top Clientes por Solicitudes</h5></div>
                <div class="card-body p-0">
                    <table class="table table-hover mb-0"><thead><tr><th>Cliente</th><th class="text-end">Solicitudes</th></tr></thead><tbody id="topClientesBody"><tr><td colspan="2" class="text-center py-4"><div class="scci-spinner mx-auto"></div></td></tr></tbody></table>
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-header"><h5 class="mb-0"><i class="fas fa-truck-loading text-cyan me-2"></i> Top Proveedores por Contratos</h5></div>
                <div class="card-body p-0">
                    <table class="table table-hover mb-0"><thead><tr><th>Proveedor</th><th class="text-end">Contratos</th><th class="text-end">Valor CUC</th></tr></thead><tbody id="topProveedoresBody"><tr><td colspan="3" class="text-center py-4"><div class="scci-spinner mx-auto"></div></td></tr></tbody></table>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script>
@php $en = session('scci_locale') === 'en'; @endphp
(function () {
    const txt = {
        clientes: @json($en ? 'clients' : 'clientes'),
        sinDatos: @json($en ? 'Not enough recent data.' : 'No hay datos recientes suficientes.'),
        error: @json($en ? 'Could not load the cross-selling matrix.' : 'No se pudo cargar la matriz de cross-selling.'),
        sinSolicitudes: @json($en ? 'Not enough recent request data to forecast.' : 'No hay suficientes datos recientes de solicitudes para predecir.'),
        sinContratos: @json($en ? 'Not enough recent contract data.' : 'No hay suficientes datos recientes de contratos.'),
        errDemand: @json($en ? 'Could not load the demand forecast.' : 'No se pudo cargar la previsión de demanda.'),
        errPrice: @json($en ? 'Could not load the price forecast.' : 'No se pudo cargar la previsión de precios.'),
        errTrends: @json($en ? 'Could not load trends.' : 'No se pudieron cargar las tendencias.'),
        realSol: @json($en ? 'Actual requests' : 'Solicitudes Reales'),
        precioPromedio: @json($en ? 'Average price (USD)' : 'Precio Promedio (USD)'),
        prevision: @json($en ? 'Forecast' : 'Previsión'),
        sinDatosTabla: @json($en ? 'No data' : 'Sin datos'),
        lblSolicitudes: @json($en ? 'Requests' : 'Solicitudes'),
        lblSalidas: @json($en ? 'Market outings' : 'Salidas al Mercado'),
        lblTicket: @json($en ? 'Average ticket (USD)' : 'Ticket Promedio (USD)'),
        tendencia: {
            'ascendente': @json($en ? 'upward' : 'ascendente'),
            'descendente': @json($en ? 'downward' : 'descendente'),
            'estable': @json($en ? 'stable' : 'estable')
        }
    };
    const csrf = document.querySelector('meta[name="csrf-token"]').content;
    const base = "{{ url('intelligence') }}";

    const isDark = document.documentElement.getAttribute('data-theme') === 'dark';
    const textColor = isDark ? '#94a3b8' : '#64748b';
    const gridColor = isDark ? 'rgba(255,255,255,0.05)' : 'rgba(0,0,0,0.05)';
    const cyan = '#22D3EE';
    const blue = '#0E7490';
    const amber = '#F59E0B';

    const commonOpts = {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { labels: { color: textColor, usePointStyle: true, boxWidth: 8 } } },
        scales: {
            x: { ticks: { color: textColor }, grid: { color: gridColor } },
            y: { ticks: { color: textColor }, grid: { color: gridColor } },
        },
        animation: { duration: 1000, easing: 'easeOutQuart' }
    };

    let demandChart, priceChart;

    function showError(el, message) {
        el.innerHTML = '<div class="text-center text-muted py-5">' + message + '</div>';
    }

    function loadDemand() {
        const canvas = document.getElementById('demandChart');
        if (!canvas) return;

        fetch(`${base}/demand-forecast?months=3`, { headers: { Accept: 'application/json' } })
            .then(r => {
                if (!r.ok) throw new Error('HTTP ' + r.status);
                return r.json();
            })
            .then(data => {
                if (!data || !data.history || data.history.length === 0) {
                    showError(canvas.parentElement, txt.sinSolicitudes);
                    return;
                }
                const labels   = [...data.history.map(p => p.period), ...data.forecast.map(p => p.period)];
                const real     = [...data.history.map(p => p.total), ...data.forecast.map(() => null)];
                const forecast = [...data.history.map(() => null), ...data.forecast.map(p => p.value)];

                if (demandChart) demandChart.destroy();
                demandChart = new Chart(canvas, {
                    type: 'line',
                    data: { labels, datasets: [
                        { label: txt.realSol, data: real, borderColor: blue, backgroundColor: 'rgba(14,116,144,.12)', tension: .4, fill: true },
                        { label: txt.prevision, data: forecast, borderColor: cyan, backgroundColor: 'rgba(34,211,238,.12)', borderDash: [5, 5], tension: .4, fill: true }
                    ]},
                    options: commonOpts
                });
            })
            .catch(err => {
                console.error('loadDemand', err);
                showError(canvas.parentElement, txt.errDemand);
            });
    }

    function loadPrice() {
        const canvas = document.getElementById('priceChart');
        if (!canvas) return;

        fetch(`${base}/price-forecast?months=3`, { headers: { Accept: 'application/json' } })
            .then(r => {
                if (!r.ok) throw new Error('HTTP ' + r.status);
                return r.json();
            })
            .then(data => {
                if (!data || !data.history || data.history.length === 0) {
                    showError(canvas.parentElement, txt.sinContratos);
                    return;
                }
                const labels   = [...data.history.map(p => p.period), ...data.forecast.map(p => p.period)];
                const real     = [...data.history.map(p => p.total), ...data.forecast.map(() => null)];
                const forecast = [...data.history.map(() => null), ...data.forecast.map(p => p.value)];

                if (priceChart) priceChart.destroy();
                priceChart = new Chart(canvas, {
                    type: 'line',
                    data: { labels, datasets: [
                        { label: txt.precioPromedio, data: real, borderColor: amber, backgroundColor: 'rgba(245,158,11,.12)', tension: .4, fill: true },
                        { label: txt.prevision, data: forecast, borderColor: cyan, backgroundColor: 'rgba(34,211,238,.12)', borderDash: [5, 5], tension: .4, fill: true }
                    ]},
                    options: commonOpts
                });
            })
            .catch(err => {
                console.error('loadPrice', err);
                showError(canvas.parentElement, txt.errPrice);
            });
    }

    function loadCrossSell() {
        const tbody = document.getElementById('crossSellBody');
        if (!tbody) return;

        tbody.innerHTML = '<tr><td colspan="3" class="text-center py-4 text-muted"><div class="scci-spinner mx-auto"></div></td></tr>';

        fetch(`${base}/cross-sell?top=10`, { headers: { Accept: 'application/json' } })
            .then(r => {
                if (!r.ok) throw new Error('HTTP ' + r.status);
                return r.json();
            })
            .then(rows => {
                if (!Array.isArray(rows) || !rows.length) {
                    tbody.innerHTML = '<tr><td colspan="3" class="text-center py-4 text-muted">' + txt.sinDatos + '</td></tr>';
                    return;
                }
                tbody.innerHTML = rows.map(r => `
                    <tr>
                        <td class="fw-600">${r.product_a}</td>
                        <td class="fw-600">${r.product_b}</td>
                        <td class="text-end"><span class="badge bg-info">${r.count} ${txt.clientes}</span></td>
                    </tr>
                `).join('');
            })
            .catch(err => {
                console.error('loadCrossSell', err);
                tbody.innerHTML = '<tr><td colspan="3" class="text-center py-4 text-muted">' + txt.error + '</td></tr>';
            });
    }

    function loadTrends() {
        const panel = document.getElementById('trendsPanel');
        if (!panel) return;

        panel.innerHTML = '<div class="scci-spinner"></div>';

        fetch(`${base}/trends`, { headers: { Accept: 'application/json' } })
            .then(r => {
                if (!r.ok) throw new Error('HTTP ' + r.status);
                return r.json();
            })
            .then(t => {
                t = t || {};
                const icon = d =>
                    d === 'ascendente'  ? '<i class="fas fa-arrow-trend-up text-success"></i>' :
                    d === 'descendente' ? '<i class="fas fa-arrow-trend-down text-danger"></i>' :
                                          '<i class="fas fa-minus text-muted"></i>';

                panel.innerHTML = `
                    <div class="d-flex justify-content-between align-items-center py-3 border-bottom border-light">
                        <span class="text-muted"><i class="fas fa-file-invoice me-2"></i>${txt.lblSolicitudes}</span>
                        <span class="fw-bold text-capitalize">${txt.tendencia[t.solicitudes] ?? t.solicitudes ?? '—'} ${icon(t.solicitudes)}</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center py-3 border-bottom border-light">
                        <span class="text-muted"><i class="fas fa-external-link-alt me-2"></i>${txt.lblSalidas}</span>
                        <span class="fw-bold text-capitalize">${txt.tendencia[t.salidas_mercado] ?? t.salidas_mercado ?? '—'} ${icon(t.salidas_mercado)}</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center py-3">
                        <span class="text-muted"><i class="fas fa-tag me-2"></i>${txt.lblTicket}</span>
                        <span class="fw-bold text-mono">$${Number(t.avg_ticket ?? 0).toLocaleString()}</span>
                    </div>
                `;
            })
            .catch(err => {
                console.error('loadTrends', err);
                panel.innerHTML = '<div class="text-center text-muted py-4">' + txt.errTrends + '</div>';
            });
    }

    let estadoChart, contenedoresChart, blMesChart;
    const money = n => '$' + Number(n || 0).toLocaleString('es-ES', { maximumFractionDigits: 0 });

    function loadOverview() {
        fetch(`${base}/overview`, { headers: { Accept: 'application/json' } })
            .then(r => { if (!r.ok) throw new Error('HTTP ' + r.status); return r.json(); })
            .then(data => {
                const r = data.resumen || {};
                const set = (id, v) => { const el = document.getElementById(id); if (el) el.textContent = v; };
                set('ovSolicitudes', Number(r.total_solicitudes || 0).toLocaleString('es-ES'));
                set('ovAprobacion', Number(r.tasa_aprobacion || 0).toLocaleString('es-ES') + '%');
                set('ovValor', money(r.valor_contratos_cuc));
                set('ovTicket', money(r.ticket_promedio_cuc));

                const donut = (id, rows, labelKey) => {
                    const canvas = document.getElementById(id);
                    if (!canvas || !rows || !rows.length) return;
                    const chart = new Chart(canvas, {
                        type: 'doughnut',
                        data: {
                            labels: rows.map(x => x[labelKey]),
                            datasets: [{ data: rows.map(x => x.total),
                                backgroundColor: [cyan, blue, amber, '#8B5CF6', '#10B981', '#F43F5E', '#64748B'],
                                borderWidth: 0 }]
                        },
                        options: { responsive: true, maintainAspectRatio: false,
                            plugins: { legend: { position: 'bottom', labels: { color: textColor, boxWidth: 10 } } } }
                    });
                    return chart;
                };
                if (estadoChart) estadoChart.destroy();
                estadoChart = donut('soliEstadoChart', data.solicitudes_estado, 'estado');
                if (contenedoresChart) contenedoresChart.destroy();
                contenedoresChart = donut('contenedoresChart', data.contenedores_estado, 'estado');

                const bc = document.getElementById('blMesChart');
                if (bc && data.bl_por_mes && data.bl_por_mes.length) {
                    if (blMesChart) blMesChart.destroy();
                    blMesChart = new Chart(bc, {
                        type: 'bar',
                        data: { labels: data.bl_por_mes.map(x => x.mes),
                            datasets: [{ label: 'B/L', data: data.bl_por_mes.map(x => x.total),
                                backgroundColor: cyan, borderRadius: 5 }] },
                        options: commonOpts
                    });
                }

                const tc = document.getElementById('topClientesBody');
                if (tc && data.top_clientes) {
                    tc.innerHTML = data.top_clientes.length
                        ? data.top_clientes.map(x => `<tr><td>${x.nombre}</td><td class="text-end"><span class="badge bg-info">${Number(x.total).toLocaleString('es-ES')}</span></td></tr>`).join('')
                        : '<tr><td colspan="2" class="text-center text-muted py-4">' + txt.sinDatosTabla + '</td></tr>';
                }
                const tp = document.getElementById('topProveedoresBody');
                if (tp && data.top_proveedores) {
                    tp.innerHTML = data.top_proveedores.length
                        ? data.top_proveedores.map(x => `<tr><td>${x.nombre}</td><td class="text-end"><span class="badge bg-info">${Number(x.total).toLocaleString('es-ES')}</span></td><td class="text-end">${money(x.valor)}</td></tr>`).join('')
                        : '<tr><td colspan="3" class="text-center text-muted py-4">' + txt.sinDatosTabla + '</td></tr>';
                }
            })
            .catch(err => console.error('loadOverview', err));
    }

    document.addEventListener('DOMContentLoaded', function () {
        loadDemand();
        loadPrice();
        loadCrossSell();
        loadTrends();
        loadOverview();

        const btn = document.getElementById('btnRefreshIntel');
        btn.addEventListener('click', function () {
            btn.disabled = true;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> Procesando...';

            fetch(`${base}/refresh`, { method: 'POST', headers: { 'X-CSRF-TOKEN': csrf } })
                .then(r => {
                    if (!r.ok) throw new Error('HTTP ' + r.status);
                    return r.json().catch(() => ({}));
                })
                .catch(err => console.error('refresh', err))
                .finally(() => {
                    loadDemand();
                    loadPrice();
                    loadCrossSell();
                    loadTrends();
                    loadOverview();
                    btn.disabled = false;
                    btn.innerHTML = '<i class="fas fa-sync-alt me-1"></i> Recalcular';
                });
        });
    });
})();
</script>
@endpush