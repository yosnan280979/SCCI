<?php

namespace App\Http\Controllers;

use App\Models\DatosPersonalCubano;
use App\Models\Provider;
use App\Models\TipoCttoCubano;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\DatosPersonalCubanoExport;
use PDF;

class DatosPersonalCubanoController extends Controller
{
    /**
     * Columnas permitidas para ordenar (nombres reales de la tabla).
     */
    protected $allowedSortColumns = [
        'Id',
        'Id proveedor',
        'Funcionario cubano',
        'telef',
        'Email',
        'Carnet Acorec',
        'Vigencia',
        'Activo',
        'Id Tipo Ctto',
    ];

    public function index(Request $request)
    {
        $query = DatosPersonalCubano::with(['provider', 'tipoCtto']);
        
        // Filtro de búsqueda (sin Cargo, Observaciones, Direccion porque no existen)
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('Funcionario cubano', 'like', "%{$search}%")
                  ->orWhere('Carnet Acorec', 'like', "%{$search}%")
                  ->orWhere('Email', 'like', "%{$search}%")
                  ->orWhere('telef', 'like', "%{$search}%");
            });
        }
        
        if ($request->filled('proveedor')) {
            $query->where('Id proveedor', $request->proveedor);
        }
        
        if ($request->filled('activo')) {
            $query->where('Activo', $request->activo);
        }
        
        if ($request->filled('id_tipo_ctto')) {
            $query->where('Id Tipo Ctto', $request->id_tipo_ctto);
        }
        
        if ($request->filled('vigencia_desde')) {
            $query->whereDate('Vigencia', '>=', $request->vigencia_desde);
        }
        
        if ($request->filled('vigencia_hasta')) {
            $query->whereDate('Vigencia', '<=', $request->vigencia_hasta);
        }
        
        // Ordenación segura
        $sortBy = $request->input('sort_by', 'Id');
        $sortDir = strtolower($request->input('sort_dir', 'desc'));
        
        if (!in_array($sortBy, $this->allowedSortColumns)) {
            $sortBy = 'Id';
        }
        if (!in_array($sortDir, ['asc', 'desc'])) {
            $sortDir = 'desc';
        }
        
        $query->orderBy($sortBy, $sortDir);

        // Paginación con preservación de parámetros
        $items = $query->paginate(20)->appends($request->query());
        
        $providers = Provider::orderBy('Proveedor')->get();
        $tiposContrato = TipoCttoCubano::orderBy('Tipo Ctto')->get();
        
        return view('datos-personal-cubano.index', compact('items', 'providers', 'tiposContrato'));
    }

    public function create()
    {
        $providers = Provider::orderBy('Proveedor')->get();
        $tiposContrato = TipoCttoCubano::orderBy('Tipo Ctto')->get();
        return view('datos-personal-cubano.create', compact('providers', 'tiposContrato'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'Funcionario_cubano' => 'required|string|max:255',
            'Id_Proveedor' => 'nullable|exists:Nomenclador Proveedores,Id Proveedor',
            'telef' => 'nullable|string|max:50',
            'Email' => 'nullable|email|max:255',
            'Carnet_Acorec' => 'nullable|string|max:50',
            'Vigencia' => 'nullable|date',
            'Id_Tipo_Ctto' => 'nullable|exists:Nomenclador de Tipos de contratos cubanos,Id Tipo Ctto',
            'Activo' => 'nullable|boolean',
            // Campos no existentes eliminados
        ]);

        // Mapear nombres del formulario a los nombres reales de columna
        $data = [
            'Funcionario cubano' => $validated['Funcionario_cubano'],
            'Id proveedor' => $validated['Id_Proveedor'] ?? null,
            'telef' => $validated['telef'] ?? null,
            'Email' => $validated['Email'] ?? null,
            'Carnet Acorec' => $validated['Carnet_Acorec'] ?? null,
            'Vigencia' => $validated['Vigencia'] ?? null,
            'Id Tipo Ctto' => $validated['Id_Tipo_Ctto'] ?? null,
            'Activo' => $validated['Activo'] ?? null,
        ];

        DatosPersonalCubano::create($data);
        
        return redirect()->route('datos-personal-cubano.index')
            ->with('success', 'Personal cubano creado exitosamente.');
    }

    public function show($id)
    {
        $item = DatosPersonalCubano::with(['provider', 'tipoCtto'])->findOrFail($id);
        return view('datos-personal-cubano.show', compact('item'));
    }

    public function edit($id)
    {
        $item = DatosPersonalCubano::findOrFail($id);
        $providers = Provider::orderBy('Proveedor')->get();
        $tiposContrato = TipoCttoCubano::orderBy('Tipo Ctto')->get();
        return view('datos-personal-cubano.edit', compact('item', 'providers', 'tiposContrato'));
    }

    public function update(Request $request, $id)
    {
        $item = DatosPersonalCubano::findOrFail($id);
        
        $validated = $request->validate([
            'Funcionario_cubano' => 'required|string|max:255',
            'Id_Proveedor' => 'nullable|exists:Nomenclador Proveedores,Id Proveedor',
            'telef' => 'nullable|string|max:50',
            'Email' => 'nullable|email|max:255',
            'Carnet_Acorec' => 'nullable|string|max:50',
            'Vigencia' => 'nullable|date',
            'Id_Tipo_Ctto' => 'nullable|exists:Nomenclador de Tipos de contratos cubanos,Id Tipo Ctto',
            'Activo' => 'nullable|boolean',
        ]);

        $data = [
            'Funcionario cubano' => $validated['Funcionario_cubano'],
            'Id proveedor' => $validated['Id_Proveedor'] ?? null,
            'telef' => $validated['telef'] ?? null,
            'Email' => $validated['Email'] ?? null,
            'Carnet Acorec' => $validated['Carnet_Acorec'] ?? null,
            'Vigencia' => $validated['Vigencia'] ?? null,
            'Id Tipo Ctto' => $validated['Id_Tipo_Ctto'] ?? null,
            'Activo' => $validated['Activo'] ?? null,
        ];

        $item->update($data);
        
        return redirect()->route('datos-personal-cubano.index')
            ->with('success', 'Personal cubano actualizado exitosamente.');
    }

    public function destroy($id)
    {
        $item = DatosPersonalCubano::findOrFail($id);
        $item->delete();
        
        return redirect()->route('datos-personal-cubano.index')
            ->with('success', 'Personal cubano eliminado exitosamente.');
    }

    public function destroyMultiple(Request $request)
    {
        $ids = $request->input('selected_ids', []);
        if (empty($ids)) {
            return redirect()->back()->with('error', 'No se seleccionaron registros para eliminar.');
        }
        $count = DatosPersonalCubano::whereIn('Id', $ids)->delete();
        return redirect()->route('datos-personal-cubano.index')
            ->with('success', "Se eliminaron $count registros correctamente.");
    }

    public function exportExcel(Request $request)
    {
        $query = DatosPersonalCubano::with(['provider', 'tipoCtto']);
        $this->aplicarFiltros($query, $request);
        $selected = $request->input('selected_ids', '');
        if (!empty($selected)) {
            $ids = array_filter(explode(',', $selected));
            if (!empty($ids)) {
                $query->whereIn('Id', $ids);
            }
        }
        $items = $query->orderBy('Id')->get();
        return Excel::download(new DatosPersonalCubanoExport($items), 'personal-cubano.xlsx');
    }

    public function exportPdf(Request $request)
    {
        $query = DatosPersonalCubano::with(['provider', 'tipoCtto']);
        $this->aplicarFiltros($query, $request);
        $selected = $request->input('selected_ids', '');
        if (!empty($selected)) {
            $ids = array_filter(explode(',', $selected));
            if (!empty($ids)) {
                $query->whereIn('Id', $ids);
            }
        }
        $items = $query->orderBy('Id')->get();
        $pdf = PDF::loadView('datos-personal-cubano.pdf', [
            'items' => $items,
            'filtros' => $this->obtenerFiltros($request)
        ])->setPaper('a4', 'landscape');
        return $pdf->download('personal-cubano.pdf');
    }

    public function print(Request $request)
    {
        $query = DatosPersonalCubano::with(['provider', 'tipoCtto']);
        $this->aplicarFiltros($query, $request);
        $selected = $request->input('selected_ids', '');
        if (!empty($selected)) {
            $ids = array_filter(explode(',', $selected));
            if (!empty($ids)) {
                $query->whereIn('Id', $ids);
            }
        }
        $items = $query->orderBy('Id')->get();
        return view('datos-personal-cubano.print', [
            'items' => $items,
            'filtros' => $this->obtenerFiltros($request)
        ]);
    }
    
    private function aplicarFiltros($query, Request $request)
    {
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('Funcionario cubano', 'like', "%{$search}%")
                  ->orWhere('Carnet Acorec', 'like', "%{$search}%")
                  ->orWhere('Email', 'like', "%{$search}%")
                  ->orWhere('telef', 'like', "%{$search}%");
            });
        }
        
        if ($request->filled('proveedor')) {
            $query->where('Id proveedor', $request->proveedor);
        }
        if ($request->filled('activo')) {
            $query->where('Activo', $request->activo);
        }
        if ($request->filled('id_tipo_ctto')) {
            $query->where('Id Tipo Ctto', $request->id_tipo_ctto);
        }
        if ($request->filled('vigencia_desde')) {
            $query->whereDate('Vigencia', '>=', $request->vigencia_desde);
        }
        if ($request->filled('vigencia_hasta')) {
            $query->whereDate('Vigencia', '<=', $request->vigencia_hasta);
        }
    }
    
    private function obtenerFiltros(Request $request)
    {
        $filtros = [];
        if ($request->filled('search')) {
            $filtros[] = "Búsqueda: " . $request->search;
        }
        if ($request->filled('proveedor')) {
            $proveedor = Provider::find($request->proveedor);
            $filtros[] = "Proveedor: " . ($proveedor ? $proveedor->Proveedor : $request->proveedor);
        }
        if ($request->filled('activo')) {
            $filtros[] = "Activo: " . ($request->activo == '1' ? 'Sí' : 'No');
        }
        if ($request->filled('id_tipo_ctto')) {
            $tipoCtto = TipoCttoCubano::find($request->id_tipo_ctto);
            $filtros[] = "Tipo Contrato: " . ($tipoCtto ? $tipoCtto->{'Tipo Ctto'} : $request->id_tipo_ctto);
        }
        if ($request->filled('vigencia_desde') && $request->filled('vigencia_hasta')) {
            $filtros[] = "Vigencia: " . $request->vigencia_desde . " a " . $request->vigencia_hasta;
        } elseif ($request->filled('vigencia_desde')) {
            $filtros[] = "Vigencia desde: " . $request->vigencia_desde;
        } elseif ($request->filled('vigencia_hasta')) {
            $filtros[] = "Vigencia hasta: " . $request->vigencia_hasta;
        }
        return $filtros;
    }
}