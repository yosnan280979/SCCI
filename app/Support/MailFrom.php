<?php

namespace App\Support;

class MailFrom
{
    /**
     * Configura remitente y mailer según el módulo:
     * - Logística usa la cuenta aduana@imeco.cu (mailer por defecto).
     * - El resto de SCCI usa la cuenta scci@imeco.cu (mailer 'scci').
     */
    public static function apply($message): void
    {
        if (request()->routeIs('logistica.*')) {
            $message->from(config('mail.from.address'), config('mail.from.name'));
            return;
        }

        $message->from(
            config('mail.mailers.scci.username'),
            env('SCCI_MAIL_FROM_NAME', config('app.name'))
        );
        // MailChannel de Laravel respeta esta propiedad al enviar la notificación.
        $message->mailer = 'scci';
    }
}
