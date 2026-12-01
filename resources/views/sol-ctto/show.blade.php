@extends('layouts.app')

@section('header', 'Detalles de Relación Solicitud-Contrato')

@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5>Detalles de Relación #{{ $item->Id ?? $item->id }}</h5>
            <div class="btn-group">
                <a href="{{ route('sol-ctto.edit', $item->Id ?? $item->id) }}" class="btn btn-warning btn-sm">
                    <i class="fas fa-edit"></i> Editar
                </a>
                <button type="button" class="btn btn-danger btn-sm" onclick="confirmDelete()">
                    <i class="fas fa-trash"></i> Eliminar
                </button>
                <form id="deleteForm" action="{{ route('sol-ctto.destroy', $item->Id ?? $item->id) }}" method="POST" style="display: none;">
                    @csrf
                    @method('DELETE')
                </form>
            </div>
        </div>
        <div class="card-body">
            <div class="row">
                <!-- Información Principal -->
                <div class="col-md-6">
                    <h6 class="border-bottom pb-2 mb-3">Información Principal</h6>
                    <table class="table table-sm">
                        <tr>
                            <th width="40%">ID:</th>
                            <td>{{ $item->Id ?? $item->id }}</td>
                        </tr>
                        <tr>
                            <th>Solicitud:</th>
                            <td>
                                @if($item->solicitud)
                                    <a href="{{ route('solicitudes.show', $item->solicitud->{'Id Solicitud'}) }}">
                                        #{{ $item->solicitud->{'No Solicitud'} }} - {{ $item->solicitud->{'Decripción Solicitud'} }}
                                    </a>
                                @else
                                    <span class="text-muted">N/A</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>Contrato:</th>
                            <td>
                                @if($item->contrato)
                                    <a href="{{ route('contratos.show', $item->contrato->{'Id Ctto'}) }}">
                                        {{ $item->contrato->{'No Ctto'} }}
                                    </a>
                                @else
                                    <span class="text-muted">N/A</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>SOE:</th>
                            <td>{{ $item->Id_SOE ?? 'N/A' }}</td>
                        </tr>
                    </table>
                </div>

                <!-- Información Adicional -->
                <div class="col-md-6">
                    <h6 class="border-bottom pb-2 mb-3">Información Adicional</h6>
                    <table class="table table-sm">
                        <tr>
                            <th width="40%">Clasificación:</th>
                            <td>{{ $item->Id_Clasificacion ?? 'N/A' }}</td>
                        </tr>
                        <tr>
                            <th>Actualizado:</th>
                            <td>{{ $item->Id_Actualizado ?? 'N/A' }}</td>
                        </tr>
                        <tr>
                            <th>Valor Real:</th>
                            <td>
                                @if($item->Valor_Real_Sol)
                                    <span class="badge bg-success">${{ number_format($item->Valor_Real_Sol, 2) }}</span>
                                @else
                                    <span class="text-muted">N/A</span>
                                @endif
                            </td>
                        </tr>
                    </table>
                </div>

                <!-- Observaciones -->
                <div class="col-12 mt-3">
                    <h6 class="border-bottom pb-2 mb-3">Observaciones</h6>
                    <div class="card">
                        <div class="card-body bg-light">
                            @if($item->Observaciones)
                                {{ $item->Observaciones }}
                            @else
                                <span class="text-muted fst-italic">Sin observaciones</span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Botones de acción -->
            <div class="row mt-4">
                <div class="col-12">
                    <div class="d-flex justify-content-between">
                        <div>
                            <a href="{{ route('sol-ctto.index') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> Volver al Listado
                            </a>
                        </div>
                        <div class="btn-group">
                            <a href="{{ route('sol-ctto.export.excel') }}?id={{ $item->Id ?? $item->id }}" class="btn btn-success">
                                <i class="fas fa-file-excel"></i> Exportar Excel
                            </a>
                            <a href="{{ route('sol-ctto.export.pdf') }}?id={{ $item->Id ?? $item->id }}" class="btn btn-danger">
                                <i class="fas fa-file-pdf"></i> Exportar PDF
                            </a>
                            <a href="{{ route('sol-ctto.print') }}?id={{ $item->Id ?? $item->id }}" class="btn btn-info" target="_blank">
                                <i class="fas fa-print"></i> Imprimir
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function confirmDelete() {
    if (confirm('¿Está seguro de eliminar esta relación? Esta acción no se puede deshacer.')) {
        document.getElementById('deleteForm').submit();
    }
}
</script>
@endsection