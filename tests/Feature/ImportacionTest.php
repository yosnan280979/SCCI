<?php

namespace Tests\Feature;

use App\Models\User;
use App\Support\AduanaCatalog;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

/** @group legacy-db */
class ImportacionTest extends TestCase
{
    use DatabaseTransactions;

    public function test_canonicaliza_paises_y_productos(): void
    {
        $this->assertSame('Dominicana', AduanaCatalog::aliasFor('paises', 'REPUBLICA DOM.'));
        $this->assertSame('OSBARMA SL', AduanaCatalog::aliasFor('proveedores', 'OSBARMA SRL'));
    }

    public function test_id_for_crea_catalogo_faltante(): void
    {
        $nombre = 'CATALOGO PRUEBA '.uniqid();
        $id = AduanaCatalog::idFor('paises', $nombre);
        $this->assertIsInt($id);
        $this->assertSame($nombre, AduanaCatalog::nameFor('paises', $id));
    }

    public function test_validacion_rechaza_bl_sin_parametros(): void
    {
        $u = User::create(['Usuario'=>'valtest_'.uniqid(),'PWD'=>Hash::make('Clave123!'),'Nombre completo'=>'Val Test','Activo'=>1,'Id Area'=>8]);
        $this->actingAs($u)->post('/logistica/bl', [])
            ->assertSessionHasErrors(['numero','cliente_nombre']);
    }
}
