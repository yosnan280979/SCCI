<?php

namespace App\Http\Controllers;

use App\Models\Solicitud;
use App\Models\Cliente;
use App\Models\ClienteEstatal;
use App\Models\ClienteFgne;
use App\Models\Specialist;
use App\Models\BalanceCenter;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\SolicitudesExport;
use PDF;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;

class SolicitudController extends Controller
{
    protected $allowedSortColumns = [
        'Id Solicitud', 'No Solicitud', 'Fecha Solicitud',
        'Fecha rec sol', 'Fecha primera oferta'
    ];

    /* ------------------------------------------------------------------
     *  Mapeo de claves snake_case del formulario a columnas con espacios
     * ------------------------------------------------------------------ */
    private function toSpaceKeys(array $data)
    {
        $mapping = [
            'No_Solicitud'         => 'No Solicitud',
            'Fecha_Solicitud'      => 'Fecha Solicitud',
            'Id_Cliente'           => 'Id Cliente',
            'Id_Especialista'      => 'Id Especialista',
            'Id_Centro_Balance'    => 'Id Centro Balance',
            'Fecha_rec_sol'        => 'Fecha rec sol',
            'Fecha_acep_aduana'    => 'Fecha acep aduana',
            'Fecha_acep_esp'       => 'Fecha acep esp',
            'Fecha_primera_oferta' => 'Fecha primera oferta',
            'Descripcion_Solicitud'=> 'Decripción Solicitud',
            'Observaciones'        => 'Observaciones',
            'No_correo'            => 'No correo',
            'Anio_correo'          => 'Añocorreo',
            'Contratado_real_CUC'  => 'Contratado real CUC',
            'Dias_Oferta'          => 'Dias Oferta',
            'Devuelta'             => 'Devuelta',
            'Cancelada'            => 'Cancelada',
        ];
        $result = [];
        foreach ($data as $key => $value) {
            $newKey = $mapping[$key] ?? $key;
            $result[$newKey] = $value;
        }
        return $result;
    }

    /* ------------------------------------------------------------------
     *  Reglas de validación comunes a store() y update()
     *  IMPORTANTE: incluye TODAS las fechas que el formulario envía,
     *  de lo contrario $request->validate() las descarta y no se guardan.
     * ------------------------------------------------------------------ */
    private function rules(?int $solicitudId = null, ?string $anio = null): array
    {
        $uniqueNoSolicitud = Rule::unique('Solicitudes', 'No Solicitud')
            ->where('añosol', $anio);

        if ($solicitudId) {
            $uniqueNoSolicitud->ignore($solicitudId, 'Id Solicitud');
        }

        return [
            'No_Solicitud' => ['nullable', 'max:50', $uniqueNoSolicitud],

            // Fechas
            'Fecha_Solicitud'      => 'required|date',
            'Fecha_rec_sol'        => 'nullable|date',
            'Fecha_acep_aduana'    => 'nullable|date',
            'Fecha_acep_esp'       => 'nullable|date',
            'Fecha_primera_oferta' => 'nullable|date',

            // Resto
            'Id_Cliente'           => 'nullable|string',
            'Id_Especialista'      => 'required|integer',
            'Id_Centro_Balance'    => 'required|exists:Nomenclador Centros Balance,Id Centro Balnce',
            'Descripcion_Solicitud'=> 'nullable|string|max:500',
            'Observaciones'        => 'nullable|string|max:1000',
            'No_correo'            => 'nullable|string|max:20',
            'Anio_correo'          => 'nullable|integer|digits:4',
            'Contratado_real_CUC'  => 'nullable|numeric|min:0',
            'Dias_Oferta'          => 'nullable|integer|min:0',
            'Devuelta'             => 'nullable|boolean',
            'Cancelada'            => 'nullable|boolean',
        ];
    }

