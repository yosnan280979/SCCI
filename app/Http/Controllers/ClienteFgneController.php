<?php

namespace App\Http\Controllers;

use App\Models\ClienteFgne;
use App\Exports\ClientesFgneExport;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;

class ClienteFgneController extends Controller
{
    protected $allowedSortColumns = [
        'id', 'nombre', 'codigo_nit', 'fgne_codigo',
        'email', 'no_registro',
    ];

    /* -------------------------------------------------------------
     *  Helpers privados
     * ------------------------------------------------------------- */
    private function aplicarFiltros(Request $request, $query)
    {
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('nombre', 'like', "%{$search}%")
                  ->orWhere('codigo_nit', 'like', "%{$search}%")
                  ->orWhere('fgne_codigo', 'like', "%{$search}%");
            });
        }

        if ($request->filled('fgne_codigo')) {
            $query->where('fgne_codigo', $request->input('fgne_codigo'));
        }

        if ($request->filled('selected')) {
            $ids = array_filter(explode(',', $request->input('selected')));
            if (!empty($ids)) {
                $query->whereIn('id', $ids);
            }
        }

        return $query;
    }

    private function armarFiltrosTexto(Request $request, ?int $selectedCount = null): array
    {
        $filtros = [];
        if ($request->filled('search')) {
            $filtros[] = "Búsqueda: {$request->input('search')}";
        }
        if ($request->filled('fgne_codigo')) {
            $filtros[] = "Código FGNE: {$request->input('fgne_codigo')}";
        }
        if ($selectedCount !== null && $selectedCount > 0) {
            $filtros[] = "Registros seleccionados: {$selectedCount}";
        }
        return $filtros;
    }

    /**
     * Reglas comunes para store() y update().
     * IMPORTANTE: deben coincidir EXACTAMENTE con el $fillable del modelo
     * y con los name="" del formulario. De lo contrario los campos NO se guardan.
     */
    private function rules(): array
    {
        return [
            'nombre'                     => 'required|string|max:255',
            'no_registro'                => 'nullable|integer',
            'fgne_codigo'                => 'nullable|string|max:50',
            'codigo_nit'                 => 'nullable|string|max:50',
            'objeto_social'              => 'nullable|string',
            'direccion'                  => 'nullable|string',
            'telefonos'                  => 'nullable|string|max:255',
            'email'                      => 'nullable|email|max:255',
            'cuenta_mn'                  => 'nullable|string|max:50',
            'cuenta_usd'                 => 'nullable|string|max:50',
            'cuenta_mlc'                 => 'nullable|string|max:50',
            'sucursal_banco'             => 'nullable|string|max:255',
            'representacion'             => 'nullable|string|max:255',
            'ci_representante'           => 'nullable|string|max:50',   // ← FALTABA (bug del CI)
            'ficha'                      => 'nullable|string|max:50',
            'actualiz_fecha'             => 'nullable|date',            // ← FALTABA
            'actualiz_fecha2'            => 'nullable|date',            // ← FALTABA
            'bases_generales'            => 'nullable|string|max:50',
            'fecha_referencia'           => 'nullable|string|max:50',   // ← FALTABA
            'actualizacion_referencia'   => 'nullable|string|max:50',   // ← FALTABA
            'actualizacion_referencia2'  => 'nullable|string|max:50',   // ← FALTABA
            'ctto_consignacion'          => 'nullable|string|max:50',
            'fecha_ctto_consignacion'    => 'nullable|date',
            'ctto_in_bond'               => 'nullable|string|max:50',
            'fecha_ctto_in_bond'         => 'nullable|date',
        ];
    }

    /* -------------------------------------------------------------
     *  CRUD
     * ------------------------------------------------------------- */
    public function index(Request $request)
    {
        $query = ClienteFgne::query();
        $this->aplicarFiltros($request, $query);

        $sortBy  = $request->input('sort_by', 'id');
        $sortDir = strtolower($request->input('sort_dir', 'desc'));
        if (!in_array($sortBy, $this->allowedSortColumns)) $sortBy = 'id';
        if (!in_array($sortDir, ['asc', 'desc']))         $sortDir = 'desc';

        $items = $query->orderBy($sortBy, $sortDir)
                       ->paginate(25)
                       ->appends($request->query());

        $codigos = ClienteFgne::select('fgne_codigo')
                        ->whereNotNull('fgne_codigo')
                        ->where('fgne_codigo', '!=', '')
                        ->distinct()
                        ->orderBy('fgne_codigo')
                        ->pluck('fgne_codigo');

        return view('clientes-fgne.index', compact('items', 'codigos'));
    }

    public function create()
    {
        return view('clientes-fgne.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate($this->rules());
        ClienteFgne::create($validated);
        return redirect()
            ->route('clientes-fgne.index')
            ->with('success', 'Cliente FGNE creado exitosamente.');
    }

    public function show($id)
    {
        $item = ClienteFgne::findOrFail($id);
        return view('clientes-fgne.show', compact('item'));
    }

    public function edit($id)
    {
        $item = ClienteFgne::findOrFail($id);
        return view('clientes-fgne.edit', compact('item'));
    }

    public function update(Request $request, $id)
    {
        $item = ClienteFgne::findOrFail($id);
        $validated = $request->validate($this->rules());
        $item->update($validated);
        return redirect()
            ->route('clientes-fgne.index')
            ->with('success', 'Actualizado correctamente.');
    }

    public function destroy($id)
    {
        ClienteFgne::findOrFail($id)->delete();
        return redirect()
            ->route('clientes-fgne.index')
            ->with('success', 'Eliminado correctamente.');
    }

    public function destroyMultiple(Request $request)
    {
        $ids = $request->input('selected', []);
        if (!is_array($ids)) {
            $ids = array_filter(explode(',', (string) $ids));
        }

        $count = 0;
        if (!empty($ids)) {
            $count = ClienteFgne::whereIn('id', $ids)->delete();
        }

        return redirect()
            ->route('clientes-fgne.index')
            ->with('success', $count > 0
                ? "Se eliminaron {$count} registro(s) correctamente."
                : 'No se seleccionaron registros.');
    }

    /* -------------------------------------------------------------
     *  Exportaciones / Impresión
     * ------------------------------------------------------------- */
    public function exportExcel(Request $request)
    {
        $query = ClienteFgne::query();
        $this->aplicarFiltros($request, $query);

        $items = $query->orderBy('id', 'desc')->get();
        return Excel::download(new ClientesFgneExport($items), 'clientes_fgne.xlsx');
    }

    public function exportPdf(Request $request)
    {
        $query = ClienteFgne::query();
        $this->aplicarFiltros($request, $query);

        $items = $query->orderBy('id', 'desc')->get();

        $selectedCount = $request->filled('selected')
            ? count(array_filter(explode(',', $request->input('selected'))))
            : 0;

        $filtros = $this->armarFiltrosTexto($request, $selectedCount);

        $pdf = Pdf::loadView('clientes-fgne.pdf', compact('items', 'filtros'))
                  ->setPaper('a4', 'landscape');

        return $pdf->download('clientes_fgne.pdf');
    }

    public function print(Request $request)
    {
        $query = ClienteFgne::query();
        $this->aplicarFiltros($request, $query);

        $items = $query->orderBy('id', 'desc')->get();

        $selectedCount = $request->filled('selected')
            ? count(array_filter(explode(',', $request->input('selected'))))
            : 0;

        $filtros = $this->armarFiltrosTexto($request, $selectedCount);

        return view('clientes-fgne.print', compact('items', 'filtros'));
    }
}