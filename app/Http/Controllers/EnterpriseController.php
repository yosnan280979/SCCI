<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EnterpriseController extends Controller
{
    public function __construct() { $this->middleware('auth'); }

    public function observabilidad()
    {
        $metricas = DB::table('observabilidad')->orderByDesc('id')->limit(120)->get();
        $recientes = DB::table('request_metrics')->orderByDesc('id')->limit(30)->get();
        $drills = DB::table('backup_drills')->orderByDesc('id')->limit(10)->get();
        $retenciones = DB::table('retenciones_log')->orderByDesc('id')->limit(20)->get();
        return view('plataforma.observabilidad', compact('metricas', 'recientes', 'drills', 'retenciones'));
    }

    /** Encola un formulario enviado sin conexión para reintentarlo después. */
    public function offlineSync(Request $request): JsonResponse
    {
        $v = $request->validate([
            'url' => 'required|string|max:250',
            'payload' => 'required|string',
            'metodo' => 'nullable|string|max:10',
        ]);
        DB::table('offline_queue')->insert([
            'user_id' => auth()->user()->Usuario,
            'url' => $v['url'], 'metodo' => $v['metodo'] ?? 'POST',
            'payload' => $v['payload'], 'enviado' => false,
            'created_at' => now(), 'updated_at' => now(),
        ]);
        return response()->json(['ok' => true]);
    }
}
