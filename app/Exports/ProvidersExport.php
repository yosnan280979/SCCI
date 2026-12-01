<?php

namespace App\Exports;

use App\Models\Provider;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use Carbon\Carbon;

class ProvidersExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithStyles
{
    protected $providers;

    public function __construct($providers)
    {
        $this->providers = $providers;
    }

    public function collection()
    {
        return $this->providers;
    }

    public function headings(): array
    {
        return [
            'Id',
            'No Exp',
            'Proveedor',
            'País',
            'Activo',
            'Correo',
            'Codigo MINCEX',
            'Fecha CC',
            'Id Tipo Prov',
            'Oficina Cuba',
            'Correo Cuba',
            'Direccion Cuba',
            'Direccion Cmatriz',
            'Correo Cmatriz',
            'Telef Cuba',
            'Telef Cmatriz',
            'Fax Cuba',
            'Fax Cmatriz',
            'Productos',
            'Vigencia CC',
            'No registro CC',
            'Siglas',
            'Logo',
            'Sitio Web',
            'Fecha Fundacion',
            'Capital Social',
            'Id Moneda',
            'Codigo Postal Cmatriz',
            'Codigo Postal Cuba',
            'Registro Mercantil',
            'Fecha RM',
            'Fecha V RM',
            'Region Cmatriz',
            'Ciudad cmatriz',
            'No Esc Cons',
            'Fecha Esc Cons',
            'Notario',
            'Fecha confa1',
            'Fecha aval BCuba',
            'Fecha aval Bext',
            'Año ultbalance',
            'Fecha alta comite',
            'Acta alta comite',
            'Acuerdo alta comite',
            'Fecha alta consejo',
            'Acta alta consejo',
            'Acuerdo alta consejo',
            'Fecha baja consejo',
            'Acta baja consejo',
            'Acuerdo baja consejo',
            'temp Observ',
            'Id Tipo Producto',
            'Cargo Personal Cubano',
            'Cargo Personal Extranjero',
        ];
    }

    public function map($provider): array
    {
        return [
            $provider->{'Id Proveedor'},
            $provider->{'No Exp'},
            $provider->{'Proveedor'},
            $provider->pais?->{'País'} ?? $provider->{'País'},
            $provider->{'Activo'} ? 'Sí' : 'No',
            $provider->{'Correo'},
            $provider->{'Codigo MINCEX'},
            $this->fmtDate($provider->{'Fecha CC'}),
            $provider->tipoProveedor?->{'Tipo Proveedor'} ?? $provider->{'Id Tipo Prov'},
            $provider->{'Oficina Cuba'} ? 'Sí' : 'No',
            $provider->{'Correo Cuba'},
            $provider->{'Direccion Cuba'},
            $provider->{'Direccion Cmatriz'},
            $provider->{'Correo Cmatriz'},
            $provider->{'Telef Cuba'},
            $provider->{'Telef Cmatriz'},
            $provider->{'Fax Cuba'},
            $provider->{'Fax Cmatriz'},
            $provider->{'Productos'},
            $this->fmtDate($provider->{'Vigencia CC'}),
            $provider->{'No registro CC'},
            $provider->{'Siglas'},
            $provider->{'Logo'} ? 'Sí' : 'No',
            $provider->{'Sitio Web'},
            $this->fmtDate($provider->{'Fecha Fundacion'}),
            $provider->{'Capital Social'},
            $provider->{'Id Moneda'},
            $provider->{'Codigo Postal Cmatriz'},
            $provider->{'Codigo Postal Cuba'},
            $provider->{'Registro Mercantil'},
            $this->fmtDate($provider->{'Fecha RM'}),
            $this->fmtDate($provider->{'Fecha V RM'}),
            $provider->{'Region Cmatriz'},
            $provider->{'Ciudad cmatriz'},
            $provider->{'No Esc Cons'},
            $this->fmtDate($provider->{'Fecha Esc Cons'}),
            $provider->{'Notario'},
            $this->fmtDate($provider->{'Fecha confa1'}),
            $this->fmtDate($provider->{'Fecha aval BCuba'}),
            $this->fmtDate($provider->{'Fecha aval Bext'}),
            $provider->{'Año ultbalance'},
            $this->fmtDate($provider->{'Fecha alta comite'}),
            $provider->{'Acta alta comite'},
            $provider->{'Acuerdo alta comite'},
            $this->fmtDate($provider->{'Fecha alta consejo'}),
            $provider->{'Acta alta consejo'},
            $provider->{'Acuerdo alta consejo'},
            $this->fmtDate($provider->{'Fecha baja consejo'}),
            $provider->{'Acta baja consejo'},
            $provider->{'Acuerdo baja consejo'},
            $provider->{'temp Observ'},
            $provider->{'Id Tipo Producto'},
            $provider->cargos_cubanos ?? '',
            $provider->cargos_extranjeros ?? '',
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => [
                'font' => ['bold' => true],
                'fill' => [
                    'fillType'   => Fill::FILL_SOLID,
                    'startColor' => ['rgb' => 'F0F0F0'],
                ],
            ],
        ];
    }

    /**
     * Formatea fechas a Y-m-d de forma segura (null-safe).
     */
    private function fmtDate($value): string
    {
        if (empty($value)) {
            return '';
        }
        try {
            return Carbon::parse($value)->format('Y-m-d');
        } catch (\Exception $e) {
            return (string) $value;
        }
    }
}