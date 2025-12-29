<?php

namespace App\Http\Controllers;

use App\Models\Messenger;
use App\Models\Carnet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SettlementController extends Controller
{
    public function index()
    {
        // List messengers who have money to turn in (Delivered but Not Paid)
        $messengers = Messenger::whereHas('carnets', function ($q) {
            $q->where('status', 'ENTREGADO')->where('paid', false);
        })
            ->withCount([
                'carnets as pending_count' => function ($q) {
                    $q->where('status', 'ENTREGADO')->where('paid', false);
                }
            ])
            ->withSum([
                'carnets as pending_amount' => function ($q) {
                    $q->where('status', 'ENTREGADO')->where('paid', false);
                }
            ], 'delivery_cost')
            ->get();

        return view('settlements.index', compact('messengers'));
    }

    public function show(Messenger $messenger)
    {
        // Show detail of items to settle
        $carnets = $messenger->carnets()
            ->where('status', 'ENTREGADO')
            ->where('paid', false)
            ->get();

        return view('settlements.show', compact('messenger', 'carnets'));
    }

    public function store(Request $request, Messenger $messenger)
    {
        $request->validate([
            'carnet_ids' => 'required|array',
            'carnet_ids.*' => 'exists:carnets,id'
        ]);

        Carnet::whereIn('id', $request->carnet_ids)
            ->where('messenger_id', $messenger->id)
            ->update([
                'paid' => true,
                'paid_at' => now()
            ]);

        return redirect()->route('settlements.index')
            ->with('success', 'Cuadre realizado exitosamente. Pagos registrados.');
    }
}
