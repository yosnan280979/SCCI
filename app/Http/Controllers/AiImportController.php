<?php

namespace App\Http\Controllers;

use App\Models\AduanaBillOfLading;
use App\Support\AduanaCatalog;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

/** Carga masiva inteligente con mapeo automático de columnas. */
class AiImportController extends Controller
{
    public function __construct() { $this->middleware('auth'); }

    public function index()
    {
        return view('ai.importar');
    }

    public function preview(Request $request)
    {
        $request->validate(['archivo'=>'required|file|mimes:csv,xlsx,xls,txt|max:10240']);
        try {
            $hojas = Excel::toArray(null, $request->file('archivo'));
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::error('AI import: '.$e->getMessage());
            return back()->with('error','No se pudo leer el archivo: '.$e->getMessage());
        }
        $filasExcel = $hojas[0] ?? [];
        if (count($filasExcel) < 2) return back()->with('error','El archivo no tiene filas de datos.');
        $header = array_map(fn($v)=>trim(is_scalar($v)?(string)$v:''), array_shift($filasExcel));
        $map = $this->mapHeaders($header);
        $filas = [];
        foreach (array_slice($filasExcel, 0, 100) as $row) {
            $r=[];
            foreach ($map as $col=>$idx) {
                $v = $row[$idx] ?? '';
                $r[$col] = trim(is_scalar($v) ? (string)$v : '');
            }
            if (array_filter($r)) $filas[]=$r;
        }
        $dups = 0; $sinNumero = 0;
        foreach ($filas as $r) {
            $num = trim((string)($r['numero'] ?? ''));
            if ($num==='') { $sinNumero++; continue; }
            $q = AduanaBillOfLading::where('numero',$num);
            if (!empty($r['factura_numero'])) $q->where('factura_numero', trim((string)$r['factura_numero']));
            if ($q->exists()) $dups++;
        }
        $stats = [
            'total'=>count($filas), 'sin_numero'=>$sinNumero, 'duplicados'=>$dups,
            'importables'=>max(0,count($filas)-$sinNumero-$dups),
            'columnas_mapeadas'=>count($map), 'columnas_archivo'=>count($header),
        ];
        session(['ai_import_filas'=>$filas,'ai_import_archivo'=>$request->file('archivo')->getClientOriginalName()]);
        return view('ai.importar', compact('filas','header','map','stats'));
    }

    public function confirmar()
    {
        $filas = session('ai_import_filas', []);
        if (!$filas) return redirect()->route('ai.importar')->with('error','No hay datos pendientes de importar. Vuelve a analizar el archivo.');

        $n = 0; $errores = [];
        $limpio = function ($v, int $max = 240): string {
            $v = is_scalar($v) ? (string) $v : '';
            $v = mb_convert_encoding($v, 'UTF-8', 'UTF-8');
            $v = preg_replace('/[\x00-\x1F\x7F]/u', ' ', $v) ?? '';
            return mb_substr(trim(preg_replace('/\s+/', ' ', $v) ?? ''), 0, $max);
        };

        foreach ($filas as $i => $r) {
            try {
                $numero = $limpio($r['numero'] ?? '', 120);
                if ($numero === '') continue;
                $pais = $limpio($r['pais_origen'] ?? '', 200);
                $prod = $limpio($r['producto'] ?? '', 200);
                $valorRaw = $limpio($r['valor_factura'] ?? '', 40);
                $valor = (strpos($valorRaw, '.') !== false && strpos($valorRaw, ',') !== false)
                    ? str_replace(',', '.', str_replace('.', '', $valorRaw))
                    : str_replace(',', '.', $valorRaw);

                $data = [
                    'numero' => $numero,
                    'mes_reporte' => $limpio($r['mes_reporte'] ?? '', 60) ?: null,
                    'naviera' => $limpio($r['naviera'] ?? '', 200) ?: null,
                    'pais_origen' => ($pais && AduanaCatalog::match('paises', $pais)) ? AduanaCatalog::match('paises', $pais) : ($pais ?: null),
                    'producto' => ($prod && AduanaCatalog::match('productos', $prod)) ? AduanaCatalog::match('productos', $prod) : ($prod ?: null),
                    'fecha_embarque' => $this->fecha($r['fecha_embarque'] ?? ''),
                    'fecha_descarga' => $this->fecha($r['fecha_descarga'] ?? ''),
                    'factura_numero' => $limpio($r['factura_numero'] ?? '', 80) ?: null,
                    'valor_factura' => is_numeric($valor) ? (float) $valor : null,
                ];
                $cli = $limpio($r['cliente_nombre'] ?? '', 200);
                $prov = $limpio($r['proveedor_nombre'] ?? '', 200);
                if ($cli !== '') $data['cliente_id'] = AduanaCatalog::idFor('clientes', $cli);
                if ($prov !== '') $data['proveedor_id'] = AduanaCatalog::idFor('proveedores', $prov);

                // Anti-duplicado: mismo número de B/L (+ factura si viene) no se importa dos veces.
                $dupQ = AduanaBillOfLading::where('numero', $data['numero']);
                if (!empty($data['factura_numero'])) $dupQ->where('factura_numero', $data['factura_numero']);
                if ($dupQ->exists()) { $errores[] = 'Fila '.($i+1).': B/L duplicado omitido ('.$data['numero'].')'; continue; }

                $bl = AduanaBillOfLading::create($data);
                $n++;
                try { app(\App\Services\CompetitiveAdvantageService::class)->recordLineage('bl', $bl->id ?? null, 'ai_import_aduana_bls', 'Importación masiva IA confirmada (B/L)', ['numero' => $data['numero'] ?? null]); } catch (\Throwable $e2) {}
            } catch (\Throwable $e) {
                \Illuminate\Support\Facades\Log::warning('AI import fila '.($i+1).': '.$e->getMessage());
                $errores[] = 'Fila '.($i+1).': '.mb_substr($e->getMessage(), 0, 140);
            }
        }

        session()->forget('ai_import_filas');
        $report = [
            'tipo'=>'ai_import_bls','archivo'=>session('ai_import_archivo'),
            'total'=>count($filas),'importados'=>$n,'omitidos'=>count(array_filter($errores, fn($e)=>str_contains($e,'duplicado omitido'))),
            'errores'=>count($errores),'usuario'=>auth()->user()->Usuario ?? 'sistema',
            'detalle'=>json_encode(array_slice($errores,0,200), JSON_UNESCAPED_UNICODE),
            'created_at'=>now(),'updated_at'=>now(),
        ];
        try { if (\Illuminate\Support\Facades\Schema::hasTable('scci_import_reports')) \Illuminate\Support\Facades\DB::table('scci_import_reports')->insert($report); } catch (\Throwable $e) {}
        try { \App\Services\AuditService::log('import_confirm','ai_import_bls',null,null,['importados'=>$n,'errores'=>count($errores),'total'=>count($filas)]); } catch (\Throwable $e) {}
        if ($errores) {
            session(['ai_import_last_report'=>$report]);
            return redirect()->route('ai.importar')->with('error', "Importados {$n}. Omitidos/errores: ".count($errores).". ".implode(' | ', array_slice($errores, 0, 4)));
        }
        session(['ai_import_last_report'=>$report]);
        return redirect()->route('ai.importar')->with('success',"Importados {$n} B/L. Omitidos/errores: 0.");
    }

