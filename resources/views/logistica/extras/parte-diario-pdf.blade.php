<!DOCTYPE html><html><head><meta charset="UTF-8"><title>Parte Diario - SCCI</title>
<style>
@page{size:landscape;margin:1cm}body{font-family:'DejaVu Sans',Arial,sans-serif;font-size:8px}
h2{text-align:center;color:#0E7490;margin:0 0 5px;font-size:14px}
.fecha{text-align:center;color:#555;margin-bottom:10px}
table{width:100%;border-collapse:collapse}th,td{border:1px solid #999;padding:4px 3px;text-align:left}
th{background:#0E7490;color:#fff;font-size:7px}
</style></head><body>
<h2>SCCI - Parte Diario de Contenedores</h2>
<div class="fecha">Generado: {{ now()->format('d/m/Y H:i:s') }}</div>
<table><thead><tr><th>B/L</th><th>Contenedor</th><th>Tipo</th><th>Cliente</th><th>Proveedor</th><th>Arribo</th><th>Estado</th><th>Canal</th></tr></thead><tbody>
@foreach($contenedores as $c)
<tr><td>{{ $c->billOfLading->numero ?? '-' }}</td><td>{{ $c->numero }}</td><td>{{ $c->tipo ?? '-' }}</td>
<td>{{ $c->billOfLading->cliente_nombre ?? '-' }}</td><td>{{ $c->billOfLading->proveedor_nombre ?? '-' }}</td>
<td>{{ optional($c->fecha_arribo)->format('d/m/Y') }}</td><td>{{ $c->estado ?? '-' }}</td><td>{{ $c->canal_aduana ?? '-' }}</td></tr>
@endforeach
</tbody></table>
</body></html>
