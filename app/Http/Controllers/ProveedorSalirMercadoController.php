<?php

namespace App\Http\Controllers;

use App\Models\ProveedorSalirMercado;
use App\Models\TipoProducto;
use App\Models\Provider;
use App\Models\TipoProductoProveedor;
use App\Models\User;
use App\Models\Specialist;
use App\Models\Solicitud;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use PDF;
use Carbon\Carbon;

class ProveedorSalirMercadoController extends Controller
{
    public function index(Request $request)
    {
        $baseQuery = ProveedorSalirMercado::with(['user', 'tipoProducto', 'datosProveedor']);

        if ($request->filled('search')) {
            $search = $request->search;
            $baseQuery->where(function ($q) use ($search) {
                $q->where('Usuario', 'like', "%{$search}%")
                  ->orWhere('No Solicitud', 'like', "%{$search}%")
                  ->orWhere('añosol', 'like', "%{$search}%")
                  ->orWhereHas('tipoProducto', fn($q2) => $q2->where('Tipo Producto', 'like', "%{$search}%"))
                  ->orWhereHas('datosProveedor', fn($q2) => $q2->where('Proveedor', 'like', "%{$search}%"));
            });
        }

        if ($request->filled('Usuario')) {
            $baseQuery->where('Usuario', 'like', '%' . $request->Usuario . '%');
        }
        if ($request->filled('tipo_producto')) {
            $baseQuery->where('Tipo Producto', $request->tipo_producto);
        }
        if ($request->filled('proveedor')) {
            $baseQuery->where('Proveedor', $request->proveedor);
        }

        $sortBy  = $request->input('sort_by', 'Id');
        $sortDir = strtolower($request->input('sort_dir', 'desc'));
        if (!in_array($sortDir, ['asc', 'desc'])) $sortDir = 'desc';

        $columnMap = [
            'Id'           => 'Id',
            'Usuario'      => 'Usuario',
            'No Solicitud' => 'No Solicitud',
            'No_Solicitud' => 'No Solicitud',
            'Momento'      => 'Momento',
        ];
        $realSortBy = $columnMap[$sortBy] ?? 'Id';

        $currentUser    = Auth::user();
        $userIdentifier = $currentUser->Usuario ?? null;

        $finalQuery = clone $baseQuery;

        if ($userIdentifier) {
            $userQuery = clone $baseQuery;
            $userQuery->where('Usuario', $userIdentifier);
            $userCount = $userQuery->count();

            if ($userCount > 0) {
                $finalQuery = $baseQuery->where('Usuario', $userIdentifier);
            }
        }

        $finalQuery->orderBy($realSortBy, $sortDir);

        $items = $finalQuery->paginate(15)->appends($request->query());

        $tiposProducto = TipoProducto::orderBy('Tipo Producto')->get();
        $proveedores   = Provider::where('Activo', 1)->orderBy('Proveedor')->get();
        $users         = User::orderBy('Usuario')->get(['Usuario']);

        return view('proveedor-salir-mercado.index', compact('items', 'tiposProducto', 'proveedores', 'users'));
    }

    public function create()
    {
        $currentUser = Auth::user();
        $serverNow   = Carbon::now('America/Havana')->format('Y-m-d\TH:i');
        $tiposProducto = TipoProducto::orderBy('Tipo Producto')->get();

        $especialista = Specialist::where('Especialista', $currentUser->Usuario)
            ->where('Activos', 1)
            ->first();

        $solicitudesPorAnio = [];
        if ($especialista) {
            $especialistaId = $especialista->{'Id especialista'};
            $solicitudes = Solicitud::select('No Solicitud', 'añosol')
                ->whereNotNull('No Solicitud')
                ->where('No Solicitud', '!=', '')
                ->where('Id Especialista', $especialistaId)
                ->distinct()
                ->orderBy('añosol', 'desc')
                ->orderBy('No Solicitud', 'asc')
                ->get();

            foreach ($solicitudes as $sol) {
                $anio = $sol->añosol ?: 'Sin año';
                $solicitudesPorAnio[$anio][] = $sol->{'No Solicitud'};
            }
        }

        return view('proveedor-salir-mercado.create', compact(
            'currentUser', 'tiposProducto', 'serverNow', 'solicitudesPorAnio'
        ));
    }

