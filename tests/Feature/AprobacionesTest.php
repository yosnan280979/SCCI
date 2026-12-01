<?php

namespace Tests\Feature;

use App\Models\Aprobacion;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

/** @group legacy-db */
class AprobacionesTest extends TestCase
{
    use DatabaseTransactions;

    private function usuario(string $prefijo, bool $admin = false): User
    {
        return User::create([
            'Usuario' => $prefijo . '_' . uniqid(),
            'PWD' => Hash::make('Clave123!'),
            'Nombre completo' => 'Test',
            'Activo' => 1,
            'Id Tipo Usuario' => $admin ? 1 : 2,
            'Id Area' => $admin ? 8 : 2,
        ]);
    }

    public function test_crear_solicitud_de_aprobacion(): void
    {
        $u = $this->usuario('apr');
        $this->actingAs($u)->post('/aprobaciones', [
            'modulo' => 'contratos', 'titulo' => 'Prueba aprobación',
            'referencia_id' => 1, 'descripcion' => 'Prueba',
        ])->assertRedirect();
        $this->assertDatabaseHas('aprobaciones', ['titulo' => 'Prueba aprobación', 'estado' => 'pendiente']);
    }

    public function test_admin_aprueba_y_bloquea_transiciones(): void
    {
        $admin = $this->usuario('adm', true);
        $a = Aprobacion::create([
            'modulo'=>'contratos','referencia_id'=>1,'titulo'=>'Aprobación prueba',
            'solicitado_por'=>'otro','estado'=>'pendiente',
        ]);
        $this->actingAs($admin)->post('/aprobaciones/'.$a->id.'/aprobar', ['notas'=>'ok'])
            ->assertRedirect();
        $this->assertSame('aprobado', $a->fresh()->estado);

        $this->actingAs($admin)->post('/aprobaciones/'.$a->id.'/rechazar', ['notas'=>'no'])
            ->assertRedirect();
        $this->assertSame('aprobado', $a->fresh()->estado);
    }
}
