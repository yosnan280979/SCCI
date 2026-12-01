<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/** Avisos internos al administrador por eventos de seguridad. */
class SecurityAlertService
{
    public static function notify(string $titulo, string $detalle, string $url = '/auditoria'): void
    {
        if (!SettingsService::get('security_alerts', 1)) return;
        try {
            $admins = DB::table('Nomenclador Usuarios')
                ->where('Activo', 1)->where('Id Tipo Usuario', 1)->pluck('Usuario');
            foreach ($admins as $u) {
                DB::table('notifications')->insert([
                    'id' => (string) Str::uuid(),
                    'type' => 'App\\Notifications\\SecurityAlert',
                    'notifiable_type' => \App\Models\User::class,
                    'notifiable_id' => $u,
                    'data' => json_encode(['title' => $titulo, 'body' => $detalle, 'url' => $url], JSON_UNESCAPED_UNICODE),
                    'created_at' => now(), 'updated_at' => now(),
                ]);
            }
        } catch (\Throwable $e) {
            report($e);
        }
    }
}
