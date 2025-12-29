<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-slate-800 dark:text-slate-200 leading-tight">
            {{ __('Realizar Cuadre: ') }} {{ $messenger->name }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-slate-800 overflow-hidden shadow-sm sm:rounded-lg">
                <form action="{{ route('settlements.store', $messenger) }}" method="POST" class="p-6">
                    @csrf

                    <div class="mb-6 flex justify-between items-end">
                        <div class="text-slate-600 dark:text-slate-300">
                            Seleccione las entregas que serán pagadas en este cuadre.
                        </div>
                        <div class="text-right">
                            <span class="text-sm text-slate-500 dark:text-slate-400 block">Total Seleccionado</span>
                            <span class="text-2xl font-black text-indigo-600 dark:text-indigo-400" id="totalAmount">RD$
                                0.00</span>
                        </div>
                    </div>

                    <div class="overflow-x-auto mb-6">
                        <table class="min-w-full divide-y divide-slate-200 dark:divide-slate-700">
                            <thead class="bg-slate-50 dark:bg-slate-900/50">
                                <tr>
                                    <th class="px-6 py-3 text-left w-10">
                                        <input type="checkbox" onclick="toggleAll(this)"
                                            class="rounded border-slate-300 dark:border-slate-600 text-indigo-600 shadow-sm focus:ring-indigo-500 cursor-pointer bg-white dark:bg-slate-700">
                                    </th>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wider">
                                        Tracking</th>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wider">
                                        Destinatario</th>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wider">
                                        Monto</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white dark:bg-slate-800 divide-y divide-slate-200 dark:divide-slate-700">
                                @foreach($carnets as $carnet)
                                    <tr class="hover:bg-slate-50 dark:hover:bg-slate-700/50">
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <input type="checkbox" name="carnet_ids[]" value="{{ $carnet->id }}"
                                                data-amount="{{ $carnet->delivery_cost }}"
                                                class="amount-checkbox rounded border-slate-300 dark:border-slate-600 text-indigo-600 shadow-sm focus:ring-indigo-500 cursor-pointer bg-white dark:bg-slate-700">
                                        </td>
                                        <td
                                            class="px-6 py-4 whitespace-nowrap text-sm font-mono text-slate-600 dark:text-slate-300">
                                            {{ $carnet->tracking_code }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-900 dark:text-slate-100">
                                            {{ $carnet->recipient_name }}
                                        </td>
                                        <td
                                            class="px-6 py-4 whitespace-nowrap text-sm font-bold text-slate-900 dark:text-slate-100">
                                            RD$ {{ number_format($carnet->delivery_cost, 2) }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="flex justify-end gap-3">
                        <a href="{{ route('settlements.index') }}"
                            class="px-4 py-2 bg-slate-100 dark:bg-slate-700 text-slate-700 dark:text-slate-300 rounded-lg hover:bg-slate-200 dark:hover:bg-slate-600 font-semibold transition-colors">
                            Cancelar
                        </a>
                        <button type="submit"
                            class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 font-semibold transition-colors shadow-lg shadow-indigo-200 dark:shadow-none"
                            onclick="return confirm('¿Confirmar recepción del dinero seleccionado?')">
                            Procesar Cuadre
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function toggleAll(source) {
            checkboxes = document.querySelectorAll('.amount-checkbox');
            for (var i = 0, n = checkboxes.length; i < n; i++) {
                checkboxes[i].checked = source.checked;
            }
            calculateTotal();
        }

        document.querySelectorAll('.amount-checkbox').forEach(box => {
            box.addEventListener('change', calculateTotal);
        });

        function calculateTotal() {
            let total = 0;
            document.querySelectorAll('.amount-checkbox:checked').forEach(box => {
                total += parseFloat(box.dataset.amount);
            });
            document.getElementById('totalAmount').innerText = 'RD$ ' + total.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        }
    </script>
</x-app-layout>