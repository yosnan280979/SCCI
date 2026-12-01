<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/** Agrega gasto por proveedor, categoría y mes para analítica de categoría. */
class SpendService
{
    public function categoriaPara(int $productoTipoId): ?int
    {
        $general = DB::table('Nomenclador Tipos Productos')->where('Id Tipo Producto', $productoTipoId)->value('Id tipo prodg');
        if (!$general) return DB::table('scci_spend_categories')->where('codigo', 'GEN')->value('id');
        $nombre = mb_strtoupper((string) DB::table('Tipo Producto General')->where('IdTipoprodg', $general)->value('Tipo Prod general'), 'UTF-8');
        $mapa = [
            'CONSTRUCCIÓN Y MATERIALES' => 'MAT', 'ACERO Y METALES' => 'MET', 'MAQUINARIA Y REPUESTOS' => 'MAQ',
            'ELECTRICIDAD Y ELECTRÓNICA' => 'ELE', 'QUÍMICOS Y PINTURAS' => 'QUIM', 'ALIMENTOS' => 'ALI',
            'AUTOMOTRIZ' => 'AUT', 'TEXTIL Y EMPAQUE' => 'TEXT', 'SERVICIOS Y GESTIÓN' => 'SERV',
        ];
        $codigo = $mapa[$nombre] ?? 'GEN';
        return DB::table('scci_spend_categories')->where('codigo', $codigo)->value('id');
    }

    public function refresh(): int
    {
        DB::table('scci_supplier_spend')->delete();
        $n = 0;
        foreach (DB::table('scci_purchase_orders')->whereNotNull('proveedor_id')->get() as $po) {
            DB::table('scci_supplier_spend')->insert([
                'proveedor_id' => $po->proveedor_id, 'categoria_id' => DB::table('scci_spend_categories')->where('codigo', 'GEN')->value('id'),
                'anio' => (int) date('Y', strtotime($po->fecha)), 'mes' => (int) date('m', strtotime($po->fecha)),
                'valor' => (float) $po->total, 'moneda' => $po->moneda, 'contrato_id' => $po->contrato_id,
                'created_at' => now(), 'updated_at' => now(),
            ]);
            $n++;
        }
        if (Schema::hasColumn('Contratos', 'upsize_ts')) {
            foreach (DB::table('Contratos')->whereNotNull('Id Proveedor')->where('upsize_ts', '>', 0)->get() as $c) {
                DB::table('scci_supplier_spend')->insert([
                    'proveedor_id' => $c->{'Id Proveedor'}, 'categoria_id' => DB::table('scci_spend_categories')->where('codigo', 'GEN')->value('id'),
                    'anio' => (int) date('Y', $c->upsize_ts), 'mes' => (int) date('m', $c->upsize_ts),
                    'valor' => (float) ($c->{'Valor Ctto CUC'} ?? 0), 'moneda' => 'CUC', 'contrato_id' => $c->{'Id Ctto'},
                    'created_at' => now(), 'updated_at' => now(),
                ]);
                $n++;
            }
        }
        return $n;
    }

    public function resumen(int $anio): array
    {
        return DB::table('scci_supplier_spend')
            ->join('scci_spend_categories', 'scci_supplier_spend.categoria_id', '=', 'scci_spend_categories.id')
            ->where('scci_supplier_spend.anio', $anio)
            ->select('scci_spend_categories.nombre as categoria', DB::raw('SUM(scci_supplier_spend.valor) as total'))
            ->groupBy('scci_spend_categories.nombre')->orderByDesc('total')->get()->all();
    }
}
