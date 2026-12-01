<?php

namespace Tests\Feature;

use App\Services\LocalAiService;
use App\Services\WavesAiService;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

/** @group legacy-db */
class WavesAiTest extends TestCase
{
    use DatabaseTransactions;

    private function servicioSinIA(): WavesAiService
    {
        $fake = new class extends LocalAiService {
            public function available(): bool { return false; }
            public function chat(array $messages, array $tools = [], int $maxTokens = 700): ?array { return null; }
        };
        return new WavesAiService($fake);
    }

    public function test_clasificacion_tiene_respaldo_sin_ia(): void
    {
        $r = $this->servicioSinIA()->clasificarHs('Rodamientos de bolas para motor');
        $this->assertSame('8482.30', $r['codigo']);
        $this->assertFalse($r['ia']);
    }

    public function test_guarda_insight(): void
    {
        $this->servicioSinIA()->insight('comercio', 'Prueba IA', 'Texto de prueba', 123);
        $this->assertDatabaseHas('scci_ai_insights', ['tipo' => 'comercio', 'referencia_id' => 123]);
    }

    public function test_extraer_obligaciones_sin_ia_no_crea_registros(): void
    {
        $this->assertSame(0, $this->servicioSinIA()->extraerObligaciones(999999));
    }
}
