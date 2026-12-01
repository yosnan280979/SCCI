<?php

namespace App\Http\Controllers\Logistica;

use App\Http\Controllers\Controller;
use App\Models\AduanaCsvAlerta;
use App\Models\AduanaCsvContenedor;
use App\Models\AduanaCsvReport;
use App\Models\AduanaContenedor;
use App\Models\AduanaDocumento;
use App\Services\AduanaCsvReportParser;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Storage;

class AduanaExtrasController extends Controller
{
    public function calendario(Request $request)
    {
        $q = AduanaContenedor::query()->whereNotNull('fecha_arribo');
        if ($request->filled('search')) {
            $q->where('numero', 'like', '%' . $request->search . '%');
        }
        $items = $q->orderBy('fecha_arribo', 'desc')->paginate(15)->withQueryString();
        return view('logistica.extras.calendario', compact('items'));
    }

    // ===== PARTE DIARIO =====
    public function parteDiario()
    {
        $stats = [
            'total'      => AduanaContenedor::whereNotNull('fecha_arribo')->count(),
            'por_estado' => AduanaContenedor::whereNotNull('fecha_arribo')
                ->select('estado', \Illuminate\Support\Facades\DB::raw('count(*) as c'))
                ->groupBy('estado')->pluck('c', 'estado'),
            'canal_rojo' => AduanaContenedor::whereNotNull('fecha_arribo')->where('canal_aduana', 'ROJO')->count(),
        ];
        $q = AduanaContenedor::with(['billOfLading.cliente', 'billOfLading.proveedor'])
            ->whereNotNull('fecha_arribo');
        if (request()->filled('search')) {
            $term = '%' . request()->search . '%';
            $q->where(function ($x) use ($term) {
                $x->where('numero', 'like', $term)
                  ->orWhereHas('billOfLading', fn($b) => $b->where('numero', 'like', $term));
            });
        }
        $contenedores = $q->orderBy('fecha_arribo', 'desc')->paginate(15)->withQueryString();
        return view('logistica.extras.parte-diario', compact('contenedores', 'stats'));
    }

    public function partePdf(Request $request)
    {
        $ids = $request->input('ids', []);
        $q = AduanaContenedor::with(['billOfLading.cliente', 'billOfLading.proveedor'])
            ->whereNotNull('fecha_arribo');
        if (!empty($ids)) $q->whereIn('id', $ids);
        $contenedores = $q->orderBy('fecha_arribo', 'desc')->get();
        $pdf = Pdf::loadView('logistica.extras.parte-diario-pdf', compact('contenedores'))
            ->setPaper('A4', 'landscape');
        return $pdf->download('parte_diario_' . now()->format('Y-m-d') . '.pdf');
    }

    public function parteEnviar(Request $request)
    {
        $request->validate([
            'emails' => 'required|string',
            'ids'    => 'required|array|min:1',
        ]);
        $destinatarios = collect(preg_split('/[,;]+/', $request->emails))
            ->map(fn($e) => trim($e))
            ->filter(fn($e) => filter_var($e, FILTER_VALIDATE_EMAIL))
            ->values()->all();
        if (empty($destinatarios)) return back()->with('error', 'No se encontraron correos válidos.');

        $contenedores = AduanaContenedor::with(['billOfLading.cliente', 'billOfLading.proveedor'])
            ->whereIn('id', $request->ids)->orderBy('fecha_arribo', 'desc')->get();
        if ($contenedores->isEmpty()) return back()->with('error', 'No se encontraron los contenedores seleccionados.');

        $pdf = Pdf::loadView('logistica.extras.parte-diario-pdf', compact('contenedores'))
            ->setPaper('A4', 'landscape');
        $temp = storage_path('app/temp_parte_' . uniqid() . '.pdf');
        file_put_contents($temp, $pdf->output());
        try {
            Mail::send([], [], function ($m) use ($destinatarios, $temp) {
                $m->to($destinatarios)
                  ->subject('Parte Diario Aduanal - ' . now()->format('d/m/Y'))
                  ->html('<p>Adjunto el parte diario de contenedores correspondiente al ' . now()->format('d/m/Y') . '.</p><p>Departamento de Aduana IMECO</p>')
                  ->attach($temp, ['as' => 'parte_diario.pdf', 'mime' => 'application/pdf']);
            });
            unlink($temp);
            Log::info('Parte diario enviado a ' . implode(', ', $destinatarios));
            return back()->with('success', 'Parte diario enviado a ' . implode(', ', $destinatarios));
        } catch (\Throwable $e) {
            if (file_exists($temp)) unlink($temp);
            Log::error('Error al enviar parte diario: ' . $e->getMessage());
            return back()->with('error', 'Error al enviar: ' . $e->getMessage());
        }
    }

