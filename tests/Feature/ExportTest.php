<?php

namespace Tests\Feature;

use App\Models\User;
use Tests\TestCase;

/** @group legacy-db */
class ExportTest extends TestCase
{
    public function test_export_excel_de_contenedores(): void
    {
        $this->actingAs(User::where('Usuario', 'administrador')->first());
        $r = $this->get('/logistica/export/contenedores/excel');
        $r->assertStatus(200);
        $this->assertStringContainsString('spreadsheetml', $r->headers->get('content-type'));
    }

    public function test_export_pdf_de_contenedores(): void
    {
        $this->actingAs(User::where('Usuario', 'administrador')->first());
        $r = $this->get('/logistica/export/contenedores/pdf');
        $r->assertStatus(200);
        $this->assertSame('application/pdf', $r->headers->get('content-type'));
    }

    public function test_export_impresion_devuelve_html(): void
    {
        $this->actingAs(User::where('Usuario', 'administrador')->first());
        $r = $this->get('/logistica/export/contenedores/print');
        $r->assertStatus(200);
        $this->assertStringContainsString('Contenedores', $r->getContent());
    }

    public function test_export_respeta_seleccion(): void
    {
        $this->actingAs(User::where('Usuario', 'administrador')->first());
        $r = $this->get('/logistica/export/contenedores/excel?selected=1,2');
        $r->assertStatus(200);
    }
}
