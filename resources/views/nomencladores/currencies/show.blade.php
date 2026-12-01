@extends('layouts.app')

@section('title', 'Detalles de la Moneda')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-8 mx-auto">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                    <h5 class="mb-0">
                        <i class="fas fa-money-bill-wave me-2"></i>Detalles de la Moneda
                    </h5>
                    <div>
                        <a href="{{ route('nomencladores.currencies.index') }}" class="btn btn-secondary btn-sm">
                            <i class="fas fa-arrow-left me-1"></i> Volver
                        </a>
                    </div>
                </div>

                <div class="card-body">
                    @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                    @endif

                    @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                    @endif

                    <div class="row">
                        <div class="col-md-8">
                            <table class="table table-bordered table-sm">
                                <tbody>
                                    <tr>
                                        <th class="bg-light" width="30%">ID</th>
                                        <td>{{ $currency->{'Id Moneda'} ?? 'N/A' }}</td>
                                    </tr>
                                    <tr>
                                        <th class="bg-light">Moneda</th>
                                        <td>{{ $currency->Moneda ?? 'N/A' }}</td>
                                    </tr>
                                    @if($currency->Símbolo)
                                    <tr>
                                        <th class="bg-light">Símbolo</th>
                                        <td>{{ $currency->Símbolo }}</td>
                                    </tr>
                                    @endif
                                    @if($currency->Código)
                                    <tr>
                                        <th class="bg-light">Código</th>
                                        <td>{{ $currency->Código }}</td>
                                    </tr>
                                    @endif
                                    @if($currency->Descripción)
                                    <tr>
                                        <th class="bg-light">Descripción</th>
                                        <td>{{ $currency->Descripción }}</td>
                                    </tr>
                                    @endif
                                    <tr>
                                        <th class="bg-light">Fecha de Creación</th>
                                        <td>{{ $currency->created_at ? $currency->created_at->format('d/m/Y H:i:s') : 'N/A' }}</td>
                                    </tr>
                                    <tr>
                                        <th class="bg-light">Última Actualización</th>
                                        <td>{{ $currency->updated_at ? $currency->updated_at->format('d/m/Y H:i:s') : 'N/A' }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="mt-4">
                        @if(auth()->user()->userType->{'Id Tipo Usuario'} != 3)
                        <a href="{{ route('nomencladores.currencies.edit', $currency->{'Id Moneda'}) }}" 
                           class="btn btn-warning">
                            <i class="fas fa-edit me-1"></i> Editar Moneda
                        </a>

                        <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#deleteModal">
                            <i class="fas fa-trash me-1"></i> Eliminar Moneda
                        </button>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal de Confirmación de Eliminación -->
@if(auth()->user()->userType->{'Id Tipo Usuario'} != 3)
<div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="deleteModalLabel">Confirmar Eliminación</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>¿Está seguro de que desea eliminar la moneda <strong>"{{ $currency->Moneda ?? 'N/A' }}"</strong>?</p>
                <p class="text-danger"><i class="fas fa-exclamation-triangle me-1"></i>Esta acción no se puede deshacer.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <form action="{{ route('nomencladores.currencies.destroy', $currency->{'Id Moneda'}) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Eliminar</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endif
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        // Confirmación de eliminación
        $('.delete-btn').click(function(e) {
            e.preventDefault();
            var formId = $(this).data('form');
            if (confirm('¿Está seguro de que desea eliminar esta moneda?')) {
                $('#' + formId).submit();
            }
        });
    });
</script>
@endpush