<?php

namespace App\Http\Controllers;

use App\Support\AduanaCatalog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class NormalizacionController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /** Agrupa nombres normalizados iguales; el de menor ID se conserva. */
    private function grupos(string $tabla, string $col, string $pk): array
    {
        $agrupados = [];
        foreach (DB::table($tabla)->get([$pk, $col]) as $r) {
            $clave = AduanaCatalog::norm($r->{$col});
            if ($clave === '') continue;
            $agrupados[$clave][] = ['id' => $r->{$pk}, 'nombre' => $r->{$col}];
        }
        $salida = [];
        foreach ($agrupados as $clave => $items) {
            if (count($items) < 2) continue;
            usort($items, fn($a, $b) => $a['id'] <=> $b['id']);
            $salida[] = ['clave' => $clave, 'keep' => $items[0], 'duplicados' => array_slice($items, 1)];
        }
        return $salida;
    }

    public function index()
    {
        $grupos = $this->grupos('Nomenclador Paises', 'País', 'Id País');
        $otros = [
            'Clientes' => count($this->grupos('Nomenclador Clientes', 'Cliente', 'Id Cliente')),
            'Proveedores' => count($this->grupos('Nomenclador Proveedores', 'Proveedor', 'Id Proveedor')),
            'Tipos de producto' => count($this->grupos('Nomenclador Tipos Productos', 'Tipo Producto', 'Id Tipo Producto')),
        ];
        return view('normalizacion.index', compact('grupos', 'otros'));
    }

    public function apply(Request $request)
    {
        $v = $request->validate([
            'ids' => 'required|array|min:1',
            'ids.*' => 'integer',
        ]);
        $n = 0;
        foreach ($v['ids'] as $id) {
            $dup = DB::table('Nomenclador Paises')->where('Id País', $id)->first();
            if (!$dup) continue;
            $nombreDup = $dup->{'País'};
            $canon = AduanaCatalog::norm($nombreDup);
            $keep = null;
            foreach (DB::table('Nomenclador Paises')->where('Id País', '!=', $id)->get() as $r) {
                if (AduanaCatalog::norm($r->{'País'}) === $canon) { $keep = $r; break; }
            }
            if (!$keep) continue;
            $nombreKeep = $keep->{'País'};
            $keepId = $keep->{'Id País'};

            DB::transaction(function () use ($id, $keepId, $nombreDup, $nombreKeep) {
                DB::table('aduana_bills_of_lading')->where('pais_origen', $nombreDup)->update(['pais_origen' => $nombreKeep]);
                DB::table('aduana_proveedores')->where('pais', $nombreDup)->update(['pais' => $nombreKeep]);
                foreach ([
                    'Datos Personal  Extranjero' => 'Id pais',
                    'DITEC' => 'Id Pais',
                    'Nomenclador de Bancos' => 'Id Pais',
                    'Paises vs Proveedores' => 'Id Pais',
                ] as $tabla => $col) {
                    try { DB::table($tabla)->where($col, $id)->update([$col => $keepId]); } catch (\Throwable $e) {}
                }
                DB::table('Nomenclador Paises')->where('Id País', $id)->delete();
            });

            \App\Models\RegistroHistorial::create([
                'tabla' => 'Nomenclador Paises', 'registro_id' => $id,
                'usuario' => auth()->user()->Usuario, 'accion' => 'normalizar_pais',
                'antes' => json_encode(['nombre' => $nombreDup], JSON_UNESCAPED_UNICODE),
                'despues' => json_encode(['nombre' => $nombreKeep, 'id_keep' => $keepId], JSON_UNESCAPED_UNICODE),
            ]);
            $n++;
        }
        return back()->with('success', $n . ' duplicados de países fusionados correctamente.');
    }
}
