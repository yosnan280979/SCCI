<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

/** Resuelve a quién debe llegar cada aviso según el módulo y envía con control de errores. */
class RecipientService
{
    private const AREAS = [
        'logistica'   => [2, 3],
        'proveedores' => [2, 3, 4],
        'finanzas'    => [6, 11],
        'sistema'     => [8],
        'solicitudes' => [2, 4],
        'contratos'   => [2, 4],
        'general'     => [],
    ];

    public function for(string $modulo, array $contexto = []): array
    {
        $admin = trim((string) env('AI_ALERTS_EMAIL', 'yosnan@imeco.cu'));
        $areas = self::AREAS[$modulo] ?? self::AREAS['general'];

        $query = DB::table('Nomenclador Usuarios')
            ->select('Correo')
            ->where('Activo', 1)
            ->whereNotNull('Correo')
            ->where('Correo', '<>', '');

        if ($modulo === 'sistema' || $modulo === 'doctor') {
            $query->whereIn('Id Area', self::AREAS['sistema']);
        } elseif ($modulo === 'solicitudes' || $modulo === 'contratos') {
            $query->where(function ($q) use ($areas) {
                $q->whereIn('Id Area', $areas)->orWhere('Id Especialista', '>', 0);
            });
        } elseif ($areas) {
            $query->whereIn('Id Area', $areas);
        }

        $emails = $query->pluck('Correo')->all();

        // Especialista del registro, si viene en el contexto
        foreach (['Correo', 'correo', 'email'] as $k) {
            if (!empty($contexto[$k])) $emails[] = $contexto[$k];
        }
        if (!empty($contexto['Id Especialista'])) {
            $extra = DB::table('Nomenclador Especialistas')
                ->where('Id especialista', $contexto['Id Especialista'])
                ->value('Correo');
            if ($extra) $emails[] = $extra;
        }

        $emails[] = $admin;
        $emails = array_map('trim', $emails);
        $emails = array_values(array_unique(array_filter($emails,
            fn($e) => filter_var($e, FILTER_VALIDATE_EMAIL) !== false)));
        $emails = $this->aplicarPreferencias($emails, $modulo);

        return $emails ?: array_filter([$admin]);
    }

    /** Solo usuarios con tipo "Administrador" + el correo configurado. */
    public function admins(): array
    {
        $emails = DB::table('Nomenclador Usuarios')
            ->where('Activo', 1)
            ->where('Id Tipo Usuario', 1)
            ->whereNotNull('Correo')->where('Correo', '<>', '')
            ->pluck('Correo')->all();
        $emails[] = env('AI_ALERTS_EMAIL', 'yosnan@imeco.cu');
        $emails = array_map('trim', $emails);
        $emails = array_values(array_unique(array_filter($emails,
            fn($e) => filter_var($e, FILTER_VALIDATE_EMAIL) !== false)));
        return $this->aplicarPreferencias($emails, 'sistema');
    }

    /** Respeta la preferencia de correo por evento de cada usuario. */
    private function aplicarPreferencias(array $emails, string $modulo): array
    {
        $evento = match ($modulo) {
            'logistica' => 'logistica',
            'contratos' => 'contratos',
            'solicitudes' => 'solicitudes',
            'proveedores' => 'vencimientos',
            default => 'alertas',
        };
        return array_values(array_filter($emails, function ($email) use ($evento) {
            $u = DB::table('Nomenclador Usuarios')->where('Correo', $email)->value('Usuario');
            if (!$u) return true;
            $pref = DB::table('user_notification_prefs')
                ->where('user_id', $u)->where('evento', $evento)->value('email');
            return $pref === null ? true : (bool) $pref;
        }));
    }

    /** Encola los correos en la cola de Laravel; mantiene la forma de respuesta de send(). */
    public function queue(array $destinatarios, string $asunto, string $cuerpo): array
    {
        foreach ($destinatarios as $to) {
            \App\Jobs\SendMailJob::dispatch($to, $asunto, $cuerpo)->onQueue('correos');
        }
        return ['enviados' => $destinatarios, 'fallidos' => [], 'encolados' => count($destinatarios)];
    }

    /** Envía uno por uno para que un correo inválido no bloquee a los demás. */
    public function send(array $destinatarios, string $asunto, string $cuerpo): array
    {
        $enviados = []; $fallidos = [];
        foreach ($destinatarios as $to) {
            try {
                Mail::raw($cuerpo, function ($m) use ($to, $asunto) {
                    $m->to($to)->subject($asunto);
                });
                $enviados[] = $to;
            } catch (\Throwable $e) {
                $fallidos[$to] = mb_substr($e->getMessage(), 0, 160);
            }
        }
        return ['enviados' => $enviados, 'fallidos' => $fallidos];
    }
}
