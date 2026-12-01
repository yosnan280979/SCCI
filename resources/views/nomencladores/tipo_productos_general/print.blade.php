<!DOCTYPE html>
<html>
<head>
    <title>Tipos de Producto General - Impresión</title>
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
        <div class="title">Listado de Tipos de Producto General</div>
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
                <th>Tipo Producto General</th>
                <th>Grupo</th>
                <th>Arancel USD</th>
                <th>Arancel CUP</th>
            </tr>
        </thead>
        <tbody>
            @forelse($tipoProductosGenerales as $tipoProducto)
            <tr>
                <td>{{ $tipoProducto->IdTipoprodg }}</td>
                <td>{{ $tipoProducto->{'Tipo Prod general'} }}</td>
                <td>{{ $tipoProducto->Grupo }}</td>
                <td>{{ number_format($tipoProducto->{'Arancel USD'} ?? 0, 2) }}</td>
                <td>{{ number_format($tipoProducto->{'Arancel CUP'} ?? 0, 2) }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="5" style="text-align: center;">No hay datos para mostrar</td>
            </tr>
            @endforelse
        </tbody>
        @if($tipoProductosGenerales->isNotEmpty())
        <tfoot>
            <tr>
                <td colspan="3" style="text-align: right;"><strong>Totales:</strong></td>
                <td><strong>{{ number_format($tipoProductosGenerales->sum('Arancel USD'), 2) }}</strong></td>
                <td><strong>{{ number_format($tipoProductosGenerales->sum('Arancel CUP'), 2) }}</strong></td>
            </tr>
        </tfoot>
        @endif
    </table>
    
    <div class="footer">
        Total de registros: {{ $tipoProductosGenerales->count() }}<br>
        Generado por: {{ auth()->user()->{'Usuario'} ?? 'Sistema' }}
    </div>
    
    <script>
        // Auto-print on load (optional)
        // window.onload = function() { window.print(); }
    </script>
</body>
</html>