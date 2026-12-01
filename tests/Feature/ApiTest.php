<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

/** @group legacy-db */
class ApiTest extends TestCase
{
    use DatabaseTransactions;

    private function user()
    {
        return \App\Models\User::create([
            'Usuario' => 'apitest_' . uniqid(),
            'PWD' => Hash::make('ApiTest123!'),
            'Nombre completo' => 'API Test',
            'Activo' => 1,
        ]);
    }

    public function test_token_rechaza_credenciales_invalidas(): void
    {
        $r = $this->postJson('/api/token', ['Usuario' => 'noexiste', 'password' => 'mal']);
        $r->assertStatus(401);
    }

    public function test_token_y_acceso_autorizado(): void
    {
        $u = $this->user();
        $r = $this->postJson('/api/token', ['Usuario' => $u->Usuario, 'password' => 'ApiTest123!']);
        $r->assertStatus(200)->assertJsonStructure(['token', 'token_type']);
        $token = $r->json('token');

        $this->withHeader('Authorization', 'Bearer ' . $token)
             ->getJson('/api/solicitudes')->assertStatus(200)->assertJsonStructure(['data']);
    }

    public function test_endpoints_requieren_token(): void
    {
        $this->getJson('/api/contratos')->assertStatus(401);
        $this->getJson('/api/proveedores')->assertStatus(401);
    }
}
