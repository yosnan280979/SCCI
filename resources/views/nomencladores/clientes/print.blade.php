<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Clientes - Impresión</title>
    <style>
        @media print {
            body { 
                font-family: Arial, sans-serif; 
                font-size: 9px; 
                line-height: 1.3;
                margin: 0;
                padding: 10px;
            }
            .no-print { display: none !important; }
            @page {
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
            font-size: 9px; 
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
            padding: 6px 8px; 
            border: 1px solid #ddd;
            font-size: 10px;
        }
        td { 
            padding: 5px 7px; 
            border: 1px solid #ddd;
            font-size: 9px;
        }
        .text-center { text-align: center; }
        .badge-yes { 
            background-color: #28a745; 
            color: white; 
            padding: 2px 6px; 
            border-radius: 3px;
            font-size: 9px;
            display: inline-block;
        }
        .badge-no { 
            background-color: #6c757d; 
            color: white; 
            padding: 2px 6px; 
            border-radius: 3px;
            font-size: 9px;
            display: inline-block;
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
        .nowrap { white-space: nowrap; }
        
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
    </style>
</head>
<body>
    <div class="no-print print-actions">
        <button onclick="window.print()" class="btn-print">🖨️ Imprimir</button>
        <button onclick="window.close()" class="btn-close">✖️ Cerrar</button>
    </div>
    
    <div class="print-container">
        <div class="header">
            <div class="title">Listado de Clientes</div>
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
            Total registros: {{ $clientes->count() }} | 
            Con bases: {{ $clientes->where('Bases Presentadas', 1)->count() }} | 
            Sin bases: {{ $clientes->where('Bases Presentadas', 0)->count() }}
        </div>
        
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Cliente</th>
                    <th>OSDE</th>
                    <th class="text-center">Bases Presentadas</th>
                    <th>Fecha Bases</th>
                </tr>
            </thead>
            <tbody>
                @forelse($clientes as $cliente)
                <tr>
                    <td>{{ $cliente->{'Id Cliente'} }}</td>
                    <td>{{ $cliente->Cliente }}</td>
                    <td>{{ $cliente->osde ? $cliente->osde->OSDE : 'N/A' }}</td>
                    <td class="text-center">
                        @if($cliente->{'Bases Presentadas'})
                            <span class="badge-yes">Sí</span>
                        @else
                            <span class="badge-no">No</span>
                        @endif
                    </td>
                    <td class="nowrap">{{ $cliente->{'Fecha Bases'} ? \Carbon\Carbon::parse($cliente->{'Fecha Bases'})->format('d/m/Y') : 'N/A' }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" style="text-align: center; padding: 15px;">
                        No hay datos para mostrar
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
        
        <div class="footer">
            Total de registros: {{ $clientes->count() }}<br>
            Generado por: {{ auth()->user()->{'Usuario'} ?? auth()->user()->name ?? 'Sistema' }}<br>
            Sistema: {{ config('app.name', 'Gestión de Clientes') }}
        </div>
    </div>
</body>
</html>