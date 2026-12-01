<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Destinos - Impresión</title>
    <style>
        @media print {
            body { 
                font-family: Arial, sans-serif; 
                font-size: 10px; 
                line-height: 1.3;
                margin: 0;
                padding: 15px;
            }
            @page {
                size: landscape;
                margin: 15px;
            }
            .no-print { display: none !important; }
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
            margin-bottom: 15px; 
            padding-bottom: 10px;
            border-bottom: 2px solid #333;
        }
        .title { 
            font-size: 18px; 
            font-weight: bold; 
            margin-bottom: 5px;
        }
        .subtitle { 
            font-size: 14px; 
            color: #666;
            margin-bottom: 5px;
        }
        .report-info {
            font-size: 11px;
            color: #666;
            text-align: center;
            margin-bottom: 15px;
        }
        .filters { 
            margin-bottom: 15px; 
            padding: 10px; 
            background: #f5f5f5; 
            border-radius: 4px;
            border: 1px solid #ddd;
            font-size: 11px;
        }
        table { 
            width: 100%; 
            border-collapse: collapse; 
            margin-top: 10px;
            font-size: 11px;
        }
        th { 
            background-color: #f2f2f2; 
            font-weight: bold; 
            text-align: left; 
            padding: 8px 10px; 
            border: 1px solid #ddd;
            font-size: 12px;
        }
        td { 
            padding: 8px 10px; 
            border: 1px solid #ddd;
            font-size: 11px;
        }
        .footer { 
            margin-top: 25px; 
            text-align: right; 
            font-size: 10px; 
            color: #666;
            border-top: 1px solid #ddd;
            padding-top: 15px;
        }
        .text-center { text-align: center; }
        .summary {
            margin-top: 10px;
            padding: 10px;
            background-color: #f8f9fa;
            border: 1px solid #dee2e6;
            border-radius: 4px;
            font-size: 11px;
            margin-bottom: 15px;
        }
        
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
            Configuración recomendada: Orientación horizontal
        </div>
    </div>
    
    <div class="print-container">
        <div class="header">
            <div class="title">Listado de Destinos</div>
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
            <strong>Resumen:</strong> Total registros: {{ $destinations->count() }}
        </div>
        
        <table>
            <thead>
                <tr>
                    <th width="100" class="text-center">ID</th>
                    <th>Destino</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($destinations as $destination)
                <tr>
                    <td class="text-center">{{ $destination->{'Id Destino'} }}</td>
                    <td>{{ $destination->destino }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="2" style="text-align: center; padding: 20px;">
                        No hay destinos registrados
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
        
        <div class="footer">
            Total de registros: {{ $destinations->count() }}<br>
            Generado por: {{ auth()->user()->{'Usuario'} ?? auth()->user()->name ?? 'Sistema' }}<br>
            Sistema: {{ config('app.name', 'Gestión de Destinos') }}
        </div>
    </div>
</body>
</html>