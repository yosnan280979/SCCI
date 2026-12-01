<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Notifications\TrabajoDigest;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DigestTrabajo extends Command
{
    protected $signature = 'scci:digest-trabajo {--force : Send even if no pending items}';
    protected $description = 'Envía un digest inteligente de Mi trabajo a los usuarios';

    public function handle(): int
    {
        $users = User::query()->get();
        $sent = 0;
        foreach ($users as $u) {
            $isAdmin = method_exists(\App\Services\AiScopeService::class,'isAdmin') ? \App\Services\AiScopeService::isAdmin($u) : true;
            $usuario = $u->Usuario ?? $u->usuario ?? $u->name ?? null;
            $summary = [
                'aprobaciones' => Schema::hasTable('aprobaciones') ? DB::table('aprobaciones')->where('estado','pendiente')->when(!$isAdmin, fn($q)=>$q->where('aprobador',$usuario)->orWhere('solicitado_por',$usuario))->count() : 0,
                'tareas' => Schema::hasTable('scci_workflow_tasks') ? DB::table('scci_workflow_tasks')->whereIn('estado',['pendiente','en_progreso','vencida'])->when(!$isAdmin, fn($q)=>$q->where('aprobador',$usuario))->count() : 0,
                'alertas' => Schema::hasTable('ai_alertas') ? DB::table('ai_alertas')->where('leida',false)->count() : 0,
                'borradores' => Schema::hasTable('scci_ai_drafts') ? DB::table('scci_ai_drafts')->where('estado','pendiente')->count() : 0,
                'reconciliacion' => Schema::hasTable('scci_reconciliations') ? DB::table('scci_reconciliations')->where('estado','abierto')->count() : 0,
            ];
            $total = array_sum($summary);
            if ($total===0 && !$this->option('force')) continue;
            try {
                $u->notify(new TrabajoDigest($summary, session('scci_locale','es')));
                $sent++;
            } catch (\Throwable $e) {
                $this->warn('User '.$u->id.': '.$e->getMessage());
            }
        }
        $this->info("Digests enviados: {$sent}");
        return self::SUCCESS;
    }
}
