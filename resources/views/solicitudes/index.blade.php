@extends('layouts.app')

@section('title', 'Solicitudes')

@section('content')

@php
use Carbon\Carbon;
use Illuminate\Support\Str;

$solicitudes = $solicitudes ?? collect();
$allSolicitudes = $allSolicitudes ?? collect();
$clientesUnificados = $clientesUnificados ?? collect();
$especialistas = $especialistas ?? collect();
$centrosBalance = $centrosBalance ?? collect();

$solicitudesCollection = $allSolicitudes;

// Años de Fecha Solicitud
$yearsSolicitud = $solicitudesCollection
    ->map(function($s) {
        $date = $s->{'Fecha Solicitud'} ?? null;
        if ($date) {
            try { return Carbon::parse($date)->format('Y'); } catch (\Exception $e) { return null; }
        }
        return null;
    })
    ->filter()
    ->unique()
    ->sortDesc()
    ->values()
    ->all();

// Años de correo
$yearsCorreo = $solicitudesCollection
    ->map(function($s) {
        $y = $s->{'Añocorreo'} ?? null;
        return $y ? (string)$y : null;
    })
    ->filter()
    ->unique()
    ->sortDesc()
    ->values()
    ->all();

// Números por año
$numerosPorAnio = [];
foreach ($solicitudesCollection as $s) {
    $fecha = $s->{'Fecha Solicitud'} ?? null;
    $anio = null;
    if ($fecha) {
        try { $anio = Carbon::parse($fecha)->format('Y'); } catch (\Exception $e) { $anio = null; }
    }
    $noSol = $s->{'No Solicitud'} ?? null;
    if ($anio && $noSol) {
        $numerosPorAnio[$anio][] = (string)$noSol;
    }
}
foreach ($numerosPorAnio as $k => $arr) {
    $numerosPorAnio[$k] = collect($arr)->unique()->sort()->values()->all();
}

$numerosCorreoPorAnio = [];
foreach ($solicitudesCollection as $s) {
    $anioCorreo = $s->{'Añocorreo'} ?? null;
    $noCorreo = $s->{'No correo'} ?? null;
    if ($anioCorreo && $noCorreo) {
        $numerosCorreoPorAnio[(string)$anioCorreo][] = (string)$noCorreo;
    }
}
foreach ($numerosCorreoPorAnio as $k => $arr) {
    $numerosCorreoPorAnio[$k] = collect($arr)->unique()->sort()->values()->all();
}

$selectedYearSolicitud = request('anio_solicitud') ?? '';
$selectedNoSolicitud = request('no_solicitud') ?? '';
$selectedYearCorreo = request('anio_correo') ?? '';
$selectedNoCorreo = request('no_correo') ?? '';
$selectedEspecialista = request('Id_Especialista') ?? '';
$selectedCliente = request('Id_Cliente') ?? '';
@endphp

