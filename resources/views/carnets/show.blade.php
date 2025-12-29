<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div class="flex items-center gap-3">
                <a href="{{ route('carnets.index') }}"
                    class="p-2 rounded-full hover:bg-slate-200 dark:hover:bg-slate-700 text-slate-500 dark:text-slate-400 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                </a>
                <h2 class="font-bold text-2xl text-slate-800 dark:text-slate-200 leading-tight">
                    {{ __('Solicitud') }} #{{ $carnet->tracking_code }}
                </h2>
                @php
                    $statusClasses = [
                        'EN PROCESO' => 'bg-blue-100 dark:bg-blue-900/40 text-blue-800 dark:text-blue-300 border-blue-200 dark:border-blue-800',
                        'ENTREGADO' => 'bg-emerald-100 dark:bg-emerald-900/40 text-emerald-800 dark:text-emerald-300 border-emerald-200 dark:border-emerald-800',
                        'DEVUELTO' => 'bg-rose-100 dark:bg-rose-900/40 text-rose-800 dark:text-rose-300 border-rose-200 dark:border-rose-800',
                        'default' => 'bg-slate-100 dark:bg-slate-800 text-slate-800 dark:text-slate-300 border-slate-200 dark:border-slate-700'
                    ];
                    $class = $statusClasses[$carnet->status] ?? $statusClasses['default'];
                @endphp
                <span class="px-3 py-1 rounded-full text-sm font-bold border {{ $class }}">
                    {{ $carnet->status }}
                </span>
            </div>
            <div class="flex gap-2">
                <a href="{{ route('carnets.printEnvelope', $carnet) }}" target="_blank"
                    class="inline-flex items-center px-4 py-2 bg-white dark:bg-slate-700 border border-slate-300 dark:border-slate-600 rounded-lg font-semibold text-xs text-slate-700 dark:text-slate-300 uppercase tracking-widest shadow-sm hover:bg-slate-50 dark:hover:bg-slate-600 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 disabled:opacity-25 transition ease-in-out duration-150">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z">
                        </path>
                    </svg>
                    Imprimir Sobre
                </a>
                @if(!$carnet->paid)
                    <a href="{{ route('carnets.edit', $carnet) }}"
                        class="inline-flex items-center px-4 py-2 bg-white dark:bg-slate-700 border border-slate-300 dark:border-slate-600 rounded-lg font-semibold text-xs text-slate-700 dark:text-slate-300 uppercase tracking-widest shadow-sm hover:bg-slate-50 dark:hover:bg-slate-600 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 disabled:opacity-25 transition ease-in-out duration-150">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z">
                            </path>
                        </svg>
                        Editar Información
                    </a>
                @endif
            </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">

                <!-- Main Info -->
                <div class="md:col-span-2 space-y-8">
                    <div
                        class="bg-white dark:bg-slate-800 rounded-xl shadow-sm border border-slate-200 dark:border-slate-700 overflow-hidden">
                        <div
                            class="px-6 py-4 border-b border-slate-100 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-900/30 flex justify-between items-center">
                            <h3 class="text-lg font-bold text-slate-800 dark:text-slate-200">Información del
                                Destinatario</h3>
                        </div>
                        <div class="p-6">
                            <dl class="grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-6">
                                <div>
                                    <dt class="text-sm font-medium text-slate-500 dark:text-slate-400 mb-1">Nombre
                                        Completo</dt>
                                    <dd class="text-lg font-bold text-slate-900 dark:text-slate-100">
                                        {{ $carnet->recipient_name }}
                                    </dd>
                                </div>
                                <div>
                                    <dt class="text-sm font-medium text-slate-500 dark:text-slate-400 mb-1">Cédula</dt>
                                    <dd class="text-lg text-slate-700 dark:text-slate-300 font-mono">
                                        {{ $carnet->recipient_cedula ?? 'N/A' }}
                                    </dd>
                                </div>
                                <div>
                                    <dt class="text-sm font-medium text-slate-500 dark:text-slate-400 mb-1">Teléfonos
                                    </dt>
                                    <dd class="text-base text-slate-700 dark:text-slate-300">
                                        {{ $carnet->recipient_phone ?? 'N/A' }}
                                        @if($carnet->recipient_phone)
                                            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $carnet->recipient_phone) }}?text=Hola {{ urlencode($carnet->recipient_name) }}..."
                                                target="_blank"
                                                class="inline-flex items-center ml-2 text-green-600 bg-green-50 hover:bg-green-100 px-2 py-0.5 rounded text-xs font-bold transition-colors">
                                                <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 24 24">
                                                    <path
                                                        d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.884.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.982zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z" />
                                                </svg>
                                                WhatsApp
                                            </a>
                                        @endif
                                    </dd>
                                </div>
                                <!-- Messenger -->
                                <div>
                                    <dt class="text-sm font-medium text-slate-500 dark:text-slate-400 mb-1">Mensajero
                                        Asignado</dt>
                                    <dd
                                        class="text-base font-bold text-indigo-600 dark:text-indigo-400 flex items-center gap-2">
                                        @if($carnet->messenger)
                                            <div class="w-2 h-2 rounded-full bg-green-500"></div>
                                            {{ $carnet->messenger->name }}
                                        @else
                                            <div class="w-2 h-2 rounded-full bg-slate-300 dark:bg-slate-600"></div>
                                            <span class="text-slate-400 font-normal italic">Sin Asignar</span>
                                        @endif
                                    </dd>
                                </div>
                                <div class="md:col-span-2">
                                    <dt class="text-sm font-medium text-slate-500 dark:text-slate-400 mb-1">Dirección
                                        Completa</dt>
                                    <dd
                                        class="text-base text-slate-700 dark:text-slate-300 bg-slate-50 dark:bg-slate-900/50 p-4 rounded-lg border border-slate-100 dark:border-slate-700">
                                        {{ $carnet->address_full }}
                                    </dd>
                                </div>
                                <div class="md:col-span-2">
                                    <dt class="text-sm font-medium text-slate-500 dark:text-slate-400 mb-1">Notas</dt>
                                    <dd class="text-base text-slate-600 dark:text-slate-300 italic">
                                        {{ $carnet->notes ?? 'Sin observaciones' }}
                                    </dd>
                                </div>
                                <div class="md:col-span-2 border-t border-slate-100 dark:border-slate-700 pt-6 mt-2">
                                    <dt class="text-sm font-medium text-slate-500 dark:text-slate-400 mb-2">Estado de
                                        Pago</dt>
                                    <dd>
                                        @if($carnet->status === 'DEVUELTO')
                                            <div
                                                class="inline-flex items-center px-3 py-1 rounded-full bg-slate-100 dark:bg-slate-700 text-slate-500 dark:text-slate-400 border border-slate-200 dark:border-slate-600">
                                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636">
                                                    </path>
                                                </svg>
                                                <span class="font-bold text-sm">NO APLICA</span>
                                            </div>
                                        @elseif($carnet->paid)
                                            <div
                                                class="inline-flex items-center px-3 py-1 rounded-full bg-green-50 dark:bg-green-900/30 text-green-700 dark:text-green-300 border border-green-100 dark:border-green-800">
                                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                </svg>
                                                <span class="font-bold text-sm">PAGADO</span>
                                                @if($carnet->paid_at)
                                                    <span
                                                        class="text-xs text-green-600 dark:text-green-400 ml-2 border-l border-green-200 dark:border-green-700 pl-2">{{ $carnet->paid_at->format('d/m/Y') }}</span>
                                                @endif
                                            </div>
                                        @else
                                            <div
                                                class="inline-flex items-center px-3 py-1 rounded-full bg-amber-50 dark:bg-amber-900/30 text-amber-700 dark:text-amber-300 border border-amber-100 dark:border-amber-800">
                                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                </svg>
                                                <span class="font-bold text-sm">PENDIENTE DE PAGO</span>
                                            </div>
                                        @endif
                                    </dd>
                                </div>
                            </dl>
                        </div>
                    </div>

                    <!-- History Timeline -->
                    <div
                        class="bg-white dark:bg-slate-800 rounded-xl shadow-sm border border-slate-200 dark:border-slate-700 overflow-hidden">
                        <div
                            class="px-6 py-4 border-b border-slate-100 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-900/30">
                            <h3 class="text-lg font-bold text-slate-800 dark:text-slate-200">Historial de Eventos</h3>
                        </div>
                        <div class="p-6">
                            <div class="relative pl-4 border-l-2 border-slate-200 dark:border-slate-700 space-y-8">
                                @forelse($carnet->histories()->latest()->get() as $history)
                                    <div class="relative">
                                        <div
                                            class="absolute -left-[21px] top-1 w-3 h-3 bg-indigo-500 rounded-full border-2 border-white dark:border-slate-800 shadow-sm">
                                        </div>
                                        <div class="flex flex-col sm:flex-row sm:justify-between sm:items-baseline">
                                            <h4 class="text-sm font-bold text-slate-800 dark:text-slate-200">
                                                {{ $history->status }}
                                            </h4>
                                            <span
                                                class="text-xs text-indigo-500 dark:text-indigo-400 font-medium">{{ $history->created_at->format('d/m/Y h:i A') }}</span>
                                        </div>
                                        <div
                                            class="text-xs text-slate-400 dark:text-slate-500 font-semibold uppercase mb-1">
                                            Por: {{ $history->user->name ?? 'Sistema' }}
                                        </div>
                                        <p class="text-sm text-slate-600 dark:text-slate-300">
                                            {{ $history->description }}
                                        </p>
                                    </div>
                                @empty
                                    <p class="text-slate-500 dark:text-slate-400 text-sm italic">No hay historial
                                        registrado.</p>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Sidebar -->
                <div class="space-y-8">
                    <!-- Status Management -->
                    <div
                        class="bg-white dark:bg-slate-800 rounded-xl shadow-sm border border-slate-200 dark:border-slate-700 overflow-hidden">
                        <div class="p-6" x-data="{ 
                            isLocked: {{ in_array($carnet->status, ['ENTREGADO', 'DEVUELTO']) || $carnet->paid ? 'true' : 'false' }},
                            isPaid: {{ $carnet->paid ? 'true' : 'false' }},
                            enableEditing() {
                                if(!this.isPaid) {
                                    this.isLocked = false;
                                }
                            }
                        }">
                            <div class="flex justify-between items-center mb-6">
                                <h3 class="text-lg font-bold text-slate-800 dark:text-slate-200">Gestionar Estado</h3>
                                <div x-show="isLocked && !isPaid">
                                    <button type="button" @click="enableEditing()"
                                        class="text-xs font-bold text-indigo-600 dark:text-indigo-400 hover:text-indigo-800 dark:hover:text-indigo-300 uppercase tracking-wider hover:underline">
                                        Modificar
                                    </button>
                                </div>
                                <div x-show="isPaid">
                                    <span
                                        class="inline-flex items-center text-xs font-bold text-green-600 dark:text-green-400 uppercase tracking-wider border border-green-200 bg-green-50 px-2 py-1 rounded whitespace-nowrap">
                                        <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z">
                                            </path>
                                        </svg>
                                        Bloqueado
                                    </span>
                                </div>
                            </div>

                            <form action="{{ route('carnets.updateStatus', $carnet) }}" method="POST"
                                enctype="multipart/form-data">
                                @csrf
                                @method('PUT')

                                <div class="mb-5">
                                    <x-input-label for="status" :value="__('Cambiar Estado')"
                                        class="text-slate-700 dark:text-slate-300" />
                                    <div class="relative mt-1">
                                        <select id="status" name="status" :disabled="isLocked"
                                            class="block w-full rounded-lg border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-700 text-slate-900 dark:text-slate-100 shadow-sm focus:border-indigo-500 dark:focus:border-indigo-400 focus:ring-indigo-500 dark:focus:ring-indigo-400 disabled:bg-slate-100 dark:disabled:bg-slate-800 disabled:text-slate-500 dark:disabled:text-slate-400"
                                            x-data="{ status: '{{ $carnet->status }}' }" x-model="status"
                                            @change="$dispatch('status-change', status)">
                                            <option value="EN PROCESO">En Proceso</option>
                                            <option value="ENTREGADO">Entregado</option>
                                            <option value="DEVUELTO">Devuelto</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="mb-5">
                                    <label
                                        class="inline-flex items-center p-3 border border-slate-200 dark:border-slate-600 rounded-lg w-full hover:bg-slate-50 dark:hover:bg-slate-700 transition-colors cursor-pointer"
                                        :class="{'opacity-50 cursor-not-allowed': isLocked}">
                                        <input type="hidden" name="paid" value="0">
                                        <input type="checkbox" name="paid" value="1" :disabled="isLocked"
                                            class="rounded border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-700 text-indigo-600 shadow-sm focus:ring-indigo-500 dark:focus:ring-indigo-400 w-5 h-5"
                                            {{ $carnet->paid ? 'checked' : '' }}>
                                        <span class="ml-3 text-sm font-medium text-slate-700 dark:text-slate-300">Pago
                                            Recibido</span>
                                    </label>
                                </div>

                                <!-- Entregado Fields -->
                                <div x-data="{ show: '{{ $carnet->status }}' === 'ENTREGADO' }" x-show="show"
                                    @status-change.window="show = ($event.detail === 'ENTREGADO')"
                                    x-transition:enter="transition ease-out duration-200"
                                    x-transition:enter-start="opacity-0 -translate-y-2"
                                    x-transition:enter-end="opacity-100 translate-y-0"
                                    class="space-y-4 border-l-4 border-emerald-400 pl-4 bg-emerald-50/50 dark:bg-emerald-900/10 p-4 rounded-r-lg mb-6">
                                    <div>
                                        <x-input-label for="delivered_at" :value="__('Fecha Entrega')"
                                            class="text-emerald-900 dark:text-emerald-300" />
                                        <input type="datetime-local" name="delivered_at" :disabled="isLocked"
                                            class="block w-full mt-1 border-emerald-200 dark:border-emerald-800 bg-white dark:bg-slate-800 text-slate-900 dark:text-slate-100 rounded-lg shadow-sm focus:border-emerald-500 dark:focus:border-emerald-400 focus:ring-emerald-500 dark:focus:ring-emerald-400 disabled:bg-emerald-100 dark:disabled:bg-emerald-900/50 disabled:text-emerald-600 dark:disabled:text-emerald-400"
                                            value="{{ $carnet->delivered_at ? $carnet->delivered_at->format('Y-m-d\TH:i') : now()->format('Y-m-d\TH:i') }}">
                                    </div>
                                    <div>
                                        <x-input-label for="recibido_por" :value="__('Recibido Por')"
                                            class="text-emerald-900 dark:text-emerald-300" />
                                        <input type="text" name="recibido_por"
                                            class="block w-full mt-1 border-emerald-200 dark:border-emerald-800 rounded-lg shadow-sm bg-emerald-100 dark:bg-emerald-900/40 text-emerald-800 dark:text-emerald-200 cursor-not-allowed font-medium"
                                            value="{{ Auth::user()->name }}" readonly>
                                    </div>
                                    <div>
                                        <x-input-label for="delivery_type" :value="__('Tipo de Entrega')"
                                            class="text-emerald-900 dark:text-emerald-300" />
                                        <select name="delivery_type" :disabled="isLocked"
                                            class="block w-full mt-1 border-emerald-200 dark:border-emerald-800 bg-white dark:bg-slate-800 text-slate-900 dark:text-slate-100 rounded-lg shadow-sm focus:border-emerald-500 dark:focus:border-emerald-400 focus:ring-emerald-500 dark:focus:ring-emerald-400 disabled:bg-emerald-100 dark:disabled:bg-emerald-900/50">
                                            <option value="">Seleccione...</option>
                                            <option value="{{ \App\Models\Carnet::DELIVERY_TYPE_DOCUMENTED }}" {{ $carnet->delivery_type == \App\Models\Carnet::DELIVERY_TYPE_DOCUMENTED ? 'selected' : '' }}>Documentada (RD$225)</option>
                                            <option value="{{ \App\Models\Carnet::DELIVERY_TYPE_SIMPLE }}" {{ $carnet->delivery_type == \App\Models\Carnet::DELIVERY_TYPE_SIMPLE ? 'selected' : '' }}>Acuse (RD$150)</option>
                                        </select>
                                    </div>
                                    <div>
                                        <x-input-label for="proof_file" :value="__('Subir Comprobante (Img/PDF)')"
                                            class="text-emerald-900 dark:text-emerald-300" />
                                        <input type="file" name="proof_file" :disabled="isLocked"
                                            class="block w-full text-sm text-emerald-700 dark:text-emerald-400 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-semibold file:bg-emerald-200 dark:file:bg-emerald-900 file:text-emerald-800 dark:file:text-emerald-200 hover:file:bg-emerald-300 dark:hover:file:bg-emerald-800 disabled:opacity-50 disabled:cursor-not-allowed mt-1" />
                                    </div>
                                </div>

                                <!-- Devuelto Fields -->
                                <div x-data="{ show: '{{ $carnet->status }}' === 'DEVUELTO' }" x-show="show"
                                    @status-change.window="show = ($event.detail === 'DEVUELTO')"
                                    x-transition:enter="transition ease-out duration-200"
                                    x-transition:enter-start="opacity-0 -translate-y-2"
                                    x-transition:enter-end="opacity-100 translate-y-0"
                                    class="space-y-4 border-l-4 border-rose-400 pl-4 bg-rose-50/50 dark:bg-rose-900/10 p-4 rounded-r-lg mb-6">
                                    <div>
                                        <x-input-label for="motivo_no_entrega" :value="__('Motivo')"
                                            class="text-rose-900 dark:text-rose-300" />
                                        <select name="motivo_no_entrega" :disabled="isLocked"
                                            class="block w-full mt-1 border-rose-200 dark:border-rose-800 bg-white dark:bg-slate-800 text-slate-900 dark:text-slate-100 rounded-lg shadow-sm focus:border-rose-500 dark:focus:border-rose-400 focus:ring-rose-500 dark:focus:ring-rose-400 disabled:bg-rose-100 dark:disabled:bg-rose-900/50">
                                            <option value="">Seleccione...</option>
                                            <option value="Dirección Incorrecta">Dirección Incorrecta</option>
                                            <option value="Destinatario Ausente">Destinatario Ausente</option>
                                            <option value="Rechazado">Rechazado</option>
                                            <option value="Otro">Otro</option>
                                        </select>
                                    </div>
                                    <div>
                                        <x-input-label for="motivo_detalle" :value="__('Detalle Adicional')"
                                            class="text-rose-900 dark:text-rose-300" />
                                        <textarea name="motivo_detalle" :disabled="isLocked"
                                            class="block w-full mt-1 border-rose-200 dark:border-rose-800 bg-white dark:bg-slate-800 text-slate-900 dark:text-slate-100 rounded-lg shadow-sm focus:border-rose-500 dark:focus:border-rose-400 focus:ring-rose-500 dark:focus:ring-rose-400 disabled:bg-rose-100 dark:disabled:bg-rose-900/50"
                                            rows="2"></textarea>
                                    </div>
                                </div>

                                <div x-show="!isLocked">
                                    <button type="submit"
                                        class="w-full flex justify-center py-2 px-4 border border-transparent rounded-lg shadow-sm text-sm font-bold text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-colors shadow-indigo-200 dark:shadow-none">
                                        Guardar Cambios
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- Attachments List -->
                    <div
                        class="bg-white dark:bg-slate-800 rounded-xl shadow-sm border border-slate-200 dark:border-slate-700 overflow-hidden">
                        <div
                            class="px-6 py-4 border-b border-slate-100 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-900/30">
                            <h3 class="text-lg font-bold text-slate-800 dark:text-slate-200">Archivos Adjuntos</h3>
                        </div>
                        <div class="p-6">
                            <ul class="space-y-3">
                                @forelse($carnet->attachments as $file)
                                    <li
                                        class="flex items-center justify-between text-sm p-3 bg-slate-50 dark:bg-slate-700 rounded-lg border border-slate-100 dark:border-slate-600 hover:bg-slate-100 dark:hover:bg-slate-600 transition-colors">
                                        <div class="flex items-center overflow-hidden">
                                            <svg class="w-5 h-5 text-indigo-500 dark:text-indigo-400 mr-2 flex-shrink-0"
                                                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13">
                                                </path>
                                            </svg>
                                            <a href="{{ Storage::url($file->file_path) }}" target="_blank"
                                                class="text-slate-700 dark:text-slate-300 hover:text-indigo-600 dark:hover:text-indigo-400 font-medium truncate">{{ $file->file_name }}</a>
                                        </div>
                                        <span
                                            class="text-xs text-slate-400 dark:text-slate-500 ml-2 whitespace-nowrap">{{ $file->created_at->format('d/m') }}</span>
                                    </li>
                                @empty
                                    <li class="text-slate-400 dark:text-slate-500 text-sm italic text-center py-4">No hay
                                        archivos adjuntos.
                                    </li>
                                @endforelse
                            </ul>
                        </div>
                    </div>

                </div>

            </div>
        </div>
    </div>
</x-app-layout>