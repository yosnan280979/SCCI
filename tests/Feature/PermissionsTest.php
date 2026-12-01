<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\UserType;
use App\Services\FieldMaskService;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

/** @group legacy-db */
class PermissionsTest extends TestCase
{
    use DatabaseTransactions;

    private function usuario(int $area, int $tipo): User
    {
        if (!UserType::find($tipo)) {
            UserType::create(['Id Tipo Usuario' => $tipo, 'Tipo Usuario' => 'Rol prueba ' . $tipo]);
        }
        return User::create([
            'Usuario' => 'perm_' . uniqid(),
            'PWD' => Hash::make('Clave123!'),
            'Nombre completo' => 'Permisos Test',
            'Activo' => 1,
            'Id Area' => $area,
            'Id Tipo Usuario' => $tipo,
        ]);
    }

    public function test_admin_ve_campos_sensibles(): void
    {
        $this->actingAs($this->usuario(8, 901));
        $this->assertSame('juan@example.com', FieldMaskService::show('juan@example.com', 'Correo'));
        $this->assertSame('12500.00', FieldMaskService::show('12500.00', 'Valor USD'));
    }

    public function test_usual_no_ve_campos_sensibles(): void
    {
        $this->actingAs($this->usuario(2, 902));
        $this->assertSame('••••', FieldMaskService::show('juan@example.com', 'Correo'));
        $this->assertSame('••••', FieldMaskService::show('12500.00', 'Valor USD'));
        $this->assertSame('CIMENTO', FieldMaskService::show('CIMENTO', 'Producto'));
    }

    public function test_permiso_explicito_por_rol_habilita_campo(): void
    {
        $u = $this->usuario(2, 903);
        DB::table('field_permissions')->insert([
            'rol' => 'Rol prueba 903', 'campo' => 'Correo', 'visible' => 1,
            'created_at' => now(), 'updated_at' => now(),
        ]);
        $this->actingAs($u);
        $this->assertSame('juan@example.com', FieldMaskService::show('juan@example.com', 'Correo'));
        $this->assertSame('••••', FieldMaskService::show('12500.00', 'Valor USD'));
    }

    public function test_permiso_explicito_puede_ocultar_campo_no_sensible(): void
    {
        $u = $this->usuario(2, 904);
        DB::table('field_permissions')->insert([
            'rol' => 'Rol prueba 904', 'campo' => 'Producto', 'visible' => 0,
            'created_at' => now(), 'updated_at' => now(),
        ]);
        $this->actingAs($u);
        $this->assertSame('••••', FieldMaskService::show('CIMENTO', 'Producto'));
    }
}
