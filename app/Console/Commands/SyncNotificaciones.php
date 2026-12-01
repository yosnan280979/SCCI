<?php

namespace App\Console\Commands;

use App\Services\NotificationService;
use Illuminate\Console\Command;

class SyncNotificaciones extends Command
{
    protected $signature = 'scci:sync-notificaciones';
    protected $description = 'Sincroniza alertas y sugerencias como notificaciones in-app';

    public function handle(): int
    {
        $r = app(NotificationService::class)->sync();
        $this->info("Notificaciones creadas: {$r['creadas']}");
        return self::SUCCESS;
    }
}
