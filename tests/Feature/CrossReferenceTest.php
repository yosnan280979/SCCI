<?php

namespace Tests\Feature;

use App\Models\AduanaContenedor;
use App\Models\AduanaBillOfLading;
use App\Models\Solicitud;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

/** @group legacy-db */
class CrossReferenceTest extends TestCase
{
    use DatabaseTransactions;

    public function test_solicitud_resuelve_nombres_de_catalogos(): void
    {
        $s = Solicitud::whereNotNull('Id OSDE')->first();
        $this->assertNotNull($s);
        $this->assertNotEquals('-', $s->osde_nombre);
        $this->assertNotEquals($s->{'Id OSDE'}, $s->osde_nombre);
    }

    public function test_accessores_devuelven_guion_sin_valor(): void
    {
        $s = Solicitud::first();
        $this->assertIsString($s->destino_nombre);
        $this->assertNotEmpty($s->destino_nombre);
        $this->assertIsString($s->tipo_operacion_nombre);
    }

    public function test_bl_resuelve_cliente_y_proveedor(): void
    {
        $bl = AduanaBillOfLading::whereNotNull('cliente_id')->first();
        $this->assertNotNull($bl);
        $this->assertNotEquals('-', $bl->cliente_nombre);
    }

    public function test_contenedor_resuelve_numero_de_bl(): void
    {
        $c = AduanaContenedor::whereNotNull('bill_of_lading_id')->first();
        $this->assertNotNull($c);
        $this->assertNotEquals('-', $c->bl_numero);
        $this->assertMatchesRegularExpression('/[A-Za-z0-9]/', $c->bl_numero);
    }
}