    private function mapHeaders(array $h): array
    {
        $sinonimos = [
            'numero'=>['numero','nro','no','bl','billoflading','bill of lading','numerobl'],
            'mes_reporte'=>['mes','mesreporte','mes de reporte'],
            'naviera'=>['naviera','carrier'],
            'pais_origen'=>['pais','país','paisorigen','origen','country'],
            'cliente_nombre'=>['cliente','client'],
            'proveedor_nombre'=>['proveedor','provider','supplier'],
            'producto'=>['producto','product'],
            'fecha_embarque'=>['fechaembarque','embarque','fecha embarque'],
            'fecha_descarga'=>['fechadescarga','descarga','fecha descarga'],
            'factura_numero'=>['factura','invoice','nofactura'],
            'valor_factura'=>['valor','monto','importe','total'],
        ];
        $map=[];
        foreach ($h as $i=>$name) {
            $k = preg_replace('/[^a-z0-9]/','',strtolower(strtr((string)$name,['á'=>'a','é'=>'e','í'=>'i','ó'=>'o','ú'=>'u','ñ'=>'n'])));
            foreach ($sinonimos as $campo=>$ops) {
                if (in_array($k,$ops,true) || in_array(strtolower(trim((string)$name)),$ops,true)) { $map[$campo]=$i; break; }
            }
        }
        return $map;
    }

    private function fecha($v): ?string
    {
        $v=trim((string)$v);
        if ($v==='') return null;
        $p=preg_split('/[\-\/]/',$v);
        if(count($p)===3){
            if(strlen($p[0])===4) return sprintf('%s-%02d-%02d',$p[0],(int)$p[1],(int)$p[2]);
            if((int)$p[2]>31) return sprintf('%s-%02d-%02d',$p[2],(int)$p[1],(int)$p[0]);
            return sprintf('%s-%02d-%02d',$p[2],(int)$p[0],(int)$p[1]);
        }
        return null;
    }

    public function historial()
    {
        $reports = \Illuminate\Support\Facades\Schema::hasTable('scci_import_reports')
            ? \Illuminate\Support\Facades\DB::table('scci_import_reports')->orderByDesc('id')->limit(100)->get()
            : collect();
        return view('ai.importar_historial', compact('reports'));
    }

    public function descargarReporte($id)
    {
        $r = \Illuminate\Support\Facades\DB::table('scci_import_reports')->where('id',$id)->first();
        abort_unless($r, 404);
        $detalle = json_decode($r->detalle ?? '[]', true) ?: [];
        $csv = "tipo,archivo,total,importados,omitidos,errores,usuario,created_at\n";
        $csv .= implode(',', array_map(fn($v)=>'"'.str_replace('"','""',(string)$v).'"', [$r->tipo,$r->archivo,$r->total,$r->importados,$r->omitidos,$r->errores,$r->usuario,$r->created_at]))."\n\nDetalle\n";
        foreach ($detalle as $d) $csv .= '"'.str_replace('"','""',(string)$d)."\"\n";
        return response($csv, 200, ['Content-Type'=>'text/csv; charset=UTF-8','Content-Disposition'=>'attachment; filename="import_report_'.$r->id.'.csv"']);
    }
}
