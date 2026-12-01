@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="card-header"><h3>Nuevo DITEC</h3></div>
        <div class="card-body">
            <form action="{{ route('ditec.store') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label>No DITEC</label>
                    <input type="text" name="No DITEC" class="form-control" value="{{ old('No DITEC') }}" required>
                </div>

                <div class="form-group">
                    <label>Producto</label>
                    <input type="text" name="Producto" class="form-control" value="{{ old('Producto') }}">
                </div>

                <div class="form-group">
                    <label>Fabricante</label>
                    <input type="text" name="Fabricante" class="form-control" value="{{ old('Fabricante') }}">
                </div>

                <div class="form-group">
                    <label>País</label>
                    <select name="Id País" class="form-control" required>
                        <option value="">Seleccione...</option>
                        @foreach($paises as $pais)
                            <option value="{{ $pais->{'Id País'} }}">{{ $pais->{'País'} }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label>Fecha Otorgamiento</label>
                    <input type="date" name="Fecha Otorgamiento" class="form-control" value="{{ old('Fecha Otorgamiento') }}">
                </div>

                <div class="form-group">
                    <label>Renueva</label>
                    <select name="Renueva" class="form-control">
                        <option value="0">No</option>
                        <option value="1">Sí</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Vencido</label>
                    <select name="Vencido" class="form-control">
                        <option value="0">No</option>
                        <option value="1">Sí</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>En Renovación</label>
                    <select name="En renovacion" class="form-control">
                        <option value="0">No</option>
                        <option value="1">Sí</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Suministrador</label>
                    <input type="text" name="Suministrador" class="form-control" value="{{ old('Suministrador') }}">
                </div>

                <button type="submit" class="btn btn-success">Guardar</button>
            </form>
        </div>
    </div>
</div>
@endsection
