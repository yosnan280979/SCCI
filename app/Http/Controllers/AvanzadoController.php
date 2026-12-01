<?php

namespace App\Http\Controllers;

use App\Services\TotpService;
use App\Services\SecurityAlertService;
use App\Services\OcrService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/** Funciones avanzadas: SSO, 2FA, firma, conciliación, scoring, mapa, historial y OCR. */
class AvanzadoController extends Controller
{
    // ---------------- SSO ----------------
    public function sso(Request $request)
    {
        $secret = env('SSO_SECRET');
        if (!$secret) return response('SSO no configurado', 503);
        $email = trim((string) $request->query('email', ''));
        $token = (string) $request->query('token', '');
        $esperado = hash_hmac('sha256', $email, $secret);
        if ($email === '' || !hash_equals($esperado, $token)) abort(401, 'Firma SSO inválida.');
        $user = \App\Models\User::where('Correo', $email)->where('Activo', 1)->first();
        if (!$user) abort(404, 'No existe un usuario SCCI con ese correo.');
        Auth::login($user);
        $request->session()->regenerate();
        return redirect()->route('dashboard')->with('success', 'Sesión iniciada por SSO.');
    }

    // ---------------- 2FA ----------------
    public function twoFactorSetup()
    {
        $user = auth()->user();
        $row = DB::table('user_2fa')->where('user_id', $user->Usuario)->first();
        $secret = $row->secret ?? app(TotpService::class)->generarSecreto();
        if (!$row) {
            DB::table('user_2fa')->insert([
                'user_id' => $user->Usuario, 'secret' => $secret,
                'enabled' => false, 'created_at' => now(), 'updated_at' => now(),
            ]);
        }
        $uri = app(TotpService::class)->uri($secret, $user->Usuario);
        return view('avanzado.twofa', compact('secret', 'uri', 'row'));
    }

    public function twoFactorEnable(Request $request)
    {
        $user = auth()->user();
        $v = $request->validate(['codigo' => 'required|string|size:6']);
        $row = DB::table('user_2fa')->where('user_id', $user->Usuario)->first();
        if (!$row || !app(TotpService::class)->verificar($row->secret, $v['codigo'])) {
            return back()->with('error', 'Código incorrecto.');
        }
        $codes = [];
        for ($i = 0; $i < 6; $i++) $codes[] = strtoupper(Str::random(10));
        DB::table('user_2fa')->where('user_id', $user->Usuario)->update([
            'enabled' => true, 'recovery_codes' => implode(',', $codes), 'updated_at' => now(),
        ]);
        return back()->with('success', 'Verificación en dos pasos activada. Códigos de recuperación: ' . implode(', ', $codes));
    }

    public function twoFactorDisable(Request $request)
    {
        $v = $request->validate(['codigo' => 'required|string|size:6']);
        $row = DB::table('user_2fa')->where('user_id', auth()->user()->Usuario)->first();
        if (!$row || !app(TotpService::class)->verificar($row->secret, $v['codigo'])) {
            return back()->with('error', 'Código incorrecto.');
        }
        DB::table('user_2fa')->where('user_id', auth()->user()->Usuario)->update(['enabled' => false]);
        SecurityAlertService::notify(
            '2FA desactivado',
            'El usuario ' . auth()->user()->Usuario . ' desactivó la verificación en dos pasos.',
            '/profile'
        );
        return back()->with('success', 'Verificación en dos pasos desactivada.');
    }

    public function twoFactorForm()
    {
        if (!session()->has('2fa_pending_user')) return redirect()->route('login');
        return view('avanzado.verify');
    }

