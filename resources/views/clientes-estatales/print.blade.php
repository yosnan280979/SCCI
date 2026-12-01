<!DOCTYPE html>
<html>
<head>
    <title>Clientes Estatales - Impresión</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 11px; color: #000; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #333; padding-bottom: 10px; }
        .title { font-size: 18px; font-weight: bold; text-transform: uppercase; }
        .subtitle { font-size: 12px; color: #555; }
        .filters { margin-bottom: 15px; padding: 10px; background: #f5f5f5; border-radius: 5px; font-size: 9px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #000; padding: 4px; text-align: left; vertical-align: top; font-size: 8px; }
        th { background-color: #f0f0f0; font-weight: bold; text-transform: uppercase; }
        .footer { margin-top: 30px; text-align: right; font-size: 9px; color: #666; }
        @media print {
            .no-print { display: none; }
            .page-break { page-break-before: always; }
        }
    </style>
</head>
<body>
    <div class="no-print" style="text-align:center; margin-bottom:20px;">
        <button onclick="window.print()" style="padding:10px 20px; background:#007bff; color:white; border:none; border-radius:5px; cursor:pointer;">🖨️ Imprimir</button>
        <button onclick="window.close()" style="padding:10px 20px; background:#6c757d; color:white; border:none; border-radius:5px; cursor:pointer;">✖️ Cerrar</button>
    </div>

    <div class="header">
        <div class="title">Listado de Clientes Estatales</div>
        <div class="subtitle">Fecha de impresión: {{ now()->format('d/m/Y H:i:s') }}</div>
        <div class="subtitle">Usuario: {{ auth()->user()->{'Nombre completo'} ?? 'Sistema' }}</div>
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
                <th>No. Cons.</th>
                <th>No. Bases Gen.</th>
                <th>Ministerio</th>
                <th>Empresa</th>
                <th>NIT / REEUP</th>
                <th>Resolución Creación</th>
                <th>Dirección</th>
                <th>Teléfono</th>
                <th>Director</th>
                <th>Resolución Director</th>
                <th>Email</th>
                <th>Cuentas Bancarias</th>
                <th>Convenios</th>
                <th>2020</th>
                <th>2021</th>
                <th>2022</th>
                <th>2023</th>
                <th>2024</th>
                <th>2025</th>
                <th>2026</th>
            </tr>
        </thead>
        <tbody>
            @forelse($items as $item)
                <tr>
                    <td>{{ $item->no_cons }}</td>
                    <td>{{ $item->no_bases_generales }}</td>
                    <td>{{ $item->ministerio }}</td>
                    <td><strong>{{ $item->nombre_empresa }}</strong></td>
                    <td>{{ $item->codigo_reeup }}</td>
                    <td>{{ $item->resolucion_creacion }}</td>
                    <td>{{ $item->direccion }}</td>
                    <td>{{ $item->telefono }}</td>
                    <td>{{ $item->director }}</td>
                    <td>{{ $item->resolucion_director }}</td>
                    <td>{{ $item->email }}</td>
                    <td>{{ $item->cuentas_bancarias }}</td>
                    <td>{{ $item->convenios }}</td>
                    <td>{{ $item->anio_2020 }}</td>
                    <td>{{ $item->anio_2021 }}</td>
                    <td>{{ $item->anio_2022 }}</td>
                    <td>{{ $item->anio_2023 }}</td>
                    <td>{{ $item->anio_2024 }}</td>
                    <td>{{ $item->anio_2025 }}</td>
                    <td>{{ $item->anio_2026 }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="20" style="text-align:center; padding:20px;">No hay datos para mostrar</td>
                </tr>
            @endforelse
        </tbody>
        <tfoot>
            <tr>
                <td colspan="20" style="text-align:right; font-size:9px;">
                    Total de registros: {{ $items->count() }}
                </td>
            </tr>
        </tfoot>
    </table>
</body>
</html>