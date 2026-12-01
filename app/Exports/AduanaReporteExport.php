<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class AduanaReporteExport implements FromCollection, WithHeadings
{
    public function __construct(private array $rows) {}

    public function collection()
    {
        return collect($this->rows);
    }

    public function headings(): array
    {
        return $this->rows ? array_keys($this->rows[0]) : [];
    }
}
