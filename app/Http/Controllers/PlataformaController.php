<?php

namespace App\Http\Controllers;

use App\Services\SettingsService;
use App\Services\WebhookOutService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

/** Configuración, sesiones, webhooks, estados, documentos, BI y reportes. */
class PlataformaController extends Controller
{
    public function __construct() { $this->middleware('auth'); }

    // ---------- Configuración ----------
    public function settingsIndex()
    {
        $valores = SettingsService::all();
        return view('plataforma.settings', compact('valores'));
    }

    public function settingsSave(Request $request)
    {
        foreach (array_keys(SettingsService::DEFAULTS) as $clave) {
            if ($request->has($clave)) SettingsService::set($clave, $request->input($clave));
        }
        return back()->with('success', 'Configuración guardada.');
    }

    // ---------- Sesiones y tokens ----------
    public function sessionsIndex()
    {
        $usuario = auth()->user()->Usuario;
        $tokens = DB::table('personal_access_tokens')
            ->where('tokenable_id', $usuario)->orderByDesc('last_used_at')->get();
        $sesiones = DB::table('sessions')->where('user_id', $usuario)->orderByDesc('last_activity')->get();
        return view('plataforma.sessions', compact('tokens', 'sesiones'));
    }

    public function sessionRevoke(Request $request)
    {
        $tipo = $request->input('tipo');
        $id = $request->input('id');
        $usuario = auth()->user()->Usuario;
        if ($tipo === 'token') {
            DB::table('personal_access_tokens')->where('tokenable_id', $usuario)->where('id', $id)->delete();
            return back()->with('success', 'Token revocado.');
        }
        DB::table('sessions')->where('user_id', $usuario)->where('id', $id)->delete();
        return back()->with('success', 'Sesión cerrada.');
    }

    // ---------- Webhooks salientes ----------
    public function webhooksIndex()
    {
        $hooks = DB::table('webhooks_out')->orderByDesc('id')->get();
        $entregas = DB::table('webhook_deliveries')->orderByDesc('id')->limit(30)->get();
        return view('plataforma.webhooks', compact('hooks', 'entregas'));
    }

    public function webhookStore(Request $request)
    {
        $v = $request->validate([
            'nombre' => 'required|string|max:100',
            'url' => 'required|url|max:500',
            'evento' => 'required|string|max:80',
        ]);
        $v['secret'] = bin2hex(random_bytes(24));
        $v['activo'] = 1;
        $v['created_at'] = $v['updated_at'] = now();
        DB::table('webhooks_out')->insert($v);
        return back()->with('success', 'Webhook creado. Guarda el secreto para verificar las firmas.');
    }

    public function webhookToggle(int $id)
    {
        $h = DB::table('webhooks_out')->find($id);
        if ($h) DB::table('webhooks_out')->where('id', $id)->update(['activo' => !$h->activo]);
        return back()->with('success', 'Webhook actualizado.');
    }

    public function webhookTest(int $id)
    {
        $h = DB::table('webhooks_out')->findOrFail($id);
        WebhookOutService::dispatch($h->evento, ['prueba' => true, 'origen' => 'SCCI']);
        return back()->with('success', 'Prueba enviada. Revisa el registro de entregas.');
    }

    public function webhookRetry(int $id)
    {
        $ok = WebhookOutService::retry($id);
        return back()->with($ok ? 'success' : 'error', $ok ? 'Entrega reintentada correctamente.' : 'El reintento falló.');
    }

    // ---------- Estados por expediente ----------
    public function estados(Request $request)
    {
        $modulo = $request->query('modulo', 'contratos');
        $ref = $request->query('referencia', '');
        $items = DB::table('expediente_estados')->where('modulo', $modulo)
            ->when($ref !== '', fn($q) => $q->where('referencia_id', $ref))
            ->orderByDesc('id')->limit(100)->get();
        $actual = $ref !== '' ? DB::table('expediente_estados')->where('modulo', $modulo)
            ->where('referencia_id', $ref)->orderByDesc('id')->value('estado') : null;
        $siguientes = \App\Services\EstadoService::siguientes($modulo, $actual);
        $transiciones = \App\Services\EstadoService::modulos();
        return view('plataforma.estados', compact('items', 'modulo', 'ref', 'actual', 'siguientes', 'transiciones'));
    }

