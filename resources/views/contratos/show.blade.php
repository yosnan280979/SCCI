@extends('layouts.app')

@section('title', 'Detalle de Contrato')

@section('content')
<div class="container-fluid">
    @include('partials.messages')
    
    <div class="card">
        <div class="card-header">
            <h3>Detalle de Contrato #{{ $contrato->{'Id Ctto'} }}</h3>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <p><strong>No. Contrato:</strong> {{ $contrato->{'No Ctto'} ?? 'N/A' }}</p>
                    <p><strong>Proveedor:</strong> {{ $contrato->provider->Proveedor ?? 'N/A' }}</p>
                    <p><strong>Valor (Mon. Prov.):</strong> {{ $contrato->{'Valor Ctto Mon Prov'} ? number_format($contrato->{'Valor Ctto Mon Prov'}, 2) : '0.00' }}</p>
                    <p><strong>Moneda:</strong> {{ $contrato->currency->Moneda ?? 'N/A' }}</p>
                </div>
                <div class="col-md-6">
                    <p><strong>Valor (USD):</strong> {{ $contrato->{'Valor Ctto USD'} ? number_format($contrato->{'Valor Ctto USD'}, 2) : '0.00' }}</p>
                    <p><strong>Forma de Pago:</strong> {{ $contrato->{'Forma de Pago'} ?? 'N/A' }}</p>
                    <p><strong>Estado:</strong> 
                        @if($contrato->Concluido)
                            <span class="badge bg-success">Concluido</span>
                        @else
                            <span class="badge bg-warning">En Proceso</span>
                        @endif
                        @if($contrato->Cancelado)
                            <span class="badge bg-danger">Cancelado</span>
                        @endif
                    </p>
                    <p><strong>Observaciones:</strong> {{ $contrato->{'Observaciones Esp'} ?? 'N/A' }}</p>
                </div>
            </div>
            
            <div class="mt-3">
                @include('partials.enviar_aprobacion', ['modulo' => 'contratos', 'titulo' => 'Aprobación de contrato '.$contrato->{'No Ctto'}, 'referencia' => $contrato->{'Id Ctto'}])
                <a href="{{ route('contratos.index') }}" class="btn btn-secondary">Volver</a>
                <a href="{{ route('contratos.edit', $contrato->{'Id Ctto'}) }}" class="btn btn-warning">Editar</a>
                <form action="{{ route('contratos.destroy', $contrato->{'Id Ctto'}) }}" method="POST" style="display:inline-block">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-danger" onclick="return confirm('¿Eliminar este contrato?')">Eliminar</button>
                </form>
            </div>
        </div>
    </div>
    <div class="card mt-4">
        <div class="card-header bg-transparent fw-700"><i class="fas fa-signature me-2 text-cyan"></i>Firma electrónica y cláusulas</div>
        <div class="card-body">
            @php
                $firma = \Illuminate\Support\Facades\DB::table('firma_digital')->where('contrato_id', $contrato->{'Id Ctto'})->latest('id')->first();
                $clausulas = \Illuminate\Support\Facades\DB::table('contrato_clausulas')->where('contrato_id', $contrato->{'Id Ctto'})->orderBy('id')->get();
            @endphp
            @if($firma)
                <div class="alert alert-success small">Firmado por <strong>{{ $firma->usuario }}</strong> el {{ $firma->created_at->format('d/m/Y H:i') }} · Hash: <code>{{ substr($firma->hash,0,16) }}…</code></div>
                <img src="{{ $firma->firma_png }}" alt="Firma" style="max-height:120px;background:#fff;border:1px solid #ddd;border-radius:6px">
            @else
                <form method="POST" action="{{ route('avanzado.firma.store', $contrato->{'Id Ctto'}) }}" id="frmFirma">
                    @csrf
                    <p class="small text-muted">Dibuja tu firma en el recuadro y confirma que la usas como firma electrónica de este contrato.</p>
                    <canvas id="firmaCanvas" width="600" height="150" style="border:1px dashed #94a3b8;border-radius:8px;background:#fff;max-width:100%"></canvas>
                    <input type="hidden" name="firma" id="firmaData">
                    <div class="form-check mt-2">
                        <input class="form-check-input" type="checkbox" name="declaracion" value="1" id="declFirma" required>
                        <label class="form-check-label small" for="declFirma">Declaro que esta firma me representa y tiene validez para este contrato.</label>
                    </div>
                    <button class="btn btn-primary mt-2"><i class="fas fa-pen me-1"></i> Registrar firma</button>
                    <button type="button" class="btn btn-outline-secondary mt-2" onclick="document.getElementById('firmaCanvas').getContext('2d').clearRect(0,0,600,150)">Limpiar</button>
                </form>
            @endif

            <hr class="my-4">
            <h6 class="fw-700 mb-3">Cláusulas</h6>
            @foreach($clausulas as $c)
                <div class="border rounded p-2 mb-2">
                    <div class="d-flex justify-content-between">
                        <strong class="small">{{ $c->titulo }}</strong>
                        <form method="POST" action="{{ route('avanzado.clausula.delete', $c->id) }}">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Eliminar</button></form>
                    </div>
                    <p class="small mb-1">{{ $c->contenido }}</p>
                    @if($c->vigencia)<small class="text-muted">Vigencia: {{ $c->vigencia }}</small>@endif
                </div>
            @endforeach
            <form method="POST" action="{{ route('avanzado.clausula.store', $contrato->{'Id Ctto'}) }}" class="row g-2 mt-3">
                @csrf
                <div class="col-md-4"><input name="titulo" class="form-control form-control-sm" placeholder="Título de la cláusula" required></div>
                <div class="col-md-6"><input name="contenido" class="form-control form-control-sm" placeholder="Contenido" required></div>
                <div class="col-md-2"><input type="date" name="vigencia" class="form-control form-control-sm"></div>
                <div class="col-12"><button class="btn btn-sm btn-outline-primary">Añadir cláusula</button></div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
(function(){
  var c = document.getElementById('firmaCanvas');
  if (!c) return;
  var ctx = c.getContext('2d');
  ctx.lineWidth = 2; ctx.lineCap = 'round'; ctx.strokeStyle = '#0E7490';
  var dibujando = false;
  function pos(e){ var r=c.getBoundingClientRect(); return {x:(e.clientX-r.left)*c.width/r.width, y:(e.clientY-r.top)*c.height/r.height}; }
  c.addEventListener('pointerdown', function(e){ dibujando=true; var p=pos(e); ctx.beginPath(); ctx.moveTo(p.x,p.y); });
  c.addEventListener('pointermove', function(e){ if(!dibujando) return; var p=pos(e); ctx.lineTo(p.x,p.y); ctx.stroke(); });
  window.addEventListener('pointerup', function(){ dibujando=false; });
  document.getElementById('frmFirma').addEventListener('submit', function(){ document.getElementById('firmaData').value = c.toDataURL('image/png'); });
})();
</script>
@endpush