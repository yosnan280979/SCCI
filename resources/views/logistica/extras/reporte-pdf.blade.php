<!DOCTYPE html><html><head><meta charset="UTF-8"><title>Reporte CSV - SCCI</title>
<style>@page{size:landscape;margin:1cm}body{font-family:'DejaVu Sans',Arial,sans-serif;font-size:8px}h2{text-align:center;color:#0E7490}table{width:100%;border-collapse:collapse}th,td{border:1px solid #999;padding:3px}th{background:#0E7490;color:#fff}</style></head><body>
<h2>SCCI - Reporte CSV {{ $reporte->fecha_reporte }}</h2><p>Contenedores: {{ $total }} (se muestran {{ $contenedores->count() }})</p>
<table><thead><tr><th>Contenedor</th><th>Categoría</th><th>Importador</th><th>Días</th><th>Organismo</th><th>Naviera</th></tr></thead><tbody>
@foreach($contenedores as $c)
<tr><td>{{ $c->numero }}</td><td>{{ $c->categoria }}</td><td>{{ $c->importador }}</td><td>{{ $c->total_dias }}</td><td>{{ $c->organismo }}</td><td>{{ $c->naviera }}</td></tr>
@endforeach
</tbody></table></body></html>
