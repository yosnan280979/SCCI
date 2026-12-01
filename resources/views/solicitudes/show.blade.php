@extends('layouts.app')

@section('title', 'Detalle de Solicitud')

@section('content')
<div class="container-fluid">
    @include('partials.messages')
    
    <div class="card">
        <div class="card-header">
            <h3>Detalle de Solicitud #{{ $solicitud->{'Id Solicitud'} }}</h3>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-4">
                    <p><strong>No. Solicitud:</strong> {{ $solicitud->{'No Solicitud'} }}</p>
                    <p><strong>ID Solicitud:</strong> {{ $solicitud->{'Id Solicitud'} }}</p>
                    <p><strong>Fecha Solicitud:</strong> {{ $solicitud->{'Fecha Solicitud'} ? \Carbon\Carbon::parse($solicitud->{'Fecha Solicitud'})->format('d/m/Y') : '' }}</p>
                    <p><strong>Fecha Rec. Sol.:</strong> {{ $solicitud->{'Fecha rec sol'} ? \Carbon\Carbon::parse($solicitud->{'Fecha rec sol'})->format('d/m/Y') : '' }}</p>
                    <p><strong>Fecha Acept. Aduana:</strong> {{ $solicitud->{'Fecha acep aduana'} ? \Carbon\Carbon::parse($solicitud->{'Fecha acep aduana'})->format('d/m/Y') : '' }}</p>
                    <p><strong>Fecha Acept. Especialista:</strong> {{ $solicitud->{'Fecha acep esp'} ? \Carbon\Carbon::parse($solicitud->{'Fecha acep esp'})->format('d/m/Y') : '' }}</p>
                    <p><strong>Fecha Salida Mercado:</strong> {{ $solicitud->{'Fecha Salida Mercado'} ? \Carbon\Carbon::parse($solicitud->{'Fecha Salida Mercado'})->format('d/m/Y') : '' }}</p>
                    <p><strong>Fecha Primera Oferta:</strong> {{ $solicitud->{'Fecha primera oferta'} ? \Carbon\Carbon::parse($solicitud->{'Fecha primera oferta'})->format('d/m/Y') : '' }}</p>
                </div>
                
                <div class="col-md-4">
                    <p><strong>Cliente:</strong> {{ $solicitud->nombre_cliente }}</p>
                    <p><strong>Especialista:</strong> {{ $solicitud->especialista?->{'Especialista'} }}</p>
                    <p><strong>Centro Balance:</strong> {{ $solicitud->balanceCenter?->{'Centro Balance'} ?? $solicitud->balanceCenter?->{'Centro Balnce'} }}</p>
                    <p><strong>ID OSDE:</strong> {{ $solicitud->{'Id OSDE'} }}</p>
                    <p><strong>ID Destino:</strong> {{ $solicitud->{'Id Destino'} }}</p>
                    <p><strong>ID Clasificación:</strong> {{ $solicitud->{'Id Clasificacion'} }}</p>
                    <p><strong>ID Tipo Operación:</strong> {{ $solicitud->{'Id Tipo Operacion'} }}</p>
                    <p><strong>ID Línea Crédito:</strong> {{ $solicitud->{'Id Linea Credito'} }}</p>
                </div>
                
                <div class="col-md-4">
                    <p><strong>ID Fuente Financiamiento:</strong> {{ $solicitud->{'Id Fuentefinan'} }}</p>
                    <p><strong>ID Tipo Producto:</strong> {{ $solicitud->{'Id Tipo prodg'} }}</p>
                    <p><strong>Días Oferta:</strong> {{ $solicitud->{'Dias Oferta'} }}</p>
                    <p><strong>Año Solicitud:</strong> {{ $solicitud->{'añosol'} }}</p>
                    <p><strong>Año Financiamiento:</strong> {{ $solicitud->{'añofinan'} }}</p>
                    <p><strong>Contratado USD:</strong> {{ number_format($solicitud->{'Contratado real USD'}, 2) }}</p>
                    <p><strong>No. Correo:</strong> {{ $solicitud->{'No correo'} }}</p>
                    <p><strong>Año Correo:</strong> {{ $solicitud->{'Añocorreo'} }}</p>
                </div>
            </div>
            
            <div class="row mt-3">
                <div class="col-md-12">
                    <p><strong>Descripción Solicitud:</strong></p>
                    <div class="border p-3 bg-light">{{ $solicitud->{'Decripción Solicitud'} }}</div>
                </div>
            </div>
            
            <div class="row mt-3">
                <div class="col-md-6">
                    <p><strong>Observaciones Especialista:</strong></p>
                    <div class="border p-3 bg-light">{{ $solicitud->{'Observ Esp'} }}</div>
                </div>
                <div class="col-md-6">
                    <p><strong>Observaciones Generales:</strong></p>
                    <div class="border p-3 bg-light">{{ $solicitud->{'Observaciones'} }}</div>
                </div>
            </div>
            
            <div class="row mt-3">
                <div class="col-md-3">
                    <p><strong>Asignado MUSD:</strong> 
                        <span class="badge bg-{{ $solicitud->{'Asignado MUSD'} ? 'success' : 'secondary' }}">
                            {{ $solicitud->{'Asignado MUSD'} ? 'Sí' : 'No' }}
                        </span>
                    </p>
                </div>
                <div class="col-md-3">
                    <p><strong>Distribuido MUSD:</strong> 
                        <span class="badge bg-{{ $solicitud->{'Distribuido MUSD'} ? 'success' : 'secondary' }}">
                            {{ $solicitud->{'Distribuido MUSD'} ? 'Sí' : 'No' }}
                        </span>
                    </p>
                </div>
                <div class="col-md-3">
                    <p><strong>Devuelta:</strong> 
                        <span class="badge bg-{{ $solicitud->{'Devuelta'} ? 'warning' : 'secondary' }}">
                            {{ $solicitud->{'Devuelta'} ? 'Sí' : 'No' }}
                        </span>
                        @if($solicitud->{'Devuelta'})
                            <br><small class="text-muted">Fecha: {{ $solicitud->{'Fecha Dev'} ? \Carbon\Carbon::parse($solicitud->{'Fecha Dev'})->format('d/m/Y') : '' }}</small>
                        @endif
                    </p>
                </div>
                <div class="col-md-3">
                    <p><strong>Cancelada:</strong> 
                        <span class="badge bg-{{ $solicitud->{'Cancelada'} ? 'danger' : 'secondary' }}">
                            {{ $solicitud->{'Cancelada'} ? 'Sí' : 'No' }}
                        </span>
                        @if($solicitud->{'Cancelada'})
                            <br><small class="text-muted">Fecha: {{ $solicitud->{'Fecha Can'} ? \Carbon\Carbon::parse($solicitud->{'Fecha Can'})->format('d/m/Y') : '' }}</small>
                        @endif
                    </p>
                </div>
            </div>
            
            <div class="row mt-3">
                <div class="col-md-3">
                    <p><strong>Pendiente Contratar:</strong> 
                        <span class="badge bg-{{ $solicitud->{'Pendiente Contratar'} ? 'info' : 'secondary' }}">
                            {{ $solicitud->{'Pendiente Contratar'} ? 'Sí' : 'No' }}
                        </span>
                    </p>
                </div>
                <div class="col-md-3">
                    <p><strong>Activo:</strong> 
                        <span class="badge bg-{{ $solicitud->{'act'} ? 'success' : 'secondary' }}">
                            {{ $solicitud->{'act'} ? 'Sí' : 'No' }}
                        </span>
                    </p>
                </div>
                <div class="col-md-3">
                    <p><strong>PIE:</strong> 
                        <span class="badge bg-{{ $solicitud->{'pie'} ? 'info' : 'secondary' }}">
                            {{ $solicitud->{'pie'} ? 'Sí' : 'No' }}
                        </span>
                    </p>
                </div>
                <div class="col-md-3">
                    <p><strong>Fecha Último Dictamen:</strong> {{ $solicitud->{'Fecha ultimo Dictamen'} ? \Carbon\Carbon::parse($solicitud->{'Fecha ultimo Dictamen'})->format('d/m/Y') : '' }}</p>
                </div>
            </div>
            
            <div class="row mt-3">
                <div class="col-md-4">
                    <p><strong>Programa Exportación:</strong> 
                        <span class="badge bg-{{ $solicitud->{'Progexp'} ? 'success' : 'secondary' }}">
                            {{ $solicitud->{'Progexp'} ? 'Sí' : 'No' }}
                        </span>
                    </p>
                </div>
                <div class="col-md-4">
                    <p><strong>DITEC:</strong> 
                        <span class="badge bg-{{ $solicitud->{'Ditec'} ? 'success' : 'secondary' }}">
                            {{ $solicitud->{'Ditec'} ? 'Sí' : 'No' }}
                        </span>
                    </p>
                </div>
                <div class="col-md-4">
                    <p><strong>Permiso Especial:</strong> 
                        <span class="badge bg-{{ $solicitud->{'Permiso esp'} ? 'success' : 'secondary' }}">
                            {{ $solicitud->{'Permiso esp'} ? 'Sí' : 'No' }}
                        </span>
                    </p>
                </div>
            </div>
            
            <div class="row mt-3">
                <div class="col-md-6">
                    <p><strong>Fecha Entrada Activo:</strong> {{ $solicitud->{'Fecha entact'} ? \Carbon\Carbon::parse($solicitud->{'Fecha entact'})->format('d/m/Y') : '' }}</p>
                </div>
                <div class="col-md-6">
                    <p><strong>Fecha Salida Activo:</strong> {{ $solicitud->{'fecha salact'} ? \Carbon\Carbon::parse($solicitud->{'fecha salact'})->format('d/m/Y') : '' }}</p>
                </div>
            </div>
            
            <div class="row mt-3">
                <div class="col-md-6">
                    <p><strong>Fecha Solicitud PIE:</strong> {{ $solicitud->{'Fecha Sol pie'} ? \Carbon\Carbon::parse($solicitud->{'Fecha Sol pie'})->format('d/m/Y') : '' }}</p>
                </div>
                <div class="col-md-6">
                    <p><strong>Fecha Aprobación PIE:</strong> {{ $solicitud->{'Fecha aprob pie'} ? \Carbon\Carbon::parse($solicitud->{'Fecha aprob pie'})->format('d/m/Y') : '' }}</p>
                </div>
            </div>
            
            <div class="mt-3">
                @include('partials.enviar_aprobacion', ['modulo' => 'solicitudes', 'titulo' => 'Aprobación de solicitud #'.$solicitud->{'Id Solicitud'}, 'referencia' => $solicitud->{'Id Solicitud'}])
                <a href="{{ route('solicitudes.index') }}" class="btn btn-secondary">Volver</a>
                <a href="{{ route('solicitudes.edit', $solicitud->{'Id Solicitud'}) }}" class="btn btn-warning">Editar</a>
                <form action="{{ route('solicitudes.destroy', $solicitud->{'Id Solicitud'}) }}" method="POST" style="display:inline-block">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger" onclick="return confirm('¿Eliminar esta solicitud?')">Eliminar</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection