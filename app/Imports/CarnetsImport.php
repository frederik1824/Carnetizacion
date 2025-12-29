<?php

namespace App\Imports;

use App\Models\Carnet;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;

class CarnetsImport implements ToModel, WithHeadingRow, WithValidation
{
    private $lastId;

    public function __construct()
    {
        $this->lastId = Carnet::max('id') ?? 0;
    }

    /**
     * @param array $row
     *
     * @return \Illuminate\Database\Eloquent\Model|null
     */
    public function model(array $row)
    {
        $this->lastId++;
        $tracking = str_pad($this->lastId, 4, '0', STR_PAD_LEFT);

        return new Carnet([
            'tracking_code' => $tracking,
            'recipient_name' => $row['nombre_destinatario'],
            'recipient_cedula' => $row['cedula'] ?? null,
            'recipient_phone' => $row['telefono'] ?? null,
            'address_full' => $row['direccion'],
            'sector' => $row['sector'] ?? null,
            'city' => $row['ciudad'] ?? null,
            'notes' => $row['notas'] ?? null,
            'carnet_count' => 1, // Default
            'status' => 'EN PROCESO',
            'created_by' => Auth::id(),
            'messenger_id' => null, // Imported ones usually need assignment
        ]);
    }

    public function rules(): array
    {
        return [
            'nombre_destinatario' => 'required|string',
            'direccion' => 'required|string',
            'cedula' => 'nullable|regex:/^\d{3}-\d{7}-\d{1}$/',
        ];
    }
}
