<?php

namespace App\Http\Controllers;

use App\Models\Pais;
use App\Models\DatosBancosProveedor;   // 👈 añadir este uso
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\PaisesExport;
use PDF;

class PaisController extends Controller
{
    protected $allowedSortColumns = ['Id País', 'País'];

    public function index(Request $request)
    {
        $query = Pais::query();
        
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('País', 'like', "%{$search}%");
        }
        
        $orderBy = $request->input('order_by');
        $orderDirection = strtolower($request->input('order_direction', 'asc'));

        if (empty($orderBy) || !in_array($orderBy, $this->allowedSortColumns)) {
            $orderBy = 'Id País';
        }
        if (!in_array($orderDirection, ['asc', 'desc'])) {
            $orderDirection = 'asc';
        }

        $query->orderBy($orderBy, $orderDirection);
        $paises = $query->paginate(25)->appends($request->query());
        
        return view('nomencladores.countries.index', compact('paises'));
    }

    public function create()
    {
        return view('nomencladores.countries.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'Id País' => 'required|integer|unique:Nomenclador Paises,Id País',
            'País' => 'required|string|max:50|unique:Nomenclador Paises,País'
        ]);

        Pais::create($request->all());

        return redirect()->route('nomencladores.paises.index')
            ->with('success', 'País creado correctamente.');
    }

    public function show($id)
    {
        $pais = Pais::findOrFail($id);
        return view('nomencladores.countries.show', compact('pais'));
    }

    public function edit($id)
    {
        $pais = Pais::findOrFail($id);
        return view('nomencladores.countries.edit', compact('pais'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'País' => 'required|string|max:50|unique:Nomenclador Paises,País,' . $id . ',Id País'
        ]);

        $pais = Pais::find($id);
        if (!$pais) {
            Log::error('País no encontrado para actualizar', ['id' => $id]);
            return back()->with('error', 'El país no existe.');
        }

        $pais->País = $request->País;
        $guardado = $pais->save();

        if ($guardado) {
            Log::info('País actualizado correctamente', ['id' => $id]);
            return redirect()->route('nomencladores.paises.index')
                ->with('success', 'País actualizado correctamente.');
        } else {
            Log::error('Error al guardar el país', ['id' => $id]);
            return back()->with('error', 'Error al actualizar el país.')->withInput();
        }
    }

    /**
     * Eliminar un país individual.
     */
    public function destroy($id)
    {
        $pais = Pais::findOrFail($id);
        
        // 1. Eliminar dependencias
        $this->eliminarDependientes($pais);
        
        // 2. Eliminar el país
        $pais->delete();

        return redirect()->route('nomencladores.paises.index')
            ->with('success', 'País eliminado correctamente.');
    }
    
    /**
     * Eliminación múltiple.
     */
    public function destroyMultiple(Request $request)
    {
        $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'exists:Nomenclador Paises,Id País'
        ]);
        
        $paises = Pais::whereIn('Id País', $request->ids)->get();
        foreach ($paises as $pais) {
            $this->eliminarDependientes($pais);
        }
        
        $count = Pais::whereIn('Id País', $request->ids)->delete();
        
        return redirect()->route('nomencladores.paises.index')
            ->with('success', "{$count} países eliminados correctamente");
    }
    
    /**
     * Elimina todas las filas dependientes que impiden el borrado del país.
     */
    private function eliminarDependientes(Pais $pais)
    {
        // 1. Desvincular proveedores de la tabla pivote (Paises vs Proveedores)
        if ($pais->proveedoresOficinas()->exists()) {
            $pais->proveedoresOficinas()->detach();
        }
        
        // 2. Eliminar registros DITEC asociados
        if ($pais->ditecs()->exists()) {
            $pais->ditecs()->delete();
        }
        
        // 3. Eliminar registros en Datos Bancos Proveedores que dependen de bancos del país,
        //    y luego eliminar los bancos.
        $bancos = $pais->bancos;
        if ($bancos->isNotEmpty()) {
            $idsBancos = $bancos->pluck('Id Banco')->toArray();
            
            // Eliminar primero los registros hijos en Datos Bancos Proveedores
            DatosBancosProveedor::whereIn('Id Banco', $idsBancos)->delete();
            
            // Ahora eliminar los bancos
            $pais->bancos()->delete();
        }
        
        // Si en el futuro surgen más dependencias, añadirlas aquí.
    }
    
    public function exportExcel(Request $request)
    {
        $query = Pais::query();
        if ($request->filled('search')) $query->where('País', 'like', "%{$request->search}%");
        if ($request->filled('selected')) {
            $ids = array_filter(explode(',', $request->selected));
            if (!empty($ids)) $query->whereIn('Id País', $ids);
        }
        $orderBy = $request->input('order_by', 'Id País');
        $orderDirection = strtolower($request->input('order_direction', 'asc'));
        if (empty($orderBy) || !in_array($orderBy, $this->allowedSortColumns)) $orderBy = 'Id País';
        if (!in_array($orderDirection, ['asc', 'desc'])) $orderDirection = 'asc';
        $query->orderBy($orderBy, $orderDirection);
        $paises = $query->get();
        return Excel::download(new PaisesExport($paises), 'paises_' . date('Y-m-d') . '.xlsx');
    }
    
    public function exportPdf(Request $request)
    {
        $query = Pais::query();
        if ($request->filled('search')) $query->where('País', 'like', "%{$request->search}%");
        if ($request->filled('selected')) {
            $ids = array_filter(explode(',', $request->selected));
            if (!empty($ids)) $query->whereIn('Id País', $ids);
        }
        $orderBy = $request->input('order_by', 'Id País');
        $orderDirection = strtolower($request->input('order_direction', 'asc'));
        if (empty($orderBy) || !in_array($orderBy, $this->allowedSortColumns)) $orderBy = 'Id País';
        if (!in_array($orderDirection, ['asc', 'desc'])) $orderDirection = 'asc';
        $query->orderBy($orderBy, $orderDirection);
        $paises = $query->get();
        $pdf = PDF::loadView('nomencladores.countries.pdf', ['paises' => $paises]);
        return $pdf->download('paises_' . date('Y-m-d') . '.pdf');
    }
    
    public function print(Request $request)
    {
        $query = Pais::query();
        if ($request->filled('search')) $query->where('País', 'like', "%{$request->search}%");
        if ($request->filled('selected')) {
            $ids = array_filter(explode(',', $request->selected));
            if (!empty($ids)) $query->whereIn('Id País', $ids);
        }
        $orderBy = $request->input('order_by', 'Id País');
        $orderDirection = strtolower($request->input('order_direction', 'asc'));
        if (empty($orderBy) || !in_array($orderBy, $this->allowedSortColumns)) $orderBy = 'Id País';
        if (!in_array($orderDirection, ['asc', 'desc'])) $orderDirection = 'asc';
        $query->orderBy($orderBy, $orderDirection);
        $paises = $query->get();
        return view('nomencladores.countries.print', compact('paises'));
    }
}