    // ===== REPORTES CSV =====
    public function reportes(Request $request)
    {
        $q = AduanaCsvReport::query();
        if ($request->filled('fecha_desde')) $q->where('fecha_reporte', '>=', $request->fecha_desde);
        if ($request->filled('fecha_hasta')) $q->where('fecha_reporte', '<=', $request->fecha_hasta);
        if ($request->filled('empresa')) {
            $q->whereHas('contenedores', fn($x) => $x->where('importador', 'LIKE', '%' . $request->empresa . '%'));
        }
        if ($request->filled('search')) {
            $q->where('nombre_archivo', 'like', '%' . $request->search . '%');
        }
        $reportes = $q->orderBy('fecha_reporte', 'desc')->paginate(15)->withQueryString();
        $empresas = AduanaCsvContenedor::whereNotNull('importador')->where('importador', '!=', '')
            ->distinct()->orderBy('importador')->pluck('importador')->toArray();
        $alertasPendientes = AduanaCsvAlerta::where('leida', false)->count();
        return view('logistica.extras.reportes', compact('reportes', 'empresas', 'alertasPendientes'));
    }

    public function reportesUpload(Request $request)
    {
        $request->validate(['files' => 'required|array', 'files.*' => 'file|mimes:csv,txt|max:10240']);
        $parser = new AduanaCsvReportParser();
        $data = [];
        $fecha = now()->format('Y-m-d');

        foreach ($request->file('files') as $file) {
            $content = file_get_contents($file->getRealPath());
            $enc = mb_detect_encoding($content, 'UTF-8, ISO-8859-1', true);
            if ($enc !== 'UTF-8') $content = mb_convert_encoding($content, 'UTF-8', $enc ?: 'UTF-8');
            $lines = explode("\n", $content);
            $name = $file->getClientOriginalName();
            if (strpos($name, 'Contenedores en la Terminal') !== false) $data['terminal'] = $parser->parseTerminal($lines);
            elseif (strpos($name, 'Contenedores no Devueltos') !== false) $data['no_devueltos'] = $parser->parseNoDevueltos($lines);
            elseif (strpos($name, 'Extracción día calendario') !== false && strpos($name, 'vacíos') === false) $data['extraidos'] = $parser->parseExtraidos($lines);
            elseif (strpos($name, 'Extracción día calendario vacíos') !== false) $data['extraidos_vacios'] = $parser->parseExtraidosVacios($lines);
            elseif (strpos($name, 'Recepcion por Puerta') !== false) $data['recepciones'] = $parser->parseRecepciones($lines);
        }

        $totales = [
            'total_terminal'     => count($data['terminal'] ?? []),
            'total_no_devueltos' => count($data['no_devueltos'] ?? []),
            'total_extraidos'    => count($data['extraidos'] ?? []),
            'total_recepciones'  => count($data['recepciones'] ?? []),
        ];
        $existe = AduanaCsvReport::where('fecha_reporte', $fecha)->first();
        $attrs = [
            'nombre_archivo' => implode(', ', array_map(fn($f) => $f->getClientOriginalName(), $request->file('files'))),
            'datos_raw' => $data,
            'estadisticas' => $this->generarEstadisticas($data),
            'user_id' => 0,
        ] + $totales;
        if ($existe) {
            $reporte = $existe;
            $reporte->update($attrs);
            AduanaCsvContenedor::where('report_id', $reporte->id)->delete();
            AduanaCsvAlerta::where('report_id', $reporte->id)->delete();
        } else {
            $reporte = AduanaCsvReport::create(array_merge(['fecha_reporte' => $fecha, 'total_criticos' => 0], $attrs));
        }
        $stats = $this->guardarContenedores($reporte, $data);
        $this->generarAlertas($reporte);
        $reporte->update(['total_criticos' => AduanaCsvContenedor::where('report_id', $reporte->id)->where('es_critico', true)->count()]);
        try {
            if (\Illuminate\Support\Facades\Schema::hasTable('scci_import_reports')) {
                \Illuminate\Support\Facades\DB::table('scci_import_reports')->insert([
                    'tipo'=>'aduana_csv_report','archivo'=>$attrs['nombre_archivo'] ?? null,
                    'total'=>($stats['importados']??0)+($stats['omitidos']??0),'importados'=>$stats['importados']??0,
                    'omitidos'=>$stats['omitidos']??0,'errores'=>0,'detalle'=>json_encode($totales, JSON_UNESCAPED_UNICODE),
                    'usuario'=>auth()->user()->Usuario ?? 'sistema','created_at'=>now(),'updated_at'=>now(),
                ]);
            }
            \App\Services\AuditService::log('import_aduana_report','aduana_csv_report',$reporte->id,null,$stats);
        } catch (\Throwable $e) {}
        return redirect()->route('logistica.extras.reportes.show', $reporte->id)
            ->with('success', ($existe ? 'Reporte actualizado. ' : 'Reporte creado. ').'Importados: '.($stats['importados']??0).', omitidos/duplicados: '.($stats['omitidos']??0).'.');
    }

