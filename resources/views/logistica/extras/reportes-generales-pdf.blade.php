<!DOCTYPE html><html><head><meta charset="UTF-8"><title>SCCI - Reporte de contenedores</title>
<style>@page{size:landscape;margin:1cm}body{font-family:'DejaVu Sans',Arial,sans-serif;font-size:8px}h2{text-align:center;color:#0E7490}table{width:100%;border-collapse:collapse}th,td{border:1px solid #999;padding:3px}th{background:#0E7490;color:#fff}</style></head><body>
<h2>SCCI - Reporte de contenedores</h2>
<table><thead><tr><th>Contenedor</th><th>B/L</th><th>Cliente</th><th>Estado</th><th>Canal</th><th>Arribo</th><th>Especialista</th></tr></thead><tbody>
@foreach($items as $c)<tr><td>{{ $c->numero }}</td><td>{{ $c->billOfLading?->numero }}</td><td>{{ $c->billOfLading?->cliente_nombre }}</td><td>{{ $c->estado }}</td><td>{{ $c->canal_aduana }}</td><td>{{ optional($c->fecha_arribo)->format('d/m/Y') }}</td><td>{{ $c->billOfLading?->especialista }}</td></tr>@endforeach
</tbody></table></body></html>
