<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

/** Delegaciones, reglas por umbral, tareas y escalados. */
class WorkflowService
{
    public function aprobador(string $modulo, float $valor, string $usuario): string
    {
        $hoy = now()->toDateString();
        $delegado = DB::table('scci_workflow_delegations')
            ->where('usuario', $usuario)->where('activo', 1)
            ->where('desde', '<=', $hoy)->where('hasta', '>=', $hoy)
            ->orderByDesc('id')->value('delegado');
        if ($delegado) return (string) $delegado;

        $regla = DB::table('scci_workflow_rules')->where('modulo', $modulo)->where('activo', 1)
            ->where('campo', 'valor')->where('operador', '>=')->where('valor', '<=', $valor)
            ->orderByDesc('valor')->orderBy('orden')->first();
        return $regla ? (string) $regla->aprobador : $usuario;
    }

    public function tarea(string $modulo, $referencia, string $titulo, float $valor, string $usuario, int $dias = 3): int
    {
        return DB::table('scci_workflow_tasks')->insertGetId([
            'modulo' => $modulo, 'referencia_id' => $referencia, 'titulo' => mb_substr($titulo, 0, 200),
            'aprobador' => $this->aprobador($modulo, $valor, $usuario),
            'fecha_limite' => now()->addDays($dias)->toDateString(),
            'created_at' => now(), 'updated_at' => now(),
        ]);
    }

    public function vencidas(): array
    {
        return DB::table('scci_workflow_tasks')->where('estado', 'pendiente')
            ->whereNotNull('fecha_limite')->where('fecha_limite', '<', now()->toDateString())
            ->get()->all();
    }

    public function escalar(): int
    {
        $n = 0;
        foreach ($this->vencidas() as $t) {
            if ($t->recordatorio_enviado) continue;
            DB::table('scci_workflow_tasks')->where('id', $t->id)->update([
                'estado' => 'vencida', 'recordatorio_enviado' => true, 'updated_at' => now(),
            ]);
            $this->notificar($t->aprobador, 'Tarea vencida: ' . $t->titulo, '/flujos');
            $n++;
        }
        return $n;
    }

    public function notificar(?string $usuario, string $titulo, string $url): void
    {
        if (!$usuario) return;
        try {
            DB::table('notifications')->insert([
                'id' => (string) \Illuminate\Support\Str::uuid(),
                'type' => 'App\\Notifications\\FlujoVencido',
                'notifiable_type' => \App\Models\User::class, 'notifiable_id' => $usuario,
                'data' => json_encode(['title' => $titulo, 'body' => $titulo, 'url' => $url], JSON_UNESCAPED_UNICODE),
                'created_at' => now(), 'updated_at' => now(),
            ]);
        } catch (\Throwable $e) {}
    }
}