    /* ------------------------------------------------------------------
     *  Normalización de fechas antes de guardar
     *  - datetime-local puede enviar 2026-10-27T14:30 (sin segundos)
     *    que MySQL en modo estricto rechaza. Se convierte a Y-m-d H:i:s.
     *  - date envía 2026-10-27 y se deja en Y-m-d.
     * ------------------------------------------------------------------ */
    private function normalizeDates(array $data): array
    {
        // Campos DATETIME (vienen de <input type="datetime-local">)
        $datetimeFields = ['Fecha Solicitud'];

        // Campos DATE (vienen de <input type="date">)
        $dateFields = [
            'Fecha rec sol',
            'Fecha acep aduana',
            'Fecha acep esp',
            'Fecha primera oferta',
        ];

        foreach ($datetimeFields as $field) {
            if (!empty($data[$field])) {
                try {
                    $data[$field] = Carbon::parse($data[$field])->format('Y-m-d H:i:s');
                } catch (\Throwable $e) {
                    // Valor inválido: dejar como vino para que la validación / DB lo rechace
                }
            }
        }

        foreach ($dateFields as $field) {
            if (!empty($data[$field])) {
                try {
                    $data[$field] = Carbon::parse($data[$field])->format('Y-m-d');
                } catch (\Throwable $e) {
                    // Idem
                }
            }
        }

        return $data;
    }

    /* ------------------------------------------------------------------
     *  Manejo del cliente polimórfico (Nomenclador / Estatal / FGNE)
     * ------------------------------------------------------------------ */
    private function resolverCliente(Request $request, array &$dataForModel): void
    {
        if ($request->filled('Id_Cliente')) {
            $clienteRaw = $request->input('Id_Cliente');
            if (strpos($clienteRaw, '|') !== false) {
                [$tipo, $id] = explode('|', $clienteRaw);
                $dataForModel['tipo_cliente']          = $tipo;
                $dataForModel['id_cliente_referencia'] = $id;
                $dataForModel['Id Cliente']            = $tipo === 'cliente' ? $id : null;
            } else {
                $dataForModel['Id Cliente']            = $clienteRaw;
                $dataForModel['tipo_cliente']          = 'cliente';
                $dataForModel['id_cliente_referencia'] = $clienteRaw;
            }
        } else {
            $dataForModel['Id Cliente']            = null;
            $dataForModel['tipo_cliente']          = null;
            $dataForModel['id_cliente_referencia'] = null;
        }
    }

    /* ------------------------------------------------------------------
     *  Catálogo unificado de clientes para el filtro
     * ------------------------------------------------------------------ */
    private function getAllClientsForFilter()
    {
        $collection = collect();

        Cliente::orderBy('Cliente')->get()->each(function ($item) use (&$collection) {
            $collection->push((object) [
                'id'     => 'cliente|' . $item->{'Id Cliente'},
                'nombre' => $item->getNombre(),
                'tipo'   => 'cliente',
            ]);
        });

        ClienteEstatal::orderBy('nombre_empresa')->get()->each(function ($item) use (&$collection) {
            $collection->push((object) [
                'id'     => 'estatal|' . $item->id,
                'nombre' => $item->getNombre() . ' (Estatal)',
                'tipo'   => 'estatal',
            ]);
        });

        ClienteFgne::orderBy('nombre')->get()->each(function ($item) use (&$collection) {
            $collection->push((object) [
                'id'     => 'fgne|' . $item->id,
                'nombre' => $item->getNombre() . ' (FGNE)',
                'tipo'   => 'fgne',
            ]);
        });

        return $collection;
    }

    /* ------------------------------------------------------------------
     *  AJAX: clientes unificados para Select2
     * ------------------------------------------------------------------ */
    public function getClientes(Request $request)
    {
        $search   = $request->input('q', '');
        $clientes = [];

        try {
            $query = Cliente::query();
            if ($search) {
                $query->where('Cliente', 'like', "%{$search}%");
            }
            foreach ($query->limit(50)->get() as $item) {
                $clientes[] = [
                    'id'   => 'cliente|' . $item->{'Id Cliente'},
                    'text' => $item->getNombre(),
                ];
            }

            $query = ClienteEstatal::query();
            if ($search) {
                $query->where('nombre_empresa', 'like', "%{$search}%");
            }
            foreach ($query->limit(50)->get() as $item) {
                $clientes[] = [
                    'id'   => 'estatal|' . $item->id,
                    'text' => $item->getNombre() . ' (Estatal)',
                ];
            }

            $query = ClienteFgne::query();
            if ($search) {
                $query->where('nombre', 'like', "%{$search}%");
            }
            foreach ($query->limit(50)->get() as $item) {
                $clientes[] = [
                    'id'   => 'fgne|' . $item->id,
                    'text' => $item->getNombre() . ' (FGNE)',
                ];
            }

            return response()->json(['results' => $clientes]);
        } catch (\Exception $e) {
            Log::error('Error en getClientes: ' . $e->getMessage());
            return response()->json(['results' => [], 'error' => $e->getMessage()], 500);
        }
    }

