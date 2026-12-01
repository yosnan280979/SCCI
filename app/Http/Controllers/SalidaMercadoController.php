<?php

namespace App\Http\Controllers;

use App\Models\SalidasAlMercado;
use App\Models\Solicitud;
use App\Models\TipoProducto;
use App\Models\Provider;
use App\Models\TipoProductoProveedor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\SalidasMercadoExport;
use PDF;

class SalidaMercadoController extends Controller
{
    public function index(Request $request)
    {
        $query = SalidasAlMercado::with(['user', 'solicitud', 'tipoProducto', 'proveedor']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('Usuario', 'like', "%{$search}%")
                  ->orWhere('No Solicitud', 'like', "%{$search}%")
                  ->orWhere('añosol', 'like', "%{$search}%")
                  ->orWhereHas('tipoProducto', fn($q) => $q->where('Tipo Producto', 'like', "%{$search}%"))
                  ->orWhereHas('proveedor', fn($q) => $q->where('Proveedor', 'like', "%{$search}%"));
            });
        }

        if ($request->filled('usuario')) {
            $query->where('Usuario', $request->usuario);
        }
        if ($request->filled('tipo_producto')) {
            $query->where('Tipo Producto', $request->tipo_producto);
        }
        if ($request->filled('proveedor')) {
            $query->where('Proveedor', $request->proveedor);
        }

        $sortBy  = $request->input('sort_by', 'Id');
        $sortDir = $request->input('sort_dir', 'desc');
        $query->orderBy($sortBy, $sortDir);

        $items = $query->paginate(20)->appends($request->query());

        $tiposProducto = TipoProducto::orderBy('Tipo Producto')->get();
        $proveedores   = Provider::where('Activo', 1)->orderBy('Proveedor')->get();

        return view('salidas-mercado.index', compact('items', 'tiposProducto', 'proveedores'));
    }

    public function create()
    {
        $solicitudes = Solicitud::select('No Solicitud', 'añosol', 'Decripción Solicitud')
                                ->orderBy('No Solicitud')
                                ->get();
        return view('salidas-mercado.create', compact('solicitudes'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'Usuario'       => 'required|string|exists:Nomenclador Usuarios,Usuario',
            'No Solicitud'  => 'required|string|exists:Solicitudes,No Solicitud',
            'añosol'        => 'nullable|integer',
            'Tipo Producto' => 'required|integer|exists:Nomenclador Tipos Productos,Id Tipo Producto',
            'Proveedor'     => 'required|integer|exists:Nomenclador Proveedores,Id Proveedor',
            'Momento'       => 'nullable|date',
        ]);

        $validated['Usuario'] = Auth::user()->Usuario;
        $validated['Momento'] = $validated['Momento'] ?? now();

        SalidasAlMercado::create($validated);

        return redirect()->route('operaciones.index')
            ->with('success', 'Salida al mercado creada exitosamente.');
    }

    public function show($id)
    {
        $item = SalidasAlMercado::with(['user', 'solicitud', 'tipoProducto', 'proveedor'])->findOrFail($id);
        return view('salidas-mercado.show', compact('item'));
    }

    public function edit($id)
    {
        $item = SalidasAlMercado::findOrFail($id);
        $solicitudes = Solicitud::select('No Solicitud', 'añosol', 'Decripción Solicitud')
                                ->orderBy('No Solicitud')
                                ->get();
        $proveedoresAsociados = $item->tipoProducto
            ? TipoProductoProveedor::with('proveedor')
                ->where('Id Tipo Producto', $item->{'Tipo Producto'})
                ->get()
                ->pluck('proveedor')
            : collect();

        return view('salidas-mercado.edit', compact('item', 'solicitudes', 'proveedoresAsociados'));
    }

    public function update(Request $request, $id)
    {
        $item = SalidasAlMercado::findOrFail($id);

        $validated = $request->validate([
            'Usuario'       => 'required|string|exists:Nomenclador Usuarios,Usuario',
            'No Solicitud'  => 'required|string|exists:Solicitudes,No Solicitud',
            'añosol'        => 'nullable|integer',
            'Tipo Producto' => 'required|integer|exists:Nomenclador Tipos Productos,Id Tipo Producto',
            'Proveedor'     => 'required|integer|exists:Nomenclador Proveedores,Id Proveedor',
            'Momento'       => 'nullable|date',
        ]);

        $validated['Usuario'] = Auth::user()->Usuario;
        $validated['Momento'] = $validated['Momento'] ?? $item->Momento;

        $item->update($validated);

        return redirect()->route('operaciones.index')
            ->with('success', 'Salida al mercado actualizada exitosamente.');
    }

    public function destroy($id)
    {
        $item = SalidasAlMercado::findOrFail($id);
        $item->delete();

        return redirect()->route('operaciones.index')
            ->with('success', 'Salida al mercado eliminada exitosamente.');
    }

    /**
     * ✅ Cambiado para devolver redirect en lugar de JSON
     * (antes, un <form> HTML que llamara aquí mostraba el JSON crudo al usuario).
     */
    public function destroyMultiple(Request $request)
    {
        $ids = $request->input('ids', []);
        if (empty($ids)) {
            return redirect()->back()->with('error', 'No se seleccionaron registros.');
        }
        $count = SalidasAlMercado::whereIn('Id', $ids)->delete();
        return redirect()->route('operaciones.index')
            ->with('success', "Se eliminaron $count registro(s).");
    }

    public function searchTipoProducto(Request $request)
    {
        $search = $request->get('q', '');
        $tipos = TipoProducto::where('Tipo Producto', 'like', "%{$search}%")
                    ->orWhere('Siglas', 'like', "%{$search}%")
                    ->limit(15)
                    ->get(['Id Tipo Producto', 'Tipo Producto', 'Siglas']);
        return response()->json($tipos);
    }

    public function getProveedoresByTipo(Request $request)
    {
        $idTipo = $request->get('id_tipo');
        if (!$idTipo) return response()->json([]);

        $proveedores = Provider::whereHas('tipoProductoProveedores', function ($q) use ($idTipo) {
                $q->where('Id Tipo Producto', $idTipo);
            })
            ->where('Activo', 1)
            ->get(['Id Proveedor', 'Proveedor', 'Correo Cuba', 'Telef Cuba', 'Correo Cmatriz', 'Telef Cmatriz']);

        return response()->json($proveedores);
    }

    public function exportExcel(Request $request)
    {
        $items = SalidasAlMercado::with(['user', 'solicitud', 'tipoProducto', 'proveedor'])->get();
        return Excel::download(new SalidasMercadoExport($items), 'salidas_mercado.xlsx');
    }

    public function exportPdf(Request $request)
    {
        $items = SalidasAlMercado::with(['user', 'solicitud', 'tipoProducto', 'proveedor'])->get();
        $pdf = PDF::loadView('salidas-mercado.pdf', compact('items'));
        return $pdf->download('salidas_mercado.pdf');
    }

    public function print(Request $request)
    {
        $items = SalidasAlMercado::with(['user', 'solicitud', 'tipoProducto', 'proveedor'])->get();
        return view('salidas-mercado.print', compact('items'));
    }
}