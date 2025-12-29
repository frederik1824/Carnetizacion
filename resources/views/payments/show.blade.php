<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Pagos Pendientes: {{ $messenger->name }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    <div class="mb-4 flex justify-between items-center">
                        <a href="{{ route('payments.index', request()->all()) }}"
                            class="text-indigo-600 hover:underline">&larr; Volver al Dashboard</a>
                        <div class="text-right">
                            <span class="text-gray-500 text-sm">Total Pendiente:</span>
                            <span class="text-xl font-bold text-red-600 block">RD$
                                {{ number_format($pendingCarnets->sum('delivery_cost'), 2) }}</span>
                        </div>
                    </div>

                    @if($pendingCarnets->isEmpty())
                        <div class="text-center py-10 text-gray-500">
                            No hay entregas pendientes de pago para este periodo.
                        </div>
                    @else
                        <form action="{{ route('payments.store', $messenger) }}" method="POST" id="payment-form">
                            @csrf

                            <div class="overflow-x-auto relative mb-6">
                                <table class="w-full text-sm text-left text-gray-500">
                                    <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                                        <tr>
                                            <th scope="col" class="p-4">
                                                <div class="flex items-center">
                                                    <input id="checkbox-all" type="checkbox"
                                                        class="w-4 h-4 text-blue-600 bg-gray-100 rounded border-gray-300 focus:ring-blue-500"
                                                        onclick="toggleAll(this)">
                                                    <label for="checkbox-all" class="sr-only">checkbox</label>
                                                </div>
                                            </th>
                                            <th scope="col" class="py-3 px-6">Fecha Entrega</th>
                                            <th scope="col" class="py-3 px-6">Tracking</th>
                                            <th scope="col" class="py-3 px-6">Destinatario</th>
                                            <th scope="col" class="py-3 px-6">Tipo</th>
                                            <th scope="col" class="py-3 px-6 text-right">Monto</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($pendingCarnets as $carnet)
                                            <tr class="bg-white border-b hover:bg-gray-50">
                                                <td class="p-4 w-4">
                                                    <div class="flex items-center">
                                                        <input id="checkbox-table-{{ $carnet->id }}" type="checkbox"
                                                            name="carnet_ids[]" value="{{ $carnet->id }}"
                                                            class="w-4 h-4 text-blue-600 bg-gray-100 rounded border-gray-300 focus:ring-blue-500 payment-checkbox"
                                                            onclick="updateTotal()">
                                                        <label for="checkbox-table-{{ $carnet->id }}"
                                                            class="sr-only">checkbox</label>
                                                    </div>
                                                </td>
                                                <td class="py-4 px-6">
                                                    {{ $carnet->delivered_at->format('d/m/Y h:i A') }}
                                                </td>
                                                <td class="py-4 px-6 font-medium text-gray-900 whitespace-nowrap">
                                                    <a href="{{ route('carnets.show', $carnet) }}"
                                                        class="text-blue-600 hover:underline"
                                                        target="_blank">{{ $carnet->tracking_code }}</a>
                                                </td>
                                                <td class="py-4 px-6">
                                                    {{ $carnet->recipient_name }}
                                                </td>
                                                <td class="py-4 px-6">
                                                    {{ $carnet->delivery_type }}
                                                </td>
                                                <td class="py-4 px-6 text-right font-bold text-gray-900">
                                                    RD$ {{ number_format($carnet->delivery_cost, 2) }}
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <div class="flex justify-end items-center gap-4 border-t pt-4">
                                <div class="text-gray-700">
                                    Total Seleccionado: <span id="selected-total" class="font-bold text-xl">RD$ 0.00</span>
                                </div>
                                <button type="submit"
                                    class="text-white bg-green-700 hover:bg-green-800 focus:ring-4 focus:outline-none focus:ring-green-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center"
                                    onclick="return confirm('¿Confirmar pago de las entregas seleccionadas?')">
                                    Pagar Seleccionados
                                </button>
                            </div>
                        </form>
                    @endif
                </div>
            </div>
            <!-- History Section -->
            <div class="mt-8 bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-bold mb-4">Historial de Pagos</h3>
                    
                    @if($paymentHistory->isEmpty())
                        <div class="text-center py-4 text-gray-500">
                            No hay historial de pagos registrado.
                        </div>
                    @else
                        <div class="overflow-x-auto">
                            <table class="w-full text-sm text-left text-gray-500">
                                <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                                    <tr>
                                        <th scope="col" class="py-3 px-6">Código Pago</th>
                                        <th scope="col" class="py-3 px-6">Fecha</th>
                                        <th scope="col" class="py-3 px-6 text-right">Monto Total</th>
                                        <th scope="col" class="py-3 px-6 text-center">Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($paymentHistory as $payment)
                                        <tr class="bg-white border-b hover:bg-gray-50">
                                            <td class="py-4 px-6 font-medium text-gray-900">
                                                #{{ $payment->payment_code }}
                                            </td>
                                            <td class="py-4 px-6">
                                                {{ $payment->created_at->format('d/m/Y h:i A') }}
                                            </td>
                                            <td class="py-4 px-6 text-right font-bold text-gray-900">
                                                RD$ {{ number_format($payment->amount, 2) }}
                                            </td>
                                            <td class="py-4 px-6 text-center">
                                                <a href="{{ route('payments.receipt', $payment) }}" target="_blank" class="text-indigo-600 hover:text-indigo-900 font-medium">Ver Recibo</a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="mt-4">
                            {{ $paymentHistory->links() }}
                        </div>
                    @endif
                </div>
            </div>

        </div>
    </div>

    <script>
        function toggleAll(source) {
            checkboxes = document.getElementsByName('carnet_ids[]');
            for (var i = 0, n = checkboxes.length; i < n; i++) {
                checkboxes[i].checked = source.checked;
            }
            updateTotal();
        }

        function updateTotal() {
            let total = 0;
            const checkboxes = document.querySelectorAll('.payment-checkbox:checked');

            checkboxes.forEach(checkbox => {
                // Find the amount cell in the same row
                const row = checkbox.closest('tr');
                const amountText = row.querySelector('td:last-child').innerText;
                const amount = parseFloat(amountText.replace('RD$', '').replace(',', '').trim());
                total += amount;
            });

            document.getElementById('selected-total').innerText = 'RD$ ' + total.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        }
    </script>
</x-app-layout>