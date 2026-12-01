<?php

namespace App\Http\Controllers\Logistica;

use App\Models\AduanaPuertoCarga;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class AduanaPuertoCargaController extends Controller
{
    public function index(Request $request)
    {
        $q = AduanaPuertoCarga::query();
        if ($request->filled('search')) {
            $q->where(function ($x) use ($request) {
            $q->orWhere('nombre', 'like', '%' . $request->search . '%');
            });
        }
        $items = $q->orderBy('id', 'desc')->paginate(15)->withQueryString();
        return view('logistica.puertos.index', compact('items'));
    }

    public function create()
    {
        return view('logistica.puertos.create');
    }

    public function store(Request $request)
    {
        $data = $request->except(['_token']);
        AduanaPuertoCarga::create($data);
        return redirect()->route('logistica.puertos.index')->with('success', 'Registro creado correctamente.');
    }

    public function show($id)
    {
        $item = AduanaPuertoCarga::findOrFail($id);
        return view('logistica.puertos.show', compact('item'));
    }

    public function edit($id)
    {
        $item = AduanaPuertoCarga::findOrFail($id);
        return view('logistica.puertos.edit', compact('item'));
    }

    public function update(Request $request, $id)
    {
        $item = AduanaPuertoCarga::findOrFail($id);
        $item->update($request->except(['_token', '_method']));
        return redirect()->route('logistica.puertos.index')->with('success', 'Registro actualizado correctamente.');
    }

    public function destroy($id)
    {
        $item = AduanaPuertoCarga::findOrFail($id);
        $item->delete();
        return redirect()->route('logistica.puertos.index')->with('success', 'Registro eliminado correctamente.');
    }
}
