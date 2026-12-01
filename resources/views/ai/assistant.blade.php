@extends('layouts.app')
@section('title', 'Asistente SCCI')
@section('page_title', 'Asistente SCCI')

@php
    $en = session('scci_locale') === 'en';
    $t = fn($es, $enTexto) => $en ? $enTexto : $es;
@endphp
@section('content')
<div class="container-fluid px-0">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-800 mb-1"><i class="fas fa-robot text-cyan me-2"></i>Asistente SCCI</h2>
            <p class="text-muted mb-0">Consulta datos del sistema y el manual con inteligencia artificial 100% local.</p>
        </div>
        <span class="badge {{ $disponible ? 'bg-success' : 'bg-warning' }}">
            <i class="fas fa-circle me-1"></i>{{ $disponible ? 'IA local activa' : 'Modo determinista' }} · {{ $modelo }}
        </span>
    </div>

    <div class="row g-4">
        <div class="col-lg-9">
            <div class="card h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Conversación</h5>
                    <small class="text-muted">RAG manual: {{ $rag ? 'disponible' : 'no cargado' }}</small>
                </div>
                <div class="card-body d-flex flex-column" style="min-height:460px">
                    <div id="chatLog" class="flex-grow-1 mb-3" style="overflow-y:auto;max-height:460px">
                        <div class="alert alert-info">
                            <strong>Hola.</strong> Puedo responder sobre solicitudes, contratos, proveedores, B/L, métricas y el manual. Prueba una de las sugerencias.
                        </div>
                    </div>
                    <form id="chatForm" class="d-flex gap-2">
                        <input id="chatInput" class="form-control" placeholder="{{ $t('Ej.: ¿cuántos contratos hay y cuál es su valor?', 'E.g.: how many contracts are there and what is their value?') }}" autocomplete="off">
                        <button class="btn btn-primary" type="submit"><i class="fas fa-paper-plane"></i> {{ $t('Enviar', 'Send') }}</button>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-lg-3">
            <div class="card">
                <div class="card-header"><h5 class="mb-0">{{ $t('Preguntas sugeridas', 'Suggested questions') }}</h5></div>
                <div class="card-body d-grid gap-2">
                    @foreach($en ? [
                        'Give me the general system summary',
                        'How many B/L are registered?',
                        'Find contracts of supplier OSBARMA',
                        'How do I use the logistics module?',
                        'What alerts are open?',
                    ] : [
                        'Dame el resumen general del sistema',
                        '¿Cuántos B/L hay registrados?',
                        'Busca contratos del proveedor OSBARMA',
                        '¿Cómo uso el módulo de logística?',
                        '¿Qué alertas hay abiertas?',
                    ] as $s)
                        <button class="btn btn-outline-primary btn-sm sugerencia" type="button">{{ $s }}</button>
                    @endforeach
                </div>
            </div>
            <div class="card mt-3">
                <div class="card-body small text-muted">
                    <i class="fas fa-shield-alt text-success me-1"></i> El asistente solo <strong>lee</strong> datos. No crea, edita ni borra información. Todo se ejecuta en este servidor, sin enviar datos a servicios externos.
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
(function(){
  const log = document.getElementById('chatLog');
  const form = document.getElementById('chatForm');
  const input = document.getElementById('chatInput');
  const csrf = document.querySelector('meta[name="csrf-token"]').content;
  const esc = s => String(s).replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
  function add(who, text, extraHtml){
    const d = document.createElement('div');
    d.className = 'mb-3';
    d.innerHTML = who === 'user'
      ? '<div class="text-end"><span class="badge bg-primary p-3" style="white-space:pre-wrap">' + esc(text) + '</span></div>'
      : '<div><div class="badge bg-light text-dark p-3 border" style="white-space:pre-wrap;max-width:100%">' + esc(text) + '</div>' + (extraHtml||'') + '</div>';
    log.appendChild(d); log.scrollTop = log.scrollHeight;
  }
  function renderActions(actions){
    if(!actions || !actions.length) return '';
    let h = '<div class="mt-2 d-flex flex-wrap gap-1">';
    actions.forEach(a=>{
      h += '<button class="btn btn-sm btn-outline-warning ai-action" data-type="'+esc(a.type)+'" data-payload="'+esc(JSON.stringify(a.payload||{}))+'"><i class="fas fa-shield-alt me-1"></i>'+esc(a.label)+'</button>';
    });
    h += '<div class="small text-muted w-100">{{ session("scci_locale")==="en" ? "Safe actions require human approval." : "Las acciones seguras requieren aprobación humana." }}</div></div>';
    return h;
  }
  function wireActions(scope){
    scope.querySelectorAll('.ai-action').forEach(btn=>{
      btn.addEventListener('click', async ()=>{
        btn.disabled = true;
        const type = btn.dataset.type;
        let payload = {};
        try{ payload = JSON.parse(btn.dataset.payload||'{}'); }catch(e){}
        const r = await fetch('{{ route("ai.assistant.action") }}', {method:'POST', headers:{'Content-Type':'application/json','X-CSRF-TOKEN':csrf}, body:JSON.stringify({type, payload})});
        const data = await r.json();
        add('ai', data.message || data.error || 'OK');
      });
    });
  }
  function ask(q){
    if(!q) return;
    add('user', q); input.value = '';
    fetch('{{ route("ai.chat") }}', {
      method:'POST',
      headers:{'Content-Type':'application/json','X-CSRF-TOKEN':csrf},
      body:JSON.stringify({message:q})
    }).then(r=>r.json()).then(data=>{
      const extra = renderActions(data.suggested_actions || []);
      add('ai', data.answer || 'No obtuve respuesta.', extra);
      wireActions(log.lastElementChild || log);
    }).catch(()=>add('ai','No se pudo contactar con el asistente.'));
  }
  form.addEventListener('submit', e=>{ e.preventDefault(); ask(input.value.trim()); });
  document.querySelectorAll('.sugerencia').forEach(b=>b.addEventListener('click',()=>ask(b.textContent.trim())));
})();
</script>
@endpush