    /* ------------------------------------------------------------------
     *  INDEX
     * ------------------------------------------------------------------ */
    public function index(Request $request)
    {
        try {
            $query = Solicitud::with(['cliente', 'especialista', 'balanceCenter']);

            if ($request->filled('search')) {
                $search = $request->input('search');
                $query->where(function ($q) use ($search) {
                    $q->where('No Solicitud', 'like', "%{$search}%")
                      ->orWhere('Decripción Solicitud', 'like', "%{$search}%")
                      ->orWhere('Observ Esp', 'like', "%{$search}%")
                      ->orWhere('Observaciones', 'like', "%{$search}%");
                });
            }
            if ($request->filled('anio_solicitud')) {
                $query->whereYear('Fecha Solicitud', $request->input('anio_solicitud'));
            }
            if ($request->filled('no_solicitud')) {
                $query->where('No Solicitud', $request->input('no_solicitud'));
            }
            if ($request->filled('anio_correo')) {
                $query->where('Añocorreo', $request->input('anio_correo'));
            }
            if ($request->filled('no_correo')) {
                $query->where('No correo', $request->input('no_correo'));
            }
            if ($request->filled('Id_Cliente')) {
                $clienteId = $request->input('Id_Cliente');
                if (strpos($clienteId, '|') !== false) {
                    [$tipo, $id] = explode('|', $clienteId);
                    $query->where('tipo_cliente', $tipo)
                          ->where('id_cliente_referencia', $id);
                } else {
                    $query->where(function ($q) use ($clienteId) {
                        $q->where('Id Cliente', $clienteId)
                          ->orWhere(function ($q2) use ($clienteId) {
                              $q2->where('tipo_cliente', 'cliente')
                                 ->where('id_cliente_referencia', $clienteId);
                          });
                    });
                }
            }
            if ($request->filled('Id_Especialista')) {
                $valor = $request->input('Id_Especialista');
                if (is_numeric($valor)) {
                    $query->where('Id Especialista', $valor);
                } else {
                    $query->whereHas('especialista', function ($q) use ($valor) {
                        $q->where('Especialista', 'like', "%{$valor}%");
                    });
                }
            }
            if ($request->filled('Id_Centro_Balance')) {
                $query->where('Id Centro Balance', $request->input('Id_Centro_Balance'));
            }

            $sortBy  = $request->input('sort_by', 'Fecha Solicitud');
            $sortDir = strtolower($request->input('sort_dir', 'desc'));
            if (!in_array($sortBy, $this->allowedSortColumns)) $sortBy = 'Fecha Solicitud';
            if (!in_array($sortDir, ['asc', 'desc']))         $sortDir = 'desc';
            $query->orderByRaw("`{$sortBy}` {$sortDir}");

            $solicitudes = $query->paginate(20)->appends($request->query());

            $allSolicitudes = Solicitud::select(
                'Id Solicitud', 'No Solicitud', 'Fecha Solicitud', 'No correo', 'Añocorreo'
            )->get();

            $clientesUnificados = $this->getAllClientsForFilter();
            $especialistas      = Specialist::where('Activos', 1)->orderBy('Especialista')->get();
            $centrosBalance     = BalanceCenter::where('Activos', 1)->orderBy('Centro Balance')->get();

            return view('solicitudes.index', compact(
                'solicitudes',
                'clientesUnificados',
                'especialistas',
                'centrosBalance',
                'allSolicitudes'
            ));
        } catch (\Exception $e) {
            Log::error('Error en SolicitudController@index: ' . $e->getMessage());
            return view('solicitudes.index', [
                'solicitudes'        => collect(),
                'clientesUnificados' => collect(),
                'especialistas'      => collect(),
                'centrosBalance'     => collect(),
                'allSolicitudes'     => collect(),
            ])->withErrors(['error_sistema' => 'Error al cargar los datos: ' . $e->getMessage()]);
        }
    }