    /**
     * Almacena un registro por cada proveedor seleccionado.
     * Usa transacción para evitar inserciones parciales.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'Usuario'       => 'required|string|exists:Nomenclador Usuarios,Usuario',
            'No_Solicitud'  => 'required|string',
            'añosol'        => 'nullable|integer',
            'Tipo_Producto' => 'required|integer|exists:Nomenclador Tipos Productos,Id Tipo Producto',
            'Proveedor'     => 'required|array',
            'Proveedor.*'   => 'integer|exists:Nomenclador Proveedores,Id Proveedor',
            'Momento'       => 'nullable|date',
        ]);

        $proveedores = $validated['Proveedor'];
        $baseData = [
            'Usuario'       => Auth::user()->Usuario,
            'No Solicitud'  => $validated['No_Solicitud'],
            'añosol'        => $validated['añosol'] ?? null,
            'Tipo Producto' => $validated['Tipo_Producto'],
            'Momento'       => $validated['Momento'] ?? now(),
        ];

        $insertedIds = [];

        try {
            DB::beginTransaction();

            foreach ($proveedores as $idProveedor) {
                $item = ProveedorSalirMercado::create(array_merge($baseData, ['Proveedor' => $idProveedor]));
                $insertedIds[] = $item->Id;
            }

            DB::commit();
        } catch (\Throwable $e) {
            DB::rollBack();
            return back()
                ->withErrors(['error' => 'No se pudieron guardar los registros: ' . $e->getMessage()])
                ->withInput();
        }

        $action = $request->input('action', 'save');

        switch ($action) {
            case 'save_print':
                return redirect()->route('proveedor-salir-mercado.print', [
                    'selected_ids' => implode(',', $insertedIds)
                ])->with('success', 'Registros guardados. Abriendo vista de impresión...');
            case 'save_excel':
                return redirect()->route('proveedor-salir-mercado.export.excel', [
                    'selected_ids' => implode(',', $insertedIds)
                ])->with('success', 'Registros guardados. Descargando Excel...');
            case 'save_pdf':
                return redirect()->route('proveedor-salir-mercado.export.pdf', [
                    'selected_ids' => implode(',', $insertedIds)
                ])->with('success', 'Registros guardados. Descargando PDF...');
            default: // 'save'
                return redirect()->route('proveedor-salir-mercado.index')
                    ->with('success', 'Registros creados exitosamente (' . count($proveedores) . ' proveedores).');
        }
    }

    public function show($id)
    {
        $item = ProveedorSalirMercado::with(['user', 'tipoProducto', 'datosProveedor'])->findOrFail($id);
        return view('proveedor-salir-mercado.show', compact('item'));
    }

    public function edit($id)
    {
        $item = ProveedorSalirMercado::with(['user', 'tipoProducto', 'datosProveedor'])->findOrFail($id);

        $creatorUser = null;
        if ($item->Usuario) {
            $creatorUser = User::where('Usuario', $item->Usuario)->first(['Usuario']);
        }

        $proveedoresAsociados = collect();

        if ($item->tipoProducto) {
            $idTipo = $item->tipoProducto->{'Id Tipo Producto'} ?? null;
            if ($idTipo) {
                $proveedorIds = TipoProductoProveedor::where('Id Tipo Producto', $idTipo)
                    ->pluck('Id Proveedor')
                    ->toArray();

                if (!empty($proveedorIds)) {
                    $proveedoresAsociados = Provider::whereIn('Id Proveedor', $proveedorIds)
                        ->where('Activo', 1)
                        ->orderBy('Proveedor')
                        ->get();
                }
            }

            if ($proveedoresAsociados->isEmpty()) {
                $nombreTipo = $item->tipoProducto->{'Tipo Producto'} ?? null;
                if ($nombreTipo) {
                    $proveedoresAsociados = Provider::where('Activo', 1)
                        ->where('Proveedor', 'like', "%{$nombreTipo}%")
                        ->orderBy('Proveedor')
                        ->get();
                }
            }
        }

        if ($proveedoresAsociados->isEmpty() && $item->Proveedor) {
            if (is_numeric($item->Proveedor)) {
                $prov = Provider::where('Id Proveedor', $item->Proveedor)->first();
                if ($prov) $proveedoresAsociados = collect([$prov]);
            } else {
                $prov = Provider::where('Proveedor', $item->Proveedor)->first();
                if ($prov) $proveedoresAsociados = collect([$prov]);
            }
        }

        return view('proveedor-salir-mercado.edit', [
            'item'                 => $item,
            'creatorUser'          => $creatorUser,
            'proveedoresAsociados' => $proveedoresAsociados
        ]);
    }

    public function update(Request $request, $id)
    {
        $item = ProveedorSalirMercado::findOrFail($id);

        $validated = $request->validate([
            'Usuario'       => 'required|string|exists:Nomenclador Usuarios,Usuario',
            'No_Solicitud'  => 'required|string',
            'añosol'        => 'nullable|integer',
            'Tipo_Producto' => 'required|integer|exists:Nomenclador Tipos Productos,Id Tipo Producto',
            'Proveedor'     => 'required|integer|exists:Nomenclador Proveedores,Id Proveedor',
            'Momento'       => 'nullable|date',
        ]);

        $item->update([
            'Usuario'       => $validated['Usuario'],
            'No Solicitud'  => $validated['No_Solicitud'],
            'añosol'        => $validated['añosol'] ?? $item->añosol,
            'Tipo Producto' => $validated['Tipo_Producto'],
            'Proveedor'     => $validated['Proveedor'],
            'Momento'       => $validated['Momento'] ?? $item->Momento,
        ]);

        return redirect()->route('proveedor-salir-mercado.index')
            ->with('success', 'Registro actualizado.');
    }

    public function destroy($id)
    {
        $item = ProveedorSalirMercado::findOrFail($id);
        $item->delete();

        return redirect()->route('proveedor-salir-mercado.index')
            ->with('success', 'Registro eliminado.');
    }

    public function destroyMultiple(Request $request)
    {
        $ids = $request->input('selected_ids', []);
        if (empty($ids)) {
            return redirect()->back()->with('error', 'No se seleccionaron registros.');
        }
        $count = ProveedorSalirMercado::whereIn('Id', $ids)->delete();
        return redirect()->route('proveedor-salir-mercado.index')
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
        if (!$idTipo) {
            return response()->json([]);
        }

        $proveedorIds = TipoProductoProveedor::where('Id Tipo Producto', $idTipo)
            ->pluck('Id Proveedor');

        if ($proveedorIds->isEmpty()) {
            return response()->json([]);
        }

        $proveedores = Provider::whereIn('Id Proveedor', $proveedorIds)
            ->where('Activo', 1)
            ->get([
                'Id Proveedor',
                'Proveedor',
                'Correo Cuba',
                'Telef Cuba',
                'Correo Cmatriz',
                'Telef Cmatriz',
                'Direccion Cuba',
                'Direccion Cmatriz'
            ]);

        $result = $proveedores->map(function ($p) {
            return [
                'Id Proveedor'      => $p->{'Id Proveedor'},
                'Proveedor'         => $p->{'Proveedor'},
                'Correo Cuba'       => $p->{'Correo Cuba'} ?? null,
                'Telef Cuba'        => $p->{'Telef Cuba'} ?? null,
                'Correo Cmatriz'    => $p->{'Correo Cmatriz'} ?? null,
                'Telef Cmatriz'     => $p->{'Telef Cmatriz'} ?? null,
                'Direccion Cuba'    => $p->{'Direccion Cuba'} ?? $p->{'Dirección Cuba'} ?? null,
                'Direccion Cmatriz' => $p->{'Direccion Cmatriz'} ?? $p->{'Dirección Cmatriz'} ?? null,
            ];
        })->values();

        return response()->json($result);
    }

    public function exportExcel(Request $request)
    {
        $selected = $request->input('selected_ids', '');
        if (empty($selected)) {
            return redirect()->back()->with('error', 'Seleccione los registros que desea exportar a Excel.');
        }
        $ids = array_filter(explode(',', $selected));
        if (empty($ids)) {
            return redirect()->back()->with('error', 'No se encontraron registros seleccionados válidos.');
        }
        $items = ProveedorSalirMercado::with(['user', 'tipoProducto', 'datosProveedor'])
            ->whereIn('Id', $ids)
            ->orderBy('Id')
            ->get();
        return Excel::download(new \App\Exports\ProveedorSalirMercadoExport($items), 'proveedor-salir-mercado_' . date('Y-m-d') . '.xlsx');
    }

    public function exportPdf(Request $request)
    {
        $selected = $request->input('selected_ids', '');
        if (empty($selected)) {
            return redirect()->back()->with('error', 'Seleccione los registros que desea exportar a PDF.');
        }
        $ids = array_filter(explode(',', $selected));
        if (empty($ids)) {
            return redirect()->back()->with('error', 'No se encontraron registros seleccionados válidos.');
        }
        $items = ProveedorSalirMercado::with(['user', 'tipoProducto', 'datosProveedor'])
            ->whereIn('Id', $ids)
            ->orderBy('Id')
            ->get();
        $pdf = PDF::loadView('proveedor-salir-mercado.pdf', [
            'items'   => $items,
            'filtros' => []
        ]);
        $pdf->setPaper('A4', 'landscape');
        return $pdf->download('proveedor-salir-mercado_' . date('Y-m-d') . '.pdf');
    }

    public function print(Request $request)
    {
        $selected = $request->input('selected_ids', '');
        if (empty($selected)) {
            return redirect()->back()->with('error', 'Seleccione los registros que desea imprimir.');
        }
        $ids = array_filter(explode(',', $selected));
        if (empty($ids)) {
            return redirect()->back()->with('error', 'No se encontraron registros seleccionados válidos.');
        }
        $items = ProveedorSalirMercado::with(['user', 'tipoProducto', 'datosProveedor'])
            ->whereIn('Id', $ids)
            ->orderBy('Id')
            ->get();
        return view('proveedor-salir-mercado.print', compact('items'));
    }
}