<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class SloCheck extends Command
{
    protected $signature = 'scci:slo-check';
    protected $description = 'Evalúa SLOs/KPIs operativos y registra resultado';

    public function handle(): int
    {
        $checks = [];
        $add = function(string $name,bool $ok,$value,$target) use (&$checks){ $checks[] = compact('name','ok','value','target'); };

        if (Schema::hasTable('request_metrics')) {
            $avg = (float) (DB::table('request_metrics')->where('created_at','>=',now()->subDay())->avg('ms') ?? 0);
            $add('latencia_avg_ms_24h', $avg <= 2000, round($avg,1), '<=2000');
            $err = (int) DB::table('request_metrics')->where('created_at','>=',now()->subDay())->where('status','>=',500)->count();
            $add('http_5xx_24h', $err <= 20, $err, '<=20');
        }
        $backupFile = '/root/scci-backups-verificados/ultimo_verificado.json';
        $fresh = is_file($backupFile) ? (time() - filemtime($backupFile) <= 172800) : false;
        $add('backup_verificado_fresco', $fresh, is_file($backupFile)?date('c',filemtime($backupFile)):'missing', '<=48h');
        if (Schema::hasTable('failed_jobs')) {
            $failed = (int) DB::table('failed_jobs')->where('failed_at','>=',now()->subDay())->count();
            $add('failed_jobs_24h', $failed <= 10, $failed, '<=10');
        }
        $add('quality_runs', Schema::hasTable('scci_data_quality_runs') && DB::table('scci_data_quality_runs')->where('created_at','>=',now()->subDays(2))->exists(), 'exists', 'run<=48h');

        $okCount = count(array_filter($checks, fn($c)=>$c['ok']));
        $total = count($checks);
        if (Schema::hasTable('observabilidad')) {
            DB::table('observabilidad')->insert([
                'tipo'=>'slo_check','valor'=>$okCount.'/'.$total,
                'detalles'=>json_encode(['checks'=>$checks,'at'=>now()->toIso8601String()], JSON_UNESCAPED_UNICODE),
                'created_at'=>now(),'updated_at'=>now(),
            ]);
        }
        $this->info("SLO: {$okCount}/{$total} OK");
        foreach ($checks as $c) $this->line(($c['ok']?'OK':'FAIL').' '.$c['name'].' = '.$c['value'].' (target '.$c['target'].')');
        $failedChecks = array_values(array_filter($checks, fn($c)=>!$c['ok']));
        if ($failedChecks) {
            try {
                if (Schema::hasTable('scci_predictive_alerts')) {
                    foreach ($failedChecks as $fc) {
                        DB::table('scci_predictive_alerts')->insert([
                            'tipo'=>'slo_breach','entidad_tipo'=>'observabilidad','entidad_id'=>null,
                            'titulo'=>'SLO breach: '.($fc['name']??'check'),
                            'detalle'=>json_encode($fc, JSON_UNESCAPED_UNICODE),
                            'riesgo'=>80,'estado'=>'abierta','datos'=>json_encode(['checks'=>$failedChecks], JSON_UNESCAPED_UNICODE),
                            'created_at'=>now(),'updated_at'=>now(),
                        ]);
                    }
                }
                \App\Services\AuditService::log('slo_breach','observabilidad',null,null,['failed'=>$failedChecks]);
                $webhook = env('SLO_ALERT_WEBHOOK', '');
                if ($webhook) {
                    @file_get_contents($webhook, false, stream_context_create(['http'=>['method'=>'POST','header'=>"Content-Type: application/json\r\n",'content'=>json_encode(['text'=>'SCCI SLO breach','failed'=>$failedChecks,'at'=>now()->toIso8601String()], JSON_UNESCAPED_UNICODE),'timeout'=>5]]));
                }
                $mailTo = env('SLO_ALERT_EMAIL', config('mail.from.address'));
                if ($mailTo) {
                    try { \Illuminate\Support\Facades\Mail::raw('SCCI SLO breach: '.json_encode($failedChecks, JSON_UNESCAPED_UNICODE), function($m) use ($mailTo){ $m->to($mailTo)->subject('SCCI SLO breach'); }); } catch (\Throwable $e) {}
                }
            } catch (\Throwable $e) {}
        }
        return $okCount === $total ? self::SUCCESS : self::FAILURE;
    }
}
