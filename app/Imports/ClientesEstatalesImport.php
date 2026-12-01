<?php

namespace App\Imports;

use App\Models\ClienteEstatal;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Maatwebsite\Excel\Concerns\WithStartRow;

class ClientesEstatalesImport implements ToModel, WithStartRow, WithChunkReading
{
    public function startRow(): int
    {
        return 2;
    }

    public function chunkSize(): int
    {
        return 100;
    }

    public function model(array $row)
    {
        if (empty(trim($row[3] ?? ''))) {
            return null;
        }

        return new ClienteEstatal([
            'no_cons'             => $this->parseInteger($row[0] ?? null),
            'no_bases_generales'  => trim($row[1] ?? ''),
            'ministerio'          => trim($row[2] ?? ''),
            'nombre_empresa'      => trim($row[3] ?? ''),
            'codigo_reeup'        => trim($row[4] ?? ''),
            'resolucion_creacion' => trim($row[5] ?? ''),
            'direccion'           => trim($row[6] ?? ''),
            'telefono'            => trim($row[7] ?? ''),
            'director'            => trim($row[8] ?? ''),
            'resolucion_director' => trim($row[9] ?? ''),
            'email'               => trim($row[10] ?? ''),
            'cuentas_bancarias'   => trim($row[11] ?? ''),
            'convenios'           => trim($row[12] ?? ''),
            'anio_2020'           => trim($row[13] ?? ''),
            'anio_2021'           => trim($row[14] ?? ''),
            'anio_2022'           => trim($row[15] ?? ''),
            'anio_2023'           => trim($row[16] ?? ''),
            'anio_2024'           => trim($row[17] ?? ''),
            'anio_2025'           => trim($row[18] ?? ''),
            'anio_2026'           => trim($row[19] ?? ''),
        ]);
    }

    private function parseInteger($value): ?int
    {
        if (is_numeric($value)) {
            return (int) $value;
        }
        return null;
    }
}