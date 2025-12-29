<?php

namespace App\Observers;

use App\Models\Carnet;
use App\Models\CarnetHistory;
use Illuminate\Support\Facades\Auth;

class CarnetObserver
{
    /**
     * Handle the Carnet "created" event.
     *
     * @param  \App\Models\Carnet  $carnet
     * @return void
     */
    public function created(Carnet $carnet)
    {
        CarnetHistory::create([
            'carnet_id' => $carnet->id,
            'user_id' => Auth::id(),
            'status' => 'CREADO',
            'description' => 'Solicitud creada en el sistema.'
        ]);
    }

    /**
     * Handle the Carnet "updated" event.
     *
     * @param  \App\Models\Carnet  $carnet
     * @return void
     */
    public function updated(Carnet $carnet)
    {
        if ($carnet->isDirty('status')) {
            $oldStatus = $carnet->getOriginal('status');
            $newStatus = $carnet->status;

            CarnetHistory::create([
                'carnet_id' => $carnet->id,
                'user_id' => Auth::id(),
                'status' => $newStatus,
                'description' => "Estado actualizado de {$oldStatus} a {$newStatus}."
            ]);
        }

        if ($carnet->isDirty('messenger_id')) {
            $messenger = $carnet->messenger;
            $name = $messenger ? $messenger->name : 'Sin Asignar';

            CarnetHistory::create([
                'carnet_id' => $carnet->id,
                'user_id' => Auth::id(),
                'status' => 'ASIGNADO',
                'description' => "Mensajero asignado: {$name}."
            ]);
        }

        if ($carnet->isDirty('paid') && $carnet->paid) {
            CarnetHistory::create([
                'carnet_id' => $carnet->id,
                'user_id' => Auth::id(),
                'status' => 'PAGADO',
                'description' => "Pago de RD$ {$carnet->delivery_cost} registrado."
            ]);
        }
    }
}
