@extends('layouts.app')
@section('title', 'Mapa de origen de importaciones')
@section('page_title', 'Mapa de origen de importaciones')

@section('content')
<div class="container-fluid px-0">
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <div>
            <h2 class="fw-800 mb-1"><i class="fas fa-globe-americas text-cyan me-2"></i>Mapa de origen de importaciones</h2>
            <p class="text-muted mb-0">Análisis de procedencia de los B/L: volumen, valor y evolución por país.</p>
        </div>
        <a href="{{ route('logistica.bl.index') }}" class="btn btn-outline-primary"><i class="fas fa-list me-1"></i>Ver todos los B/L</a>
    </div>

    <form method="GET" class="row g-2 align-items-end mb-4">
        <div class="col-md-3">
            <label class="form-label small fw-600 mb-1">Año de embarque</label>
            <select name="anio" class="form-select">
                <option value="">Todos los años</option>
                @foreach($anios as $a)
                    <option value="{{ $a }}" {{ (string)$anio === (string)$a ? 'selected' : '' }}>{{ $a }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-5">
            <label class="form-label small fw-600 mb-1">País de origen</label>
            <select name="pais" class="form-select">
                <option value="">Todos los países</option>
                @foreach($listaPaises as $p)
                    <option value="{{ $p }}" {{ $pais === $p ? 'selected' : '' }}>{{ $p }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2"><button class="btn btn-primary w-100"><i class="fas fa-filter me-1"></i>Filtrar</button></div>
        <div class="col-md-2"><a href="{{ route('avanzado.geomap.index') }}" class="btn btn-outline-secondary w-100">Limpiar</a></div>
    </form>

    <div class="row g-4 mb-4">
        <div class="col-md-3"><div class="scci-kpi h-100">
            <div class="scci-kpi__label">B/L analizados</div>
            <div class="scci-kpi__value text-blue">{{ $totalBl }}</div>
        </div></div>
        <div class="col-md-3"><div class="scci-kpi h-100">
            <div class="scci-kpi__label">Países de origen</div>
            <div class="scci-kpi__value text-cyan">{{ $paisesDistintos }}</div>
        </div></div>
        <div class="col-md-3"><div class="scci-kpi h-100">
            <div class="scci-kpi__label">Valor total factura</div>
            <div class="scci-kpi__value text-success" style="font-size:1.6rem">${{ number_format($valorTotal, 2) }}</div>
        </div></div>
        <div class="col-md-3"><div class="scci-kpi h-100">
            <div class="scci-kpi__label">Principal origen</div>
            <div class="scci-kpi__value text-warning" style="font-size:1.5rem">{{ $principal ? $principal->pais_origen : '—' }}</div>
        </div></div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-lg-7">
            <div class="card h-100">
                <div class="card-header"><h5 class="mb-0"><i class="fas fa-chart-bar text-cyan me-2"></i>Principales países por B/L</h5></div>
                <div class="card-body"><div style="height:300px;position:relative"><canvas id="chartPaises"></canvas></div></div>
            </div>
        </div>
        <div class="col-lg-5">
            <div class="card h-100">
                <div class="card-header"><h5 class="mb-0"><i class="fas fa-chart-pie text-cyan me-2"></i>Valor factura por origen</h5></div>
                <div class="card-body"><div style="height:300px;position:relative"><canvas id="chartValores"></canvas></div></div>
            </div>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-header"><h5 class="mb-0"><i class="fas fa-chart-line text-cyan me-2"></i>Evolución mensual de embarques</h5></div>
        <div class="card-body"><div style="height:260px;position:relative"><canvas id="chartMensual"></canvas></div></div>
    </div>

    <div class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0"><i class="fas fa-map-marked-alt text-cyan me-2"></i>Mapa de procedencia</h5>
            <small class="text-muted">Haz clic en un marcador para ver el detalle del país</small>
        </div>
        <div class="card-body p-0">
            <div id="scciMap" style="height:480px;background:#e9f1f6"><div class="p-4 text-muted small">Cargando mapa…</div></div>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-header"><h5 class="mb-0"><i class="fas fa-table text-cyan me-2"></i>Resumen por país</h5></div>
        <div class="card-body p-0">
            <div class="table-responsive"><table class="table table-sm table-hover mb-0">
                <thead><tr><th>País</th><th>B/L</th><th>Valor factura</th><th></th></tr></thead>
                <tbody>
                @forelse($paisesTabla as $p)
                    <tr>
                        <td>{{ $p['nombre'] }}</td>
                        <td><span class="badge bg-info">{{ $p['n'] }}</span></td>
                        <td>${{ number_format($p['valor'], 2) }}</td>
                        <td><a href="{{ $p['url'] }}" class="btn btn-sm btn-outline-primary">Ver B/L</a></td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="text-center py-4 text-muted">No hay B/L con los filtros seleccionados.</td></tr>
                @endforelse
                </tbody>
            </table></div>
        </div>
    </div>

    <div class="card">
        <div class="card-header"><h5 class="mb-0"><i class="fas fa-file-invoice text-cyan me-2"></i>B/L del origen seleccionado</h5></div>
        <div class="card-body p-0">
            <div class="table-responsive"><table class="table table-sm table-hover mb-0">
                <thead><tr><th>B/L</th><th>País</th><th>Proveedor</th><th>Embarque</th><th>Producto</th><th>Valor</th></tr></thead>
                <tbody>
                @forelse($items as $b)
                    <tr>
                        <td class="fw-600">{{ $b->numero }}</td>
                        <td>{{ $b->pais_origen }}</td>
                        <td><small>{{ $b->proveedor ?? '—' }}</small></td>
                        <td><small>{{ $b->fecha_embarque ? \Carbon\Carbon::parse($b->fecha_embarque)->format('d/m/Y') : '—' }}</small></td>
                        <td><small>{{ $b->producto ?? '—' }}</small></td>
                        <td>${{ number_format((float)$b->valor_factura, 2) }}</td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center py-4 text-muted">Sin registros.</td></tr>
                @endforelse
                </tbody>
            </table></div>
            <div class="px-3 pb-3">@include('partials.pagination', ['paginator' => $items, 'routeName' => 'avanzado.geomap.index'])</div>
        </div>
    </div>

    @if(\App\Services\AiScopeService::isAdmin(auth()->user()))
    <details class="mt-4">
        <summary class="small text-muted" style="cursor:pointer">Configurar coordenadas de países (administrador)</summary>
        <div class="card mt-2"><div class="card-body p-0">
            <div class="table-responsive"><table class="table table-sm mb-0">
                <thead><tr><th>País</th><th>Latitud</th><th>Longitud</th><th></th></tr></thead>
                <tbody>
                @foreach($config as $c)
                    <tr>
                        <td>{{ $c['nombre'] }}</td>
                        <form method="POST" action="{{ route('avanzado.geomap.coords') }}" class="row g-1">
                            @csrf <input type="hidden" name="id" value="{{ $c['id'] }}">
                            <td><input name="latitud" class="form-control form-control-sm" value="{{ $c['lat'] }}" required></td>
                            <td><input name="longitud" class="form-control form-control-sm" value="{{ $c['lon'] }}" required></td>
                            <td><button class="btn btn-sm btn-outline-primary">Guardar</button></td>
                        </form>
                    </tr>
                @endforeach
                </tbody>
            </table></div>
        </div></div>
    </details>
    @endif
</div>
@endsection

@push('styles')
<link rel="stylesheet" href="{{ asset('vendor/leaflet/leaflet.css') }}">
@endpush

@push('scripts')
<script src="{{ asset('vendor/chart.js/4.4.1/chart.umd.min.js') }}"></script>
<script src="{{ asset('vendor/leaflet/leaflet.js') }}"></script>
<script>
(function(){
  if (typeof Chart !== 'undefined') {
    new Chart(document.getElementById('chartPaises'), {
      type: 'bar',
      data: { labels: @json($chartTopNombres), datasets: [{
        label: 'B/L', data: @json($chartTopN), backgroundColor: '#0E7490', borderRadius: 5
      }] },
      options: { responsive:true, maintainAspectRatio:false, plugins:{legend:{display:false}}, scales:{y:{beginAtZero:true}} }
    });
    new Chart(document.getElementById('chartValores'), {
      type: 'doughnut',
      data: { labels: @json($chartValorNombres), datasets: [{
        data: @json($chartValorValores), backgroundColor: ['#0E7490','#22D3EE','#F59E0B','#6366F1','#EC4899','#10B981','#8B5CF6','#94A3B8']
      }] },
      options: { responsive:true, maintainAspectRatio:false, plugins:{legend:{position:'bottom'}} }
    });
    new Chart(document.getElementById('chartMensual'), {
      type: 'line',
      data: { labels: @json($chartMeses), datasets: [
        { label:'B/L', data:@json($chartMesN), borderColor:'#0E7490', backgroundColor:'rgba(14,116,144,.12)', yAxisID:'y', tension:.3, fill:true },
        { label:'Valor factura', data:@json($chartMesValor), borderColor:'#F59E0B', yAxisID:'y1', tension:.3 }
      ] },
      options: { responsive:true, maintainAspectRatio:false, interaction:{mode:'index',intersect:false},
        scales:{ y:{beginAtZero:true,position:'left'}, y1:{beginAtZero:true,position:'right',grid:{drawOnChartArea:false}} } }
    });
  }
  if (typeof L === 'undefined') return;
  var map = L.map('scciMap', { minZoom:1, maxZoom:2 }).setView([20,-30], 2);
  L.tileLayer('{{ asset('images/worldtiles') }}/{z}/{x}/{y}.png?v=3', {
    minZoom:1, maxZoom:2, attribution:'© OpenTopoMap · OpenStreetMap (mapa local)'
  }).addTo(map);
  L.Icon.Default.imagePath = '{{ asset('vendor/leaflet/images') }}/';
  @foreach($markers as $m)
    L.marker([{{ $m['lat'] }}, {{ $m['lon'] }}]).addTo(map).bindPopup(
      '<strong>{{ $m['nombre'] }}</strong><br>B/L: {{ $m['n'] }}<br>Valor: ${{ number_format($m['valor'],2) }}<br><a href="{{ $m['url'] }}">Ver B/L</a>'
    );
  @endforeach
})();
</script>
@endpush
