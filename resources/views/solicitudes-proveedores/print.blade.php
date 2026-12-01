<!DOCTYPE html>
<html>
<head>
    <title>Solicitudes Proveedores - Impresión</title>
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
        <div class="title">Listado de Solicitudes Proveedores</div>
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
                <th>Id Solicitud</th>
                <th>Id Proveedor</th>
                <th>Respuesta</th>
                <th>Fecha Oferta</th>
                <th>Seleccionado</th>
                <th>Id Ctto</th>
                <th>Observaciones</th>
                <th>Id Tipo Producto</th>
                <th>Id Tipo Respuesta</th>
                <th>Fecha Dictec</th>
            </tr>
        </thead>
        <tbody>
            @forelse($solicitudes as $solicitud)
            <tr>
                <td>{{ $solicitud->Id }}</td>
                <td>{{ $solicitud->{'Id Solicitud'} }}</td>
                <td>{{ $solicitud->{'Id Proveedor'} }}</td>
                <td>{{ $solicitud->Respuesta ? 'Sí' : 'No' }}</td>
                <td>{{ $solicitud->{'Fecha Oferta'} ? \Carbon\Carbon::parse($solicitud->{'Fecha Oferta'})->format('d/m/Y') : '' }}</td>
                <td>{{ $solicitud->Selecionado ? 'Sí' : 'No' }}</td>
                <td>{{ $solicitud->{'Id Ctto'} ?? '' }}</td>
                <td>{{ $solicitud->Observaciones ?? '' }}</td>
                <td>{{ $solicitud->{'Id Tipo Producto'} ?? '' }}</td>
                <td>{{ $solicitud->{'Id Tipo Respuesta'} ?? '' }}</td>
                <td>{{ $solicitud->{'Fecha Dictec'} ? \Carbon\Carbon::parse($solicitud->{'Fecha Dictec'})->format('d/m/Y') : '' }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="11" style="text-align: center;">No hay datos para mostrar</td>
            </tr>
            @endforelse
        </tbody>
    </table>
    
    <div class="footer">
        Total de registros: {{ $solicitudes->count() }}<br>
        Generado por: {{ auth()->user()->{'Usuario'} ?? 'Sistema' }}
    </div>
</body>
</html>