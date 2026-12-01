@extends('layouts.app')
@section('title', 'Permisos de ' . $user->Usuario)
@section('content')
<div class="container-fluid">
    @include('partials.messages')
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
            <h3>Permisos de menús — {{ $user->Usuario }}</h3>
            <div class="d-flex gap-2">
                <button type="button" class="btn btn-sm btn-outline-primary" id="checkAll">☑️ Seleccionar todo</button>
                <button type="button" class="btn btn-sm btn-outline-secondary" id="clearAll">☐ Limpiar selección</button>
                <a href="{{ route('usuarios.index') }}" class="btn btn-secondary btn-sm">Volver</a>
            </div>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('usuarios.permissions.update', ['user' => $user]) }}">
                @csrf @method('PUT')
                <div class="row g-3">
                    @foreach($catalog as $key => $group)
                    <div class="col-md-6">
                        <div class="card h-100">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <strong>{{ $group['label'] }}</strong>
                                <label class="small mb-0">
                                    <input type="checkbox" class="group-check" data-group="{{ $key }}">
                                    Grupo completo
                                </label>
                            </div>
                            <div class="card-body">
                                <label class="d-block small">
                                    <input type="checkbox" name="menus[]" value="{{ $key }}" class="perm-check" data-group="{{ $key }}"
                                        {{ array_key_exists($key, $rows) ? ($rows[$key] ? 'checked' : '') : (menuAllowed($key) ? 'checked' : '') }}>
                                    Acceso al módulo
                                </label>
                                @if(count($group['subs']))
                                    <hr class="my-2">
                                    @foreach($group['subs'] as $subKey => $subLabel)
                                    <label class="d-block small">
                                        <input type="checkbox" name="menus[]" value="{{ $subKey }}" class="perm-check" data-group="{{ $key }}"
                                            {{ array_key_exists($subKey, $rows) ? ($rows[$subKey] ? 'checked' : '') : (menuAllowed($subKey) ? 'checked' : '') }}>
                                        {{ $subLabel }}
                                    </label>
                                    @endforeach
                                @endif
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                <div class="mt-4">
                    <button class="btn btn-primary">💾 Guardar permisos</button>
                    <span class="text-muted small ms-2">Si no se marca nada, el usuario no tendrá acceso a los módulos.</span>
                </div>
            </form>
        </div>
    </div>
</div>
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const all = [...document.querySelectorAll('.perm-check')];
    document.getElementById('checkAll').addEventListener('click', () => all.forEach(c => c.checked = true));
    document.getElementById('clearAll').addEventListener('click', () => all.forEach(c => c.checked = false));
    document.querySelectorAll('.group-check').forEach(g => g.addEventListener('change', () => {
        all.filter(c => c.dataset.group === g.dataset.group).forEach(c => c.checked = g.checked);
    }));
});
</script>
@endpush
@endsection
