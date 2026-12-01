<?php

namespace Tests\Feature;

use App\Models\User;
use App\Notifications\EstadoCambiado;
use Tests\TestCase;

/** @group legacy-db */
class NotificationTest extends TestCase
{
    public function test_notificacion_usa_correo_y_mailer_scci(): void
    {
        $admin = User::where('Usuario', 'administrador')->first();
        $this->assertNotNull($admin->Correo);

        $n = new EstadoCambiado('PRUEBA', 'borrador', 'aprobada', 'sistema');
        $mail = $n->toMail($admin);

        $this->assertSame('scci', $mail->mailer);
        $this->assertSame('scci@imeco.cu', $mail->from[0]);
        $this->assertSame($admin->Correo, $admin->routeNotificationForMail());
    }
}
