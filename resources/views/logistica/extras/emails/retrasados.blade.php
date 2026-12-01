<h3>Contenedores con más de 15 días en aduana</h3>
<table border="1" cellpadding="4"><thead><tr><th>Contenedor</th><th>B/L</th><th>Cliente</th><th>Arribo</th><th>Estado</th></tr></thead><tbody>
@foreach($contenedores as $c)<tr><td>{{ $c->numero }}</td><td>{{ $c->billOfLading?->numero }}</td><td>{{ $c->billOfLading?->cliente?->nombre }}</td><td>{{ optional($c->fecha_arribo)->format('d/m/Y') }}</td><td>{{ $c->estado }}</td></tr>@endforeach
</tbody></table>
