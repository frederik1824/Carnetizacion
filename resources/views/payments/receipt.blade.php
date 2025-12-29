<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center print:hidden">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Comprobante de Pago') }}
            </h2>
            <div class="flex space-x-2">
                <a href="{{ route('payments.export', $payment) }}"
                    class="bg-green-600 text-white px-4 py-2 rounded shadow hover:bg-green-700 text-sm font-bold flex items-center">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                        </path>
                    </svg>
                    Exportar Excel/CSV
                </a>
                <button onclick="window.print()"
                    class="bg-indigo-600 text-white px-4 py-2 rounded shadow hover:bg-indigo-700 text-sm font-bold flex items-center">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z">
                        </path>
                    </svg>
                    Imprimir / Guardar PDF
                </button>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-8 print:shadow-none print:p-0">

                <!-- Receipt Header -->
                <div class="border-b pb-6 mb-6">
                    <div class="flex justify-between items-start">
                        <div class="flex items-center gap-4">
                            <img src="{{ asset('img/logo.png') }}" alt="Logo" class="h-20 w-auto">
                            <div>
                                <h1 class="text-2xl font-bold text-gray-800">COMPROBANTE DE PAGO</h1>
                                <p class="text-gray-500 text-sm mt-1">Servicio de Mensajería</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <h3 class="font-mono text-xl text-gray-600">#{{ $payment->payment_code }}</h3>
                            <p class="text-sm text-gray-500">{{ $payment->created_at->format('d/m/Y h:i A') }}</p>
                        </div>
                    </div>
                </div>

                <!-- Info Grid -->
                <div class="grid grid-cols-2 gap-8 mb-8">
                    <div>
                        <h4 class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">PAGADO A:</h4>
                        <p class="text-lg font-bold text-gray-900">{{ $payment->messenger->name }}</p>
                        <p class="text-gray-600">{{ $payment->messenger->phone }}</p>
                    </div>
                    <div class="text-right">
                        <h4 class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">REALIZADO POR:</h4>
                        <p class="text-gray-900">{{ $payment->creator->name ?? 'Sistema' }}</p>
                    </div>
                </div>

                <!-- Items Table -->
                <div class="mb-8">
                    <table class="w-full text-sm">
                        <thead class="bg-gray-50 border-y border-gray-200">
                            <tr>
                                <th class="text-left py-3 px-4 font-semibold text-gray-600">Tracking code.</th>
                                <th class="text-left py-3 px-4 font-semibold text-gray-600">Destinatario</th>
                                <th class="text-left py-3 px-4 font-semibold text-gray-600">Entregado</th>
                                <th class="text-left py-3 px-4 font-semibold text-gray-600">Tipo</th>
                                <th class="text-right py-3 px-4 font-semibold text-gray-600">Monto</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach($payment->carnets as $carnet)
                                <tr>
                                    <td class="py-3 px-4">#{{ $carnet->tracking_code }}</td>
                                    <td class="py-3 px-4">{{ $carnet->recipient_name }}</td>
                                    <td class="py-3 px-4">{{ $carnet->delivered_at->format('d/m/Y') }}</td>
                                    <td class="py-3 px-4">{{ $carnet->delivery_type }}</td>
                                    <td class="py-3 px-4 text-right whitespace-nowrap">RD$
                                        {{ number_format($carnet->delivery_cost, 2) }}
                                    </td>
                                </tr>
                            @endforeach
                            <tr class="border-t-2 border-gray-200">
                                <td colspan="4" class="pt-4 text-right font-bold text-gray-600">TOTAL PAGADO</td>
                                <td
                                    class="pt-4 px-4 pr-12 text-right font-bold text-2xl text-gray-900 whitespace-nowrap">
                                    RD$ {{ number_format($payment->amount, 2) }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Footer / Signatures -->
                <div
                    class="mt-16 pt-8 border-t border-gray-200 grid grid-cols-3 gap-8 print:mt-12 text-sm text-gray-500 font-medium">
                    <!-- Row 1 -->
                    <div class="text-center">
                        <div class="border-t border-gray-400 w-4/5 mx-auto pt-2"></div>
                        <p>Recibido Por</p>
                    </div>
                    <div class="text-center">
                        <div class="border-t border-gray-400 w-4/5 mx-auto pt-2"></div>
                        <p>Generado Por</p>
                    </div>
                    <div class="text-center">
                        <div class="border-t border-gray-400 w-4/5 mx-auto pt-2"></div>
                        <p>Autorizado Por</p>
                    </div>

                    <!-- Row 2 -->
                    <div class="text-center mt-12 print:mt-16">
                        <div class="border-t border-gray-400 w-4/5 mx-auto pt-2"></div>
                        <p>Revisado Por</p>
                    </div>
                    <div class="text-center mt-12 print:mt-16">
                        <div class="border-t border-gray-400 w-4/5 mx-auto pt-2"></div>
                        <p>Revisado Por</p>
                    </div>
                    <div class="text-center mt-12 print:mt-16">
                        <div class="border-t border-gray-400 w-4/5 mx-auto pt-2"></div>
                        <p>Revisado Por</p>
                    </div>
                </div>

                <!-- Print only footer -->
                <div class="hidden print:block text-center text-xs text-gray-400 mt-12">
                    Generado el {{ now()->format('d/m/Y H:i:s') }}
                </div>

                <!-- Web only navigation -->
                <div class="mt-8 text-center print:hidden">
                    <a href="{{ route('payments.index') }}"
                        class="text-indigo-600 hover:text-indigo-800 font-medium">Volver al Dashboard de Pagos</a>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>