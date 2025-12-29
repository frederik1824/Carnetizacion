<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Carnet;
use Illuminate\Support\Facades\DB;
use App\Exports\CarnetsExport; // Re-use existing export or create new
use Maatwebsite\Excel\Facades\Excel; // Assuming Maatwebsite Excel is installed

class ReportController extends Controller
{
    public function index(Request $request)
    {
        // Stats for the view
        $totalCarnets = Carnet::count();
        $thisMonth = Carnet::whereMonth('created_at', now()->month)->count();
        $avgDeliveryTime = Carnet::whereNotNull('delivered_at')
            ->select(DB::raw('AVG(TIMESTAMPDIFF(HOUR, created_at, delivered_at)) as avg_time'))
            ->value('avg_time');

        // Filter Logic for Preview
        $carnets = collect(); // Default empty collection
        if ($request->has('date_from') && $request->has('date_to')) {
            $carnets = Carnet::with('messenger')
                ->whereDate('created_at', '>=', $request->date_from)
                ->whereDate('created_at', '<=', $request->date_to)
                ->latest()
                ->get();
        }

        return view('reports.index', compact('totalCarnets', 'thisMonth', 'avgDeliveryTime', 'carnets'));
    }

    public function exportGeneral(Request $request)
    {
        $request->validate([
            'date_from' => 'required|date',
            'date_to' => 'required|date|after_or_equal:date_from',
        ]);

        return Excel::download(new CarnetsExport($request->all()), 'reporte_general_' . now()->format('Ymd_His') . '.xlsx');
    }

    // Additional specific exports can be added here
}
