<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FirmaController extends Controller
{
    public function __construct() { $this->middleware('auth'); }

    public function index(Request $request)
    {
        $q = DB::table('Contratos')->select('Id Ctto','No Ctto','firma_estado','firma_fecha','firma_usuario')
            ->orderByDesc('Id Ctto');
        if ($request->filled('estado')) $q->where('firma_estado',$request->estado);
        if ($request->filled('buscar')) $q->where('No Ctto','like','%'.$request->buscar.'%');
        $contratos = $q->paginate(20)->withQueryString();
        return view('firmas.index', compact('contratos'));
    }

    public function update(Request $request, int $id)
    {
        $request->validate(['firma_estado'=>'required|in:pendiente,enviada,firmada,rechazada']);
        DB::table('Contratos')->where('Id Ctto',$id)->update([
            'firma_estado'=>$request->firma_estado,
            'firma_fecha'=>now(),
            'firma_usuario'=>auth()->user()->Usuario ?? 'sistema',
        ]);
        return back()->with('success','Estado de firma actualizado.');
    }
}
