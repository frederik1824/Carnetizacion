<?php

namespace App\Exports;

use App\Models\RoutingSheet;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class RoutingSheetExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithStyles
{
    protected $routingSheet;

    public function __construct(RoutingSheet $routingSheet)
    {
        $this->routingSheet = $routingSheet;
    }

    public function collection()
    {
        return $this->routingSheet->carnets;
    }

    public function headings(): array
    {
        return [
            'Tracking',
            'Destinatario',
            'Cédula',
            'Dirección',
            'Teléfono',
            'Estado',
            'Nota'
        ];
    }

    public function map($carnet): array
    {
        return [
            $carnet->tracking_code,
            $carnet->recipient_name,
            $carnet->recipient_cedula,
            $carnet->address_full,
            $carnet->recipient_phone,
            $carnet->status,
            $carnet->notes,
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}
