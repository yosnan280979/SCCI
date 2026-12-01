<!DOCTYPE html>
<html>
<head>
    <title>Tipo Producto vs Proveedor - Impresión</title>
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
        .fallback { color: #888; font-style: italic; }
        @media print {
            .no-print { display: none; }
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
        <div class="title">Listado de Relaciones Tipo Producto-Proveedor</div>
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
                <th>ID Tipo Producto</th>
                <th>Tipo Producto</th>
                <th>ID Proveedor</th>
                <th>Proveedor</th>
                <th>Datos / Contacto</th>
            </tr>
        </thead>
        <tbody>
            @forelse($items as $item)
            <tr>
                <td>{{ $item->{'Id Tipo Producto'} }}</td>
                <td>{{ $item->tipoProducto?->{'Tipo Producto'} ?? 'N/A' }}</td>
                <td>{{ $item->{'Id Proveedor'} }}</td>
                <td>{{ $item->proveedor?->Proveedor ?? 'N/A' }}</td>
                <td class="{{ $item->tiene_datos_reales ? '' : 'fallback' }}">
                    {{ $item->datos_con_fallback }}
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" style="text-align: center;">No hay datos para mostrar</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Total de registros: {{ $items->count() }}<br>
        Generado por: {{ auth()->user()->{'Usuario'} ?? 'Sistema' }}
    </div>

    <script>
        // Auto-print opcional
        // window.onload = function() { window.print(); }
    </script>
</body>
</html>