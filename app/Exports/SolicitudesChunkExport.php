<?php

namespace App\Exports;


use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Illuminate\Database\Eloquent\Builder;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Carbon\Carbon;

class SolicitudesChunkExport implements FromQuery, WithHeadings, WithMapping, WithChunkReading
{
    /**
     * @var \Illuminate\Support\Collection
     */
    protected Builder $query;

    public function __construct(Builder $query)
    {
        $this->query = $query;
    }

    public function query()
    {
        return $this->query;
    }

    public function headings(): array
    {
        return [
            'Id Solicitud',
            'No Solicitud',
            'Fecha rec sol',
            'Fecha acep aduana',
            'Fecha acep esp',
            'Fecha Solicitud',
            'Decripción Solicitud',
            'Asignado MUSD',
            'Distribuido MUSD',
            'Fecha Salida Mercado',
            'Fecha primera oferta',
            'Especialista',
            'Centro Balance',
            'Id OSDE',
            'Cliente',
            'Id Destino',
            'Id Clasificacion',
            'Id Tipo Operacion',
            'Id Linea Credito',
            'Id Fuentefinan',
            'Id Tipo prodg',
            'Dias Oferta',
            'añosol',
            'Observ Esp',
            'Devuelta',
            'Fecha Dev',
            'Cancelada',
            'Fecha Can',
            'añofinan',
            'Pendiente Contratar',
            'Contratado real USD',
            'act',
            'Fecha entact',
            'fecha salact',
            'No correo',
            'Añocorreo',
            'pie',
            'Fecha Sol pie',
            'Fecha aprob pie',
            'Progexp',
            'Ditec',
            'Permiso esp',
            'Fecha ultimo Dictamen',
            'Usuario',
        ];
    }

    public function map($solicitud): array
    {
        $fmt = function ($value) {
            if (empty($value)) return '';
            try {
                return Carbon::parse($value)->format('Y-m-d H:i:s');
            } catch (\Exception $e) {
                return (string)$value;
            }
        };

        // Relaciones con fallback
        $especialista = $solicitud->especialista?->{'Especialista'} ?? $solicitud->{'Id Especialista'} ?? '';
        $centro       = $solicitud->balanceCenter?->{'Centro Balance'}
                        ?? $solicitud->balanceCenter?->{'Centro Balnce'}
                        ?? $solicitud->{'Id Centro Balance'}
                        ?? '';

        // ✅ Cliente polimórfico: usa el accessor nombre_cliente (Cliente / Estatal / FGNE)
        $cliente = $solicitud->nombre_cliente ?? '';

        return [
            $solicitud->{'Id Solicitud'} ?? '',
            $solicitud->{'No Solicitud'} ?? '',
            $fmt($solicitud->{'Fecha rec sol'} ?? ''),
            $fmt($solicitud->{'Fecha acep aduana'} ?? ''),
            $fmt($solicitud->{'Fecha acep esp'} ?? ''),
            $fmt($solicitud->{'Fecha Solicitud'} ?? ''),
            $solicitud->{'Decripción Solicitud'} ?? '',
            ($solicitud->{'Asignado MUSD'} ? 'Sí' : 'No'),
            ($solicitud->{'Distribuido MUSD'} ? 'Sí' : 'No'),
            $fmt($solicitud->{'Fecha Salida Mercado'} ?? ''),
            $fmt($solicitud->{'Fecha primera oferta'} ?? ''),
            $especialista,
            $centro,
            $solicitud->{'Id OSDE'} ?? '',
            $cliente,
            $solicitud->{'Id Destino'} ?? '',
            $solicitud->{'Id Clasificacion'} ?? '',
            $solicitud->{'Id Tipo Operacion'} ?? '',
            $solicitud->{'Id Linea Credito'} ?? '',
            $solicitud->{'Id Fuentefinan'} ?? '',
            $solicitud->{'Id Tipo prodg'} ?? '',
            $solicitud->{'Dias Oferta'} ?? '',
            $solicitud->{'añosol'} ?? '',
            $solicitud->{'Observ Esp'} ?? '',
            ($solicitud->{'Devuelta'} ? 'Sí' : 'No'),
            $fmt($solicitud->{'Fecha Dev'} ?? ''),
            ($solicitud->{'Cancelada'} ? 'Sí' : 'No'),
            $fmt($solicitud->{'Fecha Can'} ?? ''),
            $solicitud->{'añofinan'} ?? '',
            ($solicitud->{'Pendiente Contratar'} ? 'Sí' : 'No'),
            $solicitud->{'Contratado real USD'} ?? '',
            ($solicitud->{'act'} ? 'Sí' : 'No'),
            $fmt($solicitud->{'Fecha entact'} ?? ''),
            $fmt($solicitud->{'fecha salact'} ?? ''),
            $solicitud->{'No correo'} ?? '',
            $solicitud->{'Añocorreo'} ?? '',
            ($solicitud->{'pie'} ? 'Sí' : 'No'),
            $fmt($solicitud->{'Fecha Sol pie'} ?? ''),
            $fmt($solicitud->{'Fecha aprob pie'} ?? ''),
            ($solicitud->{'Progexp'} ? 'Sí' : 'No'),
            ($solicitud->{'Ditec'} ? 'Sí' : 'No'),
            ($solicitud->{'Permiso esp'} ? 'Sí' : 'No'),
            $fmt($solicitud->{'Fecha ultimo Dictamen'} ?? ''),
            $solicitud->{'Usuario'} ?? '',
        ];
    }

    public function chunkSize(): int
    {
        return 1000;
    }
}