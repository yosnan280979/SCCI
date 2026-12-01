<?php

namespace App\Http\Controllers;

use App\Models\Archivo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ArchivoController extends Controller
{
    public function index()
    {
        $documents = Archivo::latest()->paginate(20);
        return view('documentos.index', compact('documents'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'archivo' => 'required|file|max:20480',
            'modulo'  => 'nullable|string|max:60',
        ]);

        $file = $request->file('archivo');
        $path = $file->store('documentos', 'public');

        Archivo::create([
            'nombre'      => $file->getClientOriginalName(),
            'ruta'        => $path,
            'mime'        => $file->getMimeType(),
            'size'        => $file->getSize(),
            'modulo'      => $data['modulo'] ?? null,
            'uploaded_by' => auth()->user()->Usuario ?? null,
        ]);

        return back()->with('success', 'Archivo subido correctamente.');
    }

    public function download(Archivo $document)
    {
        return Storage::disk('public')->download($document->ruta, $document->nombre);
    }

    public function destroy(Archivo $document)
    {
        Storage::disk('public')->delete($document->ruta);
        $document->delete();
        return back()->with('success', 'Archivo eliminado.');
    }
}
