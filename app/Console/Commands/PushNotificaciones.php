<?php

namespace App\Console\Commands;

use App\Services\WebPushService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class PushNotificaciones extends Command
{
    protected $signature = 'scci:push-notificaciones';
    protected $description = 'Entrega automáticamente las notificaciones nuevas por Web Push';

    public function handle(): int
    {
        $rows = DB::table('notifications')->where('push_enviado', 0)->whereNull('read_at')
            ->orderBy('created_at')->limit(100)->get();
        $enviadas = 0;
        foreach ($rows as $n) {
            $data = json_decode((string) $n->data, true);
            if (!is_array($data)) { DB::table('notifications')->where('id', $n->id)->update(['push_enviado' => 1]); continue; }
            $nreal = WebPushService::send(
                (string) $n->notifiable_id,
                (string) ($data['title'] ?? 'SCCI'),
                (string) ($data['body'] ?? 'Tienes una notificación nueva.'),
                (string) ($data['url'] ?? '/')
            );
            if ($nreal > 0) {
                DB::table('notifications')->where('id', $n->id)->update(['push_enviado' => 1]);
                $enviadas += $nreal;
            }
        }
        $this->info("Notificaciones revisadas: {$rows->count()} · push entregados: {$enviadas}");
        return self::SUCCESS;
    }
}