    public function twoFactorVerify(Request $request)
    {
        $v = $request->validate(['codigo' => 'required|string']);
        $id = session('2fa_pending_user');
        if (!$id) return redirect()->route('login');
        $row = DB::table('user_2fa')->where('user_id', $id)->first();
        $ok = false;
        if ($row) {
            $ok = app(TotpService::class)->verificar($row->secret, $v['codigo']);
            if (!$ok && $row->recovery_codes) {
                $codes = array_map('trim', explode(',', $row->recovery_codes));
                $idx = array_search(strtoupper(trim($v['codigo'])), $codes, true);
                if ($idx !== false) {
                    unset($codes[$idx]);
                    DB::table('user_2fa')->where('user_id', $id)->update(['recovery_codes' => implode(',', $codes)]);
                    $ok = true;
                }
            }
        }
        if (!$ok) return back()->with('error', 'Código inválido.');
        Auth::loginUsingId($id);
        $request->session()->forget('2fa_pending_user');
        $request->session()->put('2fa_passed', true);
        $request->session()->regenerate();
        return redirect()->intended('dashboard');
    }

    // ---------------- Firma electrónica ----------------
    public function firmaStore(Request $request, int $id)
    {
        $v = $request->validate([
            'firma' => 'required|string|max:200000',
            'declaracion' => 'required|boolean',
        ]);
        if (!$v['declaracion']) return back()->with('error', 'Debe confirmar la declaración.');
        if (!\App\Models\Contrato::find($id)) abort(404);
        DB::table('firma_digital')->insert([
            'contrato_id' => $id, 'usuario' => auth()->user()->Usuario,
            'firma_png' => $v['firma'], 'ip' => $request->ip(),
            'hash' => hash('sha256', $v['firma'] . auth()->user()->Usuario . now()->toIso8601String()),
            'created_at' => now(), 'updated_at' => now(),
        ]);
        DB::table('Contratos')->where('Id Ctto', $id)->update([
            'firma_estado' => 'firmada', 'firma_fecha' => now(),
            'firma_usuario' => auth()->user()->Usuario,
        ]);
        return back()->with('success', 'Firma registrada con sello de tiempo.');
    }

    // ---------------- Conciliación ----------------
    public function conciliacionIndex()
    {
        $items = DB::table('conciliaciones')->orderByDesc('fecha')->orderByDesc('id')->paginate(20);
        return view('avanzado.conciliacion', compact('items'));
    }

    public function conciliacionStore(Request $request)
    {
        $v = $request->validate([
            'fecha' => 'required|date',
            'cuenta' => 'nullable|string|max:120',
            'saldo_banco' => 'required|numeric',
            'saldo_sistema' => 'required|numeric',
            'notas' => 'nullable|string',
        ]);
        $v['diferencia'] = round($v['saldo_banco'] - $v['saldo_sistema'], 2);
        $v['usuario'] = auth()->user()->Usuario;
        $v['created_at'] = $v['updated_at'] = now();
        unset($v['_token']);
        DB::table('conciliaciones')->insert($v);
        return back()->with('success', 'Conciliación registrada. Diferencia: ' . number_format($v['diferencia'], 2));
    }

    public function conciliacionDecidir(Request $request, int $id)
    {
        $v = $request->validate(['notas' => 'nullable|string']);
        DB::table('conciliaciones')->where('id', $id)->update([
            'estado' => 'conciliado', 'notas' => $v['notas'] ?? null, 'updated_at' => now(),
        ]);
        return back()->with('success', 'Conciliación marcada como resuelta.');
    }

