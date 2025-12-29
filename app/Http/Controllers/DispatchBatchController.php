<?php

namespace App\Http\Controllers;

use App\Models\DispatchBatch;
use App\Models\Carnet;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class DispatchBatchController extends Controller
{
    public function index()
    {
        $batches = DispatchBatch::with('messenger')->latest()->paginate(20);
        return view('batches.index', compact('batches'));
    }

    public function create()
    {
        $messengers = User::where('role', 'messenger')->get();
        // Only carnets that are pending (not currently in an open batch? Or just status=pending)
        $pendingCarnets = Carnet::where('status', 'pending')->latest()->get();

        return view('batches.create', compact('messengers', 'pendingCarnets'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'messenger_id' => 'required|exists:users,id',
            'carnet_ids' => 'required|array|min:1',
            'carnet_ids.*' => 'exists:carnets,id',
            'notes' => 'nullable|string',
        ]);

        DB::transaction(function () use ($request) {
            $batch = DispatchBatch::create([
                'batch_code' => 'BATCH-' . strtoupper(Str::random(8)),
                'messenger_id' => $request->messenger_id,
                'status' => 'open',
                'dispatched_at' => now(),
                'notes' => $request->notes,
            ]);

            // Associate carnets
            $batch->carnets()->attach($request->carnet_ids);

            // Update status of carnets
            Carnet::whereIn('id', $request->carnet_ids)->update(['status' => 'dispatched']);
        });

        return redirect()->route('batches.index')->with('success', 'Despacho creado exitosamente.');
    }

    public function show(DispatchBatch $batch)
    {
        $batch->load(['carnets', 'messenger']);
        return view('batches.show', compact('batch'));
    }

    // update, destroy...
}
