<?php

namespace App\Http\Controllers;

use App\Models\Carnet;
use App\Models\Messenger;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Exports\CarnetsExport;
use Maatwebsite\Excel\Facades\Excel;

class CarnetController extends Controller
{
    public function index(Request $request)
    {
        $query = Carnet::query()->with('messenger');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('recipient_name', 'like', "%{$search}%")
                    ->orWhere('tracking_code', 'like', "%{$search}%")
                    ->orWhere('recipient_cedula', 'like', "%{$search}%")
                    ->orWhere('recipient_phone', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('messenger_id')) {
            $query->where('messenger_id', $request->messenger_id);
        }

        if ($request->filled('paid')) {
            $query->where('paid', $request->paid);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $carnets = $query->latest()->paginate(20);
        $carnets->appends($request->query());
        $messengers = Messenger::where('active', true)->get();

        return view('carnets.index', compact('carnets', 'messengers'));
    }

    public function export(Request $request)
    {
        return Excel::download(new CarnetsExport($request->all()), 'solicitudes_' . date('Y-m-d_H-i') . '.xlsx');
    }

    public function create()
    {
        $messengers = Messenger::where('active', true)->get();
        return view('carnets.create', compact('messengers'));
    }

    public function store(Request $request)
    {
        // Custom check for duplicate Cédula to provide detailed error
        if ($request->filled('recipient_cedula')) {
            $existing = Carnet::where('recipient_cedula', $request->recipient_cedula)->first();
            if ($existing) {
                return back()->withInput()->withErrors([
                    'recipient_cedula' => "Esta cédula ya está registrada en la solicitud #{$existing->tracking_code} ({$existing->recipient_name})."
                ]);
            }
        }

        $validated = $request->validate([
            'recipient_name' => 'required|string|max:255',
            'recipient_cedula' => ['nullable', 'string', 'regex:/^\d{3}-\d{7}-\d{1}$/'],
            'recipient_phone' => 'nullable|string|max:255',
            'address_full' => 'required|string',
            'sector' => 'nullable|string|max:100',
            'city' => 'nullable|string|max:100',
            'carnet_count' => 'required|integer|min:1',
            'messenger_id' => 'required|exists:messengers,id',
            'notes' => 'nullable|string',
        ]);

        // Generate sequential tracking code starting from 0000
        $maxId = Carnet::max('id') ?? 0;
        $nextId = $maxId + 1;
        $validated['tracking_code'] = str_pad($nextId, 4, '0', STR_PAD_LEFT);

        $validated['created_by'] = auth()->id();
        $validated['status'] = 'EN PROCESO'; // New default status

        Carnet::create($validated);

        return redirect()->route('carnets.index')->with('success', 'Solicitud creada y asignada correctamente.');
    }

    public function show(Carnet $carnet)
    {
        $carnet->load(['messenger', 'histories', 'attachments']);
        return view('carnets.show', compact('carnet'));
    }

    public function edit(Carnet $carnet)
    {
        $messengers = Messenger::where('active', true)->get();
        return view('carnets.edit', compact('carnet', 'messengers'));
    }

    public function update(Request $request, Carnet $carnet)
    {
        // PAYMENT LOCK CHECK
        if ($carnet->paid) {
            return back()->with('error', 'Esta solicitud ya está pagada y no puede ser modificada. Contacte al administrador si es un error.');
        }

        // Custom check for duplicate Cédula
        if ($request->filled('recipient_cedula')) {
            $existing = Carnet::where('recipient_cedula', $request->recipient_cedula)
                ->where('id', '!=', $carnet->id)
                ->first();

            if ($existing) {
                return back()->withInput()->withErrors([
                    'recipient_cedula' => "Esta cédula ya está registrada en la solicitud #{$existing->tracking_code} ({$existing->recipient_name})."
                ]);
            }
        }

        $validated = $request->validate([
            'recipient_name' => 'required|string|max:255',
            'recipient_cedula' => ['nullable', 'string', 'regex:/^\d{3}-\d{7}-\d{1}$/'],
            'recipient_phone' => 'nullable|string|max:255',
            'address_full' => 'required|string',
            'sector' => 'nullable|string|max:100',
            'city' => 'nullable|string|max:100',
            'carnet_count' => 'required|integer|min:1',
            'messenger_id' => 'required|exists:messengers,id',
            'notes' => 'nullable|string',
        ]);

        $carnet->update($validated);

        return redirect()->route('carnets.index')->with('success', 'Solicitud actualizada.');
    }

    public function updateStatus(Request $request, Carnet $carnet)
    {
        // PAYMENT LOCK CHECK
        if ($carnet->paid) {
            return back()->with('error', 'Esta solicitud ya está pagada y no puede ser modificada. Contacte al administrador si es un error.');
        }

        $data = $request->validate([
            'status' => 'required|in:EN PROCESO,ENTREGADO,DEVUELTO',
            'paid' => 'boolean', // Add validation for paid
            'delivered_at' => 'required_if:status,ENTREGADO|nullable|date',
            'recibido_por' => 'required_if:status,ENTREGADO|nullable|string',
            'delivery_type' => 'required_if:status,ENTREGADO|nullable|string|in:' . Carnet::DELIVERY_TYPE_DOCUMENTED . ',' . Carnet::DELIVERY_TYPE_SIMPLE,
            'motivo_no_entrega' => 'required_if:status,DEVUELTO|nullable|string',
            'motivo_detalle' => 'nullable|string',
        ]);

        // Logic to clear incompatible fields if status changes
        if ($data['status'] === 'EN PROCESO') {
            $data['delivered_at'] = null;
            $data['recibido_por'] = null;
            $data['delivery_type'] = null;
            $data['delivery_cost'] = 0;
            $data['motivo_no_entrega'] = null;
            $data['motivo_detalle'] = null;
        } elseif ($data['status'] === 'ENTREGADO') {
            // Calculate cost based on type
            if ($data['delivery_type'] === Carnet::DELIVERY_TYPE_DOCUMENTED) {
                $data['delivery_cost'] = Carnet::COST_DOCUMENTED;
            } elseif ($data['delivery_type'] === Carnet::DELIVERY_TYPE_SIMPLE) {
                $data['delivery_cost'] = Carnet::COST_SIMPLE;
            }

            // Clear return reasons
            $data['motivo_no_entrega'] = null;
            $data['motivo_detalle'] = null;
        } elseif ($data['status'] === 'DEVUELTO') {
            // Clear delivery info
            $data['delivered_at'] = null;
            $data['recibido_por'] = null;
            $data['delivery_type'] = null;
            $data['delivery_cost'] = 0;

            // Should not be paid
            $data['paid'] = 0;
            $data['paid_at'] = null;
        }

        // Handle Payment Date
        if (isset($data['paid']) && $data['paid'] && !$carnet->paid) {
            $data['paid_at'] = now();
        } elseif (isset($data['paid']) && !$data['paid']) {
            $data['paid_at'] = null;
        }

        $carnet->update($data);

        // Upload proof if present
        if ($request->hasFile('proof_file')) {
            $file = $request->file('proof_file');
            $path = $file->store('proofs', 'public');
            $carnet->attachments()->create([
                'file_path' => $path,
                'file_name' => $file->getClientOriginalName(),
                'file_type' => 'proof',
                'uploaded_by' => auth()->id(),
                'notes' => 'Comprobante subido al cambiar estado a ' . $data['status'],
            ]);
        }

        // REMOVED MANUAL LOGGING here because Observer handles it.

        return back()->with('success', 'Estado actualizado.');
    }

    public function togglePayment(Request $request, Carnet $carnet)
    {
        $request->validate([
            'paid' => 'required|boolean',
            'paid_notes' => 'nullable|string',
        ]);

        $carnet->update([
            'paid' => $request->paid,
            'paid_at' => $request->paid ? now() : null,
            'paid_notes' => $request->paid_notes,
        ]);

        return back()->with('success', 'Estado de pago actualizado.');
    }

    public function requestPayment(Carnet $carnet)
    {
        if ($carnet->paid) {
            return back()->with('error', 'Esta solicitud ya está pagada.');
        }

        $carnet->update([
            'payment_requested_at' => now(),
        ]);

        $carnet->histories()->create([
            'user_id' => auth()->id(),
            'status' => $carnet->status,
            'description' => 'Pago solicitado al cliente.',
        ]);

        return back()->with('success', 'Se ha registrado la solicitud de pago.');
    }

    public function printEnvelope(Carnet $carnet)
    {
        return view('carnets.print_envelope', compact('carnet'));
    }

    public function bulkPrintEnvelope(Request $request)
    {
        $request->validate([
            'carnet_ids' => 'required|array',
            'carnet_ids.*' => 'exists:carnets,id',
        ]);

        $carnets = Carnet::whereIn('id', $request->carnet_ids)->get();

        return view('carnets.print_envelope_bulk', compact('carnets'));
    }

    public function import()
    {
        return view('carnets.import');
    }

    public function processImport(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv',
        ]);

        try {
            Excel::import(new \App\Imports\CarnetsImport, $request->file('file'));
            return redirect()->route('carnets.index')->with('success', 'Importación completada exitosamente.');
        } catch (\Maatwebsite\Excel\Validators\ValidationException $e) {
            $failures = $e->failures();
            return back()->with('error', 'Error de validación en el archivo. Revise el formato. (Fila: ' . $failures[0]->row() . ', Error: ' . $failures[0]->errors()[0] . ')');
        } catch (\Exception $e) {
            return back()->with('error', 'Error al importar: ' . $e->getMessage());
        }
    }

    public function downloadTemplate()
    {
        return Excel::download(new \App\Exports\CarnetsTemplateExport, 'plantilla_importacion.xlsx');
    }
}