    /* ------------------------------------------------------------------
     *  CREATE
     * ------------------------------------------------------------------ */
    public function create()
    {
        $especialistas  = Specialist::where('Activos', 1)->orderBy('Especialista')->get();
        $centrosBalance = BalanceCenter::where('Activos', 1)->orderBy('Centro Balance')->get();
        $serverNow      = Carbon::now()->format('Y-m-d\TH:i');

        $todosLosClientes = $this->getAllClientsForFilter();

        return view('solicitudes.create', compact(
            'especialistas', 'centrosBalance', 'serverNow', 'todosLosClientes'
        ));
    }

    /* ------------------------------------------------------------------
     *  STORE
     *  Guarda TODOS los campos del formulario (no solo los validados),
     *  normaliza fechas antes de persistir.
     * ------------------------------------------------------------------ */
    public function store(Request $request)
    {
        $anio = $request->filled('añosol')
            ? $request->input('añosol')
            : date('Y', strtotime($request->input('Fecha_Solicitud') ?? 'now'));
        $request->merge(['añosol' => $anio]);

        // Valida (incluye ahora todos los campos de fecha)
        $request->validate($this->rules(null, $anio));

        // Igual que antes: tomar TODOS los inputs del formulario
        $allInputs    = $request->except(['_token', '_method']);
        $dataForModel = $this->toSpaceKeys($allInputs);
        $dataForModel = $this->normalizeDates($dataForModel);

        if (empty($dataForModel['Usuario']) && auth()->check()) {
            $dataForModel['Usuario'] = auth()->user()->Usuario ?? auth()->user()->id;
        }

        // Cliente polimórfico
        $this->resolverCliente($request, $dataForModel);

        if (empty($dataForModel['No Solicitud'])) {
            $dataForModel['No Solicitud'] = $this->getNextAvailableNoSolicitud($anio);
        }

        try {
            $sol = Solicitud::create($dataForModel);
            try { app(\App\Services\CompetitiveAdvantageService::class)->recordLineage('solicitud', $sol->{'No Solicitud'} ?? $sol->id ?? null, 'manual_form_solicitud', 'Alta manual de solicitud', ['no'=>$sol->{'No Solicitud'} ?? null]); } catch (\Throwable $e2) {}
            return redirect()
                ->route('solicitudes.index')
                ->with('success', 'Solicitud creada exitosamente.');
        } catch (\Illuminate\Database\QueryException $e) {
            if (str_contains($e->getMessage(), 'Data too long')) {
                return back()->withErrors([
                    'No_correo' => 'El valor ingresado para "No correo" excede la longitud máxima permitida (20 caracteres).'
                ])->withInput();
            }
            if (str_contains($e->getMessage(), 'Duplicate entry')) {
                return back()->withErrors([
                    'No_Solicitud' => 'El número de solicitud ya existe para este año.'
                ])->withInput();
            }
            throw $e;
        }
    }

    /* ------------------------------------------------------------------
     *  SHOW / EDIT
     * ------------------------------------------------------------------ */
    public function show($id)
    {
        $solicitud = Solicitud::with(['cliente', 'especialista', 'balanceCenter'])->findOrFail($id);
        return view('solicitudes.show', compact('solicitud'));
    }

