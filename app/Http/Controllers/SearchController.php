<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Services\SemanticSearchService;

class SearchController extends Controller
{
    public function __invoke(Request $request)
    {
        $term = trim((string) $request->input('q', ''));
        $results = ['solicitudes' => collect(), 'contratos' => collect(),
                    'proveedores' => collect(), 'clientes' => collect(), 'semantic' => collect()];

        if ($term !== '') {
            $like = '%' . $term . '%';
            try {
                $results['solicitudes'] = DB::table('Solicitudes')
                    ->where('No Solicitud', 'like', $like)
                    ->orWhere('No correo', 'like', $like)
                    ->select('Id Solicitud', 'No Solicitud', 'Fecha Solicitud', 'No correo')
                    ->limit(20)->get();
            } catch (\Throwable $e) {}
            try {
                $results['contratos'] = DB::table('Contratos')
                    ->where('No Ctto', 'like', $like)
                    ->select('Id Ctto', 'No Ctto', 'Valor Ctto CUC')
                    ->limit(20)->get();
            } catch (\Throwable $e) {}
            try {
                $results['proveedores'] = DB::table('Nomenclador Proveedores')
                    ->where('Proveedor', 'like', $like)
                    ->orWhere('Siglas', 'like', $like)
                    ->select('Id Proveedor', 'Proveedor', 'Siglas')
                    ->limit(20)->get();
            } catch (\Throwable $e) {}
            try {
                $results['clientes'] = DB::table('Nomenclador Clientes')
                    ->where('Cliente', 'like', $like)
                    ->select('Id Cliente', 'Cliente')
                    ->limit(20)->get();
            } catch (\Throwable $e) {}
        }

        if ($term !== '') {
            $semantic = app(SemanticSearchService::class)->search($term, 12);
            $results['semantic'] = collect($semantic);
        }

        return view('busqueda.index', compact('term', 'results'));
    }
}
