<?php

namespace Tests\Feature;

use App\Services\AduanaCsvReportParser;
use Tests\TestCase;

class CsvParserTest extends TestCase
{
    public function test_parsea_contenedores_en_terminal(): void
    {
        $lines = [
            'Organismo: BIOCUBAFARMA;x',
            'Importador: EMPRESA PRUEBA -> OTRO;x',
            'Contenedor;Días;Origen;Días sin DM;Cabotaje;Patio;No. BL;No. Manifiesto;Tipo;Longitud;Naviera;Habilitado;Ubicación;Lib;Fecha;Bloqueo;Peso;Lib2',
            'TEST1234567;95;x;0;0;P1;BL1;M1;GP;20;NAVIERA;SI;UB1;a;b;c;1200;d',
        ];
        $rows = (new AduanaCsvReportParser())->parseTerminal($lines);
        $this->assertCount(1, $rows);
        $this->assertSame('TEST1234567', $rows[0]['numero']);
        $this->assertSame(95, $rows[0]['dias']);
        $this->assertSame('EMPRESA PRUEBA', $rows[0]['importador']);
    }
}
