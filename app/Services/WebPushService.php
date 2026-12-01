<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

/** Envío real de Web Push VAPID usando el helper Node local. */
class WebPushService
{
    public static function send(string $usuario, string $titulo, string $cuerpo, string $url = '/', ?string $endpoint = null): int
    {
        $pub = SettingsService::get('vapid_public', '');
        $priv = SettingsService::get('vapid_private', '');
        if (!$pub || !$priv) return 0;
        $q = DB::table('push_subscriptions')->where('user_id', $usuario);
        if ($endpoint) $q->where('endpoint', $endpoint);
        $n = 0;
        foreach ($q->get() as $s) {
            $args = [base_path('tools/push/send.js'), $s->endpoint, $s->p256dh, $s->auth,
                $titulo, $cuerpo . '||' . $url, $pub, $priv];
            $cmd = 'node ' . implode(' ', array_map('escapeshellarg', $args)) . ' 2>&1';
            if (trim((string) shell_exec($cmd)) === 'OK') $n++;
        }
        return $n;
    }
}
