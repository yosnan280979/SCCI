<?php

namespace App\Console\Commands;

use App\Services\SpendService;
use App\Services\SupplierRiskService;
use App\Services\TradeComplianceService;
use App\Services\WorkflowService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class WavesCommand extends Command
{
    protected $signature = 'scci:waves {--full : Incluye agregados de gasto y perfiles de riesgo}';
    protected $description = 'Recordatorios, escalados y monitoreo de las tres olas de madurez';

    public function handle(): int
    {
        $notify = function (?string $u, string $t) { app(WorkflowService::class)->notificar($u, $t, '/flujos'); };

        foreach (app(\App\Services\ContractLifecycleService::class)->obligacionesPendientes(0) as $o) {
            if (!$o->fecha_limite) continue;
            $dias = (int) (now()->diffInDays($o->fecha_limite, false));
            if ($dias <= (int) ($o->dias_recordatorio ?: 15)) {
                $notify($o->responsable, 'Obligación por vencer: ' . $o->titulo);
            }
        }
        foreach (app(\App\Services\ContractLifecycleService::class)->renovacionesPendientes() as $r) {
            if (!$r->fecha_renovacion) continue;
            $dias = (int) now()->diffInDays($r->fecha_renovacion, false);
            if ($dias <= (int) ($r->preaviso_dias ?: 30)) {
                $notify('administrador', 'Renovación de contrato #' . $r->contrato_id . ' en ' . $dias . ' días');
            }
        }
        foreach (app(TradeComplianceService::class)->licenciasPorVencer() as $l) {
            $notify('administrador', 'Licencia ' . $l->numero . ' vence el ' . $l->fecha_vencimiento);
        }
        $escalados = app(WorkflowService::class)->escalar();
        $this->info('Tareas escaladas: ' . $escalados);

        // Matching automático de facturas pendientes.
        $match = 0;
        foreach (DB::table('scci_invoices')->where('estado', 'pendiente')->limit(50)->pluck('id') as $id) {
            try { app(\App\Services\ProcurementService::class)->matching((int) $id); $match++; } catch (\Throwable $e) {}
        }
        $this->info('Facturas conciliadas automáticamente: ' . $match);

        // Cribado automático de clientes y proveedores nuevos.
        $svc = app(TradeComplianceService::class);
        $screen = 0;
        foreach (DB::table('Nomenclador Clientes')->orderByDesc('Id Cliente')->limit(30)->get() as $c) {
            $nombre = (string) ($c->Cliente ?? '');
            if ($nombre === '' || DB::table('scci_sanction_screens')->where('nombre', $nombre)->exists()) continue;
            try { $svc->screen($nombre, 'cliente', $c->{'Id Cliente'}, 'sistema'); $screen++; } catch (\Throwable $e) {}
        }
        foreach (DB::table('Nomenclador Proveedores')->orderByDesc('Id Proveedor')->limit(30)->get() as $p) {
            $nombre = (string) ($p->Proveedor ?? '');
            if ($nombre === '' || DB::table('scci_sanction_screens')->where('nombre', $nombre)->exists()) continue;
            try { $svc->screen($nombre, 'proveedor', $p->{'Id Proveedor'}, 'sistema'); $screen++; } catch (\Throwable $e) {}
        }
        $this->info('Entidades cribadas automáticamente: ' . $screen);

        // Perfil de riesgo automático para proveedores que no tienen uno.
        $perfiles = 0;
        foreach (DB::table('Nomenclador Proveedores')->orderByDesc('Id Proveedor')->limit(100)->pluck('Id Proveedor') as $pid) {
            if (DB::table('scci_supplier_profiles')->where('proveedor_id', $pid)->exists()) continue;
            try { app(SupplierRiskService::class)->registrar((int) $pid, ['nivel_riesgo' => 'bajo', 'estado' => 'registro']); $perfiles++; } catch (\Throwable $e) {}
        }
        $this->info('Perfiles de riesgo creados: ' . $perfiles);

        if ($this->option('full')) {
            $this->info('Gasto agregado: ' . app(SpendService::class)->refresh());
            $this->info('Perfiles revisados: ' . app(SupplierRiskService::class)->refrescarPerfiles());
        }
        return self::SUCCESS;
    }
}
