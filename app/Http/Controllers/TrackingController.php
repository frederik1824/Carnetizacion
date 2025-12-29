<?php

namespace App\Http\Controllers;

use App\Models\Carnet;
use Illuminate\Http\Request;

class TrackingController extends Controller
{
    public function index()
    {
        return view('tracking.index');
    }

    public function search(Request $request)
    {
        $request->validate([
            'tracking' => 'required|string|min:5'
        ]);

        $carnet = Carnet::where('tracking_code', $request->tracking)
            ->orWhere('recipient_cedula', $request->tracking)
            ->first();

        if (!$carnet) {
            return back()->with('error', 'No encontramos ninguna solicitud con esos datos. Verifique e intente nuevamente.');
        }

        return view('tracking.result', compact('carnet'));
    }
}
