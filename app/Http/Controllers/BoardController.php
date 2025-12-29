<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Carnet;

class BoardController extends Controller
{
    public function index()
    {
        $carnets = Carnet::query()
            ->with(['messenger', 'histories'])
            ->orderBy('updated_at', 'desc')
            ->get()
            ->groupBy('status');

        return view('board.index', compact('carnets'));
    }

    public function updateStatus(Request $request)
    {
        $request->validate([
            'carnet_id' => 'required|exists:carnets,id',
            'status' => 'required|string|in:EN PROCESO,EN RUTA,ENTREGADO,DEVUELTO'
        ]);

        $carnet = Carnet::findOrFail($request->carnet_id);

        // Prevent moving if paid/locked
        if ($carnet->paid) {
            return response()->json(['success' => false, 'message' => 'No se puede mover un carnet pagado.'], 422);
        }

        $carnet->status = $request->status;
        $carnet->save();

        return response()->json(['success' => true]);
    }
}
