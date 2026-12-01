<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class ClientesFgneExport implements FromCollection, WithHeadings, WithMapping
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
            'No. Registro',
            'Código FGNE',
            'Nombre',
            'NIT',
            'Objeto Social',
            'Dirección',
            'Teléfonos',
            'Email',
            'Representación',
            'CI Representante',
            'Cta MN',
            'Cta USD',
            'Cta MLC',
            'Sucursal Banco',
            'Ficha',
            'Actualiz. (1)',
            'Actualiz. (2)',
            'Bases Generales',
            'Fecha Referencia',
            'Actualización Ref.',
            'Actualización Ref. 2',
            'Ctto. Consignación',
            'Fecha Ctto. Consignación',
            'Ctto. In Bond',
            'Fecha Ctto. In Bond',
        ];
    }

    public function map($item): array
    {
        return [
            $item->no_registro,
            $item->fgne_codigo,
            $item->nombre,
            $item->codigo_nit,
            $item->objeto_social,
            $item->direccion,
            $item->telefonos,
            $item->email,
            $item->representacion,
            $item->ci_representante,
            $item->cuenta_mn,
            $item->cuenta_usd,
            $item->cuenta_mlc,
            $item->sucursal_banco,
            $item->ficha,
            optional($item->actualiz_fecha)->format('d/m/Y'),
            optional($item->actualiz_fecha2)->format('d/m/Y'),
            $item->bases_generales,
            $item->fecha_referencia,
            $item->actualizacion_referencia,
            $item->actualizacion_referencia2,
            $item->ctto_consignacion,
            optional($item->fecha_ctto_consignacion)->format('d/m/Y'),
            $item->ctto_in_bond,
            optional($item->fecha_ctto_in_bond)->format('d/m/Y'),
        ];
    }
}