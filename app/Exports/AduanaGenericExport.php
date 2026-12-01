<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class AduanaGenericExport implements FromCollection, WithHeadings
{
    public function __construct(private array $rows, private array $headings) {}

    public function collection() { return collect($this->rows); }
    public function headings(): array { return $this->headings; }
}