    // ---------------- Scoring de proveedores ----------------
    public function scoringIndex(Request $request)
    {
        $rows = [];
        $hoy = now()->toDateString();
        $nombresVistos = [];
        foreach (DB::table('Nomenclador Proveedores')->select('Id Proveedor', 'Proveedor', 'Activo', 'Vigencia CC')->get() as $p) {
            $norm = \App\Support\AduanaCatalog::norm($p->Proveedor);
            $dup = isset($nombresVistos[$norm]);
            $nombresVistos[$norm] = true;
            $score = 50;
            $detalle = [];
            if ($p->Activo) { $score += 20; } else { $score -= 15; $detalle[] = 'Inactivo'; }
            if ($p->{'Vigencia CC'}) {
                if (strtotime($p->{'Vigencia CC'}) >= strtotime($hoy)) { $score += 15; }
                else { $score -= 20; $detalle[] = 'CC vencida'; }
            } else { $detalle[] = 'Sin CC'; }
            $contratos = DB::table('Contratos')->where('Id Proveedor', $p->{'Id Proveedor'})->count();
            if ($contratos) { $score += 10; } else { $detalle[] = 'Sin contratos'; }
            if ($dup) { $score -= 20; $detalle[] = 'Nombre duplicado'; }
            $rows[] = [
                'id' => $p->{'Id Proveedor'}, 'nombre' => $p->Proveedor,
                'score' => max(0, min(100, $score)), 'detalle' => $detalle,
            ];
        }
        usort($rows, fn($a, $b) => $b['score'] <=> $a['score']);
        if ($request->filled('q')) {
            $q = mb_strtolower($request->q);
            $rows = array_values(array_filter($rows, fn($r) => str_contains(mb_strtolower($r['nombre']), $q)));
        }
        $grupos = ['alto' => 0, 'medio' => 0, 'bajo' => 0];
        foreach ($rows as $r) {
            if ($r['score'] >= 75) $grupos['alto']++;
            elseif ($r['score'] >= 50) $grupos['medio']++;
            else $grupos['bajo']++;
        }
        $top = array_slice($rows, 0, 10);
        $topNombres = array_map(fn($r) => mb_strimwidth($r['nombre'], 0, 22, '…'), $top);
        $topScores = array_column($top, 'score');
        return view('avanzado.scoring', compact('rows', 'grupos', 'top', 'topNombres', 'topScores'));
    }

    // ---------------- Geomap ----------------
    public function geomapIndex(Request $request)
    {
        $anio = (string) $request->input('anio', '');
        $pais = trim((string) $request->input('pais', ''));

        $q = DB::table('aduana_bills_of_lading as b')
            ->leftJoin('aduana_proveedores as p', 'b.proveedor_id', '=', 'p.id')
            ->whereNull('b.deleted_at')
            ->whereNotNull('b.pais_origen')->where('b.pais_origen', '<>', '');
        if ($anio !== '') $q->whereYear('b.fecha_embarque', (int) $anio);
        if ($pais !== '') $q->where('b.pais_origen', $pais);

        $porPais = (clone $q)
            ->select('b.pais_origen', DB::raw('COUNT(*) n'), DB::raw('COALESCE(SUM(b.valor_factura),0) valor'))
            ->groupBy('b.pais_origen')->orderByDesc('n')->get();

        $totalBl = (int) $porPais->sum('n');
        $valorTotal = (float) $porPais->sum('valor');
        $paisesDistintos = $porPais->count();
        $principal = $porPais->first();

        $porMes = (clone $q)->whereNotNull('b.fecha_embarque')
            ->select(DB::raw("DATE_FORMAT(b.fecha_embarque,'%Y-%m') mes"), DB::raw('COUNT(*) n'),
                DB::raw('COALESCE(SUM(b.valor_factura),0) valor'))
            ->groupBy('mes')->orderBy('mes')->get();

        $coords = DB::table('Nomenclador Paises')->get()->keyBy(fn($r) => $r->{'País'});
        $paisesTabla = [];
        $markers = [];
        foreach ($porPais as $r) {
            $nombre = $r->pais_origen;
            $c = $coords->get($nombre);
            $fila = [
                'nombre' => $nombre, 'n' => (int) $r->n, 'valor' => (float) $r->valor,
                'lat' => $c ? $c->latitud : null, 'lon' => $c ? $c->longitud : null,
                'url' => route('avanzado.geomap.index', ['pais' => $nombre, 'anio' => $anio]),
            ];
            $paisesTabla[] = $fila;
            if ($fila['lat'] !== null && $fila['lon'] !== null) $markers[] = $fila;
        }

        $top = array_slice($paisesTabla, 0, 10);
        $chartTopNombres = array_column($top, 'nombre');
        $chartTopN = array_column($top, 'n');
        $porValor = $paisesTabla;
        usort($porValor, fn($a, $b) => $b['valor'] <=> $a['valor']);
        $porValor = array_slice($porValor, 0, 8);
        $chartValorNombres = array_column($porValor, 'nombre');
        $chartValorValores = array_map(fn($v) => round($v['valor'], 2), $porValor);
        $chartMeses = $porMes->pluck('mes')->all();
        $chartMesN = $porMes->pluck('n')->map(fn($v) => (int) $v)->all();
        $chartMesValor = $porMes->pluck('valor')->map(fn($v) => round((float) $v, 2))->all();

        $items = (clone $q)->select('b.id', 'b.numero', 'b.pais_origen', 'b.fecha_embarque',
                'b.valor_factura', 'b.producto', 'p.nombre as proveedor')
            ->orderByDesc('b.fecha_embarque')->paginate(15)->withQueryString();

        $anios = DB::table('aduana_bills_of_lading')->whereNull('deleted_at')
            ->whereNotNull('fecha_embarque')->select(DB::raw('YEAR(fecha_embarque) anio'))
            ->distinct()->orderByDesc('anio')->pluck('anio')->all();
        $listaPaises = DB::table('Nomenclador Paises')->orderBy('País')->pluck('País')->all();

        $config = [];
        foreach ($coords->sortBy(fn($r) => $r->{'País'}) as $c) {
            $config[] = ['id' => $c->{'Id País'}, 'nombre' => $c->{'País'},
                'lat' => $c->latitud, 'lon' => $c->longitud];
        }

        return view('avanzado.geomap', compact(
            'anio', 'pais', 'totalBl', 'valorTotal', 'paisesDistintos', 'principal',
            'paisesTabla', 'markers', 'chartTopNombres', 'chartTopN', 'chartValorNombres',
            'chartValorValores', 'chartMeses', 'chartMesN', 'chartMesValor',
            'items', 'anios', 'listaPaises', 'config'
        ));
    }

