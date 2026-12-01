<?php

namespace App\Http\Controllers;

use App\Models\AiDuplicado;
use App\Services\DeduplicacionService;
use Illuminate\Http\Request;

class AiDuplicadoController extends Controller
{
    public function __construct(){ $this->middleware('auth'); }

    public function index(Request $request)
    {
        $q=AiDuplicado::query();
        if($request->filled('estado')) $q->where('estado',$request->estado);
        else $q->where('estado','pendiente');
        if($request->filled('tabla')) $q->where('tabla',$request->tabla);
        $duplicados=$q->orderBy('tabla')->orderBy('id')->paginate(25)->withQueryString();
        $conteo=[
            'pendientes'=>AiDuplicado::pendientes()->count(),
            'fusionados'=>AiDuplicado::where('estado','fusionado')->count(),
            'rechazados'=>AiDuplicado::where('estado','rechazado')->count(),
        ];
        return view('ai.duplicados',compact('duplicados','conteo'));
    }

    public function analizar()
    {
        $r=app(DeduplicacionService::class)->analyze();
        return redirect()->route('ai.duplicados.index')->with('success',"Análisis: {$r['nuevas']} nuevas propuestas. {$r['pendientes']} pendientes.");
    }

    public function fusionar(Request $request)
    {
        $ids=array_filter((array)$request->input('ids',[]));
        if(!$ids) return back()->with('error','Selecciona al menos un duplicado.');
        $r=app(DeduplicacionService::class)->fusionar($ids,auth()->user()->Usuario ?? 'sistema');
        $msg="Fusionados {$r['fusionados']}.";
        if($r['errores']) $msg.=' Errores: '.implode(' | ',array_slice($r['errores'],0,3));
        return back()->with(count($r['errores'])?'error':'success',$msg);
    }

    public function rechazar(Request $request)
    {
        $ids=array_filter((array)$request->input('ids',[]));
        if(!$ids) return back()->with('error','Selecciona al menos un duplicado.');
        $n=app(DeduplicacionService::class)->rechazar($ids,auth()->user()->Usuario ?? 'sistema');
        return back()->with('success',"Rechazados {$n}.");
    }
}
