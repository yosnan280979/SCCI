<?php

namespace App\Http\Controllers;

use App\Models\ClienteEstatal;
use App\Exports\ClientesEstatalesExport;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;

class ClienteEstatalController extends Controller
{
    protected $allowedSortColumns = [
        'id', 'no_cons', 'no_bases_generales', 'nombre_empresa',
        'codigo_reeup', 'ministerio', 'email', 'telefono',
    ];

    /* -------------------------------------------------------------
     *  Helpers privados
     * ------------------------------------------------------------- */
    private function aplicarFiltros(Request $request, $query)
    {
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('nombre_empresa', 'like', "%{$search}%")
                  ->orWhere('codigo_reeup', 'like', "%{$search}%")
                  ->orWhere('no_cons', 'like', "%{$search}%")
                  ->orWhere('no_bases_generales', 'like', "%{$search}%");
            });
        }

        if ($request->filled('ministerio')) {
            $query->where('ministerio', $request->input('ministerio'));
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
        if ($request->filled('ministerio')) {
            $filtros[] = "Ministerio: {$request->input('ministerio')}";
        }
        if ($selectedCount !== null && $selectedCount > 0) {
            $filtros[] = "Registros seleccionados: {$selectedCount}";
        }
        return $filtros;
    }

    /* -------------------------------------------------------------
     *  CRUD
     * ------------------------------------------------------------- */
    public function index(Request $request)
    {
        $query = ClienteEstatal::query();
        $this->aplicarFiltros($request, $query);

        $sortBy  = $request->input('sort_by', 'id');
        $sortDir = strtolower($request->input('sort_dir', 'desc'));

        if (!in_array($sortBy, $this->allowedSortColumns)) $sortBy = 'id';
        if (!in_array($sortDir, ['asc', 'desc']))         $sortDir = 'desc';

        $items = $query->orderBy($sortBy, $sortDir)
                       ->paginate(25)
                       ->appends($request->query());

        $ministerios = ClienteEstatal::select('ministerio')
                        ->whereNotNull('ministerio')
                        ->where('ministerio', '!=', '')
                        ->distinct()
                        ->orderBy('ministerio')
                        ->pluck('ministerio');

        return view('clientes-estatales.index', compact('items', 'ministerios'));
    }

    public function create()
    {
        return view('clientes-estatales.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate($this->rules());
        ClienteEstatal::create($validated);
        return redirect()
            ->route('clientes-estatales.index')
            ->with('success', 'Cliente Estatal creado exitosamente.');
    }

    public function show($id)
    {
        $item = ClienteEstatal::findOrFail($id);
        return view('clientes-estatales.show', compact('item'));
    }

    public function edit($id)
    {
        $item = ClienteEstatal::findOrFail($id);
        return view('clientes-estatales.edit', compact('item'));
    }

    public function update(Request $request, $id)
    {
        $item = ClienteEstatal::findOrFail($id);
        $validated = $request->validate($this->rules());
        $item->update($validated);
        return redirect()
            ->route('clientes-estatales.index')
            ->with('success', 'Actualizado correctamente.');
    }

    public function destroy($id)
    {
        $item = ClienteEstatal::findOrFail($id);
        $item->delete();
        return redirect()
            ->route('clientes-estatales.index')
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
            $count = ClienteEstatal::whereIn('id', $ids)->delete();
        }

        return redirect()
            ->route('clientes-estatales.index')
            ->with('success', $count > 0
                ? "Se eliminaron {$count} registro(s) correctamente."
                : 'No se seleccionaron registros.');
    }

    private function rules(): array
    {
        return [
            'no_cons'             => 'nullable|integer',
            'no_bases_generales'  => 'nullable|string|max:100',
            'nombre_empresa'      => 'required|string|max:255',
            'codigo_reeup'        => 'nullable|string|max:50',
            'ministerio'          => 'nullable|string|max:255',
            'resolucion_creacion' => 'nullable|string|max:255',
            'direccion'           => 'nullable|string',
            'telefono'            => 'nullable|string|max:255',
            'director'            => 'nullable|string|max:255',
            'resolucion_director' => 'nullable|string|max:255',
            'email'               => 'nullable|email|max:255',
            'cuentas_bancarias'   => 'nullable|string',
            'convenios'           => 'nullable|string',   // ← columna real
            'anio_2020'           => 'nullable|string|max:50',
            'anio_2021'           => 'nullable|string|max:50',
            'anio_2022'           => 'nullable|string|max:50',
            'anio_2023'           => 'nullable|string|max:50',
            'anio_2024'           => 'nullable|string|max:50',
            'anio_2025'           => 'nullable|string|max:50',
            'anio_2026'           => 'nullable|string|max:50',
        ];
    }

    /* -------------------------------------------------------------
     *  Exportaciones / Impresión
     * ------------------------------------------------------------- */
    public function exportExcel(Request $request)
    {
        $query = ClienteEstatal::query();
        $this->aplicarFiltros($request, $query);

        $items = $query->orderBy('id', 'desc')->get();
        return Excel::download(new ClientesEstatalesExport($items), 'clientes_estatales.xlsx');
    }

    public function exportPdf(Request $request)
    {
        $query = ClienteEstatal::query();
        $this->aplicarFiltros($request, $query);

        $items = $query->orderBy('id', 'desc')->get();

        $selectedCount = $request->filled('selected')
            ? count(array_filter(explode(',', $request->input('selected'))))
            : 0;

        $filtros = $this->armarFiltrosTexto($request, $selectedCount);

        $pdf = Pdf::loadView('clientes-estatales.pdf', compact('items', 'filtros'))
                  ->setPaper('a4', 'landscape');

        return $pdf->download('clientes_estatales.pdf');
    }

    public function print(Request $request)
    {
        $query = ClienteEstatal::query();
        $this->aplicarFiltros($request, $query);

        $items = $query->orderBy('id', 'desc')->get();

        $selectedCount = $request->filled('selected')
            ? count(array_filter(explode(',', $request->input('selected'))))
            : 0;

        $filtros = $this->armarFiltrosTexto($request, $selectedCount);

        return view('clientes-estatales.print', compact('items', 'filtros'));
    }
}