    public function reportesShow(Request $request, $report_id = null)
    {
        $reporte = $report_id ? AduanaCsvReport::findOrFail($report_id) : AduanaCsvReport::latest()->first();
        if (!$reporte) return redirect()->route('logistica.extras.reportes')->with('error', 'No hay reportes.');
        $data = $reporte->datos_raw ?? [];
        $empresas = $this->extractEmpresas($data);
        $empresa = $request->input('empresa', '');
        $filtrado = $this->filtrarPorEmpresa($data, $empresa);
        $resumen = $empresa ? $this->generarResumenEmpresa($filtrado, $empresa) : null;
        return view('logistica.extras.reporte-show', compact('reporte', 'filtrado', 'empresas', 'empresa', 'resumen'));
    }

    public function reportesExcel($id)
    {
        $reporte = AduanaCsvReport::with('contenedores')->findOrFail($id);
        $filename = 'reporte_csv_' . $reporte->fecha_reporte . '.csv';
        return Response::stream(function () use ($reporte) {
            $out = fopen('php://output', 'w');
            fprintf($out, chr(0xEF) . chr(0xBB) . chr(0xBF));
            fputcsv($out, ['Número','Categoría','Días','Total Días','Organismo','Importador','Provincia','Naviera','BL','Ubicación','Transportista','Fecha Entrada','Fecha Salida','Crítico','Antiguo']);
            foreach ($reporte->contenedores as $c) {
                fputcsv($out, [$c->numero,$c->categoria,$c->dias,$c->total_dias,$c->organismo,$c->importador,$c->provincia,$c->naviera,$c->bl,$c->ubicacion,$c->transportista,$c->fecha_entrada?->format('Y-m-d'),$c->fecha_salida?->format('Y-m-d'),$c->es_critico?'Sí':'No',$c->es_antiguo?'Sí':'No']);
            }
            fclose($out);
        }, 200, ['Content-Type' => 'text/csv; charset=UTF-8', 'Content-Disposition' => "attachment; filename=\"$filename\""]);
    }

    public function reportesPdf($id)
    {
        $reporte = AduanaCsvReport::findOrFail($id);
        $total = $reporte->contenedores()->count();
        $contenedores = $reporte->contenedores()->limit(500)->get();
        $pdf = Pdf::loadView('logistica.extras.reporte-pdf', compact('reporte', 'contenedores', 'total'))
            ->setPaper('A4', 'landscape');
        return $pdf->download('reporte_csv_' . $reporte->fecha_reporte . '.pdf');
    }

    public function alertas()
    {
        $q = AduanaCsvAlerta::with('contenedor');
        if (request()->filled('search')) {
            $q->where('mensaje', 'like', '%' . request()->search . '%')
              ->orWhere('tipo', 'like', '%' . request()->search . '%');
        }
        $alertas = $q->orderBy('fecha_alerta', 'desc')->paginate(20)->withQueryString();
        return view('logistica.extras.alertas', compact('alertas'));
    }

    public function marcarAlerta($id)
    {
        AduanaCsvAlerta::findOrFail($id)->update(['leida' => true]);
        return back()->with('success', 'Alerta marcada como leída.');
    }

    public function marcarTodas()
    {
        AduanaCsvAlerta::where('leida', false)->update(['leida' => true]);
        return back()->with('success', 'Todas las alertas marcadas como leídas.');
    }