    public function estadoStore(Request $request)
    {
        $v = $request->validate([
            'modulo' => 'required|string|max:60',
            'referencia_id' => 'required|integer',
            'estado' => 'required|string|max:60',
            'notas' => 'nullable|string',
        ]);
        $actual = DB::table('expediente_estados')->where('modulo', $v['modulo'])
            ->where('referencia_id', $v['referencia_id'])->orderByDesc('id')->value('estado');
        if (!\App\Services\EstadoService::permitida($v['modulo'], $actual, $v['estado'])) {
            $permitidos = implode(', ', \App\Services\EstadoService::siguientes($v['modulo'], $actual)) ?: 'ninguno (estado final)';
            return back()->with('error', 'Transición no permitida. Desde "' . ($actual ?? 'inicial') . '" solo se permite: ' . $permitidos . '.');
        }
        $v['usuario'] = auth()->user()->Usuario;
        $v['created_at'] = $v['updated_at'] = now();
        DB::table('expediente_estados')->insert($v);
        WebhookOutService::dispatch('expediente.estado', $v);
        return back()->with('success', 'Estado registrado en la bitácora.');
    }

    // ---------- Gestión documental ----------
    public function documentos()
    {
        $carpetas = DB::table('gestor_carpetas')->orderBy('nombre')->get();
        $docs = DB::table('gestor_documentos')->orderByDesc('id')->get();
        $versiones = DB::table('gestor_versiones')->orderByDesc('id')->limit(20)->get();
        return view('plataforma.documentos', compact('carpetas', 'docs', 'versiones'));
    }

    public function carpetaStore(Request $request)
    {
        $v = $request->validate(['nombre' => 'required|string|max:150', 'retencion_dias' => 'nullable|integer|min:1']);
        $v['created_at'] = $v['updated_at'] = now();
        DB::table('gestor_carpetas')->insert($v);
        return back()->with('success', 'Carpeta creada.');
    }

    public function documentoStore(Request $request)
    {
        $v = $request->validate([
            'titulo' => 'required|string|max:200', 'carpeta_id' => 'nullable|integer',
            'contenido' => 'nullable|string', 'archivo' => 'nullable|file|max:10240',
            'retencion_dias' => 'nullable|integer|min:1',
        ]);
        if ($request->hasFile('archivo')) {
            $v['archivo'] = $request->file('archivo')->store('gestor', 'public');
        }
        $v['usuario'] = auth()->user()->Usuario;
        $v['retencion_hasta'] = !empty($v['retencion_dias']) ? now()->addDays((int) $v['retencion_dias'])->toDateString() : null;
        unset($v['retencion_dias']);
        $v['created_at'] = $v['updated_at'] = now();
        $id = DB::table('gestor_documentos')->insertGetId($v);
        DB::table('gestor_versiones')->insert([
            'documento_id' => $id, 'version' => 1,
            'archivo' => $v['archivo'] ?? null, 'contenido' => $v['contenido'] ?? null,
            'usuario' => $v['usuario'], 'notas' => 'Versión inicial',
            'created_at' => now(), 'updated_at' => now(),
        ]);
        return back()->with('success', 'Documento guardado con su versión inicial.');
    }

    public function versionStore(Request $request, int $id)
    {
        $v = $request->validate(['contenido' => 'required|string', 'notas' => 'nullable|string|max:255']);
        $doc = DB::table('gestor_documentos')->findOrFail($id);
        $version = (int) $doc->version_actual + 1;
        DB::table('gestor_versiones')->insert([
            'documento_id' => $id, 'version' => $version, 'contenido' => $v['contenido'],
            'usuario' => auth()->user()->Usuario, 'notas' => $v['notas'] ?? null,
            'created_at' => now(), 'updated_at' => now(),
        ]);
        DB::table('gestor_documentos')->where('id', $id)->update([
            'contenido' => $v['contenido'], 'version_actual' => $version, 'updated_at' => now(),
        ]);
        return back()->with('success', 'Nueva versión ' . $version . ' guardada.');
    }

    // ---------- BI ----------
    public function bi()
    {
        $rows = DB::table('bi_resumen_mensual')->orderByDesc('anio')->orderByDesc('mes')->limit(60)->get();
        return view('plataforma.bi', compact('rows'));
    }