    public function edit($id)
    {
        $solicitud      = Solicitud::findOrFail($id);
        $especialistas  = Specialist::where('Activos', 1)->orderBy('Especialista')->get();
        $centrosBalance = BalanceCenter::where('Activos', 1)->orderBy('Centro Balance')->get();

        $clienteActual = null;
        $model = $solicitud->getClienteModel();
        if ($model) {
            $nombre = $model->getNombre();
            if ($model instanceof Cliente) {
                $clienteActual = (object) [
                    'id'    => 'cliente|' . $model->{'Id Cliente'},
                    'text'  => $nombre,
                    'tipo'  => 'cliente',
                ];
            } elseif ($model instanceof ClienteEstatal) {
                $clienteActual = (object) [
                    'id'    => 'estatal|' . $model->id,
                    'text'  => $nombre . ' (Estatal)',
                    'tipo'  => 'estatal',
                ];
            } elseif ($model instanceof ClienteFgne) {
                $clienteActual = (object) [
                    'id'    => 'fgne|' . $model->id,
                    'text'  => $nombre . ' (FGNE)',
                    'tipo'  => 'fgne',
                ];
            }
        }

        return view('solicitudes.edit', compact(
            'solicitud', 'especialistas', 'centrosBalance', 'clienteActual'
        ));
    }

    /* ------------------------------------------------------------------
     *  UPDATE
     *  ✅ FIX PRINCIPAL: ahora guarda TODOS los campos del formulario
     *  (incluidas las 5 fechas) y normaliza fechas antes de persistir.
     * ------------------------------------------------------------------ */
    public function update(Request $request, $id)
    {
        $solicitud = Solicitud::findOrFail($id);

        $anio = $request->filled('añosol')
            ? $request->input('añosol')
            : date('Y', strtotime($request->input('Fecha_Solicitud') ?? 'now'));
        $request->merge(['añosol' => $anio]);

        // Valida (incluye ahora todos los campos de fecha)
        $request->validate($this->rules($solicitud->{'Id Solicitud'}, $anio));

        // ⚠️ Antes: solo se usaba $validated → las fechas no validadas se
        // descartaban y no se guardaban. Ahora tomamos todos los inputs.
        $allInputs    = $request->except(['_token', '_method']);
        $dataForModel = $this->toSpaceKeys($allInputs);
        $dataForModel = $this->normalizeDates($dataForModel);

        // Cliente polimórfico
        $this->resolverCliente($request, $dataForModel);

        try {
            $solicitud->update($dataForModel);
            try { app(\App\Services\CompetitiveAdvantageService::class)->recordLineage('solicitud', $solicitud->{'No Solicitud'} ?? $solicitud->id ?? null, 'manual_form_solicitud', 'Actualización de solicitud', ['no'=>$solicitud->{'No Solicitud'} ?? null]); } catch (\Throwable $e2) {}
            return redirect()
                ->route('solicitudes.index')
                ->with('success', 'Solicitud actualizada exitosamente.');
        } catch (\Illuminate\Database\QueryException $e) {
            if (str_contains($e->getMessage(), 'Data too long')) {
                return back()->withErrors([
                    'No_correo' => 'El valor ingresado para "No correo" excede la longitud máxima permitida (20 caracteres).'
                ])->withInput();
            }
            if (str_contains($e->getMessage(), 'Duplicate entry')) {
                return back()->withErrors([
                    'No_Solicitud' => 'El número de solicitud ya existe para este año.'
                ])->withInput();
            }
            throw $e;
        }
    }

    /* ------------------------------------------------------------------
     *  DESTROY / DESTROY MULTIPLE
     * ------------------------------------------------------------------ */
    public function destroy($id)
    {
        $solicitud = Solicitud::findOrFail($id);
        $sid=$solicitud->{'No Solicitud'} ?? $solicitud->id ?? null;
        $solicitud->delete();
        try { app(\App\Services\CompetitiveAdvantageService::class)->recordLineage('solicitud', $sid, 'manual_form_solicitud', 'Eliminación de solicitud', ['no'=>$sid]); } catch (\Throwable $e2) {}
        return redirect()->route('solicitudes.index')->with('success', 'Solicitud eliminada exitosamente.');
    }

    public function destroyMultiple(Request $request)
    {
        $ids = $request->input('selected_ids', []);
        if (empty($ids)) {
            return redirect()->back()->with('error', 'No se seleccionaron solicitudes.');
        }
        $count = Solicitud::whereIn('Id Solicitud', $ids)->delete();
        return redirect()->route('solicitudes.index')->with('success', "Se eliminaron $count solicitudes.");
    }

