<?php

namespace App\Exports;

use App\Models\Carnet;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class CarnetsExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithStyles
{
    protected $request;

    public function __construct($request)
    {
        $this->request = $request;
    }

    public function collection()
    {
        $query = Carnet::with('messenger')->latest();

        if ($this->request['search'] ?? false) {
            $search = $this->request['search'];
            $query->where(function ($q) use ($search) {
                $q->where('recipient_name', 'like', "%{$search}%")
                    ->orWhere('tracking_code', 'like', "%{$search}%")
                    ->orWhere('recipient_cedula', 'like', "%{$search}%")
                    ->orWhere('recipient_phone', 'like', "%{$search}%");
            });
        }

        if ($this->request['status'] ?? false) {
            $query->where('status', $this->request['status']);
        }

        if ($this->request['messenger_id'] ?? false) {
            $query->where('messenger_id', $this->request['messenger_id']);
        }

        if ($this->request['date_from'] ?? false) {
            $query->whereDate('created_at', '>=', $this->request['date_from']);
        }

        if ($this->request['date_to'] ?? false) {
            $query->whereDate('created_at', '<=', $this->request['date_to']);
        }

        if (isset($this->request['paid']) && $this->request['paid'] !== null) {
            $query->where('paid', $this->request['paid']);
        }

        return $query->get();
    }

    public function headings(): array
    {
        return [
            'ID',
            'Tracking',
            'Destinatario',
            'Cédula',
            'Teléfono',
            'Estado',
            'Mensajero',
            'Fecha Solicitud',
            'Estado Pago',
            'Costo'
        ];
    }

    public function map($carnet): array
    {
        return [
            $carnet->id,
            $carnet->tracking_code,
            $carnet->recipient_name,
            $carnet->recipient_cedula,
            $carnet->recipient_phone,
            $carnet->status,
            $carnet->messenger ? $carnet->messenger->name : 'Sin Asignar',
            $carnet->created_at->format('d/m/Y H:i'),
            $carnet->paid ? 'PAGADO' : 'PENDIENTE',
            $carnet->delivery_cost
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}
