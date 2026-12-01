<?php

namespace App\Imports;

use App\Models\ClienteFgne;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithStartRow;
use PhpOffice\PhpSpreadsheet\Shared\Date as PhpDate;

class ClientesFgneImport implements ToModel, WithStartRow
{
    public function startRow(): int
    {
        return 3; // la fila 1 está vacía, la 2 son encabezados, los datos empiezan en la 3
    }

    public function model(array $row)
    {
        // Columna C (índice 2) = nombre obligatorio
        if (empty(trim($row[2] ?? ''))) {
            return null;
        }

        return new ClienteFgne([
            'no_registro'               => $this->parseInteger($row[0] ?? null),
            'fgne_codigo'               => trim($row[1] ?? ''),
            'nombre'                    => trim($row[2]),
            'codigo_nit'                => trim($row[3] ?? ''),
            'objeto_social'             => trim($row[4] ?? ''),
            'direccion'                 => trim($row[5] ?? ''),
            'telefonos'                 => trim($row[6] ?? ''),
            'email'                     => trim($row[7] ?? ''),
            'cuenta_mn'                 => trim($row[8] ?? ''),
            'cuenta_usd'                => trim($row[9] ?? ''),
            'cuenta_mlc'                => trim($row[10] ?? ''),
            'sucursal_banco'            => trim($row[11] ?? ''),
            'representacion'            => trim($row[12] ?? ''),   // Nombre del representante
            'ci_representante'          => trim($row[13] ?? ''),  // Carnet del representante
            'ficha'                     => $this->parseFicha($row[14] ?? null),
            'actualiz_fecha'            => $this->parseDate($row[15] ?? null),
            'actualiz_fecha2'           => $this->parseDate($row[16] ?? null),
            'bases_generales'           => trim($row[17] ?? ''),
            'fecha_referencia'          => trim($row[18] ?? ''),
            'actualizacion_referencia'  => trim($row[19] ?? ''),
            'actualizacion_referencia2' => trim($row[20] ?? ''),
            'ctto_consignacion'         => trim($row[21] ?? ''),
            'fecha_ctto_consignacion'   => $this->parseDate($row[22] ?? null),
            'ctto_in_bond'              => trim($row[23] ?? ''),
            'fecha_ctto_in_bond'        => $this->parseDate($row[24] ?? null),
        ]);
    }

    private function parseInteger($value): ?int
    {
        if (is_numeric($value)) {
            return (int) $value;
        }
        return null;
    }

    private function parseDate($value): ?string
    {
        if (blank($value)) return null;

        if (is_numeric($value)) {
            try {
                return PhpDate::excelToDateTimeObject($value)->format('Y-m-d');
            } catch (\Throwable $e) {
                return null;
            }
        }

        $value = trim($value);
        $formats = ['d/m/Y', 'Y-m-d H:i:s', 'Y-m-d', 'd/m/Y H:i:s'];
        foreach ($formats as $format) {
            $date = \DateTime::createFromFormat($format, $value);
            if ($date !== false) {
                return $date->format('Y-m-d');
            }
        }
        return null;
    }

    private function parseFicha($value): ?string
    {
        if (blank($value)) return null;
        $value = trim($value);
        if (is_numeric($value)) {
            try {
                return PhpDate::excelToDateTimeObject($value)->format('Y-m-d');
            } catch (\Throwable $e) {
                return (string) $value;
            }
        }
        return $value;
    }
}