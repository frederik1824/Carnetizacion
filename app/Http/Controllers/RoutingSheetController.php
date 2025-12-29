<?php

namespace App\Http\Controllers;

use App\Models\Carnet;
use App\Models\RoutingSheet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RoutingSheetController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'carnet_ids' => 'required|array|min:1',
            'carnet_ids.*' => 'exists:carnets,id',
        ]);

        $carnets = Carnet::whereIn('id', $request->carnet_ids)->get();

        // Validation: All carnets should ideally belong to the same messenger or have none?
        // Let's assume we take the messenger from the first carnet that has one, or default?
        // Or simpler: We just group them. The user selects them.
        // If they have different messengers, that's a user error, but we can't easily fix it here without a complex UI.
        // Let's take the first non-null messenger_id, or fail if none.

        $messengerId = $carnets->first(fn($c) => $c->messenger_id)?->messenger_id;

        if (!$messengerId) {
            return back()->with('error', 'Al menos una de las solicitudes seleccionadas debe tener un mensajero asignado para crear la hoja de ruta.');
        }

        // Ensure all are from same messenger if assigned
        foreach ($carnets as $carnet) {
            if ($carnet->messenger_id && $carnet->messenger_id != $messengerId) {
                return back()->with('error', 'No se puede crear una hoja de ruta con mensajeros diferentes mezclados.');
            }
        }

        DB::transaction(function () use ($messengerId, $carnets) {
            $sheet = RoutingSheet::create([
                'messenger_id' => $messengerId,
            ]);

            foreach ($carnets as $carnet) {
                $carnet->update([
                    'routing_sheet_id' => $sheet->id,
                    'status' => 'EN RUTA', // Auto-update status
                    'messenger_id' => $messengerId, // Ensure it's set
                ]);
            }
        });

        $sheet = RoutingSheet::latest()->first(); // Capture the one we just made

        return redirect()->route('routing-sheets.show', $sheet);
    }

    public function show(RoutingSheet $routingSheet)
    {
        $routingSheet->load(['messenger', 'carnets']);
        return view('routing_sheets.show', ['sheet' => $routingSheet]);
    }

    public function index()
    {
        $sheets = RoutingSheet::with('messenger')->withCount('carnets')->latest()->paginate(20);
        return view('routing_sheets.index', compact('sheets'));
    }
    public function export(RoutingSheet $routingSheet)
    {
        return \Maatwebsite\Excel\Facades\Excel::download(new \App\Exports\RoutingSheetExport($routingSheet), "hoja_ruta_{$routingSheet->sheet_code}.xlsx");
    }

    public function pdf(RoutingSheet $routingSheet)
    {
        $routingSheet->load(['messenger', 'carnets']);
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('routing_sheets.pdf', ['sheet' => $routingSheet]);
        return $pdf->download("manifiesto_{$routingSheet->sheet_code}.pdf");
    }
}