    public function geomapCoords(Request $request)
    {
        $v = $request->validate([
            'id' => 'required|integer',
            'latitud' => 'required|numeric|between:-90,90',
            'longitud' => 'required|numeric|between:-180,180',
        ]);
        DB::table('Nomenclador Paises')->where('Id País', $v['id'])->update([
            'latitud' => $v['latitud'], 'longitud' => $v['longitud'],
        ]);
        return back()->with('success', 'Coordenadas guardadas.');
    }

    // ---------------- Contador de notificaciones ----------------
    public function notifCount(): JsonResponse
    {
        return response()->json(['unread' => auth()->user()->unreadNotifications->count()]);
    }

    // ---------------- Historial y deshacer ----------------
    private const PK = [
        'aduana_bills_of_lading' => 'id',
        'aduana_contenedores' => 'id',
        'Contratos' => 'Id Ctto',
        'Nomenclador Proveedores' => 'Id Proveedor',
        'Nomenclador Clientes' => 'Id Cliente',
        'Nomenclador Paises' => 'Id País',
        'Nomenclador Tipos Productos' => 'Id Tipo Producto',
        'Nomenclador Areas' => 'Id Area',
        'Nomenclador Monedas' => 'Id Moneda',
        'Nomenclador Destinos' => 'Id Destino',
        'Nomenclador Clasificacion' => 'Id Clasificacion',
        'Nomenclador Capacidades' => 'Id Capacidad',
        'Nomenclador de Ministerios' => 'Id Ministerio',
        'Nomenclador de Bancos' => 'Id Banco',
        'Nomenclador Especialistas' => 'Id especialista',
        'Nomenclador Tipo Proveedor' => 'Id Tipo Prov',
        'Nomenclador Documentos' => 'Id Documento',
        'Nomenclador Tipo Operacion' => 'Id Tipo Operacion',
        'Nomenclador de Empresas Importadoras' => 'Id Emp Imp',
        'Nomenclador Centros Balance' => 'Id Centro Balance',
        'Tipo Producto General' => 'IdTipoprodg',
        'Solicitudes' => 'Id Solicitud',
        'clientes_estatales' => 'id',
        'clientes_fgne' => 'id',
        'DITEC' => 'Id Ditec',
        'Pagos por el Cliente' => 'Id',
    ];

