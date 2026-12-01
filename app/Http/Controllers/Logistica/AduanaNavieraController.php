<?php

namespace App\Http\Controllers\Logistica;

use App\Models\AduanaNaviera;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class AduanaNavieraController extends Controller
{
    public function index(Request $request)
    {
        $q = AduanaNaviera::query();
        if ($request->filled('search')) {
            $q->where(function ($x) use ($request) {
            $q->orWhere('nombre', 'like', '%' . $request->search . '%');
            });
        }
        $items = $q->orderBy('id', 'desc')->paginate(15)->withQueryString();
        return view('logistica.navieras.index', compact('items'));
    }

    public function create()
    {
        return view('logistica.navieras.create');
    }

    public function store(Request $request)
    {
        $data = $request->except(['_token']);
        AduanaNaviera::create($data);
        return redirect()->route('logistica.navieras.index')->with('success', 'Registro creado correctamente.');
    }

    public function show($id)
    {
        $item = AduanaNaviera::findOrFail($id);
        return view('logistica.navieras.show', compact('item'));
    }

    public function edit($id)
    {
        $item = AduanaNaviera::findOrFail($id);
        return view('logistica.navieras.edit', compact('item'));
    }

    public function update(Request $request, $id)
    {
        $item = AduanaNaviera::findOrFail($id);
        $item->update($request->except(['_token', '_method']));
        return redirect()->route('logistica.navieras.index')->with('success', 'Registro actualizado correctamente.');
    }

    public function destroy($id)
    {
        $item = AduanaNaviera::findOrFail($id);
        $item->delete();
        return redirect()->route('logistica.navieras.index')->with('success', 'Registro eliminado correctamente.');
    }
}
