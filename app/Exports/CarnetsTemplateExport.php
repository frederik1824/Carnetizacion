<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class CarnetsTemplateExport implements WithHeadings, ShouldAutoSize
{
    public function headings(): array
    {
        return [
            'nombre_destinatario',
            'cedula',
            'telefono',
            'direccion',
            'sector',
            'ciudad',
            'messenger_id',
            'notas',
        ];
    }
}