    private function guardarContenedores(AduanaCsvReport $reporte, array $data): array
    {
        $rows = [];
        $seen = [];
        $omitidos = 0;
        $push = function(array $row) use (&$rows, &$seen, &$omitidos) {
            $k = mb_strtolower(trim((string)($row['numero'] ?? ''))).'|'.($row['categoria'] ?? '');
            if ($k === '|') { $omitidos++; return; }
            if (isset($seen[$k])) { $omitidos++; return; } // dedupe en el mismo reporte
            $seen[$k] = true;
            $rows[] = $row;
        };
        foreach ($data['terminal'] ?? [] as $c) {
            $push(['report_id'=>$reporte->id,'numero'=>$c['numero']??'','tipo'=>$c['tipo']??'','longitud'=>$c['longitud']??0,'categoria'=>'terminal','dias'=>$c['dias']??0,'total_dias'=>$c['dias']??0,'organismo'=>$c['organismo']??'','importador'=>$c['importador']??'','provincia'=>$c['provincia']??'','naviera'=>$c['naviera']??'','ubicacion'=>$c['ubicacion']??'','bl'=>$c['bl']??'','transportista'=>$c['transportista']??'','fecha_entrada'=>$c['fecha_entrada']??null,'fecha_salida'=>$c['fecha_salida']??null,'es_critico'=>($c['dias']??0)>90,'es_antiguo'=>($c['dias']??0)>365,'created_at'=>now(),'updated_at'=>now()]);
        }
        foreach ($data['no_devueltos'] ?? [] as $c) {
            $push(['report_id'=>$reporte->id,'numero'=>$c['numero']??'','tipo'=>$c['tipo']??'','longitud'=>$c['longitud']??0,'categoria'=>'no_devueltos','dias'=>$c['dias_puerto']??0,'total_dias'=>$c['total_dias']??0,'organismo'=>$c['organismo']??'','importador'=>$c['importador']??'','provincia'=>$c['provincia']??'','naviera'=>$c['naviera']??'','ubicacion'=>'','bl'=>$c['bl']??'','transportista'=>$c['transportista']??'','fecha_entrada'=>$c['fecha_entrada']??null,'fecha_salida'=>$c['fecha_salida']??null,'es_critico'=>($c['total_dias']??0)>365,'es_antiguo'=>($c['total_dias']??0)>730,'created_at'=>now(),'updated_at'=>now()]);
        }
        foreach ($data['extraidos'] ?? [] as $c) {
            $push(['report_id'=>$reporte->id,'numero'=>$c['numero']??'','tipo'=>$c['tipo']??'','longitud'=>$c['longitud']??0,'categoria'=>'extraidos','dias'=>$c['dias']??0,'total_dias'=>$c['dias']??0,'organismo'=>$c['organismo']??'','importador'=>$c['importador']??'','provincia'=>$c['provincia']??'','naviera'=>'','ubicacion'=>'','bl'=>$c['bl']??'','transportista'=>$c['transportista']??'','fecha_entrada'=>$c['fecha_entrada']??null,'fecha_salida'=>$c['fecha_salida']??null,'es_critico'=>false,'es_antiguo'=>false,'created_at'=>now(),'updated_at'=>now()]);
        }
        foreach ($data['recepciones'] ?? [] as $c) {
            $push(['report_id'=>$reporte->id,'numero'=>$c['numero']??'','tipo'=>$c['tipo']??'','longitud'=>$c['longitud']??0,'categoria'=>'recepciones','dias'=>0,'total_dias'=>0,'organismo'=>$c['organismo']??'','importador'=>$c['importador']??'','provincia'=>'','naviera'=>'','ubicacion'=>'','bl'=>'','transportista'=>$c['transportista']??'','fecha_entrada'=>$c['fecha_entrada']??null,'fecha_salida'=>null,'es_critico'=>false,'es_antiguo'=>false,'created_at'=>now(),'updated_at'=>now()]);
        }
        foreach (array_chunk($rows, 500) as $chunk) if ($chunk) AduanaCsvContenedor::insert($chunk);
        return ['importados'=>count($rows), 'omitidos'=>$omitidos, 'total'=>count($rows)+$omitidos];
    }

    private function generarAlertas(AduanaCsvReport $reporte): void
    {
        $rows = [];
        foreach (AduanaCsvContenedor::where('report_id', $reporte->id)->get() as $c) {
            if ($c->es_antiguo) {
                $rows[] = ['contenedor_id'=>$c->id,'report_id'=>$reporte->id,'tipo'=>'antiguo','mensaje'=>"Contenedor {$c->numero} con más de 2 años ({$c->total_dias} días) - {$c->importador}",'nivel'=>'danger','leida'=>false,'fecha_alerta'=>now(),'created_at'=>now(),'updated_at'=>now()];
            } elseif ($c->es_critico) {
                $rows[] = ['contenedor_id'=>$c->id,'report_id'=>$reporte->id,'tipo'=>'critico','mensaje'=>"Contenedor {$c->numero} con más de 90 días ({$c->dias} días) - {$c->importador}",'nivel'=>'warning','leida'=>false,'fecha_alerta'=>now(),'created_at'=>now(),'updated_at'=>now()];
            }
        }
        foreach (array_chunk($rows, 500) as $chunk) if ($chunk) AduanaCsvAlerta::insert($chunk);
    }

