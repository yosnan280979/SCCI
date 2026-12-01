<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

/** Onboarding por niveles, hallazgos de riesgo y monitoreo continuo. */
class SupplierRiskService
{
    public function registrar(int $proveedorId, array $d): int
    {
        DB::table('scci_supplier_profiles')->updateOrInsert(
            ['proveedor_id' => $proveedorId],
            array_merge($d, ['fecha_alta' => now(), 'updated_at' => now(), 'created_at' => now()])
        );
        return (int) DB::table('scci_supplier_profiles')->where('proveedor_id', $proveedorId)->value('id');
    }

    public function hallazgo(int $proveedorId, string $tipo, string $severidad, string $texto): void
    {
        DB::table('scci_risk_findings')->insert([
            'proveedor_id' => $proveedorId, 'tipo' => $tipo, 'severidad' => $severidad,
            'hallazgo' => mb_substr($texto, 0, 250), 'fecha' => now()->toDateString(),
            'created_at' => now(), 'updated_at' => now(),
        ]);
        $this->recalcular($proveedorId);
    }

    private function recalcular(int $proveedorId): void
    {
        $peso = ['bajo' => 1, 'medio' => 3, 'alto' => 8];
        $total = 0;
        foreach (DB::table('scci_risk_findings')->where('proveedor_id', $proveedorId)
            ->where('estado', 'abierto')->get() as $f) {
            $total += $peso[$f->severidad] ?? 1;
        }
        $nivel = $total >= 8 ? 'alto' : ($total >= 3 ? 'medio' : 'bajo');
        DB::table('scci_supplier_profiles')->where('proveedor_id', $proveedorId)->update([
            'nivel_riesgo' => $nivel, 'ultima_revision' => now()->toDateString(), 'updated_at' => now(),
        ]);
    }

    public function refrescarPerfiles(): int
    {
        $n = 0;
        foreach (DB::table('scci_supplier_profiles')->pluck('proveedor_id') as $id) {
            $this->recalcular((int) $id); $n++;
        }
        return $n;
    }
}