    public function historialIndex()
    {
        $items = \App\Models\RegistroHistorial::orderByDesc('id')->paginate(20);
        return view('avanzado.historial', compact('items'));
    }

    public function historialRestore(int $id)
    {
        $h = \App\Models\RegistroHistorial::findOrFail($id);
        $pk = self::PK[$h->tabla] ?? null;
        if (!$pk) return back()->with('error', 'Tabla no restaurable automáticamente.');
        $antes = json_decode((string) $h->antes, true);
        if (!is_array($antes)) return back()->with('error', 'No hay imagen anterior válida.');
        // Edición individual: un solo registro; edición masiva: lista de registros.
        $filas = (isset($antes[0]) && is_array($antes[0])) ? $antes : [$antes];
        $n = 0;
        foreach ($filas as $fila) {
            $fila = (array) $fila;
            if (empty($fila[$pk])) continue;
            unset($fila['created_at'], $fila['updated_at'], $fila['deleted_at']);
            DB::table($h->tabla)->where($pk, $fila[$pk])->update($fila);
            $n++;
        }
        \App\Models\RegistroHistorial::create([
            'tabla' => $h->tabla, 'registro_id' => $h->registro_id,
            'usuario' => auth()->user()->Usuario, 'accion' => 'restauracion',
            'antes' => $h->despues, 'despues' => $h->antes,
        ]);
        return back()->with('success', $n . ' registros restaurados.');
    }

    // ---------------- OCR en solicitudes ----------------
    public function solicitudOcrForm()
    {
        return view('avanzado.solicitud_ocr', ['disponible' => app(OcrService::class)->available()]);
    }

    public function solicitudOcrProcess(Request $request)
    {
        $request->validate(['archivo' => 'required|file|mimes:jpg,jpeg,png,pdf|max:10240']);
        try {
            $path = $request->file('archivo')->store('ocr', 'local');
            $full = \Illuminate\Support\Facades\Storage::disk('local')->path($path);
            $result = app(OcrService::class)->extract($full);
            @unlink($full);
            if (empty($result['campos'])) return back()->with('error', 'No se reconocieron campos.');
            try { app(\App\Services\CompetitiveAdvantageService::class)->recordLineage('solicitud', null, 'ocr_solicitud', 'Extracción OCR para alta de solicitud', ['campos'=>array_keys($result['campos'] ?? [])]); } catch (\Throwable $e2) {}
            return redirect()->route('solicitudes.create')->withInput($result['campos'])
                ->with('success', 'Datos extraídos con OCR. Revisa antes de guardar.');
        } catch (\Throwable $e) {
            return back()->with('error', 'Error OCR: ' . $e->getMessage());
        }
    }

    // ---------------- Cláusulas de contratos ----------------
    public function clausulaStore(Request $request, int $id)
    {
        $v = $request->validate([
            'titulo' => 'required|string|max:150',
            'contenido' => 'required|string',
            'vigencia' => 'nullable|date',
        ]);
        $v['contrato_id'] = $id;
        $v['usuario'] = auth()->user()->Usuario;
        $v['created_at'] = $v['updated_at'] = now();
        DB::table('contrato_clausulas')->insert($v);
        return back()->with('success', 'Cláusula añadida.');
    }

    public function clausulaDelete(int $id)
    {
        DB::table('contrato_clausulas')->where('id', $id)->delete();
        return back()->with('success', 'Cláusula eliminada.');
    }
}
