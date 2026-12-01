<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class ClientesEstatalesExport implements FromCollection, WithHeadings, WithMapping
{
    protected $items;

    public function __construct($items)
    {
        $this->items = $items;
    }

    public function collection()
    {
        return $this->items;
    }

    public function headings(): array
    {
        return [
            'No. Cons.', 'No. Bases Generales', 'Ministerio', 'Empresa',
            'NIT / REEUP', 'Resolución Creación', 'Dirección', 'Teléfono',
            'Director', 'Resolución Director', 'Email',
            'Cuentas Bancarias', 'Convenios',
            '2020', '2021', '2022', '2023', '2024', '2025', '2026',
        ];
    }

    public function map($item): array
    {
        return [
            $item->no_cons,
            $item->no_bases_generales,
            $item->ministerio,
            $item->nombre_empresa,
            $item->codigo_reeup,
            $item->resolucion_creacion,
            $item->direccion,
            $item->telefono,
            $item->director,
            $item->resolucion_director,
            $item->email,
            $item->cuentas_bancarias,
            $item->convenios,
            $item->anio_2020,
            $item->anio_2021,
            $item->anio_2022,
            $item->anio_2023,
            $item->anio_2024,
            $item->anio_2025,
            $item->anio_2026,
        ];
    }
}