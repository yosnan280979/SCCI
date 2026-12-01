<?php

namespace App\Http\Controllers\Logistica;

use App\Http\Controllers\Controller;
use App\Models\AduanaBillOfLading;
use App\Models\AduanaContenedor;
use App\Models\Area;
use Illuminate\Http\Request;

class AduanaContenedorController extends Controller
{
    public function index(Request $request)
    {
        $q = AduanaContenedor::query();
        if ($request->filled('search')) {
            $q->where('numero', 'like', '%' . $request->search . '%');
        }
        $items = $q->orderBy('id', 'desc')->paginate(15)->withQueryString();
        return view('logistica.contenedores.index', compact('items'));
    }

    private function lists(): array
    {
        return [
            'bills'   => AduanaBillOfLading::orderBy('numero')->pluck('numero', 'id')->toArray(),
            'tipos'   => AduanaContenedor::TIPOS,
            'estados' => AduanaContenedor::ESTADOS,
            'canales' => AduanaContenedor::CANALES,
            'areas'   => Area::pluck('Area', 'Id Area')->toArray(),
        ];
    }

    public function create()
    {
        return view('logistica.contenedores.create', $this->lists());
    }

    public function store(Request $request)
    {
        $data = $request->except(['_token']);
        AduanaContenedor::create($data);
        return redirect()->route('logistica.contenedores.index')->with('success', 'Contenedor creado correctamente.');
    }

    public function show($id)
    {
        $item = AduanaContenedor::findOrFail($id);
        return view('logistica.contenedores.show', compact('item'));
    }

    public function edit($id)
    {
        $item = AduanaContenedor::findOrFail($id);
        return view('logistica.contenedores.edit', array_merge(['item' => $item], $this->lists()));
    }

    public function update(Request $request, $id)
    {
        $item = AduanaContenedor::findOrFail($id);
        $item->update($request->except(['_token', '_method']));
        return redirect()->route('logistica.contenedores.index')->with('success', 'Contenedor actualizado correctamente.');
    }

    public function destroy($id)
    {
        AduanaContenedor::findOrFail($id)->delete();
        return redirect()->route('logistica.contenedores.index')->with('success', 'Contenedor eliminado.');
    }
}
