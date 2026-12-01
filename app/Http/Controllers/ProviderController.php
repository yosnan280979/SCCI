<?php

namespace App\Http\Controllers;

use App\Models\Provider;
use App\Models\Pais;
use App\Models\TipoProveedor;
use App\Models\Currency;
use App\Models\TipoProducto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\ProvidersExport;
use PDF;

class ProviderController extends Controller
{
    public function index(Request $request)
    {
        $query = Provider::with([
            'pais',
            'tipoProveedor',
            'tipoProducto',
            'datosPersonalCubano',
            'datosPersonalExtranjero',
        ]);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('Proveedor', 'like', "%{$search}%")
                  ->orWhere('No Exp', 'like', "%{$search}%")
                  ->orWhere('Correo', 'like', "%{$search}%")
                  ->orWhere('Codigo MINCEX', 'like', "%{$search}%");
            });
        }

        if ($request->filled('pais'))            $query->where('País', $request->pais);
        if ($request->filled('activo'))          $query->where('Activo', $request->activo);
        if ($request->filled('tipo_proveedor'))  $query->where('Id Tipo Prov', $request->tipo_proveedor);
        if ($request->filled('oficina_cuba'))    $query->where('Oficina Cuba', $request->oficina_cuba);

        $allowedSorts = [
            'Id Proveedor'  => 'Id Proveedor',
            'Proveedor'     => 'Proveedor',
            'No Exp'        => 'No Exp',
            'País'          => 'País',
            'Activo'        => 'Activo',
            'Correo'        => 'Correo',
            'Codigo MINCEX' => 'Codigo MINCEX',
            'Fecha CC'      => 'Fecha CC',
        ];

        $requestedSortBy = $request->input('sort_by');
        $sortBy = 'Id Proveedor';
        if (!empty($requestedSortBy) && isset($allowedSorts[$requestedSortBy])) {
            $sortBy = $allowedSorts[$requestedSortBy];
        }

        $requestedSortDir = strtolower($request->input('sort_dir', 'desc') ?? 'desc');
        $sortDir = ($requestedSortDir === 'asc') ? 'asc' : 'desc';

        $query->orderBy($sortBy, $sortDir);

        $providers = $query->paginate(20)->appends($request->query());

        $paises          = Pais::orderBy('País')->get();
        $tiposProveedor  = TipoProveedor::orderBy('Tipo Proveedor')->get();

        return view('nomencladores.providers.index', compact('providers', 'paises', 'tiposProveedor'));
    }

    public function create()
    {
        $paises          = Pais::orderBy('País')->get();
        $tiposProveedor  = TipoProveedor::orderBy('Tipo Proveedor')->get();
        $monedas         = Currency::orderBy('Moneda')->get();
        $tiposProducto   = TipoProducto::orderBy('Tipo Producto')->get();

        return view('nomencladores.providers.create', compact('paises', 'tiposProveedor', 'monedas', 'tiposProducto'));
    }


    private function syncTiposProductoProveedor(Provider $provider, array $tiposSeleccionados): void
    {
        $pid = $provider->{'Id Proveedor'} ?? $provider->id ?? null;
        if (!$pid) return;
        foreach ($tiposSeleccionados as $tid) {
            $tid = (int) $tid;
            if ($tid <= 0) continue;
            try {
                \App\Models\TipoProductoProveedor::firstOrCreate(
                    ['Id Tipo Producto' => $tid, 'Id Proveedor' => (int)$pid],
                    ['Datos' => null]
                );
            } catch (\Throwable $e) {
                \Illuminate\Support\Facades\Log::warning('syncTiposProductoProveedor: '.$e->getMessage());
            }
        }
    }
    public function store(Request $request)
    {
        $validated = $request->validate($this->validationRules());

        $tiposSeleccionados = $request->input('id_tipo_producto', []);

        if (!empty($tiposSeleccionados) && is_array($tiposSeleccionados)) {
            $validated['id_tipo_producto'] = implode(',', $tiposSeleccionados);

            $nombres = TipoProducto::whereIn('Id Tipo Producto', $tiposSeleccionados)
                                   ->pluck('Tipo Producto')
                                   ->implode(', ');

            $productosActual = $validated['productos'] ?? '';
            $validated['productos'] = $nombres . ($productosActual ? "\n" . $productosActual : '');
        } else {
            $validated['id_tipo_producto'] = null;
        }

        unset($validated['personal_cubano']);
        unset($validated['personal_extranjero']);

        $dbData = Provider::mapToDbColumns($validated);
        $provider = Provider::create($dbData);

        // Integración automática: perfil de riesgo y cribado del proveedor.
        try {
            $risk = app(\App\Services\SupplierRiskService::class);
            $risk->registrar((int) $provider->getKey(), [
                'nivel_riesgo' => 'bajo', 'estado' => 'registro',
                'pais' => $provider->{'Id Pais'} ?? null,
            ]);
            app(\App\Services\TradeComplianceService::class)->screen(
                (string) ($provider->Proveedor ?? ''), 'proveedor', $provider->getKey(),
                auth()->user()->Usuario ?? 'sistema'
            );
        } catch (\Throwable $e) {}

        $this->guardarPersonalCubano($provider, $request);
        $this->guardarPersonalExtranjero($provider, $request);

        return redirect()->route('proveedores.index')->with('success', 'Proveedor creado exitosamente.');
    }

    public function show($id)
    {
        $provider = Provider::with([
            'pais',
            'tipoProveedor',
            'tipoProducto',
            'datosPersonalCubano',
            'datosPersonalExtranjero',
        ])->findOrFail($id);

        return view('nomencladores.providers.show', compact('provider'));
    }

    public function edit($id)
    {
        $provider = Provider::with([
            'pais',
            'tipoProveedor',
            'datosPersonalCubano',
            'datosPersonalExtranjero',
        ])->findOrFail($id);

        $paises          = Pais::orderBy('País')->get();
        $tiposProveedor  = TipoProveedor::orderBy('Tipo Proveedor')->get();
        $monedas         = Currency::orderBy('Moneda')->get();
        $tiposProducto   = TipoProducto::orderBy('Tipo Producto')->get();

        return view('nomencladores.providers.edit', compact('provider', 'paises', 'tiposProveedor', 'monedas', 'tiposProducto'));
    }

    public function update(Request $request, $id)
    {
        $provider = Provider::findOrFail($id);

        $validated = $request->validate($this->validationRules());

        $tiposSeleccionados = $request->input('id_tipo_producto', []);

        if (!empty($tiposSeleccionados) && is_array($tiposSeleccionados)) {
            $validated['id_tipo_producto'] = implode(',', $tiposSeleccionados);

            // ✅ FIX: eliminar el prefijo viejo antes de prepender el nuevo
            // para evitar duplicar los nombres en cada edición
            $productosTexto = $validated['productos'] ?? '';

            $oldTipoIds = $provider->{'Id Tipo Producto'} ?? '';
            if (!empty($oldTipoIds)) {
                $oldIds = array_filter(array_map('trim', explode(',', $oldTipoIds)));
                if (!empty($oldIds)) {
                    $oldNames = TipoProducto::whereIn('Id Tipo Producto', $oldIds)
                                            ->pluck('Tipo Producto')
                                            ->implode(', ');
                    if ($oldNames && str_starts_with($productosTexto, $oldNames)) {
                        $productosTexto = ltrim(substr($productosTexto, strlen($oldNames)), "\r\n");
                    }
                }
            }

            $nuevosNombres = TipoProducto::whereIn('Id Tipo Producto', $tiposSeleccionados)
                                         ->pluck('Tipo Producto')
                                         ->implode(', ');

            $validated['productos'] = $nuevosNombres . ($productosTexto ? "\n" . $productosTexto : '');
        } else {
            $validated['id_tipo_producto'] = null;
        }

        unset($validated['personal_cubano']);
        unset($validated['personal_extranjero']);

        $dbData = Provider::mapToDbColumns($validated);

        foreach ($dbData as $column => $value) {
            $provider->setAttribute($column, $value);
        }
        $provider->save();
        $tiposSeleccionados = $request->input('id_tipo_producto', []);
        $this->syncTiposProductoProveedor($provider, is_array($tiposSeleccionados) ? $tiposSeleccionados : []);

        try {
            app(\App\Services\SupplierRiskService::class)->registrar((int) $provider->getKey(), [
                'pais' => $provider->{'Id Pais'} ?? null,
            ]);
            app(\App\Services\TradeComplianceService::class)->screen(
                (string) ($provider->Proveedor ?? ''), 'proveedor', $provider->getKey(),
                auth()->user()->Usuario ?? 'sistema'
            );
        } catch (\Throwable $e) {}

        $provider->datosPersonalCubano()->delete();
        $this->guardarPersonalCubano($provider, $request);

        $provider->datosPersonalExtranjero()->delete();
        $this->guardarPersonalExtranjero($provider, $request);

        try { app(\App\Services\CompetitiveAdvantageService::class)->recordLineage('proveedor', $provider->{'Id Proveedor'} ?? $provider->id ?? null, 'manual_form_proveedor', 'Actualización de proveedor', ['nombre'=>$provider->Proveedor ?? null]); } catch (\Throwable $e2) {}
        return redirect()->route('proveedores.index')->with('success', 'Proveedor actualizado exitosamente.');
    }

    public function destroy($id)
    {
        $provider = Provider::findOrFail($id);
        $pid=$provider->{'Id Proveedor'} ?? $provider->id ?? null; $pname=$provider->Proveedor ?? null;
        $provider->delete();
        try { app(\App\Services\CompetitiveAdvantageService::class)->recordLineage('proveedor', $pid, 'manual_form_proveedor', 'Eliminación de proveedor', ['nombre'=>$pname]); } catch (\Throwable $e2) {}

        return redirect()->route('proveedores.index')->with('success', 'Proveedor eliminado exitosamente.');
    }

    public function destroyMultiple(Request $request)
    {
        $ids = $request->input('selected_ids', []);
        if (empty($ids)) {
            return redirect()->back()->with('error', 'No se seleccionaron proveedores para eliminar.');
        }
        $count = Provider::whereIn('Id Proveedor', $ids)->delete();
        return redirect()->route('proveedores.index')->with('success', "Se eliminaron $count proveedores correctamente.");
    }

    // ===================== EXPORTACIONES =====================

    public function exportExcel(Request $request)
    {
        $query = Provider::with([
            'pais',
            'tipoProveedor',
            'tipoProducto',
            'datosPersonalCubano',
            'datosPersonalExtranjero',
        ]);
        $this->aplicarFiltros($query, $request);
        if ($request->filled('selected_ids')) {
            $ids = array_filter(explode(',', $request->selected_ids));
            if (!empty($ids)) $query->whereIn('Id Proveedor', $ids);
        }
        $sortBy    = $this->sanitizeSortByForExport($request->input('sort_by'));
        $sortDir   = $this->sanitizeSortDir($request->input('sort_dir'));
        $providers = $query->orderBy($sortBy, $sortDir)->get();

        return Excel::download(new ProvidersExport($providers), 'proveedores.xlsx');
    }

    public function exportPdf(Request $request)
    {
        $query = Provider::with([
            'pais',
            'tipoProveedor',
            'tipoProducto',
            'datosPersonalCubano',
            'datosPersonalExtranjero',
        ]);
        $this->aplicarFiltros($query, $request);
        if ($request->filled('selected_ids')) {
            $ids = array_filter(explode(',', $request->selected_ids));
            if (!empty($ids)) $query->whereIn('Id Proveedor', $ids);
        }
        $sortBy    = $this->sanitizeSortByForExport($request->input('sort_by'));
        $sortDir   = $this->sanitizeSortDir($request->input('sort_dir'));
        $providers = $query->orderBy($sortBy, $sortDir)->get();

        $pdf = PDF::loadView('nomencladores.providers.pdf', [
            'providers' => $providers,
            'filtros'   => $this->obtenerFiltros($request),
        ]);

        $pdf->setPaper('A3', 'landscape');

        return $pdf->download('proveedores.pdf');
    }

    public function print(Request $request)
    {
        $query = Provider::with([
            'pais',
            'tipoProveedor',
            'tipoProducto',
            'datosPersonalCubano',
            'datosPersonalExtranjero',
        ]);
        $this->aplicarFiltros($query, $request);
        if ($request->filled('selected_ids')) {
            $ids = array_filter(explode(',', $request->selected_ids));
            if (!empty($ids)) $query->whereIn('Id Proveedor', $ids);
        }
        $sortBy    = $this->sanitizeSortByForExport($request->input('sort_by'));
        $sortDir   = $this->sanitizeSortDir($request->input('sort_dir'));
        $providers = $query->orderBy($sortBy, $sortDir)->get();

        return view('nomencladores.providers.print', [
            'providers' => $providers,
            'filtros'   => $this->obtenerFiltros($request),
        ]);
    }

    // ===================== AUXILIARES =====================

    private function guardarPersonalCubano(Provider $provider, Request $request)
    {
        $personalCubano = $request->input('personal_cubano');

        if (!is_array($personalCubano) || empty($personalCubano)) {
            return;
        }

        foreach ($personalCubano as $index => $data) {
            $funcionario = $data['funcionario']
                        ?? $data['funcionario_cubano']
                        ?? $data['Funcionario_cubano']
                        ?? $data['Funcionario cubano']
                        ?? null;

            $carnet = $data['carnet']
                   ?? $data['carnet_acorec']
                   ?? $data['Carnet_Acorec']
                   ?? null;

            if (!empty($funcionario)) {
                try {
                    $provider->datosPersonalCubano()->create([
                        'Funcionario cubano' => $funcionario,
                        'Carnet Acorec'      => $carnet,
                        'Activo'             => 1,
                    ]);
                } catch (\Exception $e) {
                    Log::error("Error al crear personal cubano", [
                        'error' => $e->getMessage(),
                        'data'  => $data,
                    ]);
                }
            }
        }
    }

    private function guardarPersonalExtranjero(Provider $provider, Request $request)
    {
        $personalExtranjero = $request->input('personal_extranjero');

        if (!is_array($personalExtranjero) || empty($personalExtranjero)) {
            return;
        }

        foreach ($personalExtranjero as $index => $data) {
            $funcionario = $data['funcionario']
                        ?? $data['funcionario_extranjero']
                        ?? $data['Funcionario_extranjero']
                        ?? $data['Funcionario extranjero']
                        ?? null;

            $cargo = $data['cargo']
                  ?? $data['Cargo']
                  ?? null;

            if (!empty($funcionario)) {
                try {
                    $provider->datosPersonalExtranjero()->create([
                        'Funcionario extranjero' => $funcionario,
                        'Cargo'                  => $cargo,
                        'Activo'                 => 1,
                        'Firmante'               => 0,
                    ]);
                } catch (\Exception $e) {
                    Log::error("Error al crear personal extranjero", [
                        'error' => $e->getMessage(),
                        'data'  => $data,
                    ]);
                }
            }
        }
    }

    private function aplicarFiltros($query, Request $request)
    {
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('Proveedor', 'like', "%{$search}%")
                  ->orWhere('No Exp', 'like', "%{$search}%")
                  ->orWhere('Correo', 'like', "%{$search}%")
                  ->orWhere('Codigo MINCEX', 'like', "%{$search}%");
            });
        }
        if ($request->filled('pais'))            $query->where('País', $request->pais);
        if ($request->filled('activo'))          $query->where('Activo', $request->activo);
        if ($request->filled('tipo_proveedor'))  $query->where('Id Tipo Prov', $request->tipo_proveedor);
        if ($request->filled('oficina_cuba'))    $query->where('Oficina Cuba', $request->oficina_cuba);
    }

    private function obtenerFiltros(Request $request)
    {
        $filtros = [];
        if ($request->filled('search'))          $filtros[] = "Búsqueda: " . $request->search;
        if ($request->filled('pais')) {
            $pais = Pais::find($request->pais);
            $filtros[] = "País: " . ($pais ? $pais->País : $request->pais);
        }
        if ($request->filled('activo'))          $filtros[] = "Estado: " . ($request->activo == '1' ? 'Activo' : 'Inactivo');
        if ($request->filled('tipo_proveedor')) {
            $tipo = TipoProveedor::find($request->tipo_proveedor);
            $filtros[] = "Tipo: " . ($tipo ? $tipo->{'Tipo Proveedor'} : $request->tipo_proveedor);
        }
        if ($request->filled('oficina_cuba'))    $filtros[] = "Oficina Cuba: " . ($request->oficina_cuba == '1' ? 'Sí' : 'No');
        return $filtros;
    }

    private function validationRules()
    {
        return [
            'no_exp'    => 'nullable|string|max:255',
            'proveedor' => 'required|string|max:255',
            'pais'      => 'nullable|integer',
            'activo'    => 'nullable|boolean',

            'correo' => ['nullable', 'string', 'max:255', function ($attribute, $value, $fail) {
                $emails = array_map('trim', explode(',', $value));
                foreach ($emails as $email) {
                    if (!empty($email) && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                        $fail("El campo $attribute contiene uno o más correos con formato inválido.");
                    }
                }
            }],

            'codigo_mincex'    => 'nullable|string|max:255',
            'fecha_cc'         => 'nullable|date',
            'id_tipo_prov'     => 'nullable|integer',
            'oficina_cuba'     => 'nullable|boolean',

            'correo_cuba' => ['nullable', 'string', 'max:255', function ($attribute, $value, $fail) {
                $emails = array_map('trim', explode(',', $value));
                foreach ($emails as $email) {
                    if (!empty($email) && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                        $fail("El campo $attribute contiene uno o más correos con formato inválido.");
                    }
                }
            }],

            'direccion_cuba'    => 'nullable|string|max:500',
            'direccion_cmatriz' => 'nullable|string|max:500',

            'correo_cmatriz' => ['nullable', 'string', 'max:255', function ($attribute, $value, $fail) {
                $emails = array_map('trim', explode(',', $value));
                foreach ($emails as $email) {
                    if (!empty($email) && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                        $fail("El campo $attribute contiene uno o más correos con formato inválido.");
                    }
                }
            }],

            'telef_cuba'            => 'nullable|string|max:50',
            'telef_cmatriz'         => 'nullable|string|max:50',
            'fax_cuba'              => 'nullable|string|max:50',
            'fax_cmatriz'           => 'nullable|string|max:50',
            'productos'             => 'nullable|string',
            'vigencia_cc'           => 'nullable|date',
            'no_registro_cc'        => 'nullable|string|max:255',
            'siglas'                => 'nullable|string|max:10',
            'logo'                  => 'nullable|boolean',
            'sitio_web'             => 'nullable|string|max:255',
            'fecha_fundacion'       => 'nullable|date',
            'capital_social'        => 'nullable|numeric',
            'id_moneda'             => 'nullable|integer',
            'codigo_postal_cmatriz' => 'nullable|string|max:20',
            'codigo_postal_cuba'    => 'nullable|string|max:20',
            'registro_mercantil'    => 'nullable|string|max:255',
            'fecha_rm'              => 'nullable|date',
            'fecha_v_rm'            => 'nullable|date',
            'region_cmatriz'        => 'nullable|string|max:255',
            'ciudad_cmatriz'        => 'nullable|string|max:255',
            'no_esc_cons'           => 'nullable|string|max:50',
            'fecha_esc_cons'        => 'nullable|date',
            'notario'               => 'nullable|string|max:50',
            'fecha_confa1'          => 'nullable|date',
            'fecha_aval_bcuba'      => 'nullable|date',
            'fecha_aval_bext'       => 'nullable|date',
            'ano_ultbalance'        => 'nullable|integer',
            'fecha_alta_comite'     => 'nullable|date',
            'acta_alta_comite'      => 'nullable|string|max:255',
            'acuerdo_alta_comite'   => 'nullable|string|max:255',
            'fecha_alta_consejo'    => 'nullable|date',
            'acta_alta_consejo'     => 'nullable|string|max:255',
            'acuerdo_alta_consejo'  => 'nullable|string|max:255',
            'fecha_baja_consejo'    => 'nullable|date',
            'acta_baja_consejo'     => 'nullable|string|max:255',
            'acuerdo_baja_consejo'  => 'nullable|string|max:255',
            'temp_observ'           => 'nullable|string',

            'id_tipo_producto'      => 'nullable|array',
            'id_tipo_producto.*'    => 'integer|exists:App\Models\TipoProducto,Id Tipo Producto',

            'personal_cubano'                       => 'nullable|array',
            'personal_cubano.*.funcionario'         => 'nullable|string|max:255',
            'personal_cubano.*.funcionario_cubano'  => 'nullable|string|max:255',
            'personal_cubano.*.carnet'              => 'nullable|string|max:50',
            'personal_cubano.*.carnet_acorec'       => 'nullable|string|max:50',

            'personal_extranjero'                          => 'nullable|array',
            'personal_extranjero.*.funcionario'            => 'nullable|string|max:255',
            'personal_extranjero.*.funcionario_extranjero' => 'nullable|string|max:255',
            'personal_extranjero.*.cargo'                  => 'nullable|string|max:255',
        ];
    }

    private function sanitizeSortDir($requestedSortDir)
    {
        if (empty($requestedSortDir)) return 'desc';
        $dir = strtolower($requestedSortDir);
        return ($dir === 'asc') ? 'asc' : 'desc';
    }

    private function sanitizeSortByForExport($requestedSortBy)
    {
        $allowed = [
            'Id Proveedor'  => 'Id Proveedor',
            'Proveedor'     => 'Proveedor',
            'No Exp'        => 'No Exp',
            'País'          => 'País',
            'Activo'        => 'Activo',
            'Correo'        => 'Correo',
            'Codigo MINCEX' => 'Codigo MINCEX',
            'Fecha CC'      => 'Fecha CC',
        ];
        if (empty($requestedSortBy)) return 'Id Proveedor';
        if (isset($allowed[$requestedSortBy])) return $allowed[$requestedSortBy];
        $lower = strtolower(str_replace(['-', '_'], [' ', ' '], $requestedSortBy));
        $variants = [
            'id'           => 'Id Proveedor',
            'id_proveedor' => 'Id Proveedor',
            'proveedor'    => 'Proveedor',
            'no_exp'       => 'No Exp',
            'pais'         => 'País',
            'activo'       => 'Activo',
            'correo'       => 'Correo',
        ];
        return $variants[$lower] ?? 'Id Proveedor';
    }
}