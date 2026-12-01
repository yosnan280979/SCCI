@auth
@php $modulo = $modulo ?? 'otro'; $titulo = $titulo ?? 'Solicitud de aprobación'; $referencia = $referencia ?? null; @endphp
<form method="POST" action="{{ route('aprobaciones.store') }}" class="d-inline">
    @csrf
    <input type="hidden" name="modulo" value="{{ $modulo }}">
    <input type="hidden" name="referencia_id" value="{{ $referencia }}">
    <input type="hidden" name="titulo" value="{{ $titulo }}">
    <input type="hidden" name="descripcion" value="Enviada desde el módulo {{ ucfirst($modulo) }}">
    <button class="btn btn-outline-warning" onclick="return confirm('¿Enviar esta solicitud a aprobación?')">
        <i class="fas fa-paper-plane me-1"></i>Enviar a aprobación
    </button>
</form>
@endauth
