<!DOCTYPE html>
<html>
<head>
    <title>DITEC - Impresión</title>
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
        <div class="title">Listado de DITEC</div>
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
                <th>No DITEC</th>
                <th>Producto</th>
                <th>Fabricante</th>
                <th>Id País</th>
                <th>Renueva</th>
                <th>Fecha Otorgamiento</th>
                <th>Vencido</th>
                <th>En Renovación</th>
                <th>Suministrador</th>
            </tr>
        </thead>
        <tbody>
            @forelse($ditecs as $ditec)
            <tr>
                <td>{{ $ditec->{'Id Ditec'} }}</td>
                <td>{{ $ditec->{'No DITEC'} }}</td>
                <td>{{ $ditec->{'Producto'} }}</td>
                <td>{{ $ditec->{'Fabricante'} }}</td>
                <td>{{ $ditec->{'Id País'} }}</td>
                <td>{{ $ditec->Renueva ? 'Sí' : 'No' }}</td>
                <td>{{ $ditec->{'Fecha Otorgamiento'} ? \Carbon\Carbon::parse($ditec->{'Fecha Otorgamiento'})->format('d/m/Y') : '' }}</td>
                <td>{{ $ditec->Vencido ? 'Sí' : 'No' }}</td>
                <td>{{ $ditec->{'En renovacion'} ? 'Sí' : 'No' }}</td>
                <td>{{ $ditec->{'Suministrador'} }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="10" style="text-align: center;">No hay datos para mostrar</td>
            </tr>
            @endforelse
        </tbody>
    </table>
    
    <div class="footer">
        Total de registros: {{ $ditecs->count() }}<br>
        Generado por: {{ auth()->user()->{'Usuario'} ?? 'Sistema' }}
    </div>
</body>
</html>