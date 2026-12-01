<!DOCTYPE html><html><head><meta charset="UTF-8"><title>SCCI · {{ $title }}</title>
<style>@page{size:landscape;margin:0.8cm}body{font-family:'DejaVu Sans',Arial,sans-serif;font-size:7px}h2{text-align:center;color:#0E7490;margin:0 0 8px}table{width:100%;border-collapse:collapse}th,td{border:1px solid #999;padding:2px}th{background:#0E7490;color:#fff;font-size:6px}</style></head><body>
<h2>SCCI - {{ $title }}</h2>
<table><thead><tr>@foreach($cols as $c)<th>{{ str_replace('_',' ',$c) }}</th>@endforeach</tr></thead>
<tbody>@foreach($data as $row)<tr>@foreach($row as $v)<td>{{ $v ?? '-' }}</td>@endforeach</tr>@endforeach</tbody></table>
</body></html>
