<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class OrdersTemplateExport implements FromArray, WithHeadings, ShouldAutoSize, WithStyles
{
    public function headings(): array
    {
        return [
            'Full Name',
            'Mobile Number',
            'Email',
            'Color',
            'Size',
            'Custom Length',
            'Custom Width',
            'Printed Name',
            'Payment Link',
        ];
    }

    public function array(): array
    {
        return [
            ['Ahmed Hossam', '01012345678', 'ahmed@example.com', 'Black', 'L', '70', '55', 'Ahmed', 'https://example.com/payment.jpg'],
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}
