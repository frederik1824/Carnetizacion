<?php

namespace App\Exports;

use App\Models\Payment;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Maatwebsite\Excel\Concerns\WithCustomStartCell;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;

use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;

class PaymentExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithCustomStartCell, WithStyles, WithEvents, WithColumnFormatting
{
    protected $payment;

    public function __construct(Payment $payment)
    {
        $this->payment = $payment;
    }

    public function startCell(): string
    {
        return 'A5';
    }

    public function collection()
    {
        return $this->payment->carnets;
    }

    public function headings(): array
    {
        return [
            'Tracking',
            'Destinatario',
            'Entrega',
            'Tipo',
            'Costo'
        ];
    }

    public function map($carnet): array
    {
        return [
            $carnet->tracking_code,
            $carnet->recipient_name,
            $carnet->delivered_at ? $carnet->delivered_at->format('d/m/Y') : 'N/A',
            $carnet->delivery_type,
            $carnet->delivery_cost,
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                // Header Details
                $event->sheet->setCellValue('A1', 'Mensajero: ' . $this->payment->messenger->name);
                $event->sheet->setCellValue('A2', 'Código Pago: ' . $this->payment->payment_code);
                $event->sheet->setCellValue('A3', 'Fecha: ' . $this->payment->created_at->format('d/m/Y H:i'));

                // Bold Headers
                $event->sheet->getStyle('A1:A3')->getFont()->setBold(true);

                // Footer Total
                $lastRow = $event->sheet->getHighestRow() + 2;
                $event->sheet->setCellValue('D' . $lastRow, 'TOTAL');
                $event->sheet->setCellValue('E' . $lastRow, $this->payment->amount);
                $event->sheet->getStyle('D' . $lastRow . ':E' . $lastRow)->getFont()->setBold(true);

                // Format Total
                $event->sheet->getStyle('E' . $lastRow)->getNumberFormat()->setFormatCode('"RD$ "#,##0.00');

                // Signatures 1
                $signatureRow = $lastRow + 4;

                $event->sheet->setCellValue('A' . $signatureRow, 'Recibido por: __________________________');
                $event->sheet->setCellValue('C' . $signatureRow, 'Generado por: __________________________');
                $event->sheet->setCellValue('E' . $signatureRow, 'Autorizado por: __________________________');

                // Signatures 2 (Reviewed By)
                $signatureRow2 = $signatureRow + 4;

                $event->sheet->setCellValue('A' . $signatureRow2, 'Revisado por: __________________________');
                $event->sheet->setCellValue('C' . $signatureRow2, 'Revisado por: __________________________');
                $event->sheet->setCellValue('E' . $signatureRow2, 'Revisado por: __________________________');

                // Apply AutoSize explicitly (though ShouldAutoSize handles it, sometimes we need to ensure min width)
                // We'll rely on ShouldAutoSize interface implementation for general sizing.
            },
        ];
    }

    public function columnFormats(): array
    {
        return [
            'E' => '"RD$ "#,##0.00',
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            5 => ['font' => ['bold' => true]],
        ];
    }
}
