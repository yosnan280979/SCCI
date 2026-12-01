<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

/** Obligaciones, renovaciones y valor comprometido de los contratos. */
class ContractLifecycleService
{
    public function obligacionesPendientes(int $anticipacion = 0): array
    {
        return DB::table('scci_contract_obligations')
            ->where('estado', 'pendiente')
            ->when($anticipacion, fn($q) => $q->whereNotNull('fecha_limite')
                ->where('fecha_limite', '<=', now()->addDays($anticipacion)->toDateString()))
            ->orderBy('fecha_limite')->get()->all();
    }

    public function renovacionesPendientes(): array
    {
        return DB::table('scci_contract_renewals')->where('estado', 'pendiente')
            ->orderBy('fecha_renovacion')->get()->all();
    }

    public function completar(int $id, ?string $evidencia, string $usuario): bool
    {
        return DB::table('scci_contract_obligations')->where('id', $id)->update([
            'estado' => 'completada', 'evidencia' => $evidencia,
            'completada_en' => now(), 'updated_at' => now(),
        ]) > 0;
    }

    public function valorComprometido(int $contratoId): array
    {
        $contrato = DB::table('Contratos')->where('Id Ctto', $contratoId)->first();
        $comprometido = (float) ($contrato->{'Valor Ctto CUC'} ?? 0);
        $ordenado = (float) DB::table('scci_purchase_orders')->where('contrato_id', $contratoId)->sum('total');
        $facturado = (float) DB::table('scci_invoices')
            ->whereIn('po_id', function ($q) use ($contratoId) {
                $q->select('id')->from('scci_purchase_orders')->where('contrato_id', $contratoId);
            })->sum('valor');
        return [
            'comprometido' => $comprometido, 'ordenado' => $ordenado, 'facturado' => $facturado,
            'disponible' => round($comprometido - $ordenado, 2),
        ];
    }
}