<div class="container-fluid">
    @include('partials.messages')

    {{-- Export/Print forms --}}
    <div class="d-flex justify-content-end mb-2 gap-2">
        <form id="exportExcelForm" method="GET" action="{{ route('solicitudes.export.excel') }}" style="display:inline">
            <input type="hidden" name="anio_solicitud" value="{{ $selectedYearSolicitud }}">
            <input type="hidden" name="no_solicitud" value="{{ $selectedNoSolicitud }}">
            <input type="hidden" name="anio_correo" value="{{ $selectedYearCorreo }}">
            <input type="hidden" name="no_correo" value="{{ $selectedNoCorreo }}">
            <input type="hidden" name="Id_Especialista" value="{{ $selectedEspecialista }}">
            <input type="hidden" name="selected_ids" id="exportSelectedIds" value="">
            <button type="submit" class="btn btn-success btn-sm">📊 Excel</button>
        </form>

        <form id="exportPdfForm" method="GET" action="{{ route('solicitudes.export.pdf') }}" style="display:inline">
            <input type="hidden" name="anio_solicitud" value="{{ $selectedYearSolicitud }}">
            <input type="hidden" name="no_solicitud" value="{{ $selectedNoSolicitud }}">
            <input type="hidden" name="anio_correo" value="{{ $selectedYearCorreo }}">
            <input type="hidden" name="no_correo" value="{{ $selectedNoCorreo }}">
            <input type="hidden" name="Id_Especialista" value="{{ $selectedEspecialista }}">
            <input type="hidden" name="selected_ids" id="pdfSelectedIds" value="">
            <button type="submit" class="btn btn-danger btn-sm">📄 PDF</button>
        </form>

        <form id="printForm" method="GET" action="{{ route('solicitudes.print') }}" style="display:inline" target="_blank">
            <input type="hidden" name="anio_solicitud" value="{{ $selectedYearSolicitud }}">
            <input type="hidden" name="no_solicitud" value="{{ $selectedNoSolicitud }}">
            <input type="hidden" name="anio_correo" value="{{ $selectedYearCorreo }}">
            <input type="hidden" name="no_correo" value="{{ $selectedNoCorreo }}">
            <input type="hidden" name="Id_Especialista" value="{{ $selectedEspecialista }}">
            <input type="hidden" name="selected_ids" id="printSelectedIds" value="">
            <button type="submit" class="btn btn-secondary btn-sm">🖨️ Imprimir</button>
        </form>
    </div>

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h3 class="mb-0">Listado de Solicitudes</h3>
            <div class="d-flex gap-2">
                <a href="{{ route('solicitudes.create') }}" class="btn btn-primary btn-sm">➕ Crear Solicitud</a>
            </div>
        </div>

        <div class="card-body">
            {{-- Filtros --}}
            <form method="GET" action="{{ route('solicitudes.index') }}" class="mb-3" id="filtrosSolicitudesForm">
                <div class="row g-2">
                    <div class="col-md-3">
                        <input type="text" name="search" class="form-control form-control-sm" placeholder="Buscar (No Solicitud, Observaciones...)" value="{{ request('search') }}">
                    </div>

                    <div class="col-md-3">
                        <select name="Id_Cliente" class="form-select form-select-sm">
                            <option value="">Todos los clientes</option>
                            @foreach($clientesUnificados as $cliente)
                                <option value="{{ $cliente->id }}" {{ (string)$selectedCliente === (string)$cliente->id ? 'selected' : '' }}>
                                    {{ $cliente->nombre }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-3">
                        <select name="Id_Especialista" id="IdEspecialistaSelect" class="form-select form-select-sm">
                            <option value="">Especialista</option>
                            @foreach($especialistas as $esp)
                                <option value="{{ $esp->{'Id especialista'} }}" {{ (string)$selectedEspecialista === (string)$esp->{'Id especialista'} ? 'selected' : '' }}>
                                    {{ $esp->{'Especialista'} }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-3">
                        <select name="Id_Centro_Balance" class="form-select form-select-sm" id="IdCentroBalanceSelect">
                            <option value="">Centro de Balance</option>
                            @foreach($centrosBalance as $cb)
                                <option value="{{ $cb->{'Id Centro Balnce'} }}" {{ (string)request('Id_Centro_Balance') === (string)$cb->{'Id Centro Balnce'} ? 'selected' : '' }}>
                                    {{ $cb->{'Centro Balance'} ?? $cb->{'Centro Balnce'} }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="row g-2 mt-2">
                    <div class="col-md-3">
                        <label class="form-label small mb-1">Año Solicitud</label>
                        <select id="anioSolicitudSelect" name="anio_solicitud" class="form-select form-select-sm">
                            <option value="">Todos los años</option>
                            @foreach($yearsSolicitud as $y)
                                <option value="{{ $y }}" {{ (string)$selectedYearSolicitud === (string)$y ? 'selected' : '' }}>{{ $y }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label small mb-1">Número Solicitud</label>
                        <select id="noSolicitudSelect" name="no_solicitud" class="form-select form-select-sm">
                            <option value="">Todos</option>
                            @if($selectedYearSolicitud && isset($numerosPorAnio[$selectedYearSolicitud]))
                                @foreach($numerosPorAnio[$selectedYearSolicitud] as $num)
                                    <option value="{{ $num }}" {{ (string)$selectedNoSolicitud === (string)$num ? 'selected' : '' }}>{{ $num }}</option>
                                @endforeach
                            @endif
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label small mb-1">Año Correo</label>
                        <select id="anioCorreoSelect" name="anio_correo" class="form-select form-select-sm">
                            <option value="">Todos los años</option>
                            @foreach($yearsCorreo as $y)
                                <option value="{{ $y }}" {{ (string)$selectedYearCorreo === (string)$y ? 'selected' : '' }}>{{ $y }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label small mb-1">Número Correo</label>
                        <select id="noCorreoSelect" name="no_correo" class="form-select form-select-sm">
                            <option value="">Todos</option>
                            @if($selectedYearCorreo && isset($numerosCorreoPorAnio[$selectedYearCorreo]))
                                @foreach($numerosCorreoPorAnio[$selectedYearCorreo] as $nc)
                                    <option value="{{ $nc }}" {{ (string)$selectedNoCorreo === (string)$nc ? 'selected' : '' }}>{{ $nc }}</option>
                                @endforeach
                            @endif
                        </select>
                    </div>
                </div>

                <div class="row g-2 mt-2">
                    <div class="col-md-3">
                        <select name="sort_by" class="form-select form-select-sm">
                            <option value="">Ordenar por</option>
                            <option value="Id Solicitud" {{ request('sort_by') == 'Id Solicitud' ? 'selected' : '' }}>ID Solicitud</option>
                            <option value="No Solicitud" {{ request('sort_by') == 'No Solicitud' ? 'selected' : '' }}>No. Solicitud</option>
                            <option value="Fecha Solicitud" {{ request('sort_by') == 'Fecha Solicitud' ? 'selected' : '' }}>Fecha Solicitud</option>
                        </select>
                    </div>

                    <div class="col-md-3">
                        <select name="sort_dir" class="form-select form-select-sm">
                            <option value="desc" {{ request('sort_dir', 'desc') == 'desc' ? 'selected' : '' }}>Descendente</option>
                            <option value="asc" {{ request('sort_dir') == 'asc' ? 'selected' : '' }}>Ascendente</option>
                        </select>
                    </div>

                    <div class="col-md-6 d-flex gap-2">
                        <button type="submit" class="btn btn-primary w-100 btn-sm">Buscar</button>
                        <a href="{{ route('solicitudes.index') }}" class="btn btn-secondary w-100 btn-sm">Limpiar</a>
                    </div>
                </div>
            </form>

            @if($solicitudes->isEmpty())
                <div class="alert alert-info">No hay solicitudes registradas con los filtros aplicados.</div>
            @else
                {{-- ⚠️ SIN form envolvente: los formularios de eliminación individuales ya NO están anidados --}}
                <div class="table-responsive" style="overflow-x: auto; max-height: 600px;">
                    <table class="table table-bordered table-hover table-sm" style="font-size: 0.85rem; white-space: nowrap;">
                        <thead class="table-light sticky-top" style="position: sticky; top: 0; z-index: 1; background: #f8f9fa;">
                            <tr>
                                <th width="40" class="text-center"><input type="checkbox" id="select-all-checkbox"></th>
                                <th>ID</th>
                                <th>No Sol</th>
                                <th>F. Rec Sol</th>
                                <th>F. Acep Aduana</th>
                                <th>F. Acep Esp</th>
                                <th>F. Solicitud</th>
                                <th>Descripción</th>
                                <th>Asignado MUSD</th>
                                <th>Distribuido MUSD</th>
                                <th>F. Salida Mercado</th>
                                <th>F. Primera Oferta</th>
                                <th>Especialista</th>
                                <th>Centro Balance</th>
                                <th>OSDE</th>
                                <th>Cliente</th>
                                <th>Destino</th>
                                <th>Clasificación</th>
                                <th>Tipo Operación</th>
                                <th>Línea Crédito</th>
                                <th>Fuente Financiamiento</th>
                                <th>Tipo Producto</th>
                                <th>Días Oferta</th>
                                <th>Año Sol</th>
                                <th>Observ Esp</th>
                                <th>Devuelta</th>
                                <th>F. Dev</th>
                                <th>Cancelada</th>
                                <th>F. Can</th>
                                <th>Año Finan</th>
                                <th>Pend Contratar</th>
                                <th>Contratado USD</th>
                                <th>Observaciones</th>
                                <th>Act</th>
                                <th>F. Ent Act</th>
                                <th>F. Sal Act</th>
                                <th>No Correo</th>
                                <th>Año Correo</th>
                                <th>PIE</th>
                                <th>F. Sol PIE</th>
                                <th>F. Aprob PIE</th>
                                <th>Prog Exp</th>
                                <th>DITEC</th>
                                <th>Permiso Esp</th>
                                <th>F. Último Dictamen</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($solicitudes as $solicitud)
                                <tr class="data-row">
                                    <td class="text-center">
                                        <input type="checkbox" name="selected_ids[]" value="{{ $solicitud->{'Id Solicitud'} }}" class="select-item">
                                    </td>
                                    <td>{{ $solicitud->{'Id Solicitud'} }}</td>
                                    <td>{{ $solicitud->{'No Solicitud'} }}</td>
                                    <td>{{ $solicitud->{'Fecha rec sol'} ? Carbon::parse($solicitud->{'Fecha rec sol'})->format('d/m/Y') : '' }}</td>
                                    <td>{{ $solicitud->{'Fecha acep aduana'} ? Carbon::parse($solicitud->{'Fecha acep aduana'})->format('d/m/Y') : '' }}</td>
                                    <td>{{ $solicitud->{'Fecha acep esp'} ? Carbon::parse($solicitud->{'Fecha acep esp'})->format('d/m/Y') : '' }}</td>
                                    <td>{{ $solicitud->{'Fecha Solicitud'} ? Carbon::parse($solicitud->{'Fecha Solicitud'})->format('d/m/Y H:i') : '' }}</td>
                                    <td title="{{ $solicitud->{'Decripción Solicitud'} }}">{{ Str::limit($solicitud->{'Decripción Solicitud'}, 30) }}</td>
                                    <td><span class="badge bg-{{ $solicitud->{'Asignado MUSD'} ? 'success' : 'secondary' }}">{{ $solicitud->{'Asignado MUSD'} ? 'Sí' : 'No' }}</span></td>
                                    <td><span class="badge bg-{{ $solicitud->{'Distribuido MUSD'} ? 'success' : 'secondary' }}">{{ $solicitud->{'Distribuido MUSD'} ? 'Sí' : 'No' }}</span></td>
                                    <td>{{ $solicitud->{'Fecha Salida Mercado'} ? Carbon::parse($solicitud->{'Fecha Salida Mercado'})->format('d/m/Y') : '' }}</td>
                                    <td>{{ $solicitud->{'Fecha primera oferta'} ? Carbon::parse($solicitud->{'Fecha primera oferta'})->format('d/m/Y') : '' }}</td>
                                    <td>{{ $solicitud->especialista?->{'Especialista'} ?? $solicitud->{'Id Especialista'} }}</td>
                                    <td>{{ $solicitud->balanceCenter?->{'Centro Balance'} ?? $solicitud->{'Id Centro Balance'} }}</td>
                                    <td>{{ $solicitud->osde_nombre }}</td>
                                    <td>{{ $solicitud->nombre_cliente }}</td>
                                    <td>{{ $solicitud->destino_nombre }}</td>
                                    <td>{{ $solicitud->clasificacion_nombre }}</td>
                                    <td>{{ $solicitud->tipo_operacion_nombre }}</td>
                                    <td>{{ $solicitud->linea_credito_nombre }}</td>
                                    <td>{{ $solicitud->fuente_finan_nombre }}</td>
                                    <td>{{ $solicitud->tipo_producto_nombre }}</td>
                                    <td>{{ $solicitud->{'Dias Oferta'} }}</td>
                                    <td>{{ $solicitud->{'añosol'} }}</td>
                                    <td title="{{ $solicitud->{'Observ Esp'} }}">{{ Str::limit($solicitud->{'Observ Esp'}, 20) }}</td>
                                    <td><span class="badge bg-{{ $solicitud->{'Devuelta'} ? 'warning' : 'secondary' }}">{{ $solicitud->{'Devuelta'} ? 'Sí' : 'No' }}</span></td>
                                    <td>{{ $solicitud->{'Fecha Dev'} ? Carbon::parse($solicitud->{'Fecha Dev'})->format('d/m/Y') : '' }}</td>
                                    <td><span class="badge bg-{{ $solicitud->{'Cancelada'} ? 'danger' : 'secondary' }}">{{ $solicitud->{'Cancelada'} ? 'Sí' : 'No' }}</span></td>
                                    <td>{{ $solicitud->{'Fecha Can'} ? Carbon::parse($solicitud->{'Fecha Can'})->format('d/m/Y') : '' }}</td>
                                    <td>{{ $solicitud->{'añofinan'} }}</td>
                                    <td><span class="badge bg-{{ $solicitud->{'Pendiente Contratar'} ? 'info' : 'secondary' }}">{{ $solicitud->{'Pendiente Contratar'} ? 'Sí' : 'No' }}</span></td>
                                    <td>{{ $solicitud->{'Contratado real USD'} }}</td>
                                    <td title="{{ $solicitud->{'Observaciones'} }}">{{ Str::limit($solicitud->{'Observaciones'}, 30) }}</td>
                                    <td><span class="badge bg-{{ $solicitud->{'act'} ? 'success' : 'secondary' }}">{{ $solicitud->{'act'} ? 'Sí' : 'No' }}</span></td>
                                    <td>{{ $solicitud->{'Fecha entact'} ? Carbon::parse($solicitud->{'Fecha entact'})->format('d/m/Y') : '' }}</td>
                                    <td>{{ $solicitud->{'fecha salact'} ? Carbon::parse($solicitud->{'fecha salact'})->format('d/m/Y') : '' }}</td>
                                    <td>{{ $solicitud->{'No correo'} }}</td>
                                    <td>{{ $solicitud->{'Añocorreo'} }}</td>
                                    <td><span class="badge bg-{{ $solicitud->{'pie'} ? 'info' : 'secondary' }}">{{ $solicitud->{'pie'} ? 'Sí' : 'No' }}</span></td>
                                    <td>{{ $solicitud->{'Fecha Sol pie'} ? Carbon::parse($solicitud->{'Fecha Sol pie'})->format('d/m/Y') : '' }}</td>
                                    <td>{{ $solicitud->{'Fecha aprob pie'} ? Carbon::parse($solicitud->{'Fecha aprob pie'})->format('d/m/Y') : '' }}</td>
                                    <td><span class="badge bg-{{ $solicitud->{'Progexp'} ? 'success' : 'secondary' }}">{{ $solicitud->{'Progexp'} ? 'Sí' : 'No' }}</span></td>
                                    <td><span class="badge bg-{{ $solicitud->{'Ditec'} ? 'success' : 'secondary' }}">{{ $solicitud->{'Ditec'} ? 'Sí' : 'No' }}</span></td>
                                    <td><span class="badge bg-{{ $solicitud->{'Permiso esp'} ? 'success' : 'secondary' }}">{{ $solicitud->{'Permiso esp'} ? 'Sí' : 'No' }}</span></td>
                                    <td>{{ $solicitud->{'Fecha ultimo Dictamen'} ? Carbon::parse($solicitud->{'Fecha ultimo Dictamen'})->format('d/m/Y') : '' }}</td>
                                    <td>
                                        <div class="btn-group btn-group-sm" role="group">
                                            <a href="{{ route('solicitudes.show', $solicitud->{'Id Solicitud'}) }}" class="btn btn-info" title="Ver"><i class="fas fa-eye"></i></a>
                                            <a href="{{ route('solicitudes.edit', $solicitud->{'Id Solicitud'}) }}" class="btn btn-warning" title="Editar"><i class="fas fa-edit"></i></a>
                                            <form action="{{ route('solicitudes.destroy', $solicitud->{'Id Solicitud'}) }}" method="POST" style="display:inline-block">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="btn btn-danger" title="Eliminar" onclick="return confirm('¿Eliminar esta solicitud?')"><i class="fas fa-trash"></i></button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <button type="button" class="btn btn-danger btn-sm mt-2" onclick="deleteSelected()">🗑️ Eliminar Seleccionados</button>

                @if($solicitudes->hasPages())
                    @php $queryParams = request()->all(); @endphp
                    <div class="d-flex justify-content-between align-items-center mt-3">
                        <div class="text-muted">{{ session('scci_locale')==='en' ? 'Showing' : 'Mostrando' }} {{ $solicitudes->firstItem() }}–{{ $solicitudes->lastItem() }} {{ session('scci_locale')==='en' ? 'of' : 'de' }} {{ $solicitudes->total() }} {{ session('scci_locale')==='en' ? 'records' : 'registros' }}</div>
                        <nav>
                            <ul class="pagination mb-0">
                                <li class="page-item {{ $solicitudes->onFirstPage() ? 'disabled' : '' }}">
                                    @php $queryParams['page'] = 1; @endphp
                                    <a class="page-link" href="{{ route('solicitudes.index', $queryParams) }}">{{ session('scci_locale')==='en' ? '« First' : '« Primera' }}</a>
                                </li>
                                <li class="page-item {{ $solicitudes->onFirstPage() ? 'disabled' : '' }}">
                                    @php $queryParams['page'] = max(1, $solicitudes->currentPage() - 1); @endphp
                                    <a class="page-link" href="{{ route('solicitudes.index', $queryParams) }}">‹</a>
                                </li>
                                <li class="page-item disabled">
                                    <span class="page-link">{{ session('scci_locale')==='en' ? 'Page' : 'Página' }} {{ $solicitudes->currentPage() }} {{ session('scci_locale')==='en' ? 'of' : 'de' }} {{ $solicitudes->lastPage() }}</span>
                                </li>
                                <li class="page-item {{ $solicitudes->hasMorePages() ? '' : 'disabled' }}">
                                    @php $queryParams['page'] = min($solicitudes->lastPage(), $solicitudes->currentPage() + 1); @endphp
                                    <a class="page-link" href="{{ route('solicitudes.index', $queryParams) }}">›</a>
                                </li>
                                <li class="page-item {{ $solicitudes->hasMorePages() ? '' : 'disabled' }}">
                                    @php $queryParams['page'] = $solicitudes->lastPage(); @endphp
                                    <a class="page-link" href="{{ route('solicitudes.index', $queryParams) }}">{{ session('scci_locale')==='en' ? 'Last »' : 'Última »' }}</a>
                                </li>
                            </ul>
                        </nav>
                    </div>
                @endif
            @endif
        </div>
    </div>
</div>

@push('styles')
<style>
.table-responsive { border: 1px solid #dee2e6; border-radius: 4px; margin-bottom: 1rem; }
.table th, .table td { vertical-align: middle; padding: 0.45rem; white-space: nowrap; }
.table th { font-weight: 600; background-color: #f8f9fa; border-bottom: 2px solid #dee2e6; }
.table-hover tbody tr:hover { background-color: rgba(0,0,0,0.04); }
.btn-group .btn { padding: 0.25rem 0.45rem; }
.small { font-size: 0.85rem; }
@media (max-width: 768px) { .card-body { padding: 0.75rem; } .table-responsive { -webkit-overflow-scrolling: touch; } }
.sticky-top { position: sticky; top: 0; z-index: 1; }

/* ✅ Fila resaltada al seleccionar el checkbox */
tr.row-selected > td {
    background-color: #cfe2ff !important;
    box-shadow: inset 0 0 0 9999px rgba(13, 110, 253, .08);
}
tr.row-selected { transition: background-color .15s ease-in-out; }
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const selectAll = document.getElementById('select-all-checkbox');
    const items     = document.querySelectorAll('.select-item');

    function pintarFila(cb) {
        const tr = cb.closest('tr');
        if (!tr) return;
        tr.classList.toggle('row-selected', cb.checked);
    }

    function updateExportSelected() {
        const selected = Array.from(document.querySelectorAll('.select-item:checked')).map(cb => cb.value);
        const selectedString = selected.join(',');
        ['exportSelectedIds', 'pdfSelectedIds', 'printSelectedIds'].forEach(id => {
            const el = document.getElementById(id);
            if (el) el.value = selectedString;
        });
    }

    if (selectAll) {
        selectAll.addEventListener('change', function(e) {
            items.forEach(cb => {
                cb.checked = e.target.checked;
                pintarFila(cb);
            });
            updateExportSelected();
        });
    }

    items.forEach(cb => {
        cb.addEventListener('change', function() {
            pintarFila(this);
            updateExportSelected();
            if (selectAll) {
                selectAll.checked = document.querySelectorAll('.select-item:checked').length === items.length;
            }
        });
        pintarFila(cb); // estado inicial por si quedó marcado
    });

    updateExportSelected();

    // ---- Años / Números por año ----
    const numerosPorAnio = @json($numerosPorAnio ?? []);
    const numerosCorreoPorAnio = @json($numerosCorreoPorAnio ?? []);
    const anioSolicitudSelect = document.getElementById('anioSolicitudSelect');
    const noSolicitudSelect = document.getElementById('noSolicitudSelect');
    const anioCorreoSelect = document.getElementById('anioCorreoSelect');
    const noCorreoSelect = document.getElementById('noCorreoSelect');

    function populateNoSolicitud(anio) {
        if (!noSolicitudSelect) return;
        noSolicitudSelect.innerHTML = '<option value="">Todos</option>';
        if (!anio) return;
        const nums = numerosPorAnio[anio] || [];
        nums.forEach(n => {
            const opt = document.createElement('option');
            opt.value = n;
            opt.textContent = n;
            noSolicitudSelect.appendChild(opt);
        });
    }

    function populateNoCorreo(anio) {
        if (!noCorreoSelect) return;
        noCorreoSelect.innerHTML = '<option value="">Todos</option>';
        if (!anio) return;
        const nums = numerosCorreoPorAnio[anio] || [];
        nums.forEach(n => {
            const opt = document.createElement('option');
            opt.value = n;
            opt.textContent = n;
            noCorreoSelect.appendChild(opt);
        });
    }

    if (anioSolicitudSelect) {
        anioSolicitudSelect.addEventListener('change', function() {
            populateNoSolicitud(this.value);
        });
    }
    if (anioCorreoSelect) {
        anioCorreoSelect.addEventListener('change', function() {
            populateNoCorreo(this.value);
        });
    }

    const initialAnioSol = "{{ $selectedYearSolicitud }}";
    const initialAnioCor = "{{ $selectedYearCorreo }}";
    if (initialAnioSol) populateNoSolicitud(initialAnioSol);
    if (initialAnioCor) populateNoCorreo(initialAnioCor);

    if (typeof bootstrap !== 'undefined') {
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[title]'));
        tooltipTriggerList.map(function (el) { return new bootstrap.Tooltip(el); });
    }
});

/* ✅ Eliminar seleccionados construyendo un form al vuelo (sin formularios anidados) */
function deleteSelected() {
    const ids = Array.from(document.querySelectorAll('.select-item:checked')).map(cb => cb.value);
    if (ids.length === 0) {
        alert('Seleccione al menos una solicitud para eliminar.');
        return;
    }
    if (!confirm('¿Eliminar las ' + ids.length + ' solicitudes seleccionadas?')) return;

    const form = document.createElement('form');
    form.method = 'POST';
    form.action = '{{ route('solicitudes.destroy.multiple') }}';

    const token = document.createElement('input');
    token.type = 'hidden';
    token.name = '_token';
    token.value = '{{ csrf_token() }}';
    form.appendChild(token);

    const method = document.createElement('input');
    method.type = 'hidden';
    method.name = '_method';
    method.value = 'DELETE';
    form.appendChild(method);

    ids.forEach(id => {
        const i = document.createElement('input');
        i.type = 'hidden';
        i.name = 'selected_ids[]';
        i.value = id;
        form.appendChild(i);
    });

    document.body.appendChild(form);
    form.submit();
}
</script>
@endpush

@endsection