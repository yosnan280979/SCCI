@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="card-header"><h3>Editar DITEC</h3></div>
        <div class="card-body">
            <form action="{{ route('ditec.update', $ditec->{'Id Ditec'}) }}" method="POST">
                @csrf @method('PUT')

                <div class="form-group">
                    <label>No DITEC</label>
                    <input type="text" name="No DITEC" class="form-control"
                           value="{{ old('No DITEC', $ditec->{'No DITEC'}) }}" required>
                </div>

                <div class="form-group">
                    <label>Producto</label>
                    <input type="text" name="Producto" class="form-control"
                           value="{{ old('Producto', $ditec->{'Producto'}) }}">
                </div>

                <div class="form-group">
                    <label>Fabricante</label>
                    <input type="text" name="Fabricante" class="form-control"
                           value="{{ old('Fabricante', $ditec->{'Fabricante'}) }}">
                </div>

                <div class="form-group">
                    <label>País</label>
                    <select name="Id País" class="form-control" required>
                        @foreach($paises as $pais)
                            <option value="{{ $pais->{'Id País'} }}"
                                {{ old('Id País', $ditec->{'Id País'}) == $pais->{'Id País'} ? 'selected' : '' }}>
                                {{ $pais->{'País'} }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label>Fecha Otorgamiento</label>
                    <input type="date" name="Fecha Otorgamiento" class="form-control"
                           value="{{ old('Fecha Otorgamiento', $ditec->{'Fecha Otorgamiento'}) }}">
                </div>

                <div class="form-group">
                    <label>Renueva</label>
                    <select name="Renueva" class="form-control">
                        <option value="0" {{ old('Renueva', $ditec->Renueva) ? '' : 'selected' }}>No</option>
                        <option value="1" {{ old('Renueva', $ditec->Renueva) ? 'selected' : '' }}>Sí</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Vencido</label>
                    <select name="Vencido" class="form-control">
                        <option value="0" {{ old('Vencido', $ditec->Vencido) ? '' : 'selected' }}>No</option>
                        <option value="1" {{ old('Vencido', $ditec->Vencido) ? 'selected' : '' }}>Sí</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>En Renovación</label>
                    <select name="En renovacion" class="form-control">
                        <option value="0" {{ old('En renovacion', $ditec->{'En renovacion'}) ? '' : 'selected' }}>No</option>
                        <option value="1" {{ old('En renovacion', $ditec->{'En renovacion'}) ? 'selected' : '' }}>Sí</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Suministrador</label>
                    <input type="text" name="Suministrador" class="form-control"
                           value="{{ old('Suministrador', $ditec->{'Suministrador'}) }}">
                </div>

                <button type="submit" class="btn btn-success">Guardar Cambios</button>
                <a href="{{ route('ditec.index') }}" class="btn btn-secondary">Cancelar</a>
            </form>
        </div>
    </div>
</div>
@endsection
