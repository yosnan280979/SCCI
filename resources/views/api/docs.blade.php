@extends('layouts.app')
@section('title', 'Documentación API')
@section('page_title', 'Documentación API')

@section('content')
<div class="container-fluid px-0">
    <h2 class="fw-800 mb-1"><i class="fas fa-code text-cyan me-2"></i>API REST de SCCI</h2>
    <p class="text-muted mb-4">API de solo lectura. Los datos se filtran según el área del usuario del token.</p>

    <div class="row g-4">
        <div class="col-lg-7">
            <div class="card mb-4">
                <div class="card-header bg-transparent fw-700"><i class="fas fa-key me-2"></i>1. Obtener token</div>
                <div class="card-body">
                    <div class="row g-2">
                        <div class="col-md-5"><input id="apiUser" class="form-control" placeholder="Usuario" value="{{ auth()->user()->Usuario }}"></div>
                        <div class="col-md-5"><input id="apiPass" type="password" class="form-control" placeholder="Contraseña"></div>
                        <div class="col-md-2"><button id="apiTokenBtn" class="btn btn-primary w-100">Generar</button></div>
                    </div>
                    <div id="apiTokenBox" class="alert alert-light mt-3 small d-none"></div>
                    <pre class="bg-dark text-light p-3 rounded small mt-3 mb-0">curl -X POST {{ url('/api/token') }} \
  -H "Content-Type: application/json" \
  -d '{"Usuario":"administrador","password":"..."}'</pre>
                </div>
            </div>

            <div class="card">
                <div class="card-header bg-transparent fw-700"><i class="fas fa-list me-2"></i>2. Endpoints</div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-sm table-hover mb-0">
                            <thead><tr><th>Grupo</th><th>Método</th><th>Ruta</th><th>Descripción</th></tr></thead>
                            <tbody>
                            @foreach($endpoints as $e)
                                <tr>
                                    <td><small>{{ $e['grupo'] }}</small></td>
                                    <td><span class="badge bg-success">GET</span></td>
                                    <td><code>/api{{ $e['path'] }}</code></td>
                                    <td><small>{{ $e['descripcion'] }}</small></td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card mb-4">
                <div class="card-header bg-transparent fw-700"><i class="fas fa-download me-2"></i>Especificación</div>
                <div class="card-body">
                    <p class="small text-muted">Importa la especificación en Postman, Insomnia o Swagger UI.</p>
                    <a class="btn btn-outline-primary btn-sm" href="{{ url('/api/openapi.json') }}" target="_blank">Abrir openapi.json</a>
                    <pre class="bg-dark text-light p-3 rounded small mt-3 mb-0">GET {{ url('/api/solicitudes') }}
Authorization: Bearer &lt;token&gt;</pre>
                </div>
            </div>
            <div class="alert alert-info small">
                Los endpoints respetan los permisos por área definidos en el sistema. Un token de un área solo ve sus módulos autorizados.
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.getElementById('apiTokenBtn').addEventListener('click', async function () {
    const box = document.getElementById('apiTokenBox');
    box.classList.remove('d-none');
    box.textContent = 'Generando…';
    try {
        const r = await fetch('{{ url('/api/token') }}', {
            method: 'POST', headers: {'Content-Type': 'application/json'},
            body: JSON.stringify({Usuario: document.getElementById('apiUser').value, password: document.getElementById('apiPass').value})
        });
        const j = await r.json();
        box.innerHTML = r.ok
            ? '<strong>Token:</strong> <code>' + j.token + '</code><br><small>Cópialo y úsalo como Bearer.</small>'
            : '<strong>Error:</strong> ' + (j.message || 'No se pudo generar');
    } catch (e) { box.textContent = 'Error de conexión con la API.'; }
});
</script>
@endpush
