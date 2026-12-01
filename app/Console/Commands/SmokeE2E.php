<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class SmokeE2E extends Command
{
    protected $signature = 'scci:smoke-e2e';
    protected $description = 'Smoke E2E básico: DB, tablas clave y servicios internos';

    public function handle(): int
    {
        $ok = true; $checks = [];
        $mark = function($name,$pass,$detail='') use (&$ok,&$checks){ $checks[]=['name'=>$name,'ok'=>(bool)$pass,'detail'=>$detail]; if(!$pass) $ok=false; };
        try { DB::select('SELECT 1'); $mark('db',true); } catch (\Throwable $e) { $mark('db',false,$e->getMessage()); }
        foreach (['users','scci_data_lineage','scci_ai_drafts','scci_reconciliations','scci_workflow_tasks'] as $t) {
            $mark('table:'.$t, Schema::hasTable($t));
        }
        $mark('audit_table', Schema::hasTable('scci_audit_log'));
        try { app(\App\Services\CompetitiveAdvantageService::class); $mark('service:CompetitiveAdvantage',true); } catch (\Throwable $e) { $mark('service:CompetitiveAdvantage',false,$e->getMessage()); }
        try { app(\App\Services\AuditService::class); $mark('service:AuditService',true); } catch (\Throwable $e) { $mark('service:AuditService',false,$e->getMessage()); }
        foreach ($checks as $c) $this->line(($c['ok']?'OK':'FAIL').' '.$c['name'].($c['detail']?' - '.$c['detail']:''));
        $this->info($ok ? 'SMOKE E2E: OK' : 'SMOKE E2E: FAIL');
        return $ok ? self::SUCCESS : self::FAILURE;
    }
}
