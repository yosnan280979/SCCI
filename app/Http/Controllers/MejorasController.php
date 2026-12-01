<?php

namespace App\Http\Controllers;

use App\Models\RegistroHistorial;
use App\Models\RegistroNota;
use App\Models\UserFilter;
use App\Models\UserNotificationPref;
use App\Services\AiScopeService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

/** Mejoras transversales: filtros, notas, preferencias, vista simulada y salud. */
class MejorasController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    // ---------- Filtros guardados ----------
    public function filterSave(Request $request)
    {
        $v = $request->validate([
            'nombre' => 'required|string|max:120',
            'ruta' => 'required|string|max:200',
            'query_string' => 'nullable|string|max:2000',
        ]);
        if (!str_starts_with($v['ruta'], '/') || str_contains($v['ruta'], '//')) {
            return back()->with('error', 'Ruta no válida.');
        }
        UserFilter::updateOrCreate(
            ['user_id' => auth()->user()->Usuario, 'ruta' => $v['ruta'], 'nombre' => $v['nombre']],
            ['query_string' => $v['query_string']]
        );
        return back()->with('success', 'Filtro guardado.');
    }

    public function filterDelete($id)
    {
        $f = UserFilter::find($id);
        if ($f && $f->user_id === auth()->user()->Usuario) {
            $f->delete();
            return back()->with('success', 'Filtro eliminado.');
        }
        return back()->with('error', 'No puedes eliminar ese filtro.');
    }

    public function filterApply($id)
    {
        $f = UserFilter::findOrFail($id);
        if ($f->user_id !== auth()->user()->Usuario) abort(403);
        $url = $f->ruta . ($f->query_string ? '?' . ltrim($f->query_string, '?') : '');
        return redirect($url);
    }

    // ---------- Preferencias de notificaciones ----------
    public function prefsUpdate(Request $request)
    {
        $user = auth()->user()->Usuario;
        foreach (UserNotificationPref::eventos() as $clave => $label) {
            UserNotificationPref::updateOrCreate(
                ['user_id' => $user, 'evento' => $clave],
                ['inapp' => $request->has("inapp.$clave"), 'email' => $request->has("email.$clave")]
            );
        }
        return back()->with('success', 'Preferencias de notificaciones actualizadas.');
    }

    // ---------- Notas y adjuntos por registro ----------
    public function noteStore(Request $request)
    {
        $v = $request->validate([
            'tabla' => 'required|string|max:100',
            'registro_id' => 'required|integer',
            'nota' => 'required|string',
            'archivo' => 'nullable|file|max:5120',
        ]);
        $archivo = null;
        if ($request->hasFile('archivo')) {
            $archivo = $request->file('archivo')->store('notas', 'public');
        }
        RegistroNota::create([
            'tabla' => $v['tabla'], 'registro_id' => $v['registro_id'],
            'usuario' => auth()->user()->Usuario, 'nota' => $v['nota'], 'archivo' => $archivo,
        ]);
        return back()->with('success', 'Nota guardada.');
    }

    public function noteDelete($id)
    {
        $n = RegistroNota::find($id);
        if ($n && ($n->usuario === auth()->user()->Usuario || AiScopeService::isAdmin(auth()->user()))) {
            $n->delete();
            return back()->with('success', 'Nota eliminada.');
        }
        return back()->with('error', 'No puedes eliminar esa nota.');
    }

    // ---------- Ver como otro usuario (solo administrador) ----------
    public function viewAs($id)
    {
        if (!AiScopeService::isAdmin(auth()->user())) abort(403, 'Solo el administrador puede usar esta función.');
        $original = auth()->id();
        if ((string) $original === (string) $id) return back()->with('error', 'Ya estás usando ese usuario.');
        $user = \App\Models\User::findOrFail($id);
        session()->put('scci_impersonate_original', $original);
        Auth::loginUsingId($user->getKey());
        return redirect()->route('profile.index')->with('success', 'Estás viendo el sistema como ' . $user->Usuario . '.');
    }

    public function viewBack()
    {
        $original = session()->pull('scci_impersonate_original');
        if (!$original) return redirect()->route('dashboard');
        Auth::loginUsingId($original);
        return redirect()->route('dashboard')->with('success', 'Has vuelto a tu usuario.');
    }

    // ---------- Edición masiva con historial ----------
    private const BULK = [
        'logistica.bl.index'        => ['aduana_bills_of_lading', 'id', ['area_id', 'programa', 'especialista']],
        'logistica.contenedores.index' => ['aduana_contenedores', 'id', ['estado', 'canal_aduana']],
        'contratos.index'           => ['Contratos', 'Id Ctto', ['Concluido', 'Cancelado', 'Id Moneda']],
    ];

    public function bulkEdit(Request $request)
    {
        $nombre = (string) $request->route()?->getName();
        // La acción se identifica con un campo oculto porque la ruta es genérica.
        $ruta = $request->input('ruta', '');
        if (!isset(self::BULK[$ruta])) return back()->with('error', 'Menú no habilitado para edición masiva.');
        [$tabla, $pk, $permitidos] = self::BULK[$ruta];
        $v = $request->validate([
            'ids' => 'required|array|min:1',
            'ids.*' => 'integer',
            'campo' => 'required|in:' . implode(',', $permitidos),
            'valor' => 'nullable|string|max:255',
        ]);
        $ids = array_values(array_unique($v['ids']));
        $antes = DB::table($tabla)->whereIn($pk, $ids)->get()->all();
        DB::table($tabla)->whereIn($pk, $ids)->update([$v['campo'] => $v['valor']]);
        RegistroHistorial::create([
            'tabla' => $tabla, 'registro_id' => 0, 'usuario' => auth()->user()->Usuario,
            'accion' => 'edicion_masiva:' . $v['campo'],
            'antes' => json_encode($antes, JSON_INVALID_UTF8_SUBSTITUTE),
            'despues' => json_encode(['ids' => $ids, 'valor' => $v['valor']], JSON_INVALID_UTF8_SUBSTITUTE),
        ]);
        return back()->with('success', count($ids) . ' registros actualizados.');
    }

    // ---------- Panel de salud ----------
    public function health()
    {
        $c = [];
        try {
            $c['solicitudes'] = DB::table('Solicitudes')->count();
            $c['contratos'] = DB::table('Contratos')->count();
            $c['proveedores'] = DB::table('Nomenclador Proveedores')->count();
            $c['bl'] = DB::table('aduana_bills_of_lading')->whereNull('deleted_at')->count();
            $c['contenedores'] = DB::table('aduana_contenedores')->whereNull('deleted_at')->count();
            $c['alertas_abiertas'] = \App\Models\AiAlerta::abiertas()->count();
            $c['sugerencias_pendientes'] = \App\Models\AiSugerencia::pendientes()->count();
            $c['duplicados_pendientes'] = \App\Models\AiDuplicado::pendientes()->count();
            $c['bl_incompletos'] = DB::table('aduana_bills_of_lading')->whereNull('deleted_at')
                ->where(function ($q) {
                    $q->whereNull('cliente_id')->orWhereNull('proveedor_id')
                      ->orWhereNull('pais_origen')->orWhere('pais_origen', '')
                      ->orWhereNull('producto')->orWhere('producto', '');
                })->count();
            $c['fechas_incoherentes'] = DB::table('aduana_bills_of_lading')
                ->whereNotNull('fecha_embarque')->whereNotNull('fecha_descarga')
                ->whereColumn('fecha_descarga', '<', 'fecha_embarque')->count();
            $c['jobs_fallidos'] = DB::table('failed_jobs')->count();
        } catch (\Throwable $e) {
            $c['error'] = mb_substr($e->getMessage(), 0, 200);
        }
        $ia = [
            'chat' => $this->ping(env('LOCAL_AI_URL', 'http://127.0.0.1:8080')),
            'embeddings' => $this->ping(env('EMBEDDING_URL', 'http://127.0.0.1:8082')),
        ];
        return view('mejoras.health', compact('c', 'ia'));
    }

    private function ping(string $url): string
    {
        try {
            return \Illuminate\Support\Facades\Http::timeout(2)->get(rtrim($url, '/') . '/health')->successful() ? 'Activo' : 'No responde';
        } catch (\Throwable $e) {
            return 'No responde';
        }
    }
}