    public function biRefresh()
    {
        DB::table('bi_resumen_mensual')->truncate();
        $now = now();
        for ($i = 11; $i >= 0; $i--) {
            $mes = $now->copy()->subMonths($i);
            $anio = (int) $mes->format('Y'); $n = (int) $mes->format('m');
            foreach ([
                'solicitudes' => ['Solicitudes', 'Fecha Solicitud', null],
                'contratos' => ['Contratos', 'firma_fecha', null],
                'logistica' => ['aduana_bills_of_lading', 'fecha_embarque', 'valor_factura'],
            ] as $modulo => [$tabla, $colFecha, $colValor]) {
                $q = DB::table($tabla);
                if (\Illuminate\Support\Facades\Schema::hasColumn($tabla, 'deleted_at')) $q->whereNull('deleted_at');
                $q->whereYear($colFecha, $anio)->whereMonth($colFecha, $n);
                DB::table('bi_resumen_mensual')->insert([
                    'anio' => $anio, 'mes' => $n, 'modulo' => $modulo,
                    'cantidad' => (clone $q)->count(),
                    'valor' => $colValor ? (float) (clone $q)->sum($colValor) : 0,
                    'created_at' => now(), 'updated_at' => now(),
                ]);
            }
        }
        return back()->with('success', 'Resúmenes de BI recalculados.');
    }

    // ---------- Reportes financieros ----------
    public function finanzas()
    {
        $pagos = DB::table('Pagos por el Cliente')->get();
        $aging = [];
        foreach ($pagos as $p) {
            $dias = $p->{'Fecha Pago'} ? (int) now()->diffInDays($p->{'Fecha Pago'}, false) : 0;
            $rango = $dias <= 30 ? '0-30' : ($dias <= 60 ? '31-60' : ($dias <= 90 ? '61-90' : '>90'));
            $aging[$rango] = ($aging[$rango] ?? 0) + (float) ($p->Valor_USD ?? 0);
        }
        $flujo = [];
        foreach ($pagos as $p) {
            $clave = substr((string) ($p->{'Fecha Pago'} ?? ''), 0, 7);
            if ($clave === '') continue;
            $flujo[$clave] = ($flujo[$clave] ?? 0) + (float) ($p->Valor_USD ?? 0);
        }
        ksort($flujo);
        return view('plataforma.finanzas', compact('aging', 'flujo'));
    }

    public function exportContable()
    {
        $rows = DB::table('Pagos por el Cliente')->orderBy('Id')->get();
        $lineas = [];
        foreach ($rows as $r) {
            $lineas[] = implode('|', [
                $r->Id, $r->No_Elemento_Pago ?? '', $r->{'Id Contrato'} ?? '',
                number_format((float) ($r->Valor_MN ?? 0), 2, '.', ''),
                number_format((float) ($r->Valor_USD ?? 0), 2, '.', ''),
                $r->Observaciones ?? '',
            ]);
        }
        return response(implode("\n", $lineas), 200, [
            'Content-Type' => 'text/plain; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="export_contable.txt"',
        ]);
    }

    // ---------- Web Push ----------
    public function pushSubscribe(Request $request): JsonResponse
    {
        $v = $request->validate([
            'endpoint' => 'required|string', 'p256dh' => 'required|string',
            'auth' => 'required|string', 'dispositivo' => 'nullable|string|max:150',
        ]);
        DB::table('push_subscriptions')->updateOrInsert(
            ['endpoint' => $v['endpoint']],
            array_merge($v, ['user_id' => auth()->user()->Usuario, 'created_at' => now(), 'updated_at' => now()])
        );
        return response()->json(['ok' => true]);
    }

    public function pushSend(Request $request): JsonResponse
    {
        $user = $request->query('usuario', auth()->user()->Usuario);
        $titulo = (string) $request->query('titulo', 'SCCI');
        $cuerpo = (string) $request->query('cuerpo', 'Tienes una notificación nueva.');
        $pub = SettingsService::get('vapid_public', '');
        $priv = SettingsService::get('vapid_private', '');
        if (!$pub || !$priv) return response()->json(['error' => 'VAPID no configurado'], 503);
        $enviadas = 0;
        foreach (DB::table('push_subscriptions')->where('user_id', $user)->get() as $s) {
            $args = [
                base_path('tools/push/send.js'), $s->endpoint, $s->p256dh, $s->auth,
                $titulo, $cuerpo, $pub, $priv,
            ];
            $cmd = 'node ' . implode(' ', array_map('escapeshellarg', $args)) . ' 2>&1';
            $out = shell_exec($cmd);
            if (trim((string) $out) === 'OK') $enviadas++;
        }
        return response()->json(['enviadas' => $enviadas]);
    }
}
