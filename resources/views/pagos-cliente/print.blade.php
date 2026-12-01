<!DOCTYPE html>
<html>
<head>
    <title>Pagos por el Cliente - Impresión</title>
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
        <div class="title">Listado de Pagos por el Cliente</div>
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
                <th>Contrato Suministro</th>
                <th>No. Elemento Pago</th>
                <th>Valor MN</th>
                <th>Valor USD</th>
                <th>Observaciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse($items as $item)
            <tr>
                <td>{{ $item->Id ?? $item->id }}</td>
                <td>{{ $item->contratoSuministro->Descripcion ?? ($item->{'No Ctto Suministro'} ?? 'N/A') }}</td>
                <td>{{ $item->No_Elemento_Pago ?? $item->{'No Elemento Pago'} }}</td>
                <td>${{ number_format($item->Valor_MN ?? $item->{'Valor MN'} ?? 0, 2) }}</td>
                <td>${{ number_format($item->Valor_USD ?? $item->{'Valor USD'} ?? 0, 2) }}</td>
                <td>{{ Str::limit($item->Observaciones ?? '', 80) }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="6" style="text-align: center;">No hay datos para mostrar</td>
            </tr>
            @endforelse
        </tbody>
        @if($items->isNotEmpty())
        <tfoot>
            <tr>
                <td colspan="3" style="text-align: right;"><strong>TOTALES:</strong></td>
                <td><strong>${{ number_format($items->sum(function($item) { 
                    return $item->Valor_MN ?? $item->{'Valor MN'} ?? 0; 
                }), 2) }}</strong></td>
                <td><strong>${{ number_format($items->sum(function($item) { 
                    return $item->Valor_USD ?? $item->{'Valor USD'} ?? 0; 
                }), 2) }}</strong></td>
                <td><strong>{{ $items->count() }} registro(s)</strong></td>
            </tr>
        </tfoot>
        @endif
    </table>
    
    <div class="footer">
        Total de registros: {{ $items->count() }}<br>
        Generado por: {{ auth()->user()->{'Usuario'} ?? 'Sistema' }}
    </div>
    
    <script>
        // Auto-print on load (opcional)
        // window.onload = function() { window.print(); }
    </script>
</body>
</html>