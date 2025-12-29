<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use App\Models\Carnet;

class DashboardController extends Controller
{
    public function index()
    {
        // 1. Basic KPI Stats
        $stats = [
            'pending' => Carnet::where('status', 'EN PROCESO')->count(),
            'dispatched' => Carnet::where('status', 'EN RUTA')->count(),
            'delivered' => Carnet::where('status', 'ENTREGADO')->count(),
            'returned' => Carnet::where('status', 'DEVUELTO')->count(),
            'total' => Carnet::count(),
            'pending_payment' => Carnet::where('status', 'ENTREGADO')->where('paid', false)->sum('delivery_cost'),
        ];

        // 2. Monthly Trend (Requests per day - last 30 days)
        $trendData = Carnet::select(DB::raw('DATE(created_at) as date'), DB::raw('count(*) as count'))
            ->where('created_at', '>=', now()->subDays(30))
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        $chartTrend = [
            'labels' => $trendData->pluck('date')->map(fn($d) => \Carbon\Carbon::parse($d)->format('d/m'))->toArray(),
            'data' => $trendData->pluck('count')->toArray(),
        ];

        // 3. Status Distribution (Pie Chart)
        $statusData = Carnet::select('status', DB::raw('count(*) as count'))
            ->groupBy('status')
            ->get();

        $chartStatus = [
            'labels' => $statusData->pluck('status')->toArray(),
            'data' => $statusData->pluck('count')->toArray(),
        ];

        // 4. Top Messengers (Leaderboard)
        $topMessengers = \App\Models\Messenger::withCount([
            'carnets as deliveries_count' => function ($query) {
                $query->where('status', 'ENTREGADO');
            }
        ])
            ->orderByDesc('deliveries_count')
            ->take(5)
            ->get();

        return view('dashboard', compact('stats', 'chartTrend', 'chartStatus', 'topMessengers'));
    }
}
