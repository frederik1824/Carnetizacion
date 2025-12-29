<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center no-print">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Detalle de Despacho') }} #{{ $batch->batch_code }}
            </h2>
            <div>
                <button onclick="window.print()"
                    class="bg-gray-800 text-white px-4 py-2 rounded-md hover:bg-gray-700 text-sm">
                    Imprimir Manifiesto
                </button>
            </div>
        </div>
    </x-slot>

    <style>
        @media print {
            .no-print {
                display: none !important;
            }

            body {
                background: white;
            }

            .shadow-sm {
                box-shadow: none !important;
            }

            .print-full-width {
                max-width: 100% !important;
                margin: 0 !important;
                padding: 0 !important;
            }
        }
    </style>

    <div class="py-12 print-full-width">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 print-full-width">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg print-full-width">
                <div class="p-6 text-gray-900">

                    <!-- Header for Print -->
                    <div class="mb-8 border-b pb-4">
                        <div class="flex justify-between items-start">
                            <div>
                                <h1 class="text-2xl font-bold uppercase">Manifiesto de Entrega</h1>
                                <p class="text-sm text-gray-600">Código de Despacho: <span
                                        class="font-mono text-gray-900">{{ $batch->batch_code }}</span></p>
                                <p class="text-sm text-gray-600">Fecha Salida:
                                    {{ $batch->dispatched_at ? $batch->dispatched_at->format('d/m/Y H:i') : 'Pending' }}
                                </p>
                            </div>
                            <div class="text-right">
                                <p class="font-bold text-lg">Mensajero:</p>
                                <p class="text-xl">{{ $batch->messenger->name }}</p>
                                <p class="text-sm text-gray-500">{{ $batch->messenger->email }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Items Table -->
                    <table class="min-w-full divide-y divide-gray-200 border">
                        <thead>
                            <tr class="bg-gray-100">
                                <th class="px-4 py-2 text-left text-xs font-bold text-gray-700 uppercase border">#</th>
                                <th class="px-4 py-2 text-left text-xs font-bold text-gray-700 uppercase border">Datos
                                    Destinatario</th>
                                <th class="px-4 py-2 text-left text-xs font-bold text-gray-700 uppercase border">
                                    Dirección / Teléfono</th>
                                <th class="px-4 py-2 text-left text-xs font-bold text-gray-700 uppercase border w-1/4">
                                    Firma / Recibido</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @foreach($batch->carnets as $index => $carnet)
                                <tr>
                                    <td class="px-4 py-4 text-sm font-bold border text-center">{{ $index + 1 }}</td>
                                    <td class="px-4 py-4 text-sm border">
                                        <div class="font-bold">{{ $carnet->recipient_name }}</div>
                                        <div>CED: {{ $carnet->recipient_cedula }}</div>
                                        <div class="text-xs text-gray-500 mt-1">Code: {{ $carnet->tracking_code }}</div>
                                    </td>
                                    <td class="px-4 py-4 text-sm border">
                                        <div>{{ $carnet->address_full }}</div>
                                        <div class="font-mono text-xs mt-1">Tel: {{ $carnet->recipient_phone }}</div>
                                        @if($carnet->notes)
                                            <div class="mt-1 text-xs italic text-gray-500">Nota: {{ $carnet->notes }}</div>
                                        @endif
                                    </td>
                                    <td class="px-4 py-4 border">
                                        <!-- Signature Box -->
                                        <div class="h-16 border-b border-gray-300 mb-1"></div>
                                        <div class="text-xs text-center text-gray-400">Firma y Cédula</div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                    <div class="mt-8 pt-4 border-t border-gray-400 flex justify-between px-10 invisible print:visible">
                        <div class="text-center">
                            <div class="border-t border-black w-48 mt-10"></div>
                            <p class="text-xs">Firma Despachador</p>
                        </div>
                        <div class="text-center">
                            <div class="border-t border-black w-48 mt-10"></div>
                            <p class="text-xs">Firma Mensajero (Recibido)</p>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>