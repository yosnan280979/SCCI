<?php

namespace App\Exports;

use App\Models\SalidasAlMercado;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class SalidasMercadoExport implements FromCollection, WithHeadings, WithMapping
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
            'ID',
            'Usuario',
            'No. Solicitud',
            'Año',
            'Tipo Producto',
            'Proveedor',
            'Momento',
        ];
    }

    public function map($item): array
    {
        return [
            $item->Id,
            $item->user->{'Nombre completo'} ?? $item->Usuario,
            $item->{'No Solicitud'},
            $item->añosol,
            // ✅ Accessor robusto (nombre real, con fallback al Id)
            $item->tipo_producto_nombre,
            // ✅ Accessor robusto (nombre real, con fallback al Id)
            $item->proveedor_nombre,
            $item->Momento ? \Carbon\Carbon::parse($item->Momento)->format('d/m/Y H:i') : '',
        ];
    }
}