<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class EstadoCambiado extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public string $solicitud,
        public string $anterior,
        public string $nuevo,
        public string $usuario
    ) {}

    public function via(object $notifiable): array
    {
        return ['database', 'mail'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'title'   => 'Estado de solicitud actualizado',
            'message' => "La solicitud {$this->solicitud} paso de {$this->anterior} a {$this->nuevo} ({$this->usuario}).",
            'url'     => route('solicitudes.index'),
        ];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $mail = (new MailMessage())
            ->subject('SCCI - Estado de solicitud actualizado')
            ->line($this->toArray($notifiable)['message'])
            ->action('Ver solicitudes', $this->toArray($notifiable)['url']);

        \App\Support\MailFrom::apply($mail);

        return $mail;
    }
}
