<!DOCTYPE html>
<html>
<head>
    <title>Clientes FGNE - Impresión</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 9px; color: #000; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #333; padding-bottom: 10px; }
        .title { font-size: 18px; font-weight: bold; text-transform: uppercase; }
        .subtitle { font-size: 11px; color: #555; }
        .filters { margin-bottom: 15px; padding: 10px; background: #f5f5f5; border-radius: 5px; font-size: 8px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #000; padding: 3px; text-align: left; vertical-align: top; font-size: 7px; }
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
        <div class="title">Listado de Clientes FGNE</div>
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
                <th>No. Reg.</th>
                <th>Cód. FGNE</th>
                <th>Nombre</th>
                <th>NIT</th>
                <th>Objeto Social</th>
                <th>Dirección</th>
                <th>Teléfonos</th>
                <th>Email</th>
                <th>Representación</th>
                <th>CI Rep.</th>
                <th>Cta MN</th>
                <th>Cta USD</th>
                <th>Cta MLC</th>
                <th>Sucursal Banco</th>
                <th>Ficha</th>
                <th>Actualiz. (1)</th>
                <th>Actualiz. (2)</th>
                <th>Bases Grales.</th>
                <th>Fecha Ref.</th>
                <th>Actualiz. Ref.</th>
                <th>Actualiz. Ref. 2</th>
                <th>Ctto. Consig.</th>
                <th>Fecha Ctto. Consig.</th>
                <th>Ctto. In Bond</th>
                <th>Fecha Ctto. In Bond</th>
            </tr>
        </thead>
        <tbody>
            @forelse($items as $item)
            <tr>
                <td>{{ $item->no_registro }}</td>
                <td>{{ $item->fgne_codigo }}</td>
                <td><strong>{{ $item->nombre }}</strong></td>
                <td>{{ $item->codigo_nit }}</td>
                <td>{{ $item->objeto_social }}</td>
                <td>{{ $item->direccion }}</td>
                <td>{{ $item->telefonos }}</td>
                <td>{{ $item->email }}</td>
                <td>{{ $item->representacion }}</td>
                <td>{{ $item->ci_representante }}</td>
                <td>{{ $item->cuenta_mn }}</td>
                <td>{{ $item->cuenta_usd }}</td>
                <td>{{ $item->cuenta_mlc }}</td>
                <td>{{ $item->sucursal_banco }}</td>
                <td>{{ $item->ficha }}</td>
                <td>{{ optional($item->actualiz_fecha)->format('d/m/Y') }}</td>
                <td>{{ optional($item->actualiz_fecha2)->format('d/m/Y') }}</td>
                <td>{{ $item->bases_generales }}</td>
                <td>{{ $item->fecha_referencia }}</td>
                <td>{{ $item->actualizacion_referencia }}</td>
                <td>{{ $item->actualizacion_referencia2 }}</td>
                <td>{{ $item->ctto_consignacion }}</td>
                <td>{{ optional($item->fecha_ctto_consignacion)->format('d/m/Y') }}</td>
                <td>{{ $item->ctto_in_bond }}</td>
                <td>{{ optional($item->fecha_ctto_in_bond)->format('d/m/Y') }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="25" style="text-align:center; padding:20px;">No hay datos para mostrar</td>
            </tr>
            @endforelse
        </tbody>
        <tfoot>
            <tr>
                <td colspan="25" style="text-align:right; font-size:9px;">
                    Total de registros: {{ $items->count() }}
                </td>
            </tr>
        </tfoot>
    </table>
</body>
</html>