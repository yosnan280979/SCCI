<!DOCTYPE html>
<html>
<head>
    <title>Relaciones Proveedor-DITEC - Impresión</title>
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
        .badge-info { background-color: #d1ecf1; color: #0c5460; }
        .badge-secondary { background-color: #e2e3e5; color: #383d41; }
        @media print {
            .no-print { display: none; }
            .page-break { page-break-before: always; }
            body { font-size: 11px; }
            table { font-size: 10px; }
        }
        .page-break { page-break-after: always; }
        .relation-container { margin-bottom: 20px; page-break-inside: avoid; padding-bottom: 15px; }
        .relation-header { background-color: #e9ecef; padding: 10px; font-weight: bold; border-radius: 5px 5px 0 0; }
        .section-title { background-color: #f0f0f0; padding: 6px 10px; margin: 10px 0 5px 0; font-weight: bold; border-left: 4px solid #007bff; }
        .observation { background-color: #f8f9fa; padding: 8px; margin-top: 5px; border-radius: 3px; }
        .product-info { font-style: italic; color: #666; }
        .contact-info { margin-top: 3px; }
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
        <div class="title">Relaciones Proveedor - DITEC</div>
        <div class="subtitle">Fecha de generación: {{ now()->format('d/m/Y H:i:s') }}</div>
        <div class="subtitle">Total de relaciones: {{ $items->count() }}</div>
    </div>
    
    @if(!empty($filtros))
    <div class="filters">
        <strong>Filtros aplicados:</strong><br>
        @foreach($filtros as $filtro)
        • {{ $filtro }}<br>
        @endforeach
    </div>
    @endif
    
    @foreach($items as $item)
    <div class="relation-container">
        <div class="relation-header">
            Relación #{{ $item->Id ?? $item->id }}
            <span style="float: right;">
                @if($item->proveedor?->Activo)
                    <span class="badge badge-success">Proveedor Activo</span>
                @else
                    <span class="badge badge-danger">Proveedor Inactivo</span>
                @endif
            </span>
        </div>
        
        <!-- Información de DITEC -->
        <div class="section-title">Información DITEC</div>
        <table>
            <tbody>
                <tr>
                    <td width="20%"><strong>ID Relación:</strong></td>
                    <td width="30%">{{ $item->Id ?? $item->id }}</td>
                    <td width="20%"><strong>Número DITEC:</strong></td>
                    <td width="30%">{{ $item->ditec?->{'No DITEC'} ?? 'N/A' }}</td>
                </tr>
                <tr>
                    <td><strong>Producto DITEC:</strong></td>
                    <td colspan="3">{{ $item->ditec?->Producto ?? 'N/A' }}</td>
                </tr>
                <tr>
                    <td><strong>Fabricante:</strong></td>
                    <td colspan="3">{{ $item->ditec?->Fabricante ?? 'N/A' }}</td>
                </tr>
            </tbody>
        </table>
        
        <!-- Información del Proveedor -->
        <div class="section-title">Información del Proveedor</div>
        <table>
            <tbody>
                <tr>
                    <td width="20%"><strong>Proveedor:</strong></td>
                    <td width="30%">{{ $item->proveedor?->Proveedor ?? 'N/A' }}</td>
                    <td width="20%"><strong>País:</strong></td>
                    <td width="30%">{{ $item->proveedor?->{'País'} ?? 'N/A' }}</td>
                </tr>
                <tr>
                    <td><strong>Código Proveedor:</strong></td>
                    <td>{{ $item->proveedor?->{'Codigo Proveedor'} ?? 'N/A' }}</td>
                    <td><strong>Código MINCEX:</strong></td>
                    <td>{{ $item->proveedor?->{'Codigo MINCEX'} ?? 'N/A' }}</td>
                </tr>
                <tr>
                    <td><strong>Tipo de Proveedor:</strong></td>
                    <td>{{ $item->proveedor?->{'Tipo de Proveedor'} ?? 'N/A' }}</td>
                    <td><strong>Estado:</strong></td>
                    <td class="text-center">
                        @if($item->proveedor?->Activo)
                            <span class="badge badge-success">Activo</span>
                        @else
                            <span class="badge badge-danger">Inactivo</span>
                        @endif
                    </td>
                </tr>
                <tr>
                    <td><strong>Fecha Creación:</strong></td>
                    <td>{{ $item->proveedor?->{'created_at'} ? \Carbon\Carbon::parse($item->proveedor->{'created_at'})->format('d/m/Y') : 'N/A' }}</td>
                    <td><strong>Oficina en Cuba:</strong></td>
                    <td class="text-center">
                        @if($item->proveedor?->{'Oficina Cuba'})
                            <span class="badge badge-info">Sí</span>
                        @else
                            <span class="badge badge-secondary">No</span>
                        @endif
                    </td>
                </tr>
            </tbody>
        </table>
        
        <!-- Información de Contacto -->
        <div class="section-title">Información de Contacto</div>
        <table>
            <tbody>
                <tr>
                    <td width="20%"><strong>Contacto:</strong></td>
                    <td width="30%">{{ $item->proveedor?->Contacto ?? 'N/A' }}</td>
                    <td width="20%"><strong>Teléfono:</strong></td>
                    <td width="30%">{{ $item->proveedor?->{'Teléfono Proveedor'} ?? 'N/A' }}</td>
                </tr>
                <tr>
                    <td><strong>Email:</strong></td>
                    <td>{{ $item->proveedor?->{'e-mail'} ?? 'N/A' }}</td>
                    <td><strong>Correo Electrónico:</strong></td>
                    <td>{{ $item->proveedor?->Correo ?? 'N/A' }}</td>
                </tr>
                <tr>
                    <td><strong>Dirección Proveedor:</strong></td>
                    <td colspan="3">{{ $item->proveedor?->{'Direccion Proveedor'} ?? 'N/A' }}</td>
                </tr>
                <tr>
                    <td><strong>Dirección Cuba:</strong></td>
                    <td colspan="3">{{ $item->proveedor?->{'Direccion Cuba'} ?? 'N/A' }}</td>
                </tr>
            </tbody>
        </table>
        
        <!-- Información Adicional del Proveedor -->
        <div class="section-title">Información Adicional</div>
        <table>
            <tbody>
                <tr>
                    <td width="20%"><strong>Sitio Web:</strong></td>
                    <td width="30%">{{ $item->proveedor?->{'Sitio Web'} ?? 'N/A' }}</td>
                    <td width="20%"><strong>Productos/Servicios:</strong></td>
                    <td width="30%">{{ $item->proveedor?->Productos ?? 'N/A' }}</td>
                </tr>
                <tr>
                    <td><strong>Fecha Contrato:</strong></td>
                    <td>{{ $item->proveedor?->{'Fecha CC'} ? \Carbon\Carbon::parse($item->proveedor->{'Fecha CC'})->format('d/m/Y') : 'N/A' }}</td>
                    <td><strong>Vigencia Contrato:</strong></td>
                    <td>{{ $item->proveedor?->{'Vigencia CC'} ? \Carbon\Carbon::parse($item->proveedor->{'Vigencia CC'})->format('d/m/Y') : 'N/A' }}</td>
                </tr>
                <tr>
                    <td><strong>Registro Mercantil:</strong></td>
                    <td>{{ $item->proveedor?->{'Registro Mercantil'} ?? 'N/A' }}</td>
                    <td><strong>Capital Social:</strong></td>
                    <td class="text-end">{{ $item->proveedor?->{'Capital Social'} ? number_format($item->proveedor->{'Capital Social'}, 2) : '0.00' }}</td>
                </tr>
            </tbody>
        </table>
        
        @if(!$loop->last)
            <hr style="border-top: 1px dashed #ddd; margin: 20px 0;">
        @endif
    </div>
    @endforeach
    
    <!-- Totales generales -->
    <div style="margin-top: 30px; padding: 15px; background-color: #f8f9fa; border-radius: 5px;">
        <strong>Resumen General:</strong><br>
        • Total Relaciones: {{ $items->count() }}<br>
        • Proveedores Activos: {{ $items->where('proveedor.Activo', 1)->count() }}<br>
        • Proveedores Inactivos: {{ $items->where('proveedor.Activo', 0)->count() }}<br>
        • DITECs Únicos: {{ $items->pluck('ditec.No DITEC')->filter()->unique()->count() }}<br>
        • Proveedores Únicos: {{ $items->pluck('proveedor.Proveedor')->filter()->unique()->count() }}
    </div>
    
    <div class="footer">
        <p>Total de relaciones: {{ $items->count() }}</p>
        <p>Generado por: {{ auth()->user()->{'Usuario'} ?? auth()->user()->name ?? 'Sistema' }}</p>
        <p>SCCI - Sistema de Control de Contratación e Importaciones</p>
    </div>
    
    <script>
        // Auto-print opcional (descomentar si se necesita)
        // window.onload = function() { window.print(); }
    </script>
</body>
</html>