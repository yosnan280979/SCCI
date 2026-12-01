<?php

namespace App\Http\Controllers\Logistica;

use App\Http\Controllers\Controller;
use App\Models\AduanaContenedor;
use App\Models\AduanaNaviera;
use App\Models\AduanaPuertoCarga;
use App\Models\AduanaBillOfLading;
use App\Models\AiAlerta;
use App\Models\Area;
use App\Models\Specialist;
use App\Support\AduanaCatalog;
use App\Services\OcrService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AduanaBlController extends Controller
{
    public function index(Request $request)
    {
        $q = AduanaBillOfLading::query();
        if ($request->filled('search')) {
            $q->where('numero', 'like', '%' . $request->search . '%')
              ->orWhere('programa', 'like', '%' . $request->search . '%');
        }
        $items = $q->orderBy('id', 'desc')->paginate(15)->withQueryString();
        return view('logistica.bl.index', compact('items'));
    }

    private function lists(): array
    {
        $mesesBase = [
            'ENERO', 'FEBRERO', 'MARZO', 'ABRIL', 'MAYO', 'JUNIO',
            'JULIO', 'AGOSTO', 'SEPTIEMBRE', 'OCTUBRE', 'NOVIEMBRE', 'DICIEMBRE',
        ];
        $mesesExistentes = AduanaBillOfLading::query()
            ->whereNotNull('mes_reporte')
            ->where('mes_reporte', '<>', '')
            ->distinct()
            ->orderBy('mes_reporte')
            ->pluck('mes_reporte')
            ->all();

        return [
            'meses'         => array_values(array_unique(array_merge($mesesBase, $mesesExistentes))),
            'clientes'      => AduanaCatalog::clientes(),
            'proveedores'   => AduanaCatalog::proveedores(),
            'navieras'      => AduanaNaviera::orderBy('nombre')->pluck('nombre')->toArray(),
            'puertos'       => AduanaPuertoCarga::orderBy('nombre')->pluck('nombre')->toArray(),
            'paises'        => AduanaCatalog::paises(),
            'productos'     => AduanaCatalog::productos(),
            'especialistas' => Specialist::where('Activos', 1)->orderBy('Especialista')->pluck('Especialista')->toArray(),
            'programas'     => AduanaContenedor::PROGRAMAS,
            'areas'         => Area::pluck('Area', 'Id Area')->toArray(),
            'monedas'       => ['USD', 'EUR', 'CUP'],
        ];
    }

    /**
     * Los nombres de cliente/proveedor se resuelven contra los nomencladores
     * del sistema. Pais y producto se normalizan al nombre canonico.
     */
    private function normalize(array $data): array
    {
        if (!empty($data['cliente_nombre'])) {
            $data['cliente_id'] = AduanaCatalog::idFor('clientes', $data['cliente_nombre']);
        }
        if (!empty($data['proveedor_nombre'])) {
            $data['proveedor_id'] = AduanaCatalog::idFor('proveedores', $data['proveedor_nombre']);
        }
        unset($data['cliente_nombre'], $data['proveedor_nombre']);

        foreach (['pais_origen' => 'paises', 'producto' => 'productos'] as $field => $catalog) {
            if (array_key_exists($field, $data)) {
                $data[$field] = AduanaCatalog::canonical($catalog, $data[$field]);
            }
        }
        return $data;
    }

    /**
     * Parámetros obligatorios del B/L. Evita que se creen anomalías ya
     * detectadas por los agentes de IA (campos vacíos y fechas incoherentes).
     */
    private function validateBl(Request $request): void
    {
        $request->validate([
            'numero'          => 'required|string|max:255',
            'cliente_nombre'  => 'required|string|max:255',
            'proveedor_nombre'=> 'required|string|max:255',
            'pais_origen'     => 'required|string|max:255',
            'producto'        => 'required|string|max:255',
            'fecha_embarque'  => 'nullable|date',
            'fecha_descarga'  => 'nullable|date|after_or_equal:fecha_embarque',
        ], [
            'numero.required' => 'El número de B/L es obligatorio.',
            'cliente_nombre.required' => 'Falta el cliente: selecciónalo para cumplir todos los parámetros.',
            'proveedor_nombre.required' => 'Falta el proveedor: selecciónalo para cumplir todos los parámetros.',
            'pais_origen.required' => 'Falta el país de origen: selecciónalo para cumplir todos los parámetros.',
            'producto.required' => 'Falta el producto: selecciónalo para cumplir todos los parámetros.',
            'fecha_descarga.after_or_equal' => 'La fecha de descarga no puede ser anterior al embarque. Corrígela antes de guardar.',
        ]);
    }

    /** Cierra las alertas de IA del B/L cuando el formulario ya está correcto. */
    private function cerrarAlertas(int $id): void
    {
        AiAlerta::whereIn('tipo', ['bl_incompleto', 'bl_fechas', 'bl_valor_atipico'])
            ->where('referencia_id', $id)
            ->whereNull('resolucion')
            ->update([
                'resolucion' => 'Datos validados al guardar el B/L desde el formulario.',
                'resuelto_por' => auth()->user()->Usuario ?? 'sistema',
                'resuelto_en' => now(),
                'leida' => true,
            ]);
    }

    /** Formulario de carga de B/L o factura para extraccion OCR local. */
    public function ocrForm()
    {
        return view('logistica.bl.ocr', ['disponible' => app(OcrService::class)->available()]);
    }

    public function ocrProcess(Request $request)
    {
        $request->validate([
            'archivo' => 'required|file|mimes:jpg,jpeg,png,pdf|max:10240',
        ]);

        try {
            $path = $request->file('archivo')->store('ocr', 'local');
            $full = Storage::disk('local')->path($path);
            $result = app(OcrService::class)->extract($full);
            @unlink($full);

            if (empty($result['campos'])) {
                return back()->with('error', 'No se pudieron reconocer campos. Revisa la calidad del archivo.');
            }
            try { app(\App\Services\CompetitiveAdvantageService::class)->recordLineage('bl', null, 'ocr_bl', 'Extracción OCR para alta de B/L', ['campos'=>array_keys($result['campos'] ?? [])]); } catch (\Throwable $e2) {}
            return redirect()->route('logistica.bl.create')
                ->withInput($result['campos'])
                ->with('success', 'Datos extraídos con OCR. Revisa y completa antes de guardar.');
        } catch (\Throwable $e) {
            return back()->with('error', 'Error al procesar el archivo: ' . $e->getMessage());
        }
    }

    public function create()
    {
        return view('logistica.bl.create', $this->lists());
    }

    public function store(Request $request)
    {
        $this->validateBl($request);
        $data = $this->normalize($request->except(['_token']));
        $item = AduanaBillOfLading::create($data);
        try { app(\App\Services\CompetitiveAdvantageService::class)->recordLineage('bl', $item->id ?? null, 'manual_form_bl', 'Alta manual/OCR de B/L', ['numero'=>$item->numero ?? $item->bl ?? null]); } catch (\Throwable $e2) {}
        $this->cerrarAlertas((int) $item->id);
        $this->complianceAutomatica($request, $item);
        return redirect()->route('logistica.bl.index')->with('success', 'B/L creado correctamente con todos los parámetros.');
    }

    /** Evaluación comercial y cribado automáticos al crear o editar un B/L. */
    private function complianceAutomatica(Request $request, $item): void
    {
        try {
            $u = auth()->user()->Usuario ?? 'sistema';
            $svc = app(\App\Services\TradeComplianceService::class);
            $svc->assess([
                'tipo' => 'bl', 'referencia_id' => $item->id,
                'descripcion' => (string) ($request->input('producto') ?? $item->producto ?? ''),
                'valor_cuc' => (float) ($request->input('valor') ?? $request->input('valor_factura') ?? 0),
                'pais_origen' => (string) ($request->input('pais_origen') ?? $item->pais_origen ?? ''),
            ], $u);
            foreach (['cliente_nombre' => 'cliente', 'proveedor_nombre' => 'proveedor'] as $campo => $tipo) {
                $nombre = (string) $request->input($campo, '');
                if ($nombre !== '') $svc->screen($nombre, $tipo, $item->id, $u);
            }
        } catch (\Throwable $e) {}
    }

    public function show($id)
    {
        $item = AduanaBillOfLading::findOrFail($id);
        return view('logistica.bl.show', compact('item'));
    }

    public function edit($id)
    {
        $item = AduanaBillOfLading::findOrFail($id);
        return view('logistica.bl.edit', array_merge(['item' => $item], $this->lists()));
    }

    public function update(Request $request, $id)
    {
        $this->validateBl($request);
        $item = AduanaBillOfLading::findOrFail($id);
        $item->update($this->normalize($request->except(['_token', '_method'])));
        $this->cerrarAlertas((int) $id);
        $this->complianceAutomatica($request, $item);
        return redirect()->route('logistica.bl.index')->with('success', 'B/L actualizado correctamente con todos los parámetros.');
    }

    public function destroy($id)
    {
        $item = AduanaBillOfLading::findOrFail($id);
        $num = $item->numero ?? $item->bl ?? null;
        $item->delete();
        try { app(\App\Services\CompetitiveAdvantageService::class)->recordLineage('bl', $id, 'manual_form_bl', 'Eliminación de B/L', ['numero'=>$num]); } catch (\Throwable $e2) {}
        return redirect()->route('logistica.bl.index')->with('success', 'B/L eliminado.');
    }
}
