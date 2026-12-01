<!DOCTYPE html>
<html>
<head>
    <title>Descripción de Contratos - Impresión</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; }
        .header { text-align: center; margin-bottom: 20px; }
        .title { font-size: 18px; font-weight: bold; }
        .subtitle { font-size: 14px; color: #666; }
        .filters { margin-bottom: 15px; padding: 10px; background: #f5f5f5; border-radius: 5px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th { background-color: #f2f2f2; font-weight: bold; text-align: left; padding: 8px; border: 1px solid #ddd; }
        td { padding: 8px; border: 1px solid #ddd; }
        .footer { margin-top: 30px; text-align: right; font-size: 10px; color: #666; }
        .totals { margin-top: 15px; padding: 10px; background: #e9f7ef; border-radius: 5px; }
        @media print {
            .no-print { display: none; }
            .page-break { page-break-before: always; }
        }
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
        <div class="title">Listado de Descripción de Contratos</div>
        <div class="subtitle">Fecha de generación: {{ now()->format('d/m/Y H:i:s') }}</div>
    </div>
    
    @if(!empty($filtros))
    <div class="filters">
        <strong>Filtros aplicados:</strong><br>
        @foreach($filtros as $filtro)
        • {{ $filtro }}<br>
        @endforeach
    </div>
    @endif
    
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Solicitud</th>
                <th>Contrato</th>
                <th>Producto</th>
                <th>UM</th>
                <th>Cantidad</th>
                <th>Precio USD</th>
                <th>Precio Mon Prov</th>
                <th>Moneda</th>
            </tr>
        </thead>
        <tbody>
            @forelse($descripcionContratos as $item)
            <tr>
                <td>{{ $item->Id }}</td>
                <td>{{ $item->solicitud?->{'No Solicitud'} ?? 'N/A' }}</td>
                <td>{{ $item->contrato?->{'No Ctto'} ?? 'N/A' }}</td>
                <td>{{ $item->Producto }}</td>
                <td>{{ $item->UM }}</td>
                <td>{{ $item->Cantidad ? number_format($item->Cantidad, 2) : '0.00' }}</td>
                <td>{{ $item->{'Precio USD'} ? '$' . number_format($item->{'Precio USD'}, 2) : '$0.00' }}</td>
                <td>{{ $item->{'Precio Mon Prov'} ? number_format($item->{'Precio Mon Prov'}, 2) : '0.00' }}</td>
                <td>{{ $item->moneda?->Moneda ?? 'N/A' }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="9" style="text-align: center;">No hay datos para mostrar</td>
            </tr>
            @endforelse
        </tbody>
        @if($descripcionContratos->isNotEmpty())
        <tfoot>
            <tr>
                <td colspan="5" style="text-align: right; font-weight: bold;">Totales:</td>
                <td style="font-weight: bold;">{{ $totalCantidad }}</td>
                <td style="font-weight: bold;">${{ number_format($totalPrecioUSD, 2) }}</td>
                <td colspan="2"></td>
            </tr>
        </tfoot>
        @endif
    </table>
    
    <div class="footer">
        Total de registros: {{ $descripcionContratos->count() }}<br>
        Generado por: {{ auth()->user()->{'Usuario'} ?? 'Sistema' }}
    </div>
    
    <script>
        // Auto-print on load (opcional)
        // window.onload = function() { window.print(); }
    </script>
</body>
</html>