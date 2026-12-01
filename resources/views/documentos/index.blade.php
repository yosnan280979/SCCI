@extends('layouts.app')

@section('title', 'Documentos')

@section('content')
<div class="container-fluid">
    @include('partials.messages')

    <div class="card">
        <div class="card-header"><h3>Gestión documental</h3></div>
        <div class="card-body">
            <form method="POST" action="{{ route('documentos.store') }}" enctype="multipart/form-data" class="row g-2 align-items-end mb-4">
                @csrf
                <div class="col-md-4"><label class="form-label">Archivo (máx. 20 MB)</label>@include('partials.file_input', ['name' => 'archivo', 'required' => true])</div>
                <div class="col-md-3"><label class="form-label">Módulo</label><input name="modulo" class="form-control" placeholder="Ej. Solicitudes"></div>
                <div class="col-md-2"><button class="btn btn-primary"><i class="fas fa-upload"></i> Subir</button></div>
            </form>
            <div class="table-responsive">
                <table class="table table-sm table-striped mb-0">
                    <thead><tr><th>Nombre</th><th>Módulo</th><th>Tamaño</th><th>Subido por</th><th>Fecha</th><th></th></tr></thead>
                    <tbody>
                    @forelse($documents as $d)
                        <tr>
                            <td>{{ $d->nombre }}</td><td>{{ $d->modulo ?? '-' }}</td>
                            <td>{{ number_format($d->size/1024, 1) }} KB</td><td>{{ $d->uploaded_by ?? '-' }}</td>
                            <td>{{ $d->created_at->format('d/m/Y') }}</td>
                            <td class="text-nowrap">
                                <a href="{{ route('documentos.download', $d) }}" class="btn btn-sm btn-outline-primary"><i class="fas fa-download"></i></a>
                                <form method="POST" action="{{ route('documentos.destroy', $d) }}" class="d-inline" onsubmit="return confirm('¿Eliminar archivo?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger"><i class="fas fa-trash"></i></button></form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-muted">No hay documentos.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
            @include('partials.pagination', ['paginator' => $documents, 'routeName' => 'documentos.index'])
        </div>
    </div>
</div>
@endsection
