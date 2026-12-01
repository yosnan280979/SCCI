<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ColumnasController extends Controller
{
    public function __construct() { $this->middleware('auth'); }

    public function show(Request $request): JsonResponse
    {
        $ruta = (string) $request->query('ruta', '');
        $fila = DB::table('user_columns')->where('user_id', auth()->user()->Usuario)->where('ruta', $ruta)->first();
        return response()->json(['columnas' => $fila ? json_decode($fila->columnas, true) : []]);
    }

    public function save(Request $request): JsonResponse
    {
        $v = $request->validate([
            'ruta' => 'required|string|max:200',
            'columnas' => 'required|array',
            'columnas.*' => 'integer',
        ]);
        DB::table('user_columns')->updateOrInsert(
            ['user_id' => auth()->user()->Usuario, 'ruta' => $v['ruta']],
            ['columnas' => json_encode(array_values($v['columnas'])), 'updated_at' => now(), 'created_at' => now()]
        );
        return response()->json(['ok' => true]);
    }
}
