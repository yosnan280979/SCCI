<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class TrabajoDigest extends Notification
{
    use Queueable;

    public function __construct(public array $summary, public string $lang = 'es') {}

    public function via(object $notifiable): array { return ['database']; }

    public function toArray(object $notifiable): array
    {
        $en = $this->lang === 'en';
        $parts = [];
        foreach ([
            'aprobaciones' => [$en?'approvals':'aprobaciones'],
            'tareas' => [$en?'tasks/SLA':'tareas/SLA'],
            'alertas' => [$en?'alerts':'alertas'],
            'borradores' => [$en?'AI drafts':'borradores IA'],
            'reconciliacion' => [$en?'reconciliations':'conciliaciones'],
        ] as $k=>$v) {
            $n = (int)($this->summary[$k] ?? 0);
            if ($n>0) $parts[] = $n.' '.$v[0];
        }
        $body = $parts ? implode(', ', $parts) : ($en?'No pending items':'Sin pendientes');
        return [
            'title' => $en ? 'My work digest' : 'Resumen de Mi trabajo',
            'message' => $body,
            'body' => $body,
            'url' => route('mi.trabajo'),
            'tipo' => 'digest_trabajo',
        ];
    }
}
