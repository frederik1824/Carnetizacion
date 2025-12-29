<?php

namespace App\Http\Controllers;

use App\Models\Messenger;
use Illuminate\Http\Request;

class MessengerController extends Controller
{
    public function index()
    {
        $messengers = Messenger::latest()->get();
        return view('messengers.index', compact('messengers'));
    }

    public function create()
    {
        return view('messengers.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:50',
            'notes' => 'nullable|string',
        ]);

        Messenger::create($validated);

        return redirect()->route('messengers.index')->with('success', 'Mensajero creado exitosamente.');
    }

    public function edit(Messenger $messenger)
    {
        return view('messengers.edit', compact('messenger'));
    }

    public function update(Request $request, Messenger $messenger)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:50',
            'notes' => 'nullable|string',
            'active' => 'boolean',
        ]);

        if (!$request->has('active')) {
            $validated['active'] = false;
        }

        $messenger->update($validated);

        return redirect()->route('messengers.index')->with('success', 'Mensajero actualizado.');
    }
}
