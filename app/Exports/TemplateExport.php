<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class TemplateExport implements FromArray, WithHeadings, ShouldAutoSize, WithStyles
{
    protected $headers;
    protected $example;

    public function __construct(array $headers, array $example = [])
    {
        $this->headers = $headers;
        $this->example = $example;
    }

    public function array(): array
    {
        return [
            $this->example // Add an example row
        ];
    }

    public function headings(): array
    {
        return $this->headers;
    }

    public function styles(Worksheet $sheet)
    {
        return [
            // Bold the first row (headings)
            1 => ['font' => ['bold' => true]],
        ];
    }
}
