<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Relaciones Proveedor - Empresa Importadora - Impresión</title>
    <style>
        @media print {
            body { 
                font-family: Arial, sans-serif; 
                font-size: 10px; 
                line-height: 1.3;
                margin: 0;
                padding: 10px;
            }
            .no-print { display: none !important; }
            @page {
                size: landscape;
                margin: 0.5cm;
            }
        }
        
        @media screen {
            body { 
                font-family: Arial, sans-serif; 
                font-size: 12px; 
                line-height: 1.4;
                margin: 20px;
                padding: 20px;
                background-color: #f5f5f5;
            }
            .print-container {
                background-color: white;
                padding: 20px;
                border-radius: 8px;
                box-shadow: 0 0 10px rgba(0,0,0,0.1);
                max-width: 100%;
                overflow-x: auto;
            }
        }
        
        body { 
            font-family: Arial, sans-serif; 
            font-size: 10px; 
            line-height: 1.3;
        }
        
        .header { 
            text-align: center; 
            margin-bottom: 10px; 
            padding-bottom: 8px;
            border-bottom: 2px solid #333;
        }
        .title { 
            font-size: 16px; 
            font-weight: bold; 
            margin-bottom: 3px;
        }
        .subtitle { 
            font-size: 12px; 
            color: #666;
            margin-bottom: 3px;
        }
        .report-info {
            font-size: 10px;
            color: #666;
            text-align: center;
            margin-bottom: 10px;
        }
        .filters { 
            margin-bottom: 10px; 
            padding: 8px; 
            background: #f5f5f5; 
            border-radius: 3px;
            border: 1px solid #ddd;
            font-size: 9px;
        }
        table { 
            width: 100%; 
            border-collapse: collapse; 
            margin-top: 8px;
            font-size: 9px;
        }
        th { 
            background-color: #f2f2f2; 
            font-weight: bold; 
            text-align: left; 
            padding: 6px 7px; 
            border: 1px solid #ddd;
            font-size: 10px;
        }
        td { 
            padding: 5px 6px; 
            border: 1px solid #ddd;
            font-size: 9px;
            vertical-align: top;
        }
        .footer { 
            margin-top: 15px; 
            text-align: right; 
            font-size: 9px; 
            color: #666;
            border-top: 1px solid #ddd;
            padding-top: 10px;
        }
        .summary {
            margin-top: 8px;
            padding: 8px;
            background-color: #f8f9fa;
            border: 1px solid #dee2e6;
            border-radius: 3px;
            font-size: 9px;
            margin-bottom: 10px;
        }
        .wrap { white-space: normal; }
        
        .print-actions {
            text-align: center;
            margin-bottom: 20px;
            padding: 15px;
            background-color: #f8f9fa;
            border-radius: 5px;
            border: 1px solid #dee2e6;
        }
        
        .btn-print, .btn-close {
            padding: 10px 20px;
            margin: 0 10px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
            font-weight: bold;
        }
        
        .btn-print {
            background: #007bff;
            color: white;
        }
        
        .btn-close {
            background: #6c757d;
            color: white;
        }
        
        .page-info {
            text-align: center;
            font-size: 11px;
            color: #666;
            margin-top: 10px;
            font-style: italic;
        }
    </style>
</head>
<body>
    <div class="no-print print-actions">
        <button onclick="window.print()" class="btn-print">🖨️ Imprimir</button>
        <button onclick="window.close()" class="btn-close">✖️ Cerrar</button>
        <div class="page-info">
            Configuración recomendada: Orientación horizontal y márgenes reducidos
        </div>
    </div>
    
    <div class="print-container">
        <div class="header">
            <div class="title">Relaciones Proveedor - Empresa Importadora</div>
            <div class="subtitle">Empresa: {{ config('app.name', 'Sistema') }}</div>
            <div class="report-info">
                Fecha de generación: {{ now()->format('d/m/Y H:i:s') }}
            </div>
        </div>
        
        @if(!empty($filtros))
        <div class="filters">
            <strong>Filtros aplicados:</strong><br>
            @foreach($filtros as $filtro)
            • {{ $filtro }}<br>
            @endforeach
        </div>
        @endif

        <div class="summary">
            <strong>Resumen:</strong> 
            Total registros: {{ $relaciones->count() }}
        </div>
        
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Proveedor (ID)</th>
                    <th>Empresa Importadora (ID)</th>
                </tr>
            </thead>
            <tbody>
                @forelse($relaciones as $relacion)
                <tr>
                    <td>{{ $relacion->Id }}</td>
                    <td>
                        {{ $relacion->proveedor?->Proveedor ?? '---' }}
                        @if($relacion->Id_Proveedor)
                            <br><small>ID: {{ $relacion->Id_Proveedor }}</small>
                        @endif
                    </td>
                    <td>
                        {{ $relacion->empresaImportadora?->{'Empresa Importadora'} ?? '---' }}
                        @if($relacion->Id_EmpresaImportadora)
                            <br><small>ID: {{ $relacion->Id_EmpresaImportadora }}</small>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="3" style="text-align: center; padding: 15px;">
                        No hay datos para mostrar
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
        
        <div class="footer">
            Total de registros: {{ $relaciones->count() }}<br>
            Generado por: {{ auth()->user()->{'Usuario'} ?? auth()->user()->name ?? 'Sistema' }}<br>
            Sistema: {{ config('app.name', 'Gestión de Relaciones') }}
        </div>
    </div>
</body>
</html>