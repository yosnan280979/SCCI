@extends('layouts.app')

@section('title', 'Administración de Permisos')
@section('header', 'Administración de Permisos')

@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Permisos por Área</h5>
        </div>
        <div class="card-body">
            <form id="permissions-form" method="POST" action="{{ route('admin.permissions.update.all') }}">
                @csrf
                
                
                <div class="table-responsive">
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr class="bg-light">
                                <th>Módulo</th>
                                @foreach($areas as $area)
                                    <th class="text-center">
                                        {{ $area->Area }}
                                        <br>
                                        <small class="text-muted">{{ $area->Descripcion }}</small>
                                    </th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($modules as $module)
                                <tr>
                                    <td class="fw-bold">
                                        {{ $module->name }}
                                        <br>
                                        <small class="text-muted">{{ $module->slug }}</small>
                                    </td>
                                    @foreach($areas as $area)
                                        @php
                                            $permission = ($permissions[$area->{'Id Area'}] ?? collect())
                                                ->firstWhere('id_module', $module->id);
                                        @endphp
                                        <td class="text-center">
                                            <div class="btn-group" role="group">
                                                <input type="checkbox" 
                                                       id="view_{{ $area->{'Id Area'} }}_{{ $module->id }}" 
                                                       name="permissions[{{ $area->{'Id Area'} }}_{{ $module->id }}][view]"
                                                       value="1"
                                                       {{ $permission && $permission->view ? 'checked' : '' }}
                                                       class="btn-check">
                                                <label class="btn btn-sm btn-outline-success" for="view_{{ $area->{'Id Area'} }}_{{ $module->id }}">Ver</label>
                                                
                                                <input type="checkbox" 
                                                       id="create_{{ $area->{'Id Area'} }}_{{ $module->id }}" 
                                                       name="permissions[{{ $area->{'Id Area'} }}_{{ $module->id }}][create]"
                                                       value="1"
                                                       {{ $permission && $permission->create ? 'checked' : '' }}
                                                       class="btn-check">
                                                <label class="btn btn-sm btn-outline-primary" for="create_{{ $area->{'Id Area'} }}_{{ $module->id }}">Crear</label>
                                                
                                                <input type="checkbox" 
                                                       id="edit_{{ $area->{'Id Area'} }}_{{ $module->id }}" 
                                                       name="permissions[{{ $area->{'Id Area'} }}_{{ $module->id }}][edit]"
                                                       value="1"
                                                       {{ $permission && $permission->edit ? 'checked' : '' }}
                                                       class="btn-check">
                                                <label class="btn btn-sm btn-outline-warning" for="edit_{{ $area->{'Id Area'} }}_{{ $module->id }}">Editar</label>
                                                
                                                <input type="checkbox" 
                                                       id="delete_{{ $area->{'Id Area'} }}_{{ $module->id }}" 
                                                       name="permissions[{{ $area->{'Id Area'} }}_{{ $module->id }}][delete]"
                                                       value="1"
                                                       {{ $permission && $permission->delete ? 'checked' : '' }}
                                                       class="btn-check">
                                                <label class="btn btn-sm btn-outline-danger" for="delete_{{ $area->{'Id Area'} }}_{{ $module->id }}">Eliminar</label>
                                            </div>
                                            
                                            <input type="hidden" name="permissions[{{ $area->{'Id Area'} }}_{{ $module->id }}][area_id]" value="{{ $area->{'Id Area'} }}">
                                            <input type="hidden" name="permissions[{{ $area->{'Id Area'} }}_{{ $module->id }}][module_id]" value="{{ $module->id }}">
                                        </td>
                                    @endforeach
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                
                <div class="text-end mt-3">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Guardar Cambios
                    </button>
                </div>
            </form>
        </div>
    </div>
    
    <div class="row mt-4">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0">Copiar Permisos entre Áreas</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.permissions.copy') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Copiar desde:</label>
                            <select name="source_area_id" class="form-select" required>
                                <option value="">Seleccione un área</option>
                                @foreach($areas as $area)
                                    <option value="{{ $area->{'Id Area'} }}">{{ $area->Area }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Copiar hacia:</label>
                            <select name="target_area_ids[]" class="form-select" multiple required>
                                @foreach($areas as $area)
                                    <option value="{{ $area->{'Id Area'} }}">{{ $area->Area }}</option>
                                @endforeach
                            </select>
                            <small class="text-muted">Mantén Ctrl para seleccionar múltiples áreas</small>
                        </div>
                        <button type="submit" class="btn btn-info">
                            <i class="fas fa-copy"></i> Copiar Permisos
                        </button>
                    </form>
                </div>
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-warning text-dark">
                    <h5 class="mb-0">Herramientas de Administración</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <p>Resetear permisos de un área:</p>
                        @foreach($areas->take(5) as $area)
                            <form action="{{ route('admin.permissions.index', $area->{'Id Area'}) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger mb-2" 
                                        onclick="return confirm('¿Está seguro de resetear todos los permisos del área {{ $area->Area }}?')">
                                    Resetear {{ $area->Area }}
                                </button>
                            </form>
                        @endforeach
                    </div>
                    
                    <div class="mt-3">
                        <a href="{{ route('admin.permissions.index') }}" class="btn btn-success">
                            <i class="fas fa-file-export"></i> Exportar Permisos
                        </a>
                        <button type="button" class="btn btn-secondary" data-bs-toggle="modal" data-bs-target="#importModal">
                            <i class="fas fa-file-import"></i> Importar Permisos
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal para importar -->
<div class="modal fade" id="importModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('admin.permissions.index') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Importar Permisos</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Archivo Excel</label>
                        @include('partials.file_input', ['name' => 'file', 'accept' => '.xlsx,.xls,.csv', 'required' => true])
                        <small class="text-muted">Formato: Área, Módulo, Ver, Crear, Editar, Eliminar</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Importar</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        // Inicializar select2 para selección múltiple
        $('select[multiple]').select2({
            theme: 'bootstrap-5',
            placeholder: 'Seleccione las áreas destino'
        });
    });
</script>
@endsection