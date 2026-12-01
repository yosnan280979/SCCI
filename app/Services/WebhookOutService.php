<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

/** Webhooks salientes firmados con HMAC, reintentos y registro de entregas. */
class WebhookOutService
{
    public static function dispatch(string $evento, array $payload): int
    {
        $n = 0;
        foreach (DB::table('webhooks_out')->where('activo', 1)->where('evento', $evento)->get() as $w) {
            $body = json_encode(['evento' => $evento, 'fecha' => now()->toIso8601String(), 'datos' => $payload],
                JSON_UNESCAPED_UNICODE);
            $firma = hash_hmac('sha256', $body, $w->secret);
            $intentos = max(1, (int) SettingsService::get('webhook_retries', 3));
            $respuesta = '';
            $ok = false;
            for ($i = 1; $i <= $intentos; $i++) {
                try {
                    $r = Http::timeout(10)->withHeaders([
                        'X-SCCI-Event' => $evento,
                        'X-SCCI-Signature' => $firma,
                        'Content-Type' => 'application/json',
                    ])->post($w->url, json_decode($body, true));
                    $respuesta = $r->status() . ' ' . substr($r->body(), 0, 500);
                    if ($r->successful()) { $ok = true; break; }
                } catch (\Throwable $e) {
                    $respuesta = substr($e->getMessage(), 0, 400);
                }
            }
            DB::table('webhook_deliveries')->insert([
                'webhook_id' => $w->id, 'evento' => $evento, 'payload' => $body,
                'estado' => $ok ? 'entregado' : 'fallido', 'intentos' => $i ?? $intentos,
                'respuesta' => $respuesta, 'created_at' => now(), 'updated_at' => now(),
            ]);
            $n++;
        }
        return $n;
    }

    public static function retry(int $id): bool
    {
        $d = DB::table('webhook_deliveries')->find($id);
        $w = $d ? DB::table('webhooks_out')->find($d->webhook_id) : null;
        if (!$d || !$w) return false;
        $firma = hash_hmac('sha256', (string) $d->payload, $w->secret);
        try {
            $r = Http::timeout(10)->withHeaders([
                'X-SCCI-Event' => $d->evento, 'X-SCCI-Signature' => $firma, 'Content-Type' => 'application/json',
            ])->post($w->url, json_decode((string) $d->payload, true));
            DB::table('webhook_deliveries')->where('id', $id)->update([
                'estado' => $r->successful() ? 'entregado' : 'fallido',
                'intentos' => $d->intentos + 1,
                'respuesta' => $r->status() . ' ' . substr($r->body(), 0, 500),
                'updated_at' => now(),
            ]);
            return $r->successful();
        } catch (\Throwable $e) {
            DB::table('webhook_deliveries')->where('id', $id)->update([
                'estado' => 'fallido', 'intentos' => $d->intentos + 1,
                'respuesta' => substr($e->getMessage(), 0, 400), 'updated_at' => now(),
            ]);
            return false;
        }
    }
}