    private function extractEmpresas(array $data): array
    {
        $out = [];
        foreach (['terminal','no_devueltos','extraidos','extraidos_vacios','recepciones'] as $k) {
            foreach ($data[$k] ?? [] as $item) if (!empty($item['importador'])) $out[] = $item['importador'];
        }
        return array_values(array_unique($out));
    }

    private function filtrarPorEmpresa(array $data, string $empresa): array
    {
        $out = [];
        foreach (['terminal','no_devueltos','extraidos','extraidos_vacios','recepciones'] as $k) {
            $out[$k] = $empresa ? array_values(array_filter($data[$k] ?? [], fn($i) => isset($i['importador']) && strpos($i['importador'], $empresa) !== false)) : ($data[$k] ?? []);
        }
        return $out;
    }

    private function generarResumenEmpresa(array $data, string $empresa): array
    {
        $terminal = $data['terminal'] ?? [];
        $noDev = $data['no_devueltos'] ?? [];
        $detalleT = array_map(fn($c) => ['contenedor'=>$c['numero']??'-','dias'=>$c['dias']??0,'organismo'=>$c['organismo']??'-','ubicacion'=>$c['ubicacion']??'-','observaciones'=>(($c['dias']??0)>30?'Más de 30 días (Crítico)':'Normal')], $terminal);
        $detalleND = array_map(fn($c) => ['contenedor'=>$c['numero']??'-','estado_dias'=>'Extraído hace '.($c['total_dias']??0).' días.','organismo'=>$c['organismo']??'-','destino'=>$c['provincia']??'-','observaciones'=>'Tipo '.($c['tipo']??'GP').' retirado el '.($c['fecha_salida']??'N/A')], $noDev);
        return ['empresa'=>$empresa,'total_terminal'=>count($terminal),'total_no_devueltos'=>count($noDev),'detalle_terminal'=>$detalleT,'detalle_no_devueltos'=>$detalleND];
    }

    private function generarEstadisticas(array $data): array
    {
        $s = ['por_organismo'=>[],'por_naviera'=>[],'por_provincia'=>[],'por_rango_dias'=>['0-30'=>0,'31-90'=>0,'91-365'=>0,'mas_365'=>0],'total_contenedores'=>0];
        foreach (['terminal','no_devueltos'] as $k) {
            foreach ($data[$k] ?? [] as $c) {
                $s['total_contenedores']++;
                foreach (['organismo'=>'Sin Organismo','naviera'=>'Sin Naviera','provincia'=>'Sin Provincia'] as $field=>$def) {
                    $key = $c[$field] ?? $def;
                    $s['por_'.$field][$key] = ($s['por_'.$field][$key] ?? 0) + 1;
                }
                if ($k === 'terminal') {
                    $d = $c['dias'] ?? 0;
                    if ($d <= 30) $s['por_rango_dias']['0-30']++;
                    elseif ($d <= 90) $s['por_rango_dias']['31-90']++;
                    elseif ($d <= 365) $s['por_rango_dias']['91-365']++;
                    else $s['por_rango_dias']['mas_365']++;
                }
            }
        }
        foreach (['por_organismo','por_naviera','por_provincia'] as $k) arsort($s[$k]);
        return $s;
    }

    public function documentos(Request $request)
    {
        $q = AduanaDocumento::query();
        if ($request->filled('search')) {
            $q->where('nombre_original', 'like', '%' . $request->search . '%');
        }
        $items = $q->orderBy('id', 'desc')->paginate(15)->withQueryString();
        return view('logistica.extras.documentos', compact('items'));
    }

    public function documentosStore(Request $request)
    {
        $data = $request->validate([
            'archivo' => 'required|file|max:20480',
            'modulo'  => 'nullable|string|max:60',
        ]);
        $file = $request->file('archivo');
        $path = $file->store('documentos', 'public');
        AduanaDocumento::create([
            'nombre_original' => $file->getClientOriginalName(),
            'nombre_guardado' => basename($path),
            'ruta' => $path,
            'tipo_mime' => $file->getMimeType(),
            'tamaño' => $file->getSize(),
            'user_id' => 0,
            'documentable_type' => 'logistica',
            'documentable_id' => 0,
        ]);
        return back()->with('success', 'Documento subido correctamente.');
    }

    public function documentosDownload(AduanaDocumento $documento)
    {
        return Storage::disk('public')->download($documento->ruta, $documento->nombre_original);
    }

    public function documentosDestroy(AduanaDocumento $documento)
    {
        Storage::disk('public')->delete($documento->ruta);
        $documento->delete();
        return back()->with('success', 'Documento eliminado.');
    }
}