    /* ------------------------------------------------------------------
     *  EXPORT / PRINT
     * ------------------------------------------------------------------ */
    public function exportExcel(Request $request)
    {
        $query = Solicitud::with(['cliente', 'especialista', 'balanceCenter']);
        $selectedIds = $request->input('selected_ids');
        if (!empty($selectedIds)) {
            $idsArray = explode(',', $selectedIds);
            $query->whereIn('Id Solicitud', $idsArray);
        } else {
            $this->aplicarFiltrosExport($request, $query);
        }
        $query->orderByRaw('`Fecha Solicitud` desc');
        return Excel::download(new \App\Exports\SolicitudesChunkExport($query), 'solicitudes.xlsx');
    }

    public function exportPdf(Request $request)
    {
        $query = Solicitud::with(['cliente', 'especialista', 'balanceCenter']);
        $selectedIds = $request->input('selected_ids');
        if (!empty($selectedIds)) {
            $idsArray = explode(',', $selectedIds);
            $query->whereIn('Id Solicitud', $idsArray);
        } else {
            $this->aplicarFiltrosExport($request, $query);
        }
        $solicitudes = $query->orderByRaw('`Fecha Solicitud` desc')->get();
        $pdf = PDF::loadView('solicitudes.pdf', [
            'solicitudes' => $solicitudes,
            'filtros'     => $this->obtenerFiltros($request),
        ]);
        return $pdf->download('solicitudes.pdf');
    }

    public function print(Request $request)
    {
        $query = Solicitud::with(['cliente', 'especialista', 'balanceCenter']);
        $selectedIds = $request->input('selected_ids');
        if (!empty($selectedIds)) {
            $idsArray = explode(',', $selectedIds);
            $query->whereIn('Id Solicitud', $idsArray);
        } else {
            $this->aplicarFiltrosExport($request, $query);
        }
        $solicitudes = $query->orderByRaw('`Fecha Solicitud` desc')->get();
        return view('solicitudes.print', [
            'solicitudes' => $solicitudes,
            'filtros'     => $this->obtenerFiltros($request),
        ]);
    }

    /* ------------------------------------------------------------------
     *  HELPERS
     * ------------------------------------------------------------------ */
    private function getNextAvailableNoSolicitud($anio)
    {
        $max = Solicitud::where('añosol', $anio)
                        ->whereNotNull('No Solicitud')
                        ->where('No Solicitud', 'REGEXP', '^[0-9]+$')
                        ->max('No Solicitud');
        $next = $max ? intval($max) + 1 : 1;
        while (Solicitud::where('añosol', $anio)->where('No Solicitud', $next)->exists()) {
            $next++;
        }
        return $next;
    }

    public function getNextNoSolicitud()
    {
        $anio = now()->year;
        return response()->json(['next_number' => $this->getNextAvailableNoSolicitud($anio)]);
    }

    private function aplicarFiltrosExport(Request $request, $query)
    {
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('No Solicitud', 'like', "%{$search}%")
                  ->orWhere('Decripción Solicitud', 'like', "%{$search}%");
            });
        }
        if ($request->filled('anio_solicitud')) {
            $query->whereYear('Fecha Solicitud', $request->input('anio_solicitud'));
        }
        if ($request->filled('no_solicitud')) {
            $query->where('No Solicitud', $request->input('no_solicitud'));
        }
        if ($request->filled('Id_Especialista')) {
            $valor = $request->input('Id_Especialista');
            if (is_numeric($valor)) {
                $query->where('Id Especialista', $valor);
            }
        }
    }

    private function obtenerFiltros(Request $request)
    {
        $filtros = [];
        if ($request->filled('search'))          $filtros[] = "Búsqueda: " . $request->input('search');
        if ($request->filled('anio_solicitud'))  $filtros[] = "Año Solicitud: " . $request->input('anio_solicitud');
        if ($request->filled('no_solicitud'))    $filtros[] = "No. Solicitud: " . $request->input('no_solicitud');
        if ($request->filled('anio_correo'))     $filtros[] = "Año Correo: " . $request->input('anio_correo');
        if ($request->filled('no_correo'))       $filtros[] = "No. Correo: " . $request->input('no_correo');
        if ($request->filled('Id_Especialista')) $filtros[] = "Especialista: " . $request->input('Id_Especialista');
        return $filtros;
    }
}