<?php

namespace App\Http\Controllers;

use App\Models\Aprobacion;
use App\Models\User;
use App\Services\AiScopeService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class AprobacionController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request)
    {
        $q = Aprobacion::query();
        if (!AiScopeService::isAdmin(auth()->user())) {
            $u = auth()->user()->Usuario;
            $q->where(function ($x) use ($u) {
                $x->where('solicitado_por', $u)->orWhere('aprobador', $u);
            });
        }
        if ($request->filled('estado')) $q->where('estado', $request->estado);
        else $q->where('estado', 'pendiente');
        if ($request->filled('modulo')) $q->where('modulo', $request->modulo);
        $items = $q->orderByDesc('id')->paginate(20)->withQueryString();
        $conteo = [
            'pendientes' => (clone $q)->where('estado', 'pendiente')->count(),
            'aprobadas' => (clone $q)->where('estado', 'aprobado')->count(),
        ];
        return view('aprobaciones.index', compact('items', 'conteo'));
    }

    public function create()
    {
        $usuarios = User::where('Activo', 1)->orderBy('Usuario')->pluck('Usuario', 'Usuario')->all();
        return view('aprobaciones.create', compact('usuarios'));
    }

    public function store(Request $request)
    {
        $v = $request->validate([
            'modulo' => 'required|string|max:60',
            'referencia_id' => 'nullable|integer',
            'titulo' => 'required|string|max:200',
            'descripcion' => 'nullable|string',
            'aprobador' => 'nullable|string|max:50',
        ]);
        $v['solicitado_por'] = auth()->user()->Usuario;
        $valor = (float) $request->input('valor', 0);
        $flujos = app(\App\Services\WorkflowService::class);
        try {
            $v['aprobador'] = $flujos->aprobador($v['modulo'], $valor, $v['solicitado_por']);
        } catch (\Throwable $e) {}
        $a = Aprobacion::create($v);
        try {
            $flujos->tarea($v['modulo'], $a->id, $a->titulo, $valor, $v['solicitado_por']);
        } catch (\Throwable $e) {}
        if ($a->aprobador) {
            $this->notify($a->aprobador, 'Nueva aprobación pendiente: ' . $a->titulo,
                route('aprobaciones.show', $a->id));
        }
        return redirect()->route('aprobaciones.index')->with('success', 'Solicitud enviada a aprobación.');
    }

    public function show(Aprobacion $aprobacion)
    {
        return view('aprobaciones.show', compact('aprobacion'));
    }

    public function decidir(Request $request, Aprobacion $aprobacion, string $decision)
    {
        if (!AiScopeService::isAdmin(auth()->user())) {
            abort(403, 'Solo el administrador puede aprobar o rechazar.');
        }
        if ($aprobacion->estado !== 'pendiente') {
            return back()->with('error', 'Esta solicitud ya fue resuelta.');
        }
        $v = $request->validate(['notas' => 'nullable|string|max:1000']);
        $estado = $decision === 'aprobar' ? 'aprobado' : 'rechazado';
        $aprobacion->update([
            'estado' => $estado,
            'notas' => $v['notas'] ?? null,
            'resuelto_por' => auth()->user()->Usuario,
            'resuelto_en' => now(),
        ]);
        DB::table('scci_workflow_tasks')->where('modulo', $aprobacion->modulo)
            ->where('referencia_id', $aprobacion->id)->where('estado', 'pendiente')
            ->update(['estado' => 'completada', 'updated_at' => now()]);
        if ($aprobacion->solicitado_por) {
            $this->notify($aprobacion->solicitado_por,
                'Tu solicitud fue ' . ($estado === 'aprobado' ? 'aprobada' : 'rechazada') . ': ' . $aprobacion->titulo,
                route('aprobaciones.show', $aprobacion->id));
        }
        return redirect()->route('aprobaciones.index')->with('success', 'Solicitud ' . $estado . ' correctamente.');
    }

    /** Aviso interno usando la tabla de notificaciones existente. */
    private function notify(string $usuario, string $titulo, string $url): void
    {
        try {
            DB::table('notifications')->insert([
                'id' => (string) Str::uuid(),
                'type' => 'App\\Notifications\\AprobacionResuelta',
                'notifiable_type' => \App\Models\User::class,
                'notifiable_id' => $usuario,
                'data' => json_encode(['title' => $titulo, 'url' => $url, 'body' => $titulo]),
                'created_at' => now(), 'updated_at' => now(),
            ]);
        } catch (\Throwable $e) {
            // La notificación es complementaria; no bloquea la aprobación.
        }
    }
}
