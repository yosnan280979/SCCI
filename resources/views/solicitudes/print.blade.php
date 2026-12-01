<!DOCTYPE html>
<html>
<head>
    <title>Solicitudes - Impresión</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; }
        .header { text-align: center; margin-bottom: 20px; }
        .title { font-size: 18px; font-weight: bold; }
        .subtitle { font-size: 14px; color: #666; }
        .filters { margin-bottom: 15px; padding: 10px; background: #f5f5f5; border-radius: 5px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th { background-color: #f2f2f2; font-weight: bold; text-align: left; padding: 8px; border: 1px solid #ddd; }
        td { padding: 8px; border: 1px solid #ddd; font-size: 11px; }
        .footer { margin-top: 30px; text-align: right; font-size: 10px; color: #666; }
        .text-end { text-align: right; }
        .text-center { text-align: center; }
        .badge { padding: 3px 8px; border-radius: 3px; font-size: 11px; display: inline-block; }
        .badge-success { background-color: #d4edda; color: #155724; }
        .badge-danger { background-color: #f8d7da; color: #721c24; }
        .badge-warning { background-color: #fff3cd; color: #856404; }
        .badge-info { background-color: #d1ecf1; color: #0c5460; }
        .badge-secondary { background-color: #e2e3e5; color: #383d41; }
        @media print {
            .no-print { display: none; }
            .page-break { page-break-before: always; }
            body { font-size: 11px; }
            table { font-size: 10px; }
        }
        .page-break { page-break-after: always; }
        .solicitud-container { margin-bottom: 20px; page-break-inside: avoid; padding-bottom: 15px; }
        .solicitud-header { background-color: #e9ecef; padding: 10px; font-weight: bold; border-radius: 5px 5px 0 0; }
        .observation { background-color: #f8f9fa; padding: 8px; margin-top: 5px; border-radius: 3px; }
        .section-title { background-color: #f0f0f0; padding: 6px 10px; margin: 10px 0 5px 0; font-weight: bold; border-left: 4px solid #007bff; }
        .status-badge { display: inline-block; margin-right: 5px; }
        .compact-row { margin-bottom: 2px; }
        .valor { font-family: 'Courier New', monospace; }
    </style>
</head>
<body>
    <div class="no-print" style="text-align: center; margin-bottom: 20px;">
        <button onclick="window.print()" style="padding: 10px 20px; background: #007bff; color: white; border: none; border-radius: 5px; cursor: pointer;">
            🖨️ Imprimir
        </button>
        <button onclick="window.close()" style="padding: 10px 20px; background: #6c757d; color: white; border: none; border-radius: 5px; cursor: pointer;">
            ✖️ Cerrar
        </button>
    </div>
    
    <div class="header">
        <div class="title">Listado de Solicitudes</div>
        <div class="subtitle">Fecha de generación: {{ now()->format('d/m/Y H:i:s') }}</div>
        <div class="subtitle">Total de registros: {{ $solicitudes->count() }}</div>
    </div>
    
    @if(!empty($filtros))
    <div class="filters">
        <strong>Filtros aplicados:</strong><br>
        @foreach($filtros as $filtro)
        • {{ $filtro }}<br>
        @endforeach
    </div>
    @endif
    
    @foreach($solicitudes as $solicitud)
    <div class="solicitud-container">
        <div class="solicitud-header">
            Solicitud #{{ $solicitud->{'No Solicitud'} }}
            <span style="float: right;">
                @if($solicitud->{'act'})
                    <span class="badge badge-success status-badge">Activa</span>
                @else
                    <span class="badge badge-secondary status-badge">Inactiva</span>
                @endif
                
                @if($solicitud->{'Cancelada'})
                    <span class="badge badge-danger status-badge">Cancelada</span>
                @endif
                
                @if($solicitud->{'Devuelta'})
                    <span class="badge badge-warning status-badge">Devuelta</span>
                @endif
                
                @if($solicitud->{'Pendiente Contratar'})
                    <span class="badge badge-info status-badge">Pendiente Contratar</span>
                @endif
            </span>
        </div>
        
        <!-- Información Básica -->
        <div class="section-title">Información Básica</div>
        <table>
            <tbody>
                <tr>
                    <td width="20%"><strong>No. Solicitud:</strong></td>
                    <td width="30%">{{ $solicitud->{'No Solicitud'} }}</td>
                    <td width="20%"><strong>Año Solicitud:</strong></td>
                    <td width="30%">{{ $solicitud->{'añosol'} ?? 'N/A' }}</td>
                </tr>
                <tr>
                    <td><strong>Cliente:</strong></td>
                    <td>{{ $solicitud->nombre_cliente }}</td>
                    <td><strong>Especialista:</strong></td>
                    <td>{{ $solicitud->especialista ? $solicitud->especialista->Especialista : 'N/A' }}</td>
                </tr>
                <tr>
                    <td><strong>Centro de Balance:</strong></td>
                    <td>{{ $solicitud->balanceCenter ? ($solicitud->balanceCenter->{'Centro Balance'} ?? $solicitud->balanceCenter->{'Centro Balnce'}) : 'N/A' }}</td>
                    <td><strong>OSDE:</strong></td>
                    <td>{{ $solicitud->{'Id OSDE'} ?? 'N/A' }}</td>
                </tr>
                <tr>
                    <td><strong>Tipo de Operación:</strong></td>
                    <td>{{ $solicitud->{'Id Tipo Operacion'} ?? 'N/A' }}</td>
                    <td><strong>Tipo de Producto:</strong></td>
                    <td>{{ $solicitud->{'Id Tipo prodg'} ?? 'N/A' }}</td>
                </tr>
                <tr>
                    <td><strong>Destino:</strong></td>
                    <td>{{ $solicitud->{'Id Destino'} ?? 'N/A' }}</td>
                    <td><strong>Clasificación:</strong></td>
                    <td>{{ $solicitud->{'Id Clasificacion'} ?? 'N/A' }}</td>
                </tr>
            </tbody>
        </table>
        
        <!-- Fechas Importantes -->
        <div class="section-title">Fechas Importantes</div>
        <table>
            <tbody>
                <tr>
                    <td width="20%"><strong>Fecha Solicitud:</strong></td>
                    <td width="30%">{{ $solicitud->{'Fecha Solicitud'} ? \Carbon\Carbon::parse($solicitud->{'Fecha Solicitud'})->format('d/m/Y') : 'N/A' }}</td>
                    <td width="20%"><strong>Fecha Rec. Solicitud:</strong></td>
                    <td width="30%">{{ $solicitud->{'Fecha rec sol'} ? \Carbon\Carbon::parse($solicitud->{'Fecha rec sol'})->format('d/m/Y') : 'N/A' }}</td>
                </tr>
                <tr>
                    <td><strong>Fecha Acept. Aduana:</strong></td>
                    <td>{{ $solicitud->{'Fecha acep aduana'} ? \Carbon\Carbon::parse($solicitud->{'Fecha acep aduana'})->format('d/m/Y') : 'N/A' }}</td>
                    <td><strong>Fecha Acept. Especialista:</strong></td>
                    <td>{{ $solicitud->{'Fecha acep esp'} ? \Carbon\Carbon::parse($solicitud->{'Fecha acep esp'})->format('d/m/Y') : 'N/A' }}</td>
                </tr>
                <tr>
                    <td><strong>Fecha Salida Mercado:</strong></td>
                    <td>{{ $solicitud->{'Fecha Salida Mercado'} ? \Carbon\Carbon::parse($solicitud->{'Fecha Salida Mercado'})->format('d/m/Y') : 'N/A' }}</td>
                    <td><strong>Fecha Primera Oferta:</strong></td>
                    <td>{{ $solicitud->{'Fecha primera oferta'} ? \Carbon\Carbon::parse($solicitud->{'Fecha primera oferta'})->format('d/m/Y') : 'N/A' }}</td>
                </tr>
                <tr>
                    <td><strong>Fecha Devolución:</strong></td>
                    <td>{{ $solicitud->{'Fecha Dev'} ? \Carbon\Carbon::parse($solicitud->{'Fecha Dev'})->format('d/m/Y') : 'N/A' }}</td>
                    <td><strong>Fecha Cancelación:</strong></td>
                    <td>{{ $solicitud->{'Fecha Can'} ? \Carbon\Carbon::parse($solicitud->{'Fecha Can'})->format('d/m/Y') : 'N/A' }}</td>
                </tr>
            </tbody>
        </table>
        
        <!-- Información Financiera -->
        <div class="section-title">Información Financiera</div>
        <table>
            <tbody>
                <tr>
                    <td width="20%"><strong>Línea de Crédito:</strong></td>
                    <td width="30%">{{ $solicitud->{'Id Linea Credito'} ?? 'N/A' }}</td>
                    <td width="20%"><strong>Fuente Financiamiento:</strong></td>
                    <td width="30%">{{ $solicitud->{'Id Fuentefinan'} ?? 'N/A' }}</td>
                </tr>
                <tr>
                    <td><strong>Contratado USD:</strong></td>
                    <td class="text-end valor">{{ $solicitud->{'Contratado real USD'} ? number_format($solicitud->{'Contratado real USD'}, 2) : '0.00' }}</td>
                    <td><strong>Año Financiamiento:</strong></td>
                    <td>{{ $solicitud->{'añofinan'} ?? 'N/A' }}</td>
                </tr>
                <tr>
                    <td><strong>Días Oferta:</strong></td>
                    <td>{{ $solicitud->{'Dias Oferta'} ?? 'N/A' }}</td>
                    <td><strong>Asignado MUSD:</strong></td>
                    <td class="text-center">
                        @if($solicitud->{'Asignado MUSD'})
                            <span class="badge badge-success">Sí</span>
                        @else
                            <span class="badge badge-secondary">No</span>
                        @endif
                    </td>
                </tr>
                <tr>
                    <td><strong>Distribuido MUSD:</strong></td>
                    <td class="text-center">
                        @if($solicitud->{'Distribuido MUSD'})
                            <span class="badge badge-success">Sí</span>
                        @else
                            <span class="badge badge-secondary">No</span>
                        @endif
                    </td>
                    <td><strong>Pendiente Contratar:</strong></td>
                    <td class="text-center">
                        @if($solicitud->{'Pendiente Contratar'})
                            <span class="badge badge-warning">Sí</span>
                        @else
                            <span class="badge badge-success">No</span>
                        @endif
                    </td>
                </tr>
            </tbody>
        </table>
        
        <!-- Estados y Control -->
        <div class="section-title">Estados y Control</div>
        <table>
            <tbody>
                <tr>
                    <td width="20%"><strong>Devuelta:</strong></td>
                    <td width="30%" class="text-center">
                        @if($solicitud->{'Devuelta'})
                            <span class="badge badge-warning">Sí</span>
                        @else
                            <span class="badge badge-success">No</span>
                        @endif
                    </td>
                    <td width="20%"><strong>Cancelada:</strong></td>
                    <td width="30%" class="text-center">
                        @if($solicitud->{'Cancelada'})
                            <span class="badge badge-danger">Sí</span>
                        @else
                            <span class="badge badge-success">No</span>
                        @endif
                    </td>
                </tr>
                <tr>
                    <td><strong>Activo:</strong></td>
                    <td class="text-center">
                        @if($solicitud->{'act'})
                            <span class="badge badge-success">Sí</span>
                        @else
                            <span class="badge badge-secondary">No</span>
                        @endif
                    </td>
                    <td><strong>Fecha Entrada Activo:</strong></td>
                    <td>{{ $solicitud->{'Fecha entact'} ? \Carbon\Carbon::parse($solicitud->{'Fecha entact'})->format('d/m/Y') : 'N/A' }}</td>
                </tr>
                <tr>
                    <td><strong>Fecha Salida Activo:</strong></td>
                    <td>{{ $solicitud->{'fecha salact'} ? \Carbon\Carbon::parse($solicitud->{'fecha salact'})->format('d/m/Y') : 'N/A' }}</td>
                    <td><strong>Programado Exportación:</strong></td>
                    <td class="text-center">
                        @if($solicitud->{'Progexp'})
                            <span class="badge badge-success">Sí</span>
                        @else
                            <span class="badge badge-secondary">No</span>
                        @endif
                    </td>
                </tr>
            </tbody>
        </table>
        
        <!-- Información PIE y Correo -->
        <div class="section-title">Información PIE y Correo</div>
        <table>
            <tbody>
                <tr>
                    <td width="20%"><strong>PIE:</strong></td>
                    <td width="30%" class="text-center">
                        @if($solicitud->{'pie'})
                            <span class="badge badge-success">Sí</span>
                        @else
                            <span class="badge badge-secondary">No</span>
                        @endif
                    </td>
                    <td width="20%"><strong>No. Correo:</strong></td>
                    <td width="30%">{{ $solicitud->{'No correo'} ?? 'N/A' }}</td>
                </tr>
                <tr>
                    <td><strong>Fecha Sol. PIE:</strong></td>
                    <td>{{ $solicitud->{'Fecha Sol pie'} ? \Carbon\Carbon::parse($solicitud->{'Fecha Sol pie'})->format('d/m/Y') : 'N/A' }}</td>
                    <td><strong>Fecha Aprob. PIE:</strong></td>
                    <td>{{ $solicitud->{'Fecha aprob pie'} ? \Carbon\Carbon::parse($solicitud->{'Fecha aprob pie'})->format('d/m/Y') : 'N/A' }}</td>
                </tr>
                <tr>
                    <td><strong>Año Correo:</strong></td>
                    <td>{{ $solicitud->{'Añocorreo'} ?? 'N/A' }}</td>
                    <td><strong>DITEC:</strong></td>
                    <td class="text-center">
                        @if($solicitud->{'Ditec'})
                            <span class="badge badge-success">Sí</span>
                        @else
                            <span class="badge badge-secondary">No</span>
                        @endif
                    </td>
                </tr>
            </tbody>
        </table>
        
        <!-- Información Adicional -->
        <div class="section-title">Información Adicional</div>
        <table>
            <tbody>
                <tr>
                    <td width="20%"><strong>Permiso Especial:</strong></td>
                    <td width="30%" class="text-center">
                        @if($solicitud->{'Permiso esp'})
                            <span class="badge badge-success">Sí</span>
                        @else
                            <span class="badge badge-secondary">No</span>
                        @endif
                    </td>
                    <td width="20%"><strong>Fecha Último Dictamen:</strong></td>
                    <td width="30%">{{ $solicitud->{'Fecha ultimo Dictamen'} ? \Carbon\Carbon::parse($solicitud->{'Fecha ultimo Dictamen'})->format('d/m/Y') : 'N/A' }}</td>
                </tr>
            </tbody>
        </table>
        
        <!-- Observaciones -->
        @if($solicitud->{'Observ Esp'} || $solicitud->{'Observaciones'})
        <div class="section-title">Observaciones</div>
        
        @if($solicitud->{'Observ Esp'})
        <div class="observation">
            <strong>Observaciones Especialista:</strong><br>
            {{ $solicitud->{'Observ Esp'} }}
        </div>
        @endif
        
        @if($solicitud->{'Observaciones'})
        <div class="observation">
            <strong>Observaciones Generales:</strong><br>
            {{ $solicitud->{'Observaciones'} }}
        </div>
        @endif
        @endif
        
        @if(!$loop->last)
            <hr style="border-top: 1px dashed #ddd; margin: 20px 0;">
        @endif
    </div>
    @endforeach
    
    <!-- Totales generales -->
    <div style="margin-top: 30px; padding: 15px; background-color: #f8f9fa; border-radius: 5px;">
        <strong>Resumen General:</strong><br>
        • Total Registros: {{ $solicitudes->count() }}<br>
        • Activas: {{ $solicitudes->where('act', 1)->count() }}<br>
        • Canceladas: {{ $solicitudes->where('Cancelada', 1)->count() }}<br>
        • Devueltas: {{ $solicitudes->where('Devuelta', 1)->count() }}<br>
        • Pendientes de Contratar: {{ $solicitudes->where('Pendiente Contratar', 1)->count() }}<br>
        • Con PIE: {{ $solicitudes->where('pie', 1)->count() }}
    </div>
    
    <div class="footer">
        <p>Total de registros: {{ $solicitudes->count() }}</p>
        <p>Generado por: {{ auth()->user()->{'Usuario'} ?? 'Sistema' }}</p>
        <p>SCCI - Sistema de Control de Contratación e Importaciones</p>
    </div>
    
    <script>
        // Auto-print opcional (descomentar si se necesita)
        // window.onload = function() { window.print(); }
    </script>
</body>
</html>