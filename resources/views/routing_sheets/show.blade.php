<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center print:hidden">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Hoja de Ruta #{{ $sheet->sheet_code }}
            </h2>
            <div class="flex space-x-2">
                <a href="{{ route('routing_sheets.export', $sheet) }}"
                    class="bg-green-600 text-white px-4 py-2 rounded-md hover:bg-green-700 text-sm font-bold flex items-center">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                        </path>
                    </svg>
                    Excel
                </a>
                <a href="{{ route('routing_sheets.pdf', $sheet) }}"
                    class="bg-red-600 text-white px-4 py-2 rounded-md hover:bg-red-700 text-sm font-bold flex items-center">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z">
                        </path>
                    </svg>
                    PDF Formal
                </a>
                <button onclick="window.print()"
                    class="bg-gray-800 text-white px-4 py-2 rounded-md hover:bg-gray-700 text-sm font-bold flex items-center">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z">
                        </path>
                    </svg>
                    Imprimir Vista
                </button>
            </div>
        </div>
        <div class="hidden print:block text-center mb-6">
            <h1 class="text-2xl font-bold">HOJA DE RUTA DE MENSAJERÍA</h1>
            <p class="text-sm">Código: {{ $sheet->sheet_code }} | Fecha: {{ $sheet->created_at->format('d/m/Y h:i A') }}
            </p>
        </div>
    </x-slot>

    <div class="py-12" x-data="{
        showModal: false,
        activeCarnet: null,
        activeUrl: '',
        recipientName: '',
        isSubmitting: false,
        openModal(carnetId, url, name) {
            this.activeCarnet = carnetId;
            this.activeUrl = url;
            this.recipientName = name;
            this.showModal = true;
            this.isSubmitting = false;
        }
    }">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    <!-- Header -->
                    <div class="border-b pb-6 mb-6">
                        <div class="flex justify-between items-start">
                            <div class="flex items-center gap-4">
                                <img src="{{ asset('img/logo.png') }}" alt="Logo" class="h-20 w-auto">
                                <div>
                                    <h1 class="text-2xl font-bold text-gray-800">HOJA DE RUTA</h1>
                                    <p class="text-gray-500 text-sm mt-1">Control de Distribución y Entrega</p>
                                </div>
                            </div>
                            <div class="text-right">
                                <h3 class="font-mono text-xl text-gray-600">#{{ $sheet->sheet_code }}</h3>
                                <p class="text-sm text-gray-500">{{ $sheet->created_at->format('d/m/Y h:i A') }}</p>
                            </div>
                        </div>
                    </div>
                    <!-- Header Info -->
                    <div class="grid grid-cols-2 gap-4 mb-8 border-b pb-6">
                        <div>
                            <p class="text-sm text-gray-500">Mensajero Asignado:</p>
                            <p class="text-xl font-bold">{{ $sheet->messenger->name }}</p>
                        </div>
                        <div class="text-right">
                            <p class="text-sm text-gray-500">Generado Por:</p>
                            <p class="font-medium">{{ $sheet->creator->name }}</p>
                        </div>
                    </div>

                    <!-- Deliveries Table -->
                    <h3 class="font-bold text-lg mb-4">Entregas Asignadas</h3>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 border">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th
                                        class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider border">
                                        Tracking</th>
                                    <th
                                        class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider border w-1/3">
                                        Destinatario / Dirección</th>
                                    <th
                                        class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider border">
                                        Teléfono</th>
                                    <th
                                        class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider border">
                                        Firma / Recibido Por</th>
                                    <th
                                        class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider border print:hidden text-center">
                                        Estado / Acciones</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach($sheet->carnets as $carnet)
                                    <tr>
                                        <td
                                            class="px-3 py-4 whitespace-nowrap text-sm font-bold text-gray-900 border align-top">
                                            {{ $carnet->tracking_code }}
                                        </td>
                                        <td class="px-3 py-4 text-sm text-gray-900 border align-top">
                                            <div class="font-bold">{{ $carnet->recipient_name }}</div>
                                            <div class="text-xs text-gray-500 mb-1">{{ $carnet->recipient_cedula }}</div>
                                            <div class="text-xs">{{ $carnet->address_full }}</div>
                                            @if($carnet->notes)
                                                <div class="mt-1 text-xs italic text-red-600">Nota: {{ $carnet->notes }}</div>
                                            @endif
                                        </td>
                                        <td class="px-3 py-4 text-sm text-gray-500 border align-top">
                                            {{ $carnet->recipient_phone }}
                                        </td>
                                        <td class="px-3 py-4 border align-top h-24 w-1/4">
                                            <!-- Space for signature -->
                                        </td>
                                        <td class="px-3 py-4 border align-top print:hidden text-center">
                                            <div class="mb-2">
                                                @php
                                                    $colors = [
                                                        'EN PROCESO' => 'bg-blue-100 text-blue-800',
                                                        'EN RUTA' => 'bg-indigo-100 text-indigo-800',
                                                        'ENTREGADO' => 'bg-green-100 text-green-800',
                                                        'DEVUELTO' => 'bg-red-100 text-red-800',
                                                    ];
                                                    $class = $colors[$carnet->status] ?? 'bg-gray-100 text-gray-800';
                                                @endphp
                                                <span
                                                    class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $class }}">
                                                    {{ $carnet->status }}
                                                </span>
                                            </div>

                                            @if($carnet->status === 'EN RUTA' || $carnet->status === 'EN PROCESO')
                                                <button
                                                    @click="openModal({{ $carnet->id }}, '{{ route('carnets.updateStatus', $carnet) }}', '{{ addslashes(Auth::user()->name) }}')"
                                                    class="inline-flex items-center px-3 py-1 bg-white border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 disabled:opacity-25 transition ease-in-out duration-150">
                                                    Procesar
                                                </button>
                                            @else
                                                <a href="{{ route('carnets.show', $carnet) }}"
                                                    class="text-xs text-indigo-600 hover:underline">Ver Detalles</a>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Signatures Section -->
                    <div class="mt-12 grid grid-cols-2 gap-8 print:mt-16">
                        <div class="border-t border-black pt-2 text-center">
                            <p class="font-bold">Firma del Mensajero</p>
                            <p class="text-sm">{{ $sheet->messenger->name }}</p>
                        </div>
                        <div class="border-t border-black pt-2 text-center">
                            <p class="font-bold">Recibido (Oficina)</p>
                        </div>
                    </div>

                </div>
            </div>
        </div>

        <!-- Update Status Modal -->
        <div x-show="showModal" style="display: none;" class="fixed inset-0 z-50 overflow-y-auto"
            aria-labelledby="modal-title" role="dialog" aria-modal="true">
            <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">

                <div x-show="showModal" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0"
                    x-transition:enter-end="opacity-100" x-transition:leave="ease-in duration-200"
                    x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
                    class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true"
                    @click="showModal = false"></div>

                <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

                <div x-show="showModal" x-transition:enter="ease-out duration-300"
                    x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                    x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                    x-transition:leave="ease-in duration-200"
                    x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                    x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                    class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg w-full">

                    <form :action="activeUrl" method="POST" enctype="multipart/form-data" @submit="isSubmitting = true">
                        @csrf
                        @method('PUT')

                        <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                            <div class="sm:flex sm:items-start">
                                <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left w-full">
                                    <h3 class="text-lg leading-6 font-medium text-gray-900" id="modal-title">
                                        Actualizar Estado de Entrega
                                    </h3>
                                    <div class="mt-4 space-y-4">

                                        <!-- Status Selection -->
                                        <div>
                                            <x-input-label for="modal_status" :value="__('Estado')" />
                                            <select id="modal_status" name="status"
                                                class="block w-full mt-1 border-gray-300 rounded-md shadow-sm"
                                                x-data="{ localStatus: '' }" x-model="localStatus"
                                                @change="$dispatch('status-change-modal', localStatus)" required>
                                                <option value="" disabled selected>Seleccione...</option>
                                                <option value="ENTREGADO">Entregado</option>
                                                <option value="DEVUELTO">Devuelto</option>
                                            </select>
                                        </div>

                                        <!-- Entregado Fields -->
                                        <div x-data="{ show: false }" x-show="show"
                                            @status-change-modal.window="show = ($event.detail === 'ENTREGADO')"
                                            style="display: none;"
                                            class="space-y-4 border-l-4 border-green-500 pl-3 bg-green-50 p-2 text-left">
                                            <div>
                                                <x-input-label for="delivered_at" :value="__('Fecha Entrega')" />
                                                <input type="datetime-local" name="delivered_at"
                                                    class="block w-full border-gray-300 rounded-md shadow-sm"
                                                    value="{{ now()->format('Y-m-d\TH:i') }}">
                                            </div>
                                            <div>
                                                <x-input-label for="recibido_por" :value="__('Recibido Por')" />
                                                <input type="text" name="recibido_por"
                                                    class="block w-full border-gray-300 rounded-md shadow-sm bg-gray-100 cursor-not-allowed"
                                                    x-model="recipientName" readonly>
                                            </div>
                                            <div>
                                                <x-input-label for="delivery_type" :value="__('Tipo de Entrega')" />
                                                <select name="delivery_type"
                                                    class="block w-full border-gray-300 rounded-md shadow-sm">
                                                    <option value="">Seleccione...</option>
                                                    <option value="{{ \App\Models\Carnet::DELIVERY_TYPE_DOCUMENTED }}">
                                                        Documentada (RD$225)</option>
                                                    <option value="{{ \App\Models\Carnet::DELIVERY_TYPE_SIMPLE }}">Acuse
                                                        (RD$150)</option>
                                                </select>
                                            </div>
                                            <div>
                                                <x-input-label for="proof_file" :value="__('Subir Comprobante')" />
                                                <input type="file" name="proof_file"
                                                    class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100" />
                                            </div>
                                        </div>

                                        <!-- Devuelto Fields -->
                                        <div x-data="{ show: false }" x-show="show"
                                            @status-change-modal.window="show = ($event.detail === 'DEVUELTO')"
                                            style="display: none;"
                                            class="space-y-4 border-l-4 border-red-500 pl-3 bg-red-50 p-2 text-left">
                                            <div>
                                                <x-input-label for="motivo_no_entrega" :value="__('Motivo')" />
                                                <select name="motivo_no_entrega"
                                                    class="block w-full border-gray-300 rounded-md shadow-sm">
                                                    <option value="">Seleccione...</option>
                                                    <option value="Dirección Incorrecta">Dirección Incorrecta</option>
                                                    <option value="Destinatario Ausente">Destinatario Ausente</option>
                                                    <option value="Rechazado">Rechazado</option>
                                                    <option value="Otro">Otro</option>
                                                </select>
                                            </div>
                                            <div>
                                                <x-input-label for="motivo_detalle" :value="__('Detalle Adicional')" />
                                                <textarea name="motivo_detalle"
                                                    class="block w-full border-gray-300 rounded-md shadow-sm mt-1"
                                                    rows="2"></textarea>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                            <button type="submit" :disabled="isSubmitting"
                                :class="{ 'opacity-50 cursor-not-allowed': isSubmitting }"
                                class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-blue-600 text-base font-medium text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 sm:ml-3 sm:w-auto sm:text-sm">
                                <span x-show="!isSubmitting">Guardar</span>
                                <span x-show="isSubmitting">Guardando...</span>
                            </button>
                            <button type="button" @click="showModal = false"
                                class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">
                                Cancelar
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>

    </div>
</x-app-layout>