<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class VencimientoController extends Controller
{
    public function index()
    {
        $hoy = now();
        $limite = now()->addDays(90);
        $base = DB::table('Nomenclador Proveedores')->whereNotNull('Vigencia CC');

        $counts = [
            'vencido' => (clone $base)->whereDate('Vigencia CC', '<', $hoy)->count(),
            'urgente' => (clone $base)->whereDate('Vigencia CC', '>=', $hoy)
                ->whereDate('Vigencia CC', '<=', now()->addDays(30))->count(),
            'proximo' => (clone $base)->whereDate('Vigencia CC', '>', now()->addDays(30))
                ->whereDate('Vigencia CC', '<=', $limite)->count(),
        ];

        $vencimientos = (clone $base)
            ->whereDate('Vigencia CC', '<=', $limite)
            ->select('Id Proveedor', 'Proveedor', 'Vigencia CC', 'No registro CC')
            ->orderBy('Vigencia CC')
            ->paginate(15)
            ->through(function ($row) use ($hoy) {
                $fecha = \Carbon\Carbon::parse($row->{'Vigencia CC'});
                $row->dias = (int) round($hoy->diffInDays($fecha, false));
                $row->estado = $row->dias < 0 ? 'vencido' : ($row->dias <= 30 ? 'urgente' : 'proximo');
                return $row;
            });

        return view('vencimientos.index', compact('vencimientos', 'counts'));
    }
}
