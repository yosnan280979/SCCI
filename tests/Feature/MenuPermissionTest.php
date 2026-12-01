<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/** @group legacy-db */
class MenuPermissionTest extends TestCase
{
    use DatabaseTransactions;

    public function test_permiso_explicito_sobrepone_al_valor_por_defecto(): void
    {
        $user = User::create([
            'Usuario' => 'permtest_' . uniqid(),
            'PWD' => bcrypt('secret'),
            'Nombre completo' => 'Test',
            'Id Tipo Usuario' => 3,
            'Id Area' => 2,
            'Activo' => 1,
        ]);
        Auth::login($user);
        DB::table('user_menu_permissions')->updateOrInsert(
            ['usuario' => $user->Usuario, 'menu_key' => 'logistica'],
            ['allowed' => 0, 'created_at' => now(), 'updated_at' => now()]
        );
        $this->assertFalse(menuGroupAllowed('logistica'));
        $this->assertTrue(menuGroupAllowed('dashboard'));
    }
}
