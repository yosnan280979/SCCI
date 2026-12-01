<!DOCTYPE html>
<html>
<head>
    <title>Salidas al Mercado - Impresión</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; }
        .header { text-align: center; margin-bottom: 20px; }
        .title { font-size: 18px; font-weight: bold; }
        .subtitle { font-size: 14px; color: #666; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th { background-color: #f2f2f2; font-weight: bold; text-align: left; padding: 8px; border: 1px solid #ddd; }
        td { padding: 8px; border: 1px solid #ddd; }
        .footer { margin-top: 30px; text-align: right; font-size: 10px; color: #666; }
        @media print { .no-print { display: none; } }
    </style>
</head>
<body>
    <div class="no-print" style="text-align: center; margin-bottom: 20px;">
        <button onclick="window.print()" style="padding: 10px 20px; background: #007bff; color: white; border: none; border-radius: 5px; cursor: pointer;">🖨️ Imprimir</button>
        <button onclick="window.close()" style="padding: 10px 20px; background: #6c757d; color: white; border: none; border-radius: 5px; cursor: pointer;">✖️ Cerrar</button>
    </div>

    <div class="header">
        <div class="title">Listado de Salidas al Mercado</div>
        <div class="subtitle">Generado: {{ now()->format('d/m/Y H:i:s') }}</div>
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Usuario</th>
                <th>No. Solicitud</th>
                <th>Año</th>
                <th>Tipo Producto</th>
                <th>Proveedor</th>
                <th>Momento</th>
            </tr>
        </thead>
        <tbody>
            @forelse($items as $item)
            <tr>
                <td>{{ $item->Id }}</td>
                <td>{{ $item->user->{'Nombre completo'} ?? $item->Usuario }}</td>
                <td>{{ $item->{'No Solicitud'} }}</td>
                <td>{{ $item->añosol }}</td>
                {{-- ✅ Accessors robustos --}}
                <td>{{ $item->tipo_producto_nombre }}</td>
                <td>{{ $item->proveedor_nombre }}</td>
                <td>{{ $item->Momento ? \Carbon\Carbon::parse($item->Momento)->format('d/m/Y H:i') : '' }}</td>
            </tr>
            @empty
            <tr><td colspan="7" style="text-align: center;">Sin datos</td></tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">Total: {{ $items->count() }} registros</div>
</body>
</html>