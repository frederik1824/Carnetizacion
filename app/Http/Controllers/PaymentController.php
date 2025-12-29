<?php

namespace App\Http\Controllers;

use App\Models\Carnet;
use App\Models\Messenger;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PaymentController extends Controller
{
    public function index(Request $request)
    {
        $startDate = $request->get('start_date');
        $endDate = $request->get('end_date');

        $messengers = Messenger::where('active', true)
            ->withSum([
                'carnets as pending_amount' => function ($query) use ($startDate, $endDate) {
                    $query->where('status', 'ENTREGADO')
                        ->where('paid', false);

                    if ($startDate && $endDate) {
                        $query->whereBetween('delivered_at', [$startDate, $endDate]);
                    }
                }
            ], 'delivery_cost')
            ->withSum([
                'carnets as paid_amount' => function ($query) use ($startDate, $endDate) {
                    $query->where('status', 'ENTREGADO')
                        ->where('paid', true);

                    if ($startDate && $endDate) {
                        $query->whereBetween('paid_at', [$startDate, $endDate]);
                    }
                }
            ], 'delivery_cost')
            ->get();

        return view('payments.index', compact('messengers'));
    }

    public function show(Request $request, Messenger $messenger)
    {
        $query = $messenger->carnets()
            ->where('status', 'ENTREGADO')
            ->where('paid', false);

        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('delivered_at', [$request->start_date, $request->end_date]);
        }

        $pendingCarnets = $query->latest('delivered_at')->get();

        $paymentHistory = $messenger->payments()->latest()->paginate(10);

        return view('payments.show', compact('messenger', 'pendingCarnets', 'paymentHistory'));
    }

    public function store(Request $request, Messenger $messenger)
    {
        $request->validate([
            'carnet_ids' => 'required|array',
            'carnet_ids.*' => 'exists:carnets,id',
        ]);

        $carnets = Carnet::whereIn('id', $request->carnet_ids)
            ->where('messenger_id', $messenger->id)
            ->where('paid', false)
            ->get();

        if ($carnets->isEmpty()) {
            return back()->with('error', 'No se encontraron carnets pendientes válidos.');
        }

        $totalAmount = $carnets->sum('delivery_cost');

        DB::transaction(function () use ($messenger, $carnets, $totalAmount) {
            $payment = \App\Models\Payment::create([
                'messenger_id' => $messenger->id,
                'amount' => $totalAmount,
                'notes' => 'Pago generado por el sistema.',
            ]);

            foreach ($carnets as $carnet) {
                $carnet->update([
                    'paid' => true,
                    'paid_at' => now(),
                    'payment_id' => $payment->id,
                ]);
            }
        });

        // Get the last payment created for this messenger (the one we just made)
        $payment = \App\Models\Payment::where('messenger_id', $messenger->id)->latest()->first();
        $payment = Payment::where('messenger_id', $messenger->id)->latest()->first();

        return redirect()->route('payments.receipt', $payment);
    }

    public function receipt(Payment $payment)
    {
        $payment->load(['messenger', 'carnets', 'creator']);
        return view('payments.receipt', compact('payment'));
    }

    public function export(Payment $payment)
    {
        return \Maatwebsite\Excel\Facades\Excel::download(new \App\Exports\PaymentExport($payment), "pago_{$payment->payment_code}.xlsx");
    }
